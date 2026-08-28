<?php

namespace App\Http\Controllers\Home\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        return view("pages.templates.about.WhoWeAre");
    }   
    
    public function Management()
    {
        return view("pages.templates.about.management");
    }   
  
    public function Faculty()
    {
        return view("pages.templates.about.faculty");
    }   

    public function Partners()
    {
        return view("pages.templates.about.partners");
    }   
}   