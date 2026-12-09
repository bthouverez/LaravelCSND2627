@extends('layout-amber')

@section('title', 'Tous les dragons')

@php $types = ['strength' => 'Force', 'speed' => 'Vitesse', 'technical' => 'Technique']; @endphp

@section('content')
<div class="dragon-list">
    <div class="list-header">
        <div>
            <h1>La horde</h1>
            <p class="form-subtitle">{{ $dragons->count() }} dragons affamés et prêts à chasser.</p>
        </div>
        <a href="/dragons/create" class="dragon-btn">Ajouter un dragon</a>
    </div>

    <div class="table-wrap">
        <table class="dragon-table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Taille</th>
                    <th>Type</th>
                    <th>Niveau</th>
                    <th>Date naissance</th>
                    <th>Équipe ?</th>
                    <th>Dresseur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dragons as $dragon)
                    <tr>
                        <td class="cell-id">#{{ $dragon->id }}</td>
                        <td><img class="dragon-thumb" src="{{ $dragon->image_path }}" alt="Image de {{ $dragon->name }}"></td>
                        <td><a href="/dragons/{{ $dragon->id }}" class="dragon-name">{{ $dragon->name }}</a></td>
                        <td>{{ $dragon->height }} m</td>
                        <td><span class="badge badge-{{ $dragon->type }}">{{ $types[$dragon->type] ?? $dragon->type }}</span></td>
                        <td>
                            <div class="level-bar" style="--lvl: {{ min((int) $dragon->level, 99) }}">
                                <span>{{ $dragon->level }}</span>
                            </div>
                        </td>
                        <td>{{ $dragon->born_at }}</td>
                        <td>{!! $dragon->is_in_team ? '<span class="team-yes">🔥 Oui</span>' : '<span class="team-no">Non</span>' !!}</td>
                        <td><a class="dragon-name" href="/humans/{{ $dragon->human->id }}">{{ $dragon->human->name }}</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
