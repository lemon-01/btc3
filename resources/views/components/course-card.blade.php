@props(['course'])

<div class="card" style="padding: 0; overflow: hidden;">
    @if($course->image)
        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" style="width:100%; height:140px; object-fit:cover;">
    @endif

    <div style="padding: 14px;">
        <h3 style="margin-top: 0;">{{ $course->name }}</h3>
        <p class="muted" style="margin: 6px 0;">{{ Str::limit($course->description, 90) }}</p>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <strong>{{ number_format((float) $course->price, 0, ',', '.') }} VND</strong>
            <x-status-badge :status="$course->status" />
        </div>
    </div>
</div>
