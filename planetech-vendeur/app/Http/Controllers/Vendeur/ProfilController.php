<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        return view('vendeur.profil', [
            'vendeur'  => $request->user(),
            'boutique' => Boutique::where('user_id', $request->user()->id)->first(),
        ]);
    }

    public function update(Request $request)
    {
        $vendeur = $request->user();
        $boutique = Boutique::where('user_id', $vendeur->id)->firstOrFail();

        $data = $request->validate([
            'nom'          => 'required|string|max:100',
            'phone'        => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($vendeur->id)],
            'commune'      => 'required|string|max:100',
            'repere'       => 'required|string|max:255',
            'adresse'      => 'required|string|max:255',
            'presentation' => 'nullable|string|max:1000',
            'logo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $vendeur->forceFill(['phone' => $data['phone'] ?? null])->save();
        unset($data['phone'], $data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $boutique->forceFill($data)->save();

        return back()->with('succes', 'Profil enregistré.');
    }
}