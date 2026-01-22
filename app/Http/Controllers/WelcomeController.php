<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $books = Books::all();
        return view('welcome', compact('books'));
    }
}
