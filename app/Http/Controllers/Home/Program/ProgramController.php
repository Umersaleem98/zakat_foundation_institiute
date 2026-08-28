<?php

namespace App\Http\Controllers\Home\Program;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        return view("pages.templates.programs.index");
    }
    
    public function GraducateCertificate()
    {
        return view("pages.templates.programs.graduateCertificate");
    }
   
    public function MasterofArts()
    {
        return view("pages.templates.programs.msterofarts");
    }
   
    public function DoctorateProgram()
    {
        return view("pages.templates.programs.doctorateprogram");
    }
    public function Fellowship()
    {
        return view("pages.templates.programs.fellowship");
    }
}
