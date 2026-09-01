<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminStudentStoriesController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentStory::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('story_title', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        if ($request->filled('media_type')) {
            $query->where(
                'media_type',
                $request->media_type
            );
        }

        $stories = $query
            ->orderBy('sort_order')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'pages.admins.students_stories.index',
            compact('stories')
        );
    }

    public function create()
    {
        return view('pages.admins.students_stories.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateStory($request);

        $validated['slug'] = $this->generateUniqueSlug(
            $validated['story_title']
        );

        $validated['is_active'] =
            $request->boolean('is_active');

        $validated['is_featured'] =
            $request->boolean('is_featured');

        $validated['sort_order'] =
            $validated['sort_order'] ?? 0;

        $this->handleUploads($request, $validated);

        StudentStory::create($validated);

        return redirect()
            ->route('admin.student-stories.index')
            ->with(
                'success',
                'Student story created successfully.'
            );
    }

    public function edit(StudentStory $studentStory)
    {
        return view(
            'pages.admins.students_stories.edit',
            compact('studentStory')
        );
    }

    public function update(
        Request $request,
        StudentStory $studentStory
    ) {
        $validated = $this->validateStory(
            $request,
            $studentStory
        );

        if (
            $studentStory->story_title !==
            $validated['story_title']
        ) {
            $validated['slug'] = $this->generateUniqueSlug(
                $validated['story_title'],
                $studentStory->id
            );
        }

        $validated['is_active'] =
            $request->boolean('is_active');

        $validated['is_featured'] =
            $request->boolean('is_featured');

        $validated['sort_order'] =
            $validated['sort_order'] ?? 0;

        $this->handleUploads(
            $request,
            $validated,
            $studentStory
        );

        $studentStory->update($validated);

        return redirect()
            ->route('admin.student-stories.index')
            ->with(
                'success',
                'Student story updated successfully.'
            );
    }

    public function destroy(StudentStory $studentStory)
    {
        $this->deletePublicFile(
            'templates/images/student-stories',
            $studentStory->image
        );

        $this->deletePublicFile(
            'templates/videos/student-stories',
            $studentStory->video
        );

        $studentStory->delete();

        return redirect()
            ->route('admin.student-stories.index')
            ->with(
                'success',
                'Student story deleted successfully.'
            );
    }

    private function validateStory(
        Request $request,
        ?StudentStory $studentStory = null
    ): array {
        $imageRequired = (
            $request->media_type === 'image' &&
            !$studentStory?->image
        );

        $videoRequired = (
            $request->media_type === 'video' &&
            !$studentStory?->video &&
            !$request->filled('video_url')
        );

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
                Rule::unique('student_stories', 'email')
                    ->ignore($studentStory?->id),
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

            'media_type' => [
                'required',
                Rule::in(['image', 'video']),
            ],

            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'video' => [
                $videoRequired ? 'required' : 'nullable',
                'file',
                'mimes:mp4,webm,mov',
                'max:51200',
            ],

            'video_url' => [
                'nullable',
                'url',
                'max:1000',
            ],

            'social_post_url' => [
                'nullable',
                'url',
                'max:1000',
            ],

            'professional_url' => [
                'nullable',
                'url',
                'max:1000',
            ],

            'is_featured' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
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
        ]);
    }

    private function handleUploads(
        Request $request,
        array &$validated,
        ?StudentStory $studentStory = null
    ): void {
        if ($request->hasFile('image')) {
            $this->deletePublicFile(
                'templates/images/student-stories',
                $studentStory?->image
            );

            $validated['image'] = $this->uploadOriginalFile(
                $request->file('image'),
                'templates/images/student-stories'
            );
        } else {
            unset($validated['image']);
        }

        if ($request->hasFile('video')) {
            $this->deletePublicFile(
                'templates/videos/student-stories',
                $studentStory?->video
            );

            $validated['video'] = $this->uploadOriginalFile(
                $request->file('video'),
                'templates/videos/student-stories'
            );
        } else {
            unset($validated['video']);
        }
    }

    private function uploadOriginalFile(
        $file,
        string $directory
    ): string {
        $originalName = $file->getClientOriginalName();

        $fileName = basename(
            str_replace('\\', '/', $originalName)
        );

        $destinationPath = public_path($directory);

        File::ensureDirectoryExists($destinationPath);

        $completePath = $destinationPath .
            DIRECTORY_SEPARATOR .
            $fileName;

        if (File::exists($completePath)) {
            File::delete($completePath);
        }

        $file->move($destinationPath, $fileName);

        return $fileName;
    }

    private function deletePublicFile(
        string $directory,
        ?string $fileName
    ): void {
        if (!$fileName) {
            return;
        }

        $safeName = basename(
            str_replace('\\', '/', $fileName)
        );

        $completePath = public_path(
            $directory . '/' . $safeName
        );

        if (File::exists($completePath)) {
            File::delete($completePath);
        }
    }

    private function generateUniqueSlug(
        string $storyTitle,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($storyTitle);

        if ($baseSlug === '') {
            $baseSlug = Str::random(10);
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            StudentStory::where('slug', $slug)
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