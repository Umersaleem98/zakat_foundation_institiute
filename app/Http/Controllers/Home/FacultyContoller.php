<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class FacultyContoller extends Controller
{
      public function index()
    {
        // $teams = Team::all();   
        $teams = Team::latest()->get();
        return view('pages.templates.faculty.index', compact('teams'));
    }
}
