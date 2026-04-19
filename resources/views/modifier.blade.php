@extends('default')
@section('title', 'Modifier le logement')
@section('content')

<div class="page-header">
    <h1>Modifier le logement</h1>
    <p>Modifiez les informations du logement #{{ $logement->id }}.</p>
</div>

<div class="card" style="max-width: 480px">
    <form action="/enregistrer/{{ $logement->id }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Ville</label>
            <input type="text" name="ville" value="{{ $logement->ville }}" required>
        </div>
        <div class="form-group">
            <label>Catégorie</label>
            <input type="text" name="categorie" value="{{ $logement->categorie }}" required>
        </div>
        <div class="form-group">
            <label>Prix (MAD)</label>
            <input type="number" name="prix" value="{{ $logement->prix }}" min="0" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/logements" class="btn">Annuler</a>
        </div>
    </form>
</div>

@endsection