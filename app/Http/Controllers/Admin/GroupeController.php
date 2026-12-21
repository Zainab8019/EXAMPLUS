<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupeController extends Controller
{
    public function index()
    {
        $groupes = Groupe::withCount('students')
            ->orderBy('name')
            ->get();

        return view('admin.groupes.index', compact('groupes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:groupes,name'],
            'filiere' => ['nullable', 'string', 'max:150'],
        ]);

        Groupe::create($data);

        return back()->with('success', __('Groupe créé.'));
    }

    public function edit(Groupe $groupe)
    {
        return view('admin.groupes.edit', compact('groupe'));
    }

    public function update(Request $request, Groupe $groupe)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('groupes', 'name')->ignore($groupe->id),
            ],
            'filiere' => ['nullable', 'string', 'max:150'],
        ]);

        $groupe->update($data);

        return redirect()
            ->route('admin.groupes.index')
            ->with('success', __('Groupe modifié.'));
    }

    public function destroy(Groupe $groupe)
    {
        $groupe->delete();

        return back()->with('success', __('Groupe supprimé.'));
    }
}