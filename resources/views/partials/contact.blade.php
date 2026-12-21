@php($adminEmail = \App\Models\User::where('role', 'admin')->value('email'))
<div class="text-center small py-2">
    <strong>{{ __('Besoin d’aide ?') }}</strong><br>
    <a href="#" class="link-secondary" onclick="this.nextElementSibling.classList.toggle('d-none'); return false;">{{ __('Contacter l’administration') }}</a>
    <div class="d-none user-select-all">{{ $adminEmail }}</div>
</div>
