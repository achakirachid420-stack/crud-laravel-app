@extends('default')
@section('title', 'Logements')
@section('content')

<div class="page-header">
    <h1>Liste des logements</h1>
    <p>{{ $logements->count() }} logement(s) trouvé(s)</p>
</div>

<div class="card">
    <div class="search-bar">
        <form action="/logements" method="GET" style="display:flex;gap:8px;width:100%">
            <input type="text" name="recherche"
                   placeholder="Rechercher par ville…"
                   value="{{ $recherche }}">
            <button type="submit" class="btn btn-primary btn-sm">Rechercher</button>
            @if($recherche)
                <a href="/logements" class="btn btn-sm">Effacer</a>
            @endif
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Ville</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logements as $logement)
            <tr>
                <td class="id-cell">{{ $logement->id }}</td>
                <td>{{ $logement->ville }}</td>
                <td><span class="badge">{{ $logement->categorie }}</span></td>
                <td class="price">{{ number_format($logement->prix, 0, ',', ' ') }} MAD</td>
                <td class="actions">
                    <a href="/modifier/{{ $logement->id }}" class="btn btn-sm">Modifier</a>
                    <form action="/supprimer/{{ $logement->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Supprimer ce logement ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:2rem;color:#aaa">
                    Aucun logement trouvé.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection