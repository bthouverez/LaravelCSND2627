@extends('layout-amber')

@section('title') Modifier {{ $dragon->name }} @endsection

@section('content')
    <form method="POST" action="/dragons/{{ $dragon->id }}" class="dragon-form">
        @method('PATCH')

        <h1>Modifier un dragon</h1>
        <p class="form-subtitle">Affûter les crocs de <strong>{{ $dragon->name }}</strong>.</p>

        <div class="field">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" placeholder="Ex : Croque-Chevalier" value="{{ old('name') ?? $dragon->name }}" />
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="field-row">
            <div class="field">
                <label for="height">Taille</label>
                <input type="text" id="height" name="height" placeholder="En mètres" value="{{ old('height') ?? $dragon->height }}" />
                @error('height') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="level">Niveau</label>
                <input type="number" id="level" name="level" placeholder="1 à 100" value="{{ old('level') ?? $dragon->level }}" />
                @error('level') <span class="error-message">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">Choisir ...</option>
                    <option value="strength"    {{ $dragon->type == "strength" OR old('type') == 'strength' ? 'selected' : '' }}>Force</option>
                    <option value="speed"       {{ $dragon->type == "speed" OR old('type') == 'speed' ? 'selected' : '' }}>Vitesse</option>
                    <option value="technical"   {{ $dragon->type == "technical" OR old('type') == 'technical' ? 'selected' : '' }}>Technique</option>
                </select>
                @error('type') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="born_at">Éclos le</label>
                <input type="date" id="born_at" name="born_at" value="{{ old('born_at') ?? $dragon->born_at }}" />
                @error('born_at') <span class="error-message">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="field">
            <label for="image_path">Image</label>
            <input type="text" id="image_path" name="image_path" placeholder="URL ou chemin de l'image" value="{{ old('image_path') ?? $dragon->image_path }}" />
        </div>

        <label class="checkbox-field">
            <input type="checkbox" name="is_in_team" {{ old('is_in_team') ?? $dragon->is_in_team ? 'checked' : '' }} />
            <span>Enrôler dans l'équipe de chasse</span>
        </label>

        <button>Modifier</button>
    </form>
@endsection
