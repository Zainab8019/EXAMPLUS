@extends('layouts.app')
@section('content')
<h3 class="mb-3">{{ __('Modules') }}</h3>
<form method="post" action="{{ route('admin.modules.store') }}" class="card p-3 mb-3 row g-2 flex-row">@csrf
 <div class="col-md-3"><input name="code" class="form-control" placeholder="Code (M101)" required></div>
 <div class="col-md-6"><input name="name" class="form-control" placeholder="{{ __('Intitulé du module') }}" required></div>
 <div class="col-md-3"><button class="btn btn-primary w-100">{{ __('Ajouter') }}</button></div></form>
<div class="card"><table class="table mb-0"><thead><tr><th>Code</th><th>{{ __('Module') }}</th><th>{{ __('Enseignants') }}</th><th></th></tr></thead><tbody>
@foreach($modules as $m)<tr><td>{{ $m->code }}</td><td>{{ $m->name }}</td><td>{{ $m->teachers->pluck('name')->join(', ') }}</td>
<td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.modules.edit', $m) }}">{{ __('Affecter / modifier') }}</a>
<form method="post" class="d-inline" action="{{ route('admin.modules.destroy', $m) }}" onsubmit="return confirm('?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">{{ __('Supprimer') }}</button></form></td></tr>@endforeach
</tbody></table></div>
@endsection
