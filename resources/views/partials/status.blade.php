@php
$map = [
  'in_progress' => ['warning', __('En cours')],
  'submitted' => ['info', __('En attente de correction')],
  'graded' => ['success', __('Corrigé')],
  'fraud_suspected' => ['danger', __('Fraude suspectée')],
  'fraud_confirmed' => ['dark', __('Fraude confirmée')],
];
[$class, $label] = $map[$status] ?? ['secondary', $status];
@endphp
<span class="badge text-bg-{{ $class }}">{{ $label }}</span>
