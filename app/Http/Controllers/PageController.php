<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index() {
        return view('index');
    }

    public function welcome() {
        return view('welcome');
    }

    public function about() {
        return view('about');
    }

    public function contact() {
        return view('contact');
    }

    public function menu() {
        return view('menu');
    }

    public function service() {
        return view('service');
    }

    public function reservation() {
        return view('reservation');
    }

    public function testimonial() {
        return view('testimonial');
    }
}
