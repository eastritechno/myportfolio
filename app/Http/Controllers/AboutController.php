<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Tampilkan halaman tentang aplikasi.
     */
    public function index()
    {
        return view('pages.about'); // akan memanggil file resources/views/about.blade.php
    }
}
