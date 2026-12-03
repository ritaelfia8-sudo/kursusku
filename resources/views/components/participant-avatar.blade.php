@props(['participant', 'size' => 40])
{{-- Pakai: <x-participant-avatar :participant="$participant" :size="48" /> --}}
<img src="{{ $participant->photo_url }}"
     alt="Foto {{ $participant->name }}"
     width="{{ $size }}" height="{{ $size }}"
     style="flex:none;width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;object-fit:cover;background:#ede9fe;border:3px solid #a78bfa"
     onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}'"
     {{ $attributes }}>
