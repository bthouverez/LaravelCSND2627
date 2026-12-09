@extends('layout-amber')

@section('title')
    {{ $dragon->name }}
@endsection

@php $types = ['strength' => 'Force', 'speed' => 'Vitesse', 'technical' => 'Technique']; @endphp

@section('content')
<article class="dragon-card">
    <a href="/dragons" class="back-link">← Retour à la horde</a>

    <div class="card-body">
        <img class="dragon-portrait" src="{{ $dragon->image_path }}" alt="Image de {{ $dragon->name }}">

        <div class="card-info">
            <h1>{{ $dragon->name }}</h1>
            <p class="form-subtitle">
                Dragon n°{{ $dragon->id }}
                @if($dragon->is_in_team) · <span class="team-yes">🔥 Dans l'équipe de chasse</span> @endif
            </p>

            <dl class="stats">
                <div>
                    <dt>Taille</dt>
                    <dd>{{ $dragon->height }} m</dd>
                </div>
                <div>
                    <dt>Type</dt>
                    <dd><span class="badge badge-{{ $dragon->type }}">{{ $types[$dragon->type] ?? $dragon->type }}</span></dd>
                </div>
                <div>
                    <dt>Éclos le</dt>
                    <dd>{{ $dragon->born_at }}</dd>
                </div>
                <div>
                    <dt>Équipe</dt>
                    <dd>{{ $dragon->is_in_team ? 'Oui' : 'Non' }}</dd>
                </div>
                <div class="stat-wide">
                    <dt>Niveau</dt>
                    <dd>
                        <div class="level-bar" style="--lvl: {{ min((int) $dragon->level, 99) }}">
                            <span>{{ $dragon->level }}</span>
                        </div>
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="card-actions">
        <a href="/dragons/{{ $dragon->id }}/edit" class="dragon-btn">Modifier</a>
        <form method="POST" action="/dragons/{{ $dragon->id }}">
            @method('DELETE')
            <button class="dragon-btn dragon-btn-ghost">Supprimer le dragon</button>
        </form>
    </div>
</article>
@endsection
