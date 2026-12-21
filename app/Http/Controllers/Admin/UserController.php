<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Groupe, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Gestion des comptes enseignants / étudiants. Responsable : Membre 1 */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('groupe')
            ->when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->orderBy('role')->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => 'student']), 'groupes' => Groupe::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', __('Compte créé.'));
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'groupes' => Groupe::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', __('Compte modifié.'));
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403);
        $user->delete();

        return back()->with('success', __('Compte supprimé.'));
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'groupe_id' => ['nullable', 'exists:groupes,id'],
        ]);
        if ($data['role'] !== 'student') {
            $data['groupe_id'] = null;
        }

        return $data;
    }
}
