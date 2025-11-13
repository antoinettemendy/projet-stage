<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Affiche la page Contact
    public function index()
    {
        return view('contact');
    }
}
