<?php

namespace App\Http\Controllers\Home\Program;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfessionalDoctorateContrller extends Controller
{
    public function index()
    {
        return view('pages.templates.programs.professional-doctorate.index');
    }
}
