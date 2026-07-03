<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class DondeComrparController extends Controller
{
    public function index()
    {
        $section1   = Content::where('section_id', 97)->first() ?? new Content();
        $section2   = Content::where('section_id', 98)->first() ?? new Content();

        return view('admin.donde_comprar', compact('section1','section2'));       
    }
}
