<?php

namespace App\Http\Controllers;

use App\Models\Human;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $humans = Human::paginate(25);
        return view('humans.index', compact('humans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('humans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'min:3', 'max:20', 'unique:humans'],
            'fatness' => ['required', 'decimal:0,4', 'min:0', 'max:100'],
            'born_at' => ['required', 'date', Rule::date()->beforeOrEqual(today())],
        ]);

        $human = new Human;
        $human->name = $request->name;
        $human->born_at = $request->born_at;
        $human->fatness = $request->fatness;
        $human->save();

        return redirect('/humans/'.$human->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Human $human)
    {
        return view('humans.show', compact('human'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Human $human)
    {
        return view('humans.edit', compact('human'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Human $human)
    {
        $request->validate([
            'name' => ['required', 'min:3', 'max:20', 'unique:humans'],
            'fatness' => ['required', 'decimal:0,4', 'min:0', 'max:100'],
            'born_at' => ['required', 'date', Rule::date()->beforeOrEqual(today())],
        ]);

        $human->name = $request->name;
        $human->born_at = $request->born_at;
        $human->fatness = $request->fatness;
        $human->save();

        return redirect('/humans/'.$human->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Human $human)
    {
        $human->delete();
        return redirect('/humans');
    }
}
