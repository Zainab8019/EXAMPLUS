@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>{{ __('Utilisateurs') }}</h3>
<div class="d-flex gap-2">
  <form class="d-flex gap-2"><select name="role" class="form-select" onchange="this.form.submit()">
    <option value="">{{ __('Tous les rôles') }}</option>
    @foreach(['admin','teacher','student'] as $r)<option value="{{ $r }}" @selected(request('role')===$r)>{{ $r }}</option>@endforeach
  </select></form>
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ {{ __('Nouveau') }}</a></div></div>
<div class="card"><table class="table table-hover mb-0">
<thead><tr><th>{{ __('Nom') }}</th><th>E-mail</th><th>{{ __('Rôle') }}</th><th>{{ __('Groupe') }}</th><th></th></tr></thead><tbody>
@foreach($users as $u)
<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td><td>{{ $u->groupe?->name }}</td>
<td class="text-end"><a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary">{{ __('Modifier') }}</a>
<form method="post" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('{{ __('Supprimer ?') }}')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">{{ __('Supprimer') }}</button></form></td></tr>
@endforeach</tbody></table></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
