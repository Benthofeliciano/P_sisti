<div class="mb-3">
    <label>Titre</label>
    <input type="text" name="titre" class="form-control" value="{{ old('titre', $offre->titre ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="5" required>{{ old('description', $offre->description ?? '') }}</textarea>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label>Lieu</label>
        <input type="text" name="lieu" class="form-control" value="{{ old('lieu', $offre->lieu ?? '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label>Type contrat</label>
        <input type="text" name="type_contrat" class="form-control" value="{{ old('type_contrat', $offre->type_contrat ?? '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label>Salaire</label>
        <input type="text" name="salaire" class="form-control" value="{{ old('salaire', $offre->salaire ?? '') }}">
    </div>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label>Date limite</label>
        <input type="date" name="date_limite" class="form-control" value="{{ old('date_limite', isset($offre->date_limite) ? $offre->date_limite->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-4 mb-3 d-flex align-items-center">
        <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" @checked((bool) old('is_active', $offre->is_active ?? true))>
            <label class="form-check-label" for="is_active">Offre active</label>
        </div>
    </div>
</div>
