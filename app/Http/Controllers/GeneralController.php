<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneralController extends Controller
{
    //

    public function index(){
        return view('webpages.index');
    }

    public function model(){
        return view('webpages.tutoring-model');
    }

    public function about(){
        return view('webpages.about-us');
    }

    public function register(){
        return view('webpages.register');
    }

    public function testimonial(){
        return view('webpages.testimonial');
    }
    
}
