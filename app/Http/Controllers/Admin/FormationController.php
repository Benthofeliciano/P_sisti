<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FormationController extends Controller
{
    public function index(Request $request)
    {
        $query = Formation::query()->with(['medias', 'formateur']);
        $this->applyFilters($query, $request);

        $formations = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($formations);
        }

        return view('admin.formations.index', compact('formations'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Formation::query()->withCount('medias');
        $this->applyFilters($query, $request);
        $formations = $query->orderByDesc('created_at')->get();

        $filename = 'formations_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function () use ($formations): void {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['ID', 'Titre', 'Categorie', 'Niveau', 'Statut', 'Prix', 'Type prix', 'Formateur', 'Nombre medias', 'Date creation']);

            foreach ($formations as $formation) {
                fputcsv($handle, [
                    $formation->id,
                    $formation->titre,
                    $formation->categorie,
                    $formation->niveau,
                    $formation->statut,
                    $formation->prix,
                    $formation->prix_type,
                    $formation->formateur_nom ?: 'N/A',
                    $formation->medias_count,
                    optional($formation->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function create()
    {
        return view('admin.formations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if (($validated['prix_type'] ?? 'gratuit') === 'gratuit') {
            $validated['prix'] = null;
        }

        $formation = Formation::create($validated);
        $this->storeMedias($request, $formation);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Formation créée avec succès.',
                'data' => $formation->load(['medias', 'formateur']),
            ], 201);
        }

        return redirect()->route('admin.formations.show', $formation)
            ->with('success', 'Formation créée avec succès.');
    }

    public function show(Request $request, Formation $formation)
    {
        $formation->load(['medias', 'formateur']);

        if ($request->expectsJson()) {
            return response()->json($formation);
        }

        return view('admin.formations.show', compact('formation'));
    }

    public function edit(Formation $formation)
    {
        return view('admin.formations.edit', compact('formation'));
    }

    public function update(Request $request, Formation $formation)
    {
        $validated = $request->validate($this->rules());

        if (($validated['prix_type'] ?? $formation->prix_type) === 'gratuit') {
            $validated['prix'] = null;
        }

        $formation->update($validated);
        $this->storeMedias($request, $formation);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Formation mise à jour avec succès.',
                'data' => $formation->load(['medias', 'formateur']),
            ]);
        }

        return redirect()->route('admin.formations.show', $formation)
            ->with('success', 'Formation mise à jour avec succès.');
    }

    public function destroy(Request $request, Formation $formation)
    {
        foreach ($formation->medias as $media) {
            Storage::disk($media->disk)->delete($media->path);
        }

        $formation->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Formation supprimée avec succès.',
            ]);
        }

        return redirect()->route('admin.formations.index')
            ->with('success', 'Formation supprimée avec succès.');
    }

    public function destroyMedia(Request $request, Formation $formation, Media $media)
    {
        if ((int) $media->formation_id !== (int) $formation->id) {
            abort(404);
        }

        Storage::disk($media->disk)->delete($media->path);
        $media->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Média supprimé avec succès.',
            ]);
        }

        return redirect()->route('admin.formations.show', $formation)
            ->with('success', 'Média supprimé avec succès.');
    }

    private function storeMedias(Request $request, Formation $formation): void
    {
        if (!$request->hasFile('medias')) {
            return;
        }

        foreach ($request->file('medias') as $file) {
            $mime = (string) $file->getMimeType();

            if (str_starts_with($mime, 'image/')) {
                $type = 'image';
            } elseif (str_starts_with($mime, 'video/')) {
                $type = 'video';
            } else {
                $type = 'fichier';
            }

            $path = $file->store('formations/' . $formation->id, 'public');

            $formation->medias()->create([
                'uploaded_by' => auth()->id(),
                'type' => $type,
                'disk' => 'public',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $mime,
                'size' => $file->getSize(),
            ]);
        }
    }

    private function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'categorie' => ['required', 'string', 'max:120'],
            'niveau' => ['required', 'in:debutant,intermediaire,avance'],
            'duree' => ['required', 'string', 'max:120'],
            'prix_type' => ['required', 'in:gratuit,payant'],
            'prix' => ['nullable', 'numeric', 'min:0'],
            'formateur_id' => ['nullable', 'exists:users,id'],
            'formateur_nom' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', 'in:en_cours,suspendue,terminee'],
            'date_debut' => ['nullable', 'date'],
            'date_suspension' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date'],
            'medias' => ['nullable', 'array'],
            'medias.*' => ['file', 'max:51200', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi,mkv,pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,txt'],
        ];
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut'));
        }

        if ($request->filled('annee')) {
            $query->whereYear('created_at', (int) $request->input('annee'));
        }

        if ($request->filled('mois')) {
            $query->whereMonth('created_at', (int) $request->input('mois'));
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date('date_fin'));
        }

        if ($request->filled('periode_jours')) {
            $query->where('created_at', '>=', now()->subDays((int) $request->input('periode_jours')));
        }

        if ($request->filled('q')) {
            $search = '%' . $request->string('q') . '%';
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('titre', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('categorie', 'like', $search)
                    ->orWhere('formateur_nom', 'like', $search);
            });
        }
    }
}
