<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;

class PortofolioController extends Controller
{
    public function home()
    {
        return view('layout.home');
    }

    public function about()
    {
        $biodata = Biodata::first();
        return view('layout.about', compact('biodata'));
    }

    public function hobi()
    {
        return view('layout.hobi');
    }

    public function contact()
    {
        return view('layout.contact');
    }
}
