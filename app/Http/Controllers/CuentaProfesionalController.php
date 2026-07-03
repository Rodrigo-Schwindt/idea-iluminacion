<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class CuentaProfesionalController extends Controller
{
    public function index()
    {
        $section1   = Content::where('section_id', 34)->first() ?? new Content();
        return view('admin.cuenta-profesional', compact('section1'));       
    }
}
