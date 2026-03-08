<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        return view('contact');
    }
}
