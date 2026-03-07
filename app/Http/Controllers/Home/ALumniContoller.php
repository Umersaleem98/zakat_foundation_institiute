<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ALumniContoller extends Controller
{
      public function index()
    {
        return view('pages.templates.alumni.index');
    }
}
