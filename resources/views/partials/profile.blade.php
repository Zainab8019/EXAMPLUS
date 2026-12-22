@php($role = auth()->user()->isAdmin() ? 'Admin' : (auth()->user()->isTeacher() ? __('Enseignant') : __('Étudiant')))
<button type="button" data-bs-toggle="modal" data-bs-target="#profil" class="btn w-100 d-flex align-items-center gap-2 text-white text-start border-top rounded-0 py-3 mt-2">
    <span style="width:40px;height:40px;flex:none;border-radius:50%;background:#d99a8f;color:#55122f;display:grid;place-items:center;font-weight:700">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
    <span class="small"><strong class="d-block">{{ auth()->user()->name }}</strong>{{ $role }}</span>
</button>
@push('modals')
<div class="modal fade" id="profil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-4 text-center text-dark">
        <h3 class="mb-4">{{ __('Mon profil') }}</h3>
        @foreach([__('Nom complet') => auth()->user()->name, 'E-mail' => auth()->user()->email, __('Rôle') => $role, __('Langue de l’interface') => strtoupper(app()->getLocale())] as $label => $value)
            <div class="d-flex justify-content-between gap-3 border-bottom py-3"><span class="text-muted">{{ $label }}</span><strong>{{ $value }}</strong></div>
        @endforeach
        <button type="button" class="btn btn-lg text-white mt-4" style="background:#7a1843" data-bs-dismiss="modal">{{ __('Fermer') }}</button>
    </div></div>
</div>
@endpush