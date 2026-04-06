<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function prices()
    {
        return view('pages.prices');
    }

    public function gallery()
    {
        return view('pages.gallery');
    }

    public function testimonials()
    {
        return view('pages.testimonials');
    }
}
