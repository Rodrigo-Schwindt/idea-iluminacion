<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ColorConfig;
use Illuminate\Http\Request;

class ColorConfigController extends Controller
{
    public function index()
    {
        $colors = ColorConfig::orderBy('sort_order')->get();
        return view('admin.colors.index', compact('colors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:color_configs,name',
            'hex'  => 'required|string|max:20',
        ]);

        $maxOrder = ColorConfig::max('sort_order') ?? 0;
        ColorConfig::create([
            'name'       => trim($request->name),
            'hex'        => $request->hex,
            'sort_order' => $maxOrder + 10,
        ]);

        return response()->json(['success' => true]);
    }

    public function update(Request $request, ColorConfig $color)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:color_configs,name,' . $color->id,
            'hex'  => 'required|string|max:20',
        ]);

        $color->update([
            'name' => trim($request->name),
            'hex'  => $request->hex,
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(ColorConfig $color)
    {
        $color->delete();
        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:color_configs,id',
        ]);

        foreach ($request->ids as $index => $id) {
            ColorConfig::where('id', $id)->update(['sort_order' => ($index + 1) * 10]);
        }

        return response()->json(['success' => true]);
    }
}
