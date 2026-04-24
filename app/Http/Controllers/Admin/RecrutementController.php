<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Candidature;
use App\Models\OffreEmploi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecrutementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(AdminMiddleware::class);
    }

    public function index()
    {
        $offres = OffreEmploi::withCount('candidatures')->orderByDesc('created_at')->paginate(15);
        return view('admin.recrutement.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('admin.recrutement.offres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'type_contrat' => ['nullable', 'string', 'max:120'],
            'salaire' => ['nullable', 'string', 'max:120'],
            'date_limite' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        OffreEmploi::create([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.recrutement.offres.index')
            ->with('success', 'Offre créée avec succès.');
    }

    public function edit(OffreEmploi $offre)
    {
        return view('admin.recrutement.offres.edit', compact('offre'));
    }

    public function update(Request $request, OffreEmploi $offre)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'type_contrat' => ['nullable', 'string', 'max:120'],
            'salaire' => ['nullable', 'string', 'max:120'],
            'date_limite' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $offre->update([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return redirect()->route('admin.recrutement.offres.index')
            ->with('success', 'Offre mise à jour avec succès.');
    }

    public function destroy(OffreEmploi $offre)
    {
        foreach ($offre->candidatures as $candidature) {
            Storage::disk('public')->delete($candidature->cv_path);
        }

        $offre->delete();

        return redirect()->route('admin.recrutement.offres.index')
            ->with('success', 'Offre supprimée avec succès.');
    }

    public function candidatures()
    {
        $candidatures = Candidature::with(['offre', 'user'])->orderByDesc('created_at')->paginate(20);
        return view('admin.recrutement.candidatures.index', compact('candidatures'));
    }

    public function showCandidature(Candidature $candidature)
    {
        $candidature->load(['offre', 'user']);
        return view('admin.recrutement.candidatures.show', compact('candidature'));
    }

    public function updateStatut(Request $request, Candidature $candidature)
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:en_attente,retenu,rejete'],
        ]);

        $candidature->update($validated);

        return back()->with('success', 'Statut de candidature mis à jour.');
    }

    public function destroyCandidature(Candidature $candidature)
    {
        Storage::disk('public')->delete($candidature->cv_path);
        $candidature->delete();

        return redirect()->route('admin.recrutement.candidatures.index')
            ->with('success', 'Candidature supprimée.');
    }
}
