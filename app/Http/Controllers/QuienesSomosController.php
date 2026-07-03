<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class QuienesSomosController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $section1 = Content::where('section_id', 7)->first() ?? new Content();
        $section2s = Content::where('section_id', 8)->get();
        $section3 = Content::where('section_id', 9)->first() ?? new Content();
        $section4 = Content::where('section_id', 10)->first() ?? new Content();
        $section5 = Content::where('section_id', 11)->first() ?? new Content();
        $section6s = Content::where('section_id', 12)->get();
        $section7 = Content::where('section_id', 13)->first() ?? new Content();

        return view('admin.quienesSomos.index', compact('section1','section2s','section3','section4','section5','section6s','section7'));
    }
}
