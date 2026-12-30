<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AvisController extends Controller
{
    public function index(Request $request): View
    {
        $filtre = $request->string('statut')->toString();

        $query = Avis::query()
            ->with('boutique')
            ->latest();

        if ($filtre === 'masques') {
            $query->where('est_masque', true);
        } elseif ($filtre === 'visibles') {
            $query->where('est_masque', false);
        }

        $avisList = $query->paginate(20)->withQueryString();

        $stats = [
            'total'    => Avis::count(),
            'visibles' => Avis::where('est_masque', false)->count(),
            'masques'  => Avis::where('est_masque', true)->count(),
        ];

        return view('admin-avis', compact('avisList', 'stats', 'filtre'));
    }

    public function masquer(Request $request, Avis $avis): RedirectResponse
    {
        $data = $request->validate([
            'motif_masquage' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'motif_masquage.required' => 'Indiquez un motif avant de masquer cet avis.',
        ]);

        $avis->update([
            'est_masque'     => true,
            'motif_masquage' => $data['motif_masquage'],
            'masque_le'      => now(),
        ]);

        return back()->with('status', 'Avis masqué avec succès.');
    }

    public function restaurer(Avis $avis): RedirectResponse
    {
        $avis->update([
            'est_masque'     => false,
            'motif_masquage' => null,
            'masque_le'      => null,
        ]);

        return back()->with('status', 'Avis restauré.');
    }
}