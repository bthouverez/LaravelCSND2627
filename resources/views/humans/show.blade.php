@extends('layout-amber')

@section('title')
    {{ $human->name }}
@endsection

@section('content')
<article class="human-card">
    <a href="/humans" class="back-link">← Retour au registre</a>

    <h1>{{ $human->name }}</h1>
    <p class="form-subtitle">Proie n°{{ $human->id }}. Encore en un seul morceau... pour l'instant.</p>

    <dl class="stats">
        <div>
            <dt>Né le</dt>
            <dd>{{ $human->born_at }}</dd>
        </div>
        <div class="stat-wide">
            <dt>Embonpoint</dt>
            <dd>
                <div class="fat-gauge" style="--fat: {{ min(max($human->fatness * 100, 0), 100) }}">
                    <span>{{ $human->fatness * 100 }}%</span>
                </div>
            </dd>
        </div>
    </dl>

    <section class="owned-dragons">
        <h2>
            Dragons dressés
            <span class="owned-count">{{ $human->dragons->count() }}</span>
        </h2>

        @if($human->dragons->isEmpty())
            <p class="owned-empty">Aucun dragon pour le protéger. Proie sans défense.</p>
        @else
            <p class="owned-hint">Ils lui obéissent... tant qu'ils ont le ventre plein.</p>
            <ul class="dragon-avatars">
                @foreach($human->dragons as $dragon)
                    <li>
                        <a href="/dragons/{{ $dragon->id }}" class="dragon-avatar-link" title="Voir {{ $dragon->name }}">
                            <img class="dragon-avatar" src="{{ $dragon->image_path }}" alt="{{ $dragon->name }}">
                            <span class="dragon-avatar-name">{{ $dragon->name }}</span>
                            <span class="dragon-avatar-level">Niv. {{ $dragon->level }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <div class="card-actions">
        <a href="/humans/{{ $human->id }}/edit" class="human-btn">Modifier</a>
        <form method="POST" action="/humans/{{ $human->id }}">
            @method('DELETE')
            <button class="human-btn human-btn-danger">Dévorer (supprimer)</button>
        </form>
    </div>
</article>
@endsection
