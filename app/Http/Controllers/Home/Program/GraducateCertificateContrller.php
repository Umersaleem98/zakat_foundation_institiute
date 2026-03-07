<?php

namespace App\Http\Controllers\Home\Program;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GraducateCertificateContrller extends Controller
{
     public function index()
    {
        return view('pages.templates.programs.graducate-certificate.index');
    }
}
