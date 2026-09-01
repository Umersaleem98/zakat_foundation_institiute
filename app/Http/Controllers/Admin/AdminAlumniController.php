<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminAlumniController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumni::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('graduation_year', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $alumni = $query
            ->orderBy('sort_order')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pages.admins.alumni.index', compact('alumni'));
    }

    public function create()
    {
        return view('pages.admins.alumni.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateAlumni($request);

        $validated['slug'] = $this->generateUniqueSlug(
            $validated['name'],
            $validated['story_title'] ?? null
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        /*
         * Upload image into:
         * public/templates/images/alumni
         *
         * Only the original filename is stored in the database.
         */
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request);
        }

        Alumni::create($validated);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni story created successfully.');
    }

    public function show(Alumni $alumni)
    {
        return view('pages.admins.alumni.show', compact('alumni'));
    }

    public function edit(Alumni $alumni)
    {
        return view('pages.admins.alumni.edit', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $validated = $this->validateAlumni($request, $alumni);

        if (
            $alumni->name !== $validated['name'] ||
            $alumni->story_title !== ($validated['story_title'] ?? null)
        ) {
            $validated['slug'] = $this->generateUniqueSlug(
                $validated['name'],
                $validated['story_title'] ?? null,
                $alumni->id
            );
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        /*
         * If a new image is uploaded:
         * 1. Delete the old image.
         * 2. Save the new image using its original filename.
         * 3. Store only the filename in the database.
         */
        if ($request->hasFile('image')) {
            $newFileName = $this->getOriginalImageName($request);

            /*
             * Only delete the old file if its name is different.
             * If both names are the same, the uploaded file will overwrite it.
             */
            if (
                $alumni->image &&
                $alumni->image !== $newFileName
            ) {
                $this->deleteImage($alumni->image);
            }

            $validated['image'] = $this->uploadImage($request);
        } else {
            /*
             * Prevent the current database image from being removed
             * when no new image is uploaded.
             */
            unset($validated['image']);
        }

        $alumni->update($validated);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni story updated successfully.');
    }

    public function destroy(Alumni $alumni)
    {
        if ($alumni->image) {
            $this->deleteImage($alumni->image);
        }

        $alumni->delete();

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni story deleted successfully.');
    }

    private function validateAlumni(
        Request $request,
        ?Alumni $alumni = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('alumni', 'email')
                    ->ignore($alumni?->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'program' => [
                'nullable',
                'string',
                'max:255',
            ],

            'department' => [
                'nullable',
                'string',
                'max:255',
            ],

            'graduation_year' => [
                'nullable',
                'digits:4',
                'integer',
                'min:1950',
                'max:' . now()->addYear()->year,
            ],

            'job_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'company' => [
                'nullable',
                'string',
                'max:255',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'story_title' => [
                'required',
                'string',
                'max:255',
            ],

            'short_description' => [
                'required',
                'string',
                'max:1000',
            ],

            'story' => [
                'required',
                'string',
            ],

            'quote' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'linkedin_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'facebook_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'instagram_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'website_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'published_at' => [
                'nullable',
                'date',
            ],

            'is_featured' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);
    }

    /**
     * Upload an alumni image with its original filename.
     *
     * Example:
     * Uploaded file: ali-profile.jpg
     * Saved location: public/templates/images/alumni/ali-profile.jpg
     * Database value: ali-profile.jpg
     */
    private function uploadImage(Request $request): string
    {
        $image = $request->file('image');

        $fileName = $this->getOriginalImageName($request);

        $destinationPath = public_path(
            'templates/images/alumni'
        );

        /*
         * Automatically create the directory if it does not exist.
         */
        File::ensureDirectoryExists($destinationPath);

        /*
         * If a file with the same name already exists,
         * delete it so the new image can replace it.
         */
        $existingFilePath = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        if (File::exists($existingFilePath)) {
            File::delete($existingFilePath);
        }

        $image->move($destinationPath, $fileName);

        /*
         * Return only the filename for the database.
         */
        return $fileName;
    }

    /**
     * Get the exact original filename safely.
     */
    private function getOriginalImageName(Request $request): string
    {
        $originalName = $request
            ->file('image')
            ->getClientOriginalName();

        /*
         * Remove any directory information while keeping
         * the original filename.
         */
        return basename(
            str_replace('\\', '/', $originalName)
        );
    }

    /**
     * Delete an alumni image from the public directory.
     */
    private function deleteImage(string $fileName): void
    {
        /*
         * basename prevents directory traversal.
         */
        $safeFileName = basename(
            str_replace('\\', '/', $fileName)
        );

        $imagePath = public_path(
            'templates/images/alumni/' . $safeFileName
        );

        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
    }

    private function generateUniqueSlug(
        string $name,
        ?string $storyTitle = null,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($storyTitle ?: $name);

        if ($baseSlug === '') {
            $baseSlug = Str::random(10);
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Alumni::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $ignoreId
                    )
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}