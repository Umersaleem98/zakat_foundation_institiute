<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdmissionContoller extends Controller
{
     public function index()
    {
        return view('pages.templates.admission.index');
    }
}
