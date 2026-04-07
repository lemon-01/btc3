@props(['status'])

@php
    $color = $status === 'published' ? '#12664f' : '#9a6700';
    $bg = $status === 'published' ? '#e8f7f1' : '#fff4d6';
    $label = $status === 'published' ? 'published' : 'draft';
@endphp

<span style="background: {{ $bg }}; color: {{ $color }}; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase;">
    {{ $label }}
</span>
