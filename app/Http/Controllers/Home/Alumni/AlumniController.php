<?php

namespace App\Http\Controllers\Home\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Alumni;

class AlumniController extends Controller
{
    public function index()
    {
        $alumni = Alumni::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->get();

        $graduationYears = $alumni
            ->pluck('graduation_year')
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view(
            'pages.templates.alumni.index',
            compact('alumni', 'graduationYears')
        );
    }
}