<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function update(Request $request)
    {
        $section1 = Content::find($request->id1) ?? new Content(['section_id' => 29]);
        $section2 = Content::find($request->id2) ?? new Content(['section_id' => 30]);
        $section3 = Content::find($request->id3) ?? new Content(['section_id' => 31]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $name = time() . '_icon_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $name);
            $section1->icon = 'img/' . $name;
        }

        $section1->wssp = $request->wssp;
        $section1->title1 = $request->s1_title;
        $section1->title2 = $request->newsletter_email;
        $section1->title3 = $request->facebook;
        $section1->title4 = $request->pinterest;
        $section1->title5 = $request->linkedin;
        $section1->title6 = $request->instagram;
        $section1->content1 = $request->s1_content;

        if ($request->hasFile('s1_img')) {
            $file = $request->file('s1_img');
            $name = time() . '_s1_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $name);
            $section1->img1 = 'img/' . $name;
        }

        $section1->save();

        $section2->title1 = $request->s2_title;
        $section2->content1 = $request->s2_content1;
        $section2->content2 = $request->s2_content2;
        $section2->content3 = $request->s2_content3;
        $section2->content4 = $request->s2_content4;

        if ($request->hasFile('s2_img')) {
            $file = $request->file('s2_img');
            $name = time() . '_s2_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $name);
            $section2->img1 = 'img/' . $name;
        }

        $section2->save();

        $section3->title1 = $request->s3_title;
        $section3->content1 = $request->s3_content;

        if ($request->hasFile('s3_img')) {
            $file = $request->file('s3_img');
            $name = time() . '_s3_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $name);
            $section3->img1 = 'img/' . $name;
        }

        $section3->save();

        return back()->with('success', 'Contenido actualizado');
    }

    public function index()
    {
        $section1 = Content::where('section_id', 29)->first() ?? new Content([
            'title1' => null,
            'title2' => null,
            'title3' => null,
            'wssp'   => null,
            'icon'   => null,
        ]);

        $section2 = Content::where('section_id', 30)->first() ?? new Content([
            'title1' => null,
            'title2' => null,
            'title3' => null,
            'wssp'   => null,
            'icon'   => null,
        ]);

        $section3 = Content::where('section_id', 31)->first() ?? new Content([
            'title1' => null,
            'title2' => null,
            'title3' => null,
            'wssp'   => null,
            'icon'   => null,
        ]);

        return view('admin.contacto', compact('section1','section2','section3'));
    }
}
