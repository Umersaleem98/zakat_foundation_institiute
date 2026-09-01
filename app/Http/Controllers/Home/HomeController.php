<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\StudentStory;

class HomeController extends Controller
{
    public function index()
    {
        $studentStories = StudentStory::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('published_at')
            ->get();

        return view(
            'index',
            compact('studentStories')
        );
    }
}