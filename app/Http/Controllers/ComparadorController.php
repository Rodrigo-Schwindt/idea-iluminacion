<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ComparadorController extends Controller
{
    public function index()
    {
        $section1   = Content::where('section_id', 32)->first() ?? new Content();
        $section2   = Content::where('section_id', 33)->first() ?? new Content();
        return view('admin.comparador', compact('section1','section2'));       
    }
}
