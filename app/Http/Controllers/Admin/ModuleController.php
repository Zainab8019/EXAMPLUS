<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Module, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Modules + affectation des enseignants. Responsable : Membre 1 */
class ModuleController extends Controller
{
    public function index()
    {
        return view('admin.modules.index', ['modules' => Module::with('teachers')->orderBy('code')->get()]);
    }

    public function store(Request $request)
    {
        Module::create($request->validate([
            'code' => ['required', 'max:30', 'unique:modules,code'],
            'name' => ['required', 'max:150'],
        ]));

        return back()->with('success', __('Module créé.'));
    }

    public function edit(Module $module)
    {
        return view('admin.modules.edit', [
            'module' => $module->load('teachers'),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Module $module)
    {
        $data = $request->validate([
            'code' => ['required', 'max:30', Rule::unique('modules')->ignore($module->id)],
            'name' => ['required', 'max:150'],
            'teachers' => ['array'],
            'teachers.*' => ['exists:users,id'],
        ]);
        $module->update(['code' => $data['code'], 'name' => $data['name']]);
        $module->teachers()->sync($data['teachers'] ?? []); // affectation enseignants -> module

        return redirect()->route('admin.modules.index')->with('success', __('Module mis à jour.'));
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return back()->with('success', __('Module supprimé.'));
    }
}
