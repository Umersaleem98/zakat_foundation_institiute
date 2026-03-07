<?php

namespace App\Http\Controllers\Home\Program;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FellowshipContrller extends Controller
{
     public function index()
    {
        return view('pages.templates.programs.fellowship.index');
    }
}
