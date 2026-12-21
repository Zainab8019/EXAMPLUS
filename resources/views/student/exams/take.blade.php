@extends('layouts.app')
@section('title', $exam->title)
@section('content')
<div id="overlay" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background:rgba(0,0,0,.85);z-index:2000">
  <div class="card p-4 text-center" style="max-width:480px">
    <h4>{{ $exam->title }}</h4>
    <p>{{ __('L\'examen se déroule en plein écran. Changer d\'onglet ou quitter le plein écran génère un avertissement ; au 3e avertissement vous êtes éliminé (note de 0).') }}</p>
    <button id="goFull" class="btn btn-success btn-lg">{{ __('Entrer en plein écran et continuer') }}</button>
  </div>
</div>

<div class="sticky-top bg-white shadow-sm p-2 mb-3 rounded d-flex justify-content-between align-items-center" style="top:8px">
  <strong>{{ $exam->title }}</strong>
  <span><span class="badge text-bg-warning" id="warnBadge">{{ __('Avertissements') }} : <span id="warnCount">{{ $attempt->warnings }}</span>/{{ $maxWarnings }}</span>
  <span class="badge text-bg-danger fs-6 ms-2" id="timer">--:--</span></span>
</div>
<div id="warnAlert" class="alert alert-danger d-none"></div>
<div id="saveState" class="small text-muted mb-2">&nbsp;</div>

<form id="examForm" method="post" action="{{ route('student.attempts.submit', $attempt) }}">@csrf
@foreach($questions as $i => $q)
@php($sv = $saved->get($q->id))
<div class="card p-4 mb-3 question" data-index="{{ $i }}" data-qid="{{ $q->id }}" data-type="{{ $q->type }}">
  <div class="d-flex justify-content-between"><h5>{{ __('Question') }} {{ $i + 1 }} / {{ $questions->count() }}</h5><span class="text-muted">{{ $q->pivot->points }} pts</span></div>
  <p class="fs-5" style="white-space:pre-line">{{ $q->translatedText() }}</p>
  @if($q->type === 'open')
    <textarea class="form-control answer" rows="6" placeholder="{{ __('Votre réponse...') }}">{{ $sv?->text_answer }}</textarea>
  @else
    @foreach($q->choices as $c)
    <div class="form-check mb-2"><input class="form-check-input answer" id="c{{ $c->id }}" type="{{ $q->type === 'qcm' ? 'checkbox' : 'radio' }}" name="q{{ $q->id }}" value="{{ $c->id }}" @checked(in_array($c->id, $sv?->choice_ids ?? []))>
    <label class="form-check-label" for="c{{ $c->id }}">{{ $c->translatedText() }}</label></div>
    @endforeach
  @endif
</div>
@endforeach
<div class="d-flex justify-content-between">
  <button type="button" class="btn btn-outline-secondary" id="prev">← {{ __('Précédent') }}</button>
  <button type="button" class="btn btn-outline-secondary" id="next">{{ __('Suivant') }} →</button>
  <button type="button" class="btn btn-danger" id="finish">{{ __('Terminer et soumettre') }}</button>
</div>
</form>
@endsection

@push('scripts')
<script>
// ====== Données envoyées par le serveur ======
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const URL_ANSWER = @json(route('student.attempts.answer', $attempt));
const URL_INCIDENT = @json(route('student.attempts.incident', $attempt));
const TXT_WARN = @json(__('Avertissement'));
const TXT_OUT = @json(__('Vous êtes éliminé de l\'examen.'));
const TXT_CONFIRM = @json(__('Soumettre définitivement vos réponses ?'));
let remaining = {{ $remaining }};   // secondes restantes (calculées par le serveur)
let surveillance = false;           // la détection démarre après l'entrée en plein écran
let lastIncident = 0;               // pour ne pas compter 2 fois le même événement

// Envoie du JSON au serveur (AJAX)
function post(url, body) {
  return fetch(url, { method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify(body) })
    .then(r => r.json())
    .then(j => { if (j.redirect) location.href = j.redirect; return j; });
}

// ====== 1. Une question à la fois ======
const cards = [...document.querySelectorAll('.question')];
let current = 0;
function showQuestion(i) {
  current = Math.max(0, Math.min(cards.length - 1, i));
  cards.forEach((c, k) => c.style.display = (k === current ? '' : 'none'));
}
document.getElementById('prev').onclick = () => showQuestion(current - 1);
document.getElementById('next').onclick = () => showQuestion(current + 1);
showQuestion(0);

// ====== 2. Chronomètre (affichage). Le vrai contrôle est fait par le serveur. ======
const form = document.getElementById('examForm');
setInterval(() => {
  remaining--;
  const m = String(Math.floor(Math.max(remaining, 0) / 60)).padStart(2, '0');
  const s = String(Math.max(remaining, 0) % 60).padStart(2, '0');
  document.getElementById('timer').textContent = m + ':' + s;
  if (remaining <= 0) form.submit();   // temps fini : soumission automatique
}, 1000);
document.getElementById('finish').onclick = () => { if (confirm(TXT_CONFIRM)) form.submit(); };

// ====== 3. Sauvegarde automatique à chaque réponse ======
let typingTimer;
function save(card) {
  const body = { question_id: card.dataset.qid };
  if (card.dataset.type === 'open') body.text_answer = card.querySelector('textarea').value;
  else body.choice_ids = [...card.querySelectorAll('input:checked')].map(i => i.value);
  post(URL_ANSWER, body).then(j => { if (j.saved) document.getElementById('saveState').textContent = '✓ ' + new Date().toLocaleTimeString(); });
}
cards.forEach(card => {
  card.querySelectorAll('.answer').forEach(el => {
    el.addEventListener('change', () => save(card));
    el.addEventListener('input', () => {                 // zone de texte : on attend 0,8 s après la dernière frappe
      if (el.tagName === 'TEXTAREA') { clearTimeout(typingTimer); typingTimer = setTimeout(() => save(card), 800); }
    });
  });
});

// ====== 4. Anti-triche ======
function signaler(type) {
  if (!surveillance) return;
  if (type !== 'copy_paste') {                       // anti-doublon : 1 avertissement max toutes les 2 s
    if (Date.now() - lastIncident < 2000) return;
    lastIncident = Date.now();
  }
  post(URL_INCIDENT, { type: type }).then(j => {
    if (j.warnings) {
      document.getElementById('warnCount').textContent = j.warnings;
      const box = document.getElementById('warnAlert');
      box.textContent = '⚠ ' + TXT_WARN + ' ' + j.warnings + '/' + j.max;
      box.classList.remove('d-none');
    }
    if (j.eliminated) alert(TXT_OUT);
  });
}
// L'étudiant change d'onglet
document.addEventListener('visibilitychange', () => { if (document.hidden) signaler('tab_switch'); });
// La fenêtre perd le focus (autre application)
window.addEventListener('blur', () => signaler('blur'));
// L'étudiant quitte le plein écran
document.addEventListener('fullscreenchange', () => { if (!document.fullscreenElement) signaler('fullscreen_exit'); });
// Copier / coller / couper : bloqués et notés dans le journal
['copy', 'paste', 'cut'].forEach(ev => document.addEventListener(ev, e => { e.preventDefault(); signaler('copy_paste'); }));
// Clic droit bloqué
document.addEventListener('contextmenu', e => e.preventDefault());

// Bouton de départ : plein écran puis début de la surveillance
document.getElementById('goFull').onclick = async () => {
  try { await document.documentElement.requestFullscreen(); } catch (e) {}
  document.getElementById('overlay').remove();
  setTimeout(() => surveillance = true, 800);
};
</script>
@endpush
