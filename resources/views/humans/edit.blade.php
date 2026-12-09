@extends('layout-amber')

@section('title') Modifier {{ $human->name }} @endsection

@section('content')
    <form method="POST" action="/humans/{{ $human->id }}" class="human-form">
        @method('PATCH')

        <h1>Modifier un humain</h1>
        <p class="form-subtitle">Proie n°{{ $human->id }} : <strong>{{ $human->name }}</strong>. Encore en un seul morceau.</p>

        <div class="field">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" placeholder="Ex : Gérard, chevalier (bien cuit)" value="{{ old('name') ?? $human->name }}" />
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="field-row">
            <div class="field">
                <label for="fatness">Embonpoint</label>
                <input type="text" id="fatness" name="fatness" placeholder="De 0 à 100, plus c'est gras..." value="{{ old('fatness') ?? $human->fatness }}" />
                @error('fatness') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="born_at">Né le</label>
                <input type="date" id="born_at" name="born_at" value="{{ old('born_at') ?? $human->born_at }}" />
                @error('born_at') <span class="error-message">{{ $message }}</span> @enderror
            </div>
        </div>

        <button>Modifier</button>
    </form>
@endsection
