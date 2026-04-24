<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\OffreEmploi;
use App\Models\User;
use App\Notifications\NewCandidatureNotification;
use Illuminate\Http\Request;

class RecrutementController extends Controller
{
    public function index()
    {
        $offres = OffreEmploi::where('is_active', true)->orderByDesc('created_at')->get();
        return view('recrutement.index', compact('offres'));
    }

    public function show(OffreEmploi $offre)
    {
        abort_unless($offre->is_active, 404);
        return view('recrutement.show', compact('offre'));
    }

    public function postuler(Request $request, OffreEmploi $offre)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'message' => ['nullable', 'string'],
            'cv' => ['required', 'file', 'max:5120', 'mimes:pdf,doc,docx'],
        ]);

        $cvPath = $request->file('cv')->store('candidatures/cv', 'public');

        $candidature = Candidature::create([
            'offre_emploi_id' => $offre->id,
            'user_id' => auth()->id(),
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'] ?? null,
            'message' => $validated['message'] ?? null,
            'cv_path' => $cvPath,
            'statut' => 'en_attente',
        ]);

        User::where('role', 'admin')->get()
            ->each(fn (User $admin) => $admin->notify(new NewCandidatureNotification($candidature->load('offre'))));

        return back()->with('success', 'Votre candidature a bien été envoyée.');
    }
}
