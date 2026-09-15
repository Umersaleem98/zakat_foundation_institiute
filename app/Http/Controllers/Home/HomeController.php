<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\StudentStory;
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
            ->ordered()
            ->limit(6)
            ->get();

        return view(
            'index',
            compact('studentStories')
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
        /*
        |--------------------------------------------------------------------------
        | Start Related Story Query
        |--------------------------------------------------------------------------
        */

        $relatedQuery = StudentStory::query()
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