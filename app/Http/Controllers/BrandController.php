<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::paginate(2); //recupere tous les bands
        return view('brand.listebrand',compact('brands'));


    }

    public function create()
    {
        return view('brand.create');
    }

    public function store(Request $request)
    {


        $request->validate([

            'nom'=> 'required|string|max:255',
            'description' => 'nullable|string',
            'image'=> 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',

        ]);


        $brand = new Brand ();
        $brand -> nom = $request->nom;
        $brand->slug = Str::slug($request->nom);

        $brand ->description = $request->description ;

        if ($request->hasFile('image')){
            $path = $request->file('image')->store('brands', 'public');
            $brand->logo = $path;
        }
        $brand -> save();

        return redirect()->route('brands.index')->with('success', 'Marque créée avec succès !');
    }

    public function edit($id)
    {
        $brand = brand::find($id);
         return view('brand.edit',compact('brand'));
    }

    public function update(Request $request,$id)
    {    $brand = brand::find($id);
         $request->validate([

                'nom'=>'required|string',
                'description'=>'nullable|string',
                'image'=> 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',


         ]);

           // 2️⃣ Mise à jour des champs
           $brand->nom = $request->nom;
           $brand->slug = Str::slug($request->nom); // génère automatiquement le slug
           $brand->description = $request->description;

    // 3️⃣ Gestion de l'image (logo)
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('brands', 'public');
        $brand->logo = $path;
    }

    // 4️⃣ Sauvegarde dans la base
    $brand->save();

    // 5️⃣ Redirection avec message
    return redirect()->route('brands.index')->with('success', 'Marque mise à jour avec succès !');
}


public function destroy($id)
{
    // 1️⃣ On cherche la marque
    $brand = brand::findOrFail($id);

    // 2️⃣ Si une image est enregistrée, on la supprime du stockage
    if ($brand->logo && \Storage::disk('public')->exists($brand->logo)) {
        \Storage::disk('public')->delete($brand->logo);
    }

    // 3️⃣ On supprime la marque
    $brand->delete();

    // 4️⃣ On redirige vers la liste avec un message de succès
    return redirect()->route('brands.index')->with('success', 'Marque supprimée avec succès !');
}

    }

