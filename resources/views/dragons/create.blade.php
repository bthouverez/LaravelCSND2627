@extends('layout-amber')

@section('title') Ajouter un dragon @endsection

@section('content')
    <form method="POST" action="/dragons" class="dragon-form">
        <h1>Ajouter un dragon</h1>
        <p class="form-subtitle">Un nouveau prédateur rejoint la horde. Les humains n'ont qu'à bien se tenir.</p>

        <div class="field">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" placeholder="Ex : Croque-Chevalier" value="{{ old('name') }}" />
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="field-row">
            <div class="field">
                <label for="height">Taille</label>
                <input type="text" id="height" name="height" placeholder="En mètres" value="{{ old('height') }}" />
                @error('height') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="level">Niveau</label>
                <input type="number" id="level" name="level" placeholder="1 à 100" value="{{ old('level') }}" />
                @error('level') <span class="error-message">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">Choisir ...</option>
                    <option value="strength">Force</option>
                    <option value="speed">Vitesse</option>
                    <option value="technical">Technique</option>
                </select>
                @error('type') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="born_at">Éclos le</label>
                <input type="date" id="born_at" name="born_at" value="{{ old('born_at') }}" />
                @error('born_at') <span class="error-message">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="field">
            <label for="image_path">Image</label>
            <input type="text" id="image_path" name="image_path" placeholder="URL ou chemin de l'image" value="{{ old('image_path') }}" />
        </div>

        <label class="checkbox-field">
            <input type="checkbox" name="is_in_team" {{ old('is_in_team') ? 'checked' : '' }} />
            <span>Enrôler dans l'équipe de chasse</span>
        </label>

        <button>Créer</button>
    </form>
@endsection
