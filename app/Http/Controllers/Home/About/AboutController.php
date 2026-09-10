<?php

namespace App\Http\Controllers\Home\About;

use App\Http\Controllers\Controller;
use App\Models\Team;

class AboutController extends Controller
{
    /**
     * Who We Are page.
     */
    public function index()
    {
        return view(
            'pages.templates.about.WhoWeAre'
        );
    }

    /**
     * Management page.
     */
    public function management()
    {
        $managementTeams = Team::query()
            ->where(
                'category',
                Team::CATEGORY_MANAGEMENT
            )
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        /*
         * The first member according to display_order
         * appears in the featured section.
         */
        $featuredLeader = $managementTeams->first();

        /*
         * Remaining members appear in the profile grid.
         */
        $managementMembers = $managementTeams->skip(1);

        return view(
            'pages.templates.about.management',
            compact(
                'managementTeams',
                'featuredLeader',
                'managementMembers'
            )
        );
    }

    /**
     * Faculty page.
     */
   public function faculty()
{
    $facultyTeams = Team::query()
        ->where(
            'category',
            Team::CATEGORY_FACULTY
        )
        ->where('is_active', true)
        ->orderBy('display_order')
        ->orderBy('name')
        ->get();

    return view(
        'pages.templates.about.faculty',
        compact('facultyTeams')
    );
}

    /**
     * Partners page.
     */
    public function partners()
    {
        return view(
            'pages.templates.about.partners'
        );
    }
    
    public function MessageFromChairmain()
    {
        return view(
            'pages.templates.about.messagefromchairman'
        );
    }
}