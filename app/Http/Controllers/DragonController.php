<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dragon;
use Illuminate\Validation\Rule;

class DragonController extends Controller
{
    // une méthode par action


    // index
    public function index() {
        $dragons = Dragon::all();
        return view('dragons.index', compact('dragons') );
    }


    // show
    public function show(Dragon $dragon) {
        return view('dragons.show', compact('dragon'));
    }


    // create
    public function create() {
        return view('dragons.create');
    }

    // store
    public function store() {

        // Valider les données
        request()->validate([
            'name' => ['required', 'min:3', 'max:20', 'unique:dragons'],
            'level' => ['required', 'integer', 'max:99'],
            'height' => ['required', 'decimal:2'],
            'born_at' => ['required', 'date', Rule::date()->beforeOrEqual(today())],
            'type' => ['required', Rule::in(['speed', 'strength', 'technical'])],
        ]);

        $d = new Dragon;
        $d->name = request('name');
        $d->level = request('level');
        $d->height = request('height');
        $d->born_at = request('born_at');
        $d->type = request('type');
        $d->image_path = request('image_path');
        $d->is_in_team = request('is_in_team') ? true : false;
        $d->save();

        return redirect('/dragons/'.$d->id);
    }

    // edit
    public function edit(Dragon $dragon) {
        return view('dragons.edit', compact('dragon'));
    }

    // update
    public function update(Dragon $dragon) {
        // Valider les données
        request()->validate([
            'name' => ['required', 'min:3', 'max:20', 'unique:dragons'],
            'level' => ['required', 'integer', 'max:99'],
            'height' => ['required', 'decimal:2'],
            'born_at' => ['required', 'date', Rule::date()->beforeOrEqual(today())],
            'type' => ['required', Rule::in(['speed', 'strength', 'technical'])],
        ]);


        $dragon->name = request('name');
        $dragon->level = request('level');
        $dragon->height = request('height');
        $dragon->born_at = request('born_at');
        $dragon->type = request('type');
        $dragon->image_path = request('image_path');
        $dragon->is_in_team = request('is_in_team') ? true : false;
        $dragon->save();

        return redirect('/dragons/'.$dragon->id);
    }

    // destroy
    public function destroy(Dragon $dragon) {
        // supprimer le dragon
        $dragon->delete();

        // rediriger vers l'index
        return redirect('/dragons');
    }
}
