@extends('public.layout')
@section('title', 'Pendaftaran Berhasil')

@push('head')
<style>
    .done{max-width:470px;margin:0 auto;padding:18px 0 30px}
    .badge{display:flex;align-items:center;justify-content:center;gap:12px;margin:0 0 22px}
    .check{width:46px;height:46px;border-radius:50%;background:var(--brand);display:grid;place-items:center;flex:none}
    .check svg{width:24px;height:24px}
    .check path{stroke-dasharray:30;stroke-dashoffset:30;animation:draw .55s .25s ease forwards}
    @keyframes draw{to{stroke-dashoffset:0}}
    .badge h1{margin:0;font-size:clamp(26px,5vw,34px);letter-spacing:-.02em;line-height:1.1}
    .note{text-align:center;color:var(--mut);margin:0 0 26px;font-size:15.5px}
    .pass{animation:settle .7s cubic-bezier(.2,.8,.2,1) both}
    @keyframes settle{from{transform:translateY(-26px) rotate(-3deg);opacity:0}to{transform:none;opacity:1}}
    @media(prefers-reduced-motion:reduce){.pass,.check path{animation:none}.check path{stroke-dashoffset:0}}
    .regno{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;padding:0 22px 22px}
    .regno small{display:block;font-size:13px;color:var(--mut)}
    .regno b{font:800 28px "Bricolage Grotesque",sans-serif;letter-spacing:.02em}
    .regno .bar{height:36px;width:110px;background:repeating-linear-gradient(90deg,var(--ink) 0 2px,transparent 2px 5px,var(--ink) 5px 6px,transparent 6px 10px)}
    .detail{display:grid;gap:2px;margin-top:10px}
    .detail div{display:flex;justify-content:space-between;gap:12px;font-size:14.5px;padding:6px 0;border-bottom:1px solid #f3effc}
    .detail div:last-child{border:0}
    .detail dt{color:var(--mut)}.detail dd{margin:0;font-weight:700;text-align:right}
    .actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:26px}
    @media print{
        body{background:#fff}header,footer,.actions,.note,.badge{display:none}
        .pass{box-shadow:none;border:1.5px solid var(--ink);animation:none}
        .tear::before,.tear::after{background:#fff}
    }
</style>
@endpush

@section('content')
<main class="wrap done">
    <div class="badge">
        <span class="check">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        </span>
        <h1>Pendaftaran Berhasil!</h1>
    </div>

    <p class="note">
        @if ($newParticipant)
            Selamat datang! Data kamu sudah tersimpan sebagai peserta baru.
        @else
            Email kamu sudah terdaftar sebelumnya, jadi data peserta lama yang digunakan.
        @endif
    </p>

    <div class="pass">
        <div class="pass-head"><b>KursusKu</b><span>Kartu Peserta</span></div>
        <div class="pass-who">
            <x-participant-avatar :participant="$enrollment->participant" :size="76" />
            <div>
                <h3>{{ $enrollment->participant->name }}</h3>
                <p>{{ $enrollment->participant->email }}</p>
            </div>
        </div>
        <div class="tear"></div>
        <div class="pass-course">
            <small>Course</small>
            <h4>{{ $enrollment->course->name ?? $enrollment->course->title }}</h4>
            <dl class="detail">
                @if (!empty($enrollment->course->code))
                    <div><dt>Kode</dt><dd>{{ $enrollment->course->code }}</dd></div>
                @endif
                @if (!empty($enrollment->course->start_date))
                    <div><dt>Mulai</dt><dd>{{ \Illuminate\Support\Carbon::parse($enrollment->course->start_date)->format('d/m/Y') }}</dd></div>
                @endif
            </dl>
        </div>
        <div class="tear"></div>
        <div class="regno" style="padding-top:18px">
            <div><small>No. Pendaftaran</small><b>#{{ str_pad($enrollment->id, 5, '0', STR_PAD_LEFT) }}</b></div>
            <span class="bar" aria-hidden="true"></span>
        </div>
    </div>

    <div class="actions">
        <a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a>
        <a class="btn ghost" href="{{ route('register.create') }}">Daftar Course Lain</a>
        <button type="button" class="btn ghost" onclick="window.print()">Cetak Kartu</button>
    </div>
</main>
@endsection
