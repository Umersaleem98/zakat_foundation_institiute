<?php

namespace App\Http\Controllers\Home\Resources;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResourcesController extends Controller
{
    public function Research()
    {
        return view("pages.templates.resources.research");
    }
    
    public function Training_program()
    {
        return view("pages.templates.resources.training_program");
    }
   
    public function Professional_Training_program()
    {
        return view("pages.templates.resources.professional_training_program");
    }
}
