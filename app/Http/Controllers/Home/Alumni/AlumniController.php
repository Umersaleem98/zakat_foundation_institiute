<?php

namespace App\Http\Controllers\Home\Alumni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function index()
    {
        return view("pages.templates.alumni.index");
    }
}
