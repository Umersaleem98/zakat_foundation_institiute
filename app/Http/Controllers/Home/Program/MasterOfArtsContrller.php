<?php

namespace App\Http\Controllers\Home\Program;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasterOfArtsContrller extends Controller
{
     public function index()
    {
        return view('pages.templates.programs.master-of-arts.index');
    }
}
