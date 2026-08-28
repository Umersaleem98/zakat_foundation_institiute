<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminTeamController extends Controller
{
    /**
     * Display all team members.
     */
    public function index(Request $request)
    {
        $teams = Team::query()
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(
                    'is_active',
                    $request->status === 'active'
                );
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('qualification', 'like', "%{$search}%")
                        ->orWhere('specialization', 'like', "%{$search}%");
                });
            })
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('pages.admins.teams.index', compact('teams'));
    }

    /**
     * Display management team members.
     */
    public function management(Request $request)
    {
        $teams = Team::query()
            ->where('category', Team::CATEGORY_MANAGEMENT)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%");
                });
            })
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $pageTitle = 'Management Team';
        $selectedCategory = Team::CATEGORY_MANAGEMENT;

        return view(
            'pages.admins.teams.index',
            compact('teams', 'pageTitle', 'selectedCategory')
        );
    }

    /**
     * Display faculty members.
     */
    public function faculty(Request $request)
    {
        $teams = Team::query()
            ->where('category', Team::CATEGORY_FACULTY)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%");
                });
            })
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $pageTitle = 'Faculty Members';
        $selectedCategory = Team::CATEGORY_FACULTY;

        return view(
            'pages.admins.teams.index',
            compact('teams', 'pageTitle', 'selectedCategory')
        );
    }

    /**
     * Show create team member form.
     */
    public function create()
    {
        $categories = [
            Team::CATEGORY_MANAGEMENT => 'Management',
            Team::CATEGORY_FACULTY => 'Faculty',
        ];

        return view(
            'pages.admins.teams.create',
            compact('categories')
        );
    }

    /**
     * Store a new team member.
     */
 public function store(Request $request)
{
    $validated = $request->validate(
        $this->validationRules()
    );

    $validated['slug'] = $this->createUniqueSlug(
        $validated['name']
    );

    $validated['is_active'] = $request->boolean(
        'is_active'
    );

    $validated['display_order'] =
        $validated['display_order'] ?? 0;

    if ($request->hasFile('image')) {
        $image = $request->file('image');

        // Get original image filename
        $imageName = basename(
            $image->getClientOriginalName()
        );

        // Image destination
        $destinationPath = public_path(
            'template/images/teams'
        );

        // Create directory if it does not exist
        File::ensureDirectoryExists(
            $destinationPath,
            0755,
            true
        );

        // Move image using original filename
        $image->move(
            $destinationPath,
            $imageName
        );

        // Save only original filename in database
        $validated['image'] = $imageName;
    }

    Team::create($validated);

    return redirect()
        ->route('admin.teams.index')
        ->with(
            'success',
            'Team member created successfully.'
        );
}

    /**
     * Show edit team member form.
     */
    public function edit(Team $team)
    {
        $categories = [
            Team::CATEGORY_MANAGEMENT => 'Management',
            Team::CATEGORY_FACULTY => 'Faculty',
        ];

        return view(
            'pages.admins.teams.edit',
            compact('team', 'categories')
        );
    }

    /**
     * Update an existing team member.
     */
 public function update(Request $request, Team $team)
{
    $validated = $request->validate(
        $this->validationRules(true)
    );

    if (
        isset($validated['name']) &&
        $validated['name'] !== $team->name
    ) {
        $validated['slug'] = $this->createUniqueSlug(
            $validated['name'],
            $team->id
        );
    }

    $validated['is_active'] = $request->boolean(
        'is_active'
    );

    if ($request->hasFile('image')) {
        $image = $request->file('image');

        // Keep old image filename
        $oldImage = $team->image;

        // Get original filename of new image
        $imageName = basename(
            $image->getClientOriginalName()
        );

        // Image destination
        $destinationPath = public_path(
            'template/images/teams'
        );

        // Create directory if it does not exist
        File::ensureDirectoryExists(
            $destinationPath,
            0755,
            true
        );

        // Move new image with its original filename
        $image->move(
            $destinationPath,
            $imageName
        );

        // Save only original filename in database
        $validated['image'] = $imageName;

        // Update team record
        $team->update($validated);

        /*
         * Delete the previous image when its filename
         * is different from the new image filename.
         */
        if (
            $oldImage &&
            $oldImage !== $imageName
        ) {
            $oldImagePath = public_path(
                'template/images/teams/' . $oldImage
            );

            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }
    } else {
        // Keep existing image when no new image is uploaded
        unset($validated['image']);

        $team->update($validated);
    }

    return redirect()
        ->route('admin.teams.index')
        ->with(
            'success',
            'Team member updated successfully.'
        );
}

    /**
     * Change active/inactive status.
     */
    public function changeStatus(Request $request, Team $team)
    {
        $request->validate([
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $team->update([
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Team member status updated successfully.'
            );
    }

    /**
     * Delete a team member.
     */
  public function destroy(Team $team)
{
    $imageName = $team->image;

    // Delete team record
    $team->delete();

    // Delete image from public directory
    if ($imageName) {
        $imagePath = public_path(
            'template/images/teams/' . $imageName
        );

        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
    }

    return redirect()
        ->route('admin.teams.index')
        ->with(
            'success',
            'Team member deleted successfully.'
        );
}

    /**
     * Team form validation.
     */
    private function validationRules(bool $updating = false): array
    {
        $required = $updating ? 'sometimes' : 'required';

        return [
            'name' => [
                $required,
                'string',
                'max:150',
            ],
            'category' => [
                $required,
                Rule::in(Team::categories()),
            ],
            'designation' => [
                $required,
                'string',
                'max:150',
            ],
            'department' => [
                'nullable',
                'string',
                'max:150',
            ],
            'qualification' => [
                'nullable',
                'string',
                'max:255',
            ],
            'specialization' => [
                'nullable',
                'string',
                'max:255',
            ],
            'experience' => [
                'nullable',
                'integer',
                'min:0',
                'max:80',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'bio' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'linkedin_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'facebook_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'twitter_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'website_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'display_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Generate a unique slug.
     */
    private function createUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);

        if (empty($baseSlug)) {
            $baseSlug = 'team-member';
        }

        $slug = $baseSlug;
        $number = 2;

        while (
            Team::query()
                ->when(
                    $ignoreId,
                    function ($query) use ($ignoreId) {
                        $query->where('id', '!=', $ignoreId);
                    }
                )
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        return $slug;
    }
}