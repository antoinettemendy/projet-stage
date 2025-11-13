<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    /**
     * Affiche la liste des slides.
     */
    public function index()
    {
        $slides = Slide::latest()->get();
        return view('slides.index', compact('slides'));
    }

    /**
     * Affiche le formulaire de création d’un slide.
     */
    public function create()
    {
        return view('slides.create');
    }

    /**
     * Enregistre un nouveau slide.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title1' => 'nullable|string|max:255',
            'title2' => 'nullable|string|max:255',
            'title3' => 'nullable|string|max:255',
            'lien'   => 'nullable|string|max:255',
            'text_lien'   => 'nullable|string|max:255',
            'img'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['title1', 'title2', 'title3','text_lien', 'lien']);

        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('slides', 'public');
        }

        Slide::create($data);

        return redirect()->route('slides.index')->with('success', 'Slide ajouté avec succès.');
    }

    /**
     * Affiche le formulaire d’édition d’un slide existant.
     */
    public function edit(Slide $slide)
    {
        return view('slides.edit', compact('slide'));
    }

    /**
     * Met à jour un slide existant.
     */
    public function update(Request $request, Slide $slide)
    {
        $request->validate([
            'title1' => 'nullable|string|max:255',
            'title2' => 'nullable|string|max:255',
            'title3' => 'nullable|string|max:255',
            'text_lien'   => 'nullable|string|max:255',
            'lien'   => 'nullable|string|max:255',
            'img'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['title1', 'title2', 'title3','text_lien', 'lien']);

        if ($request->hasFile('img')) {
            // Supprimer l'ancienne image si elle existe
            if ($slide->img && Storage::disk('public')->exists($slide->img)) {
                Storage::disk('public')->delete($slide->img);
            }

            $data['img'] = $request->file('img')->store('slides', 'public');
        }

        $slide->update($data);

        return redirect()->route('slides.index')->with('success', 'Slide mis à jour avec succès.');
    }

    /**
     * Supprime un slide.
     */
    public function destroy(Slide $slide)
    {
        if ($slide->img && Storage::disk('public')->exists($slide->img)) {
            Storage::disk('public')->delete($slide->img);
        }

        $slide->delete();

        return redirect()->route('slides.index')->with('success', 'Slide supprimé avec succès.');
    }
}
