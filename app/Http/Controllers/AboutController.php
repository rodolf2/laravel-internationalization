<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        return view('about');
    }
}
