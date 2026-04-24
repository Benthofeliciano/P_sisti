@php
    $isEdit = isset($formation);
@endphp

<div class="form-row">
    <div class="form-group col-md-8">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" class="form-control" required value="{{ old('titre', $formation->titre ?? '') }}">
    </div>
    <div class="form-group col-md-4">
        <label for="categorie">Catégorie</label>
        <input type="text" name="categorie" id="categorie" class="form-control" required value="{{ old('categorie', $formation->categorie ?? '') }}">
    </div>
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $formation->description ?? '') }}</textarea>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="niveau">Niveau</label>
        <select name="niveau" id="niveau" class="form-control" required>
            @foreach(['debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé'] as $k => $v)
                <option value="{{ $k }}" @selected(old('niveau', $formation->niveau ?? 'debutant') === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="duree">Durée</label>
        <input type="text" name="duree" id="duree" class="form-control" required placeholder="Ex: 10h, 3 semaines" value="{{ old('duree', $formation->duree ?? '') }}">
    </div>
    <div class="form-group col-md-3">
        <label for="statut">Statut</label>
        <select name="statut" id="statut" class="form-control" required>
            @foreach(['en_cours' => 'En cours', 'suspendue' => 'Suspendue', 'terminee' => 'Terminée'] as $k => $v)
                <option value="{{ $k }}" @selected(old('statut', $formation->statut ?? 'en_cours') === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="formateur_nom">Formateur</label>
        <input type="text" name="formateur_nom" id="formateur_nom" class="form-control" value="{{ old('formateur_nom', $formation->formateur_nom ?? '') }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="prix_type">Type de prix</label>
        <select name="prix_type" id="prix_type" class="form-control" required>
            <option value="gratuit" @selected(old('prix_type', $formation->prix_type ?? 'gratuit') === 'gratuit')>Gratuit</option>
            <option value="payant" @selected(old('prix_type', $formation->prix_type ?? '') === 'payant')>Payant</option>
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="prix">Montant (FCFA)</label>
        <input type="number" step="0.01" min="0" name="prix" id="prix" class="form-control" value="{{ old('prix', $formation->prix ?? '') }}">
    </div>
    <div class="form-group col-md-2">
        <label for="date_debut">Date début</label>
        <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ old('date_debut', isset($formation->date_debut) ? $formation->date_debut->format('Y-m-d') : '') }}">
    </div>
    <div class="form-group col-md-2">
        <label for="date_suspension">Date suspension</label>
        <input type="date" name="date_suspension" id="date_suspension" class="form-control" value="{{ old('date_suspension', isset($formation->date_suspension) ? $formation->date_suspension->format('Y-m-d') : '') }}">
    </div>
    <div class="form-group col-md-2">
        <label for="date_fin">Date fin</label>
        <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ old('date_fin', isset($formation->date_fin) ? $formation->date_fin->format('Y-m-d') : '') }}">
    </div>
</div>

<div class="form-group">
    <label for="medias">Médias (images, vidéos, fichiers)</label>
    <input type="file" name="medias[]" id="medias" class="form-control" multiple>
    <small class="text-muted">Formats autorisés: images, vidéos et documents. Taille max: 50MB/fichier.</small>
</div>

<button type="submit" class="btn btn-primary">{{ $isEdit ? 'Mettre à jour' : 'Créer la formation' }}</button>
<a href="{{ route('admin.formations.index') }}" class="btn btn-secondary">Annuler</a>
