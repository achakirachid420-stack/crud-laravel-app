@extends('default')
@section('title', 'Ajouter un logement')
@section('content')

<div class="page-header">
    <h1>Ajouter un logement</h1>
    <p>Remplissez les informations du nouveau logement.</p>
</div>

<div class="card" style="max-width: 480px">
    <form action="/inserer" method="POST">
        @csrf
        <div class="form-group">
            <label>Ville</label>
            <input type="text" name="ville" placeholder="ex: Casablanca" required>
        </div>
        <div class="form-group">
            <label>Catégorie</label>
            <input type="text" name="categorie" placeholder="ex: Appartement, Villa…" required>
        </div>
        <div class="form-group">
            <label>Prix (MAD)</label>
            <input type="number" name="prix" placeholder="ex: 500" min="0" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Ajouter</button>
            <a href="/logements" class="btn">Annuler</a>
        </div>
    </form>
</div>

@endsection