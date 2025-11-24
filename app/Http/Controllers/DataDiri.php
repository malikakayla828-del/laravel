<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DataDiri extends Controller
{
    function index() {
        return view('DataDiri');
        //return "<h1>Selamat Datang di Halaman Data Diri</h1>";
    }
}
