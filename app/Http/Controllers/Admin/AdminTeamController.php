<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class AdminTeamController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $teams = Team::query()

            /*
            |--------------------------------------------------------------------------
            | Category Filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('category'),
                function ($query) use ($request) {

                    $query->where(
                        'category',
                        $request->category
                    );

                }
            )


            /*
            |--------------------------------------------------------------------------
            | Status Filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('status'),
                function ($query) use ($request) {

                    if ($request->status === 'active') {

                        $query->where(
                            'is_active',
                            true
                        );

                    } elseif (
                        $request->status === 'inactive'
                    ) {

                        $query->where(
                            'is_active',
                            false
                        );

                    }

                }
            )


            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('search'),
                function ($query) use ($request) {

                    $search =
                        trim($request->search);


                    $query->where(
                        function ($query) use ($search) {

                            $query
                                ->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'designation',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'phone',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'bio',
                                    'like',
                                    "%{$search}%"
                                );

                        }
                    );

                }
            )


            /*
            |--------------------------------------------------------------------------
            | Sorting
            |--------------------------------------------------------------------------
            */

            ->orderBy(
                'display_order',
                'asc'
            )

            ->orderBy(
                'name',
                'asc'
            )

            ->paginate(15)

            ->withQueryString();


        return view(
            'pages.admins.teams.index',
            compact('teams')
        );
    }



    /*
    |--------------------------------------------------------------------------
    | MANAGEMENT TEAM
    |--------------------------------------------------------------------------
    */

    public function management(Request $request)
    {
        $teams = Team::query()

            ->where(
                'category',
                Team::CATEGORY_MANAGEMENT
            )


            /*
            |--------------------------------------------------------------------------
            | Status Filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('status'),
                function ($query) use ($request) {

                    if ($request->status === 'active') {

                        $query->where(
                            'is_active',
                            true
                        );

                    } elseif (
                        $request->status === 'inactive'
                    ) {

                        $query->where(
                            'is_active',
                            false
                        );

                    }

                }
            )


            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('search'),
                function ($query) use ($request) {

                    $search =
                        trim($request->search);


                    $query->where(
                        function ($query) use ($search) {

                            $query
                                ->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'designation',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'phone',
                                    'like',
                                    "%{$search}%"
                                );

                        }
                    );

                }
            )


            ->orderBy(
                'display_order',
                'asc'
            )

            ->orderBy(
                'name',
                'asc'
            )

            ->paginate(15)

            ->withQueryString();


        $pageTitle =
            'Management Team';


        $selectedCategory =
            Team::CATEGORY_MANAGEMENT;


        return view(
            'pages.admins.teams.index',
            compact(
                'teams',
                'pageTitle',
                'selectedCategory'
            )
        );
    }



    /*
    |--------------------------------------------------------------------------
    | FACULTY
    |--------------------------------------------------------------------------
    */

    public function faculty(Request $request)
    {
        $teams = Team::query()

            ->where(
                'category',
                Team::CATEGORY_FACULTY
            )


            /*
            |--------------------------------------------------------------------------
            | Status Filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('status'),
                function ($query) use ($request) {

                    if ($request->status === 'active') {

                        $query->where(
                            'is_active',
                            true
                        );

                    } elseif (
                        $request->status === 'inactive'
                    ) {

                        $query->where(
                            'is_active',
                            false
                        );

                    }

                }
            )


            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('search'),
                function ($query) use ($request) {

                    $search =
                        trim($request->search);


                    $query->where(
                        function ($query) use ($search) {

                            $query
                                ->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'designation',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                )

                                ->orWhere(
                                    'phone',
                                    'like',
                                    "%{$search}%"
                                );

                        }
                    );

                }
            )


            ->orderBy(
                'display_order',
                'asc'
            )

            ->orderBy(
                'name',
                'asc'
            )

            ->paginate(15)

            ->withQueryString();


        $pageTitle =
            'Faculty Members';


        $selectedCategory =
            Team::CATEGORY_FACULTY;


        return view(
            'pages.admins.teams.index',
            compact(
                'teams',
                'pageTitle',
                'selectedCategory'
            )
        );
    }



    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = [

            Team::CATEGORY_MANAGEMENT =>
                'Management',

            Team::CATEGORY_FACULTY =>
                'Faculty',

        ];


        return view(
            'pages.admins.teams.create',
            compact('categories')
        );
    }



    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated =
            $request->validate(
                $this->validationRules()
            );


        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] =
            $request->boolean(
                'is_active'
            );


        /*
        |--------------------------------------------------------------------------
        | Display Order
        |--------------------------------------------------------------------------
        */

        $validated['display_order'] =
            $validated['display_order'] ?? 0;


        /*
        |--------------------------------------------------------------------------
        | Image Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $validated['image'] =
                $this->uploadImage(
                    $request
                        ->file('image')
                );

        }


        Team::create(
            $validated
        );


        return redirect()

            ->route(
                'admin.teams.index'
            )

            ->with(
                'success',
                'Team member created successfully.'
            );
    }



    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Team $team)
    {
        $categories = [

            Team::CATEGORY_MANAGEMENT =>
                'Management',

            Team::CATEGORY_FACULTY =>
                'Faculty',

        ];


        return view(
            'pages.admins.teams.edit',
            compact(
                'team',
                'categories'
            )
        );
    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Team $team
    ) {
        $validated =
            $request->validate(
                $this->validationRules()
            );


        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] =
            $request->boolean(
                'is_active'
            );


        /*
        |--------------------------------------------------------------------------
        | Display Order
        |--------------------------------------------------------------------------
        */

        $validated['display_order'] =
            $validated['display_order'] ?? 0;


        /*
        |--------------------------------------------------------------------------
        | New Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $oldImage =
                $team->image;


            $validated['image'] =
                $this->uploadImage(
                    $request
                        ->file('image')
                );


            /*
            |--------------------------------------------------------------------------
            | Delete Previous Image
            |--------------------------------------------------------------------------
            */

            if (
                $oldImage &&
                $oldImage !== $validated['image']
            ) {

                $this->deleteImage(
                    $oldImage
                );

            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | Keep Existing Image
            |--------------------------------------------------------------------------
            */

            unset(
                $validated['image']
            );

        }


        $team->update(
            $validated
        );


        return redirect()

            ->route(
                'admin.teams.index'
            )

            ->with(
                'success',
                'Team member updated successfully.'
            );
    }



    /*
    |--------------------------------------------------------------------------
    | CHANGE STATUS
    |--------------------------------------------------------------------------
    */

    public function changeStatus(
        Request $request,
        Team $team
    ) {
        $validated =
            $request->validate([
                'is_active' => [
                    'required',
                    'boolean',
                ],
            ]);


        $team->update([
            'is_active' =>
                (bool) $validated['is_active'],
        ]);


        return redirect()

            ->back()

            ->with(
                'success',
                'Team member status updated successfully.'
            );
    }



    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(Team $team)
    {
        $imageName =
            $team->image;


        /*
        |--------------------------------------------------------------------------
        | Delete Database Record
        |--------------------------------------------------------------------------
        */

        $team->delete();


        /*
        |--------------------------------------------------------------------------
        | Delete Image
        |--------------------------------------------------------------------------
        */

        if ($imageName) {

            $this->deleteImage(
                $imageName
            );

        }


        return redirect()

            ->route(
                'admin.teams.index'
            )

            ->with(
                'success',
                'Team member deleted successfully.'
            );
    }



    /*
    |--------------------------------------------------------------------------
    | VALIDATION RULES
    |--------------------------------------------------------------------------
    */

    private function validationRules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Basic Information
            |--------------------------------------------------------------------------
            */

            'name' => [
                'required',
                'string',
                'max:150',
            ],


            'category' => [
                'required',
                Rule::in(
                    Team::categories()
                ),
            ],


            'designation' => [
                'required',
                'string',
                'max:150',
            ],


            /*
            |--------------------------------------------------------------------------
            | Contact
            |--------------------------------------------------------------------------
            */

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],


            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],


            /*
            |--------------------------------------------------------------------------
            | Biography
            |--------------------------------------------------------------------------
            */

            'bio' => [
                'nullable',
                'string',
                'max:5000',
            ],


            /*
            |--------------------------------------------------------------------------
            | Image
            |--------------------------------------------------------------------------
            */

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],


            /*
            |--------------------------------------------------------------------------
            | Professional Networks
            |--------------------------------------------------------------------------
            */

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


            /*
            |--------------------------------------------------------------------------
            | Ordering / Status
            |--------------------------------------------------------------------------
            */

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



    /*
    |--------------------------------------------------------------------------
    | UPLOAD IMAGE
    |--------------------------------------------------------------------------
    */

    private function uploadImage(
        $image
    ): string {

        /*
        |--------------------------------------------------------------------------
        | Destination
        |--------------------------------------------------------------------------
        */

        $destinationPath =
            public_path(
                'templates/images/teams'
            );


        /*
        |--------------------------------------------------------------------------
        | Create Directory
        |--------------------------------------------------------------------------
        */

        File::ensureDirectoryExists(
            $destinationPath,
            0755,
            true
        );


        /*
        |--------------------------------------------------------------------------
        | Original Filename
        |--------------------------------------------------------------------------
        */

        $originalName =
            basename(
                $image
                    ->getClientOriginalName()
            );


        /*
        |--------------------------------------------------------------------------
        | Clean Filename
        |--------------------------------------------------------------------------
        |
        | Keeps the readable/original filename style but removes unsafe
        | characters and prevents path manipulation.
        |
        */

        $extension =
            strtolower(
                $image
                    ->getClientOriginalExtension()
            );


        $nameWithoutExtension =
            pathinfo(
                $originalName,
                PATHINFO_FILENAME
            );


        $cleanName =
            preg_replace(
                '/[^A-Za-z0-9\-_]+/',
                '-',
                $nameWithoutExtension
            );


        $cleanName =
            trim(
                $cleanName,
                '-'
            );


        if (empty($cleanName)) {

            $cleanName =
                'team-member';

        }


        $imageName =
            $cleanName .
            '.' .
            $extension;


        /*
        |--------------------------------------------------------------------------
        | Prevent File Collision
        |--------------------------------------------------------------------------
        */

        $counter = 2;


        while (
            File::exists(
                $destinationPath .
                DIRECTORY_SEPARATOR .
                $imageName
            )
        ) {

            $imageName =
                $cleanName .
                '-' .
                $counter .
                '.' .
                $extension;

            $counter++;

        }


        /*
        |--------------------------------------------------------------------------
        | Move File
        |--------------------------------------------------------------------------
        */

        $image->move(
            $destinationPath,
            $imageName
        );


        return $imageName;
    }



    /*
    |--------------------------------------------------------------------------
    | DELETE IMAGE
    |--------------------------------------------------------------------------
    */

    private function deleteImage(
        ?string $imageName
    ): void {

        if (!$imageName) {
            return;
        }


        $imageName =
            basename(
                $imageName
            );


        $imagePath =
            public_path(
                'templates/images/teams/' .
                $imageName
            );


        if (
            File::exists(
                $imagePath
            )
        ) {

            File::delete(
                $imagePath
            );

        }
    }
}