<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class HomeController extends Controller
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
    public function store(Request $request)
    {
        $request->validate([
            'sections.*.img1' => 'nullable|file|max:51200',
        ], [
            'sections.*.img1.max' => 'El archivo supera el tamaño máximo permitido (50 MB).',
        ]);

        if (!$request->has('sections') || !is_array($request->sections)) {
            return back()->with('error', 'No se encontraron secciones para guardar');
        }

        foreach ($request->sections as $key => $sectionData) {
            $sectionId = (int) ($sectionData['section_id'] ?? 1);
            $sectionId = in_array($sectionId, [1, 2, 3, 4, 5], true) ? $sectionId : 1;

            $existingId = $sectionData['id'] ?? null;
            $content = $existingId ? Content::find($existingId) : null;
            $img1 = $request->file("sections.$key.img1");

            $hasData =
                !empty(trim((string) ($sectionData['title1'] ?? ''))) ||
                !empty(trim((string) ($sectionData['content1'] ?? ''))) ||
                !empty(trim((string) ($sectionData['content2'] ?? ''))) ||
                !empty(trim((string) ($sectionData['content3'] ?? ''))) ||
                !is_null($img1);

            if (!$content && !$hasData) {
                continue;
            }

            if (!empty($sectionData['delete'])) {
                if ($content) {
                    $content->delete();
                }
                continue;
            }

            $isFixedKey = str_starts_with((string) $key, 'fixed_');
            if (!$content && !in_array($sectionId, [1, 2, 3], true) && !($isFixedKey && in_array($sectionId, [4, 5], true))) {
                continue;
            }

            $data = [
                'section_id' => $sectionId,
                'title1' => $sectionData['title1'] ?? null,
                'content1' => $sectionData['content1'] ?? null,
                'content2' => $sectionData['content2'] ?? null, // URL Ver familia
                'content3' => $sectionData['content3'] ?? null, // URL Ver proyectos
                'order' => is_numeric($sectionData['order'] ?? null) ? (int) $sectionData['order'] : null,
            ];

            if ($img1) {
                $data['img1'] = $img1->store('img', 'public');
            }

            if ($content) {
                $content->update($data);
                continue;
            }

            if (is_null($data['order'])) {
                if ($sectionId === 4) {
                    $data['order'] = 40;
                } elseif ($sectionId === 5) {
                    $data['order'] = 50;
                } else {
                    $maxOrder = Content::whereIn('section_id', [1, 2, 3])->max('order');
                    $data['order'] = ((int) $maxOrder) + 10;
                }
            }

            Content::create($data);
        }

        return back()->with('success', 'Guardado exitosamente');
    }

    public function index()
    {
        $baseSectionIds = [1, 2, 3];
        $baseSections = collect();

        foreach ($baseSectionIds as $sectionId) {
            $baseSections->push(
                Content::where('section_id', $sectionId)->orderBy('id')->first()
                    ?? new Content(['section_id' => $sectionId, 'order' => $sectionId * 10])
            );
        }

        $baseIds = $baseSections->pluck('id')->filter()->values();
        $extraSections = Content::where('section_id', 1)
            ->when($baseIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $baseIds))
            ->orderByRaw('`order` IS NULL, `order` ASC')
            ->orderBy('id')
            ->get();

        $sections = $baseSections
            ->merge($extraSections)
            ->values();

        $section4 = Content::where('section_id', 4)->first() ?? new Content(['section_id' => 4, 'order' => 40]);
        $section5 = Content::where('section_id', 5)->first() ?? new Content(['section_id' => 5, 'order' => 50]);

        return view('admin.home.home', compact('sections', 'section4', 'section5'));
    }
}
