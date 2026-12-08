@extends('layout-amber')

@section('title') Modifier {{ $dragon->name }} @endsection

@section('content')
    <h1>Modifier un dragon</h1>

    <form method="POST" action="/dragons/{{ $dragon->id }}">
        @method('PATCH')

        <input type="text" name="name" placeholder="name" value="{{ old('name') ?? $dragon->name }}" />
        @error('name') <span class="error-message">{{ $message }}</span> @enderror
        <br>

        <input type="text" name="height" placeholder="height" value="{{ old('height') ?? $dragon->height }}" />
        @error('height') <span class="error-message">{{ $message }}</span> @enderror<br>

        <select name="type" placeholder="type">
            <option value="">Choisir ...</option>
            <option value="strength"    {{ $dragon->type == "strength" OR old('type') == 'strength' ? 'selected' : '' }}>Force</option>
            <option value="speed"       {{ $dragon->type == "speed" OR old('type') == 'speed' ? 'selected' : '' }}>Vitesse</option>
            <option value="technical"   {{ $dragon->type == "technical" OR old('type') == 'technical' ? 'selected' : '' }}>Force</option>
        </select>
        @error('type') <span class="error-message">{{ $message }}</span> @enderror<br>
        <input type="number" name="level" placeholder="level" value="{{ old('level') ?? $dragon->level }}" />
        @error('level') <span class="error-message">{{ $message }}</span> @enderror<br>

        <input type="date" name="born_at" placeholder="born_at" value="{{ old('born_at') ?? $dragon->born_at }}" />
        @error('born_at') <span class="error-message">{{ $message }}</span> @enderror<br>

        <input type="text" name="image_path" placeholder="image_path" value="{{ old('image_path') ?? $dragon->image_path }}" /><br>

        <input type="checkbox" name="is_in_team" placeholder="is_in_team" {{ old('is_in_team') ?? $dragon->is_in_team ? 'checked' : '' }} /><br>
        <button>Créer</button>
    </form>
@endsection
