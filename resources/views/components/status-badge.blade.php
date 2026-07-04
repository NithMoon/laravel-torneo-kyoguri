@props(['status'])

@php
    $classes = match (strtolower((string) $status)) {
        'pagado', 'confirmado', 'finalizado', 'exito', 'activo' => 'bg-green-100 text-green-800',
        'pendiente', 'borrador', 'parcial', 'en_progreso', 'en_llamado', 'pausado' => 'bg-amber-100 text-amber-800',
        'rechazado', 'descalificado', 'cancelado', 'retirado', 'suspendido' => 'bg-red-100 text-red-800',
        'abierto' => 'bg-indigo-100 text-indigo-800',
        'cerrado' => 'bg-slate-100 text-slate-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {$classes}"]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
