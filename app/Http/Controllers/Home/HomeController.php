<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\StudentStory;
use App\Models\Alumni;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Homepage
    |--------------------------------------------------------------------------
    |
    | Show only 6 stories.
    |
    */

    public function index()
    {
        $studentStories = StudentStory::query()
            ->active()
            ->published()
            ->ordered()
            ->limit(6)
            ->get();

        $communityStats = [
            'programs' => 4,
            'alumni' => Alumni::query()->where('is_active', true)
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))->count(),
            'stories' => StudentStory::query()->active()->published()->count(),
        ];

        return view(
            'index',
            compact('studentStories', 'communityStats')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | All Stories
    |--------------------------------------------------------------------------
    */

    public function stories()
    {
        $studentStories = StudentStory::query()
            ->active()
            ->published()
            ->ordered()
            ->get();

        return view(
            'pages.templates.student_stories.index',
            compact('studentStories')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Single Story
    |--------------------------------------------------------------------------
    */

    public function story(StudentStory $studentStory)
    {
        abort_unless($studentStory->is_published, 404);
        /*
        |--------------------------------------------------------------------------
        | Start Related Story Query
        |--------------------------------------------------------------------------
        */

        $relatedQuery = StudentStory::query()->active()->published()
            ->where(
                'id',
                '!=',
                $studentStory->id
            );


        /*
        |--------------------------------------------------------------------------
        | Prefer Same Program / Department
        |--------------------------------------------------------------------------
        */

        if (
            !empty($studentStory->program) ||
            !empty($studentStory->department)
        ) {

            $relatedQuery->where(
                function (Builder $query) use ($studentStory) {

                    if (!empty($studentStory->program)) {

                        $query->where(
                            'program',
                            $studentStory->program
                        );
                    }


                    if (!empty($studentStory->department)) {

                        if (!empty($studentStory->program)) {

                            $query->orWhere(
                                'department',
                                $studentStory->department
                            );

                        } else {

                            $query->where(
                                'department',
                                $studentStory->department
                            );
                        }
                    }
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Related Stories
        |--------------------------------------------------------------------------
        */

        $relatedStories = $relatedQuery
            ->active()
            ->published()
            ->ordered()
            ->limit(6)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Fill Remaining Related Stories
        |--------------------------------------------------------------------------
        */

        if ($relatedStories->count() < 6) {

            $remaining =
                6 - $relatedStories->count();


            $excludeIds = $relatedStories
                ->pluck('id')
                ->push($studentStory->id)
                ->all();


            $fallbackStories = StudentStory::query()
                ->whereNotIn(
                    'id',
                    $excludeIds
                )
                ->active()
            ->published()
            ->ordered()
                ->limit($remaining)
                ->get();


            $relatedStories =
                $relatedStories->concat(
                    $fallbackStories
                );
        }


        return view(
            'pages.templates.student_stories.show',
            compact(
                'studentStory',
                'relatedStories'
            )
        );
    }
}