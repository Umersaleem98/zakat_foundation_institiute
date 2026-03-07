<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfessionalDevelopmentContoller extends Controller
{
      public function index()
    {
        return view('pages.templates.professional-development.index');
    }
}
