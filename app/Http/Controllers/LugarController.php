<?php

namespace App\Http\Controllers;

use App\Models\Local;
use Illuminate\Http\Request;

class LugarController extends Controller
{
    public function index()
    {
        $locales = Local::orderBy('nombre', 'ASC')->get();
        return view('admin.locales', compact('locales'));
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token', 'id']);

        $id = $request->input('id');

        if ($id) {
            Local::where('id', $id)->update($data);
        } else {
            Local::create($data);
        }

        return back();
    }

    public function delete($id)
    {
        $local = Local::find($id);
        if ($local) {
            $local->delete();
        }
        return back();
    }
}