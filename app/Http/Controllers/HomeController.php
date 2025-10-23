<?php

namespace App\Http\Controllers;

use App\Models\Portfolio; // kalau kamu sudah punya model
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Kirim data ke view home.blade.php
        return view('pages.home');
    }
}
