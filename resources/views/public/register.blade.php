@extends('public.layout')
@section('title', 'Daftar Course')

@push('head')
<style>
    .hero{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:48px;padding:34px 0 40px;align-items:start}
    @media(max-width:900px){.hero{grid-template-columns:1fr;gap:28px}.left{order:2}}
    .left{position:sticky;top:24px}
    @media(max-width:900px){.left{position:static}}
    h1{font-size:clamp(34px,5vw,52px);line-height:1.04;margin:0 0 16px;letter-spacing:-.025em;font-weight:800}
    .lead{font-size:17px;color:var(--mut);margin:0 0 30px;max-width:46ch}
    .live-note{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--mut);margin:0 0 12px}
    .live-note i{width:8px;height:8px;border-radius:50%;background:var(--sun);display:inline-block}
    .pass{transform:rotate(-1.4deg)}

    .form-card{background:#fff;border-radius:26px;padding:32px;box-shadow:0 24px 50px -22px rgba(46,16,101,.3)}
    .form-card h2{margin:0 0 4px;font-size:27px;letter-spacing:-.02em}
    .sub{margin:0 0 6px;color:var(--mut);font-size:14.5px}
    .alert{background:#fdecee;border:1px solid #f4bcc2;color:#8c1f2b;padding:12px 14px;border-radius:12px;font-size:14px;margin:14px 0 0}
    .empty{background:#fff6dc;border:1px solid #f0d98d;color:#6f5300;padding:16px;border-radius:14px;font-size:14.5px;margin-top:18px}

    fieldset{border:0;padding:0;margin:26px 0 0}
    legend{display:flex;align-items:center;gap:10px;padding:0;font:700 17px "Bricolage Grotesque",sans-serif;letter-spacing:-.01em;margin-bottom:12px}
    legend .n{width:26px;height:26px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font:700 13px "DM Sans",sans-serif}

    .courses{display:grid;gap:10px;max-height:300px;overflow:auto;padding:2px}
    .course{position:relative;display:flex;align-items:center;gap:14px;border:1.5px solid var(--line);border-radius:16px;padding:14px 16px;cursor:pointer;transition:.15s;background:#fff}
    .course:hover{border-color:var(--brand)}
    .course input{position:absolute;opacity:0;pointer-events:none}
    .course .dot{flex:none;width:20px;height:20px;border-radius:50%;border:2px solid var(--line);display:grid;place-items:center;transition:.15s}
    .course .dot::after{content:"";width:10px;height:10px;border-radius:50%;background:var(--brand);transform:scale(0);transition:.15s}
    .course .info{flex:1;min-width:0}
    .course .info b{display:block;font-size:15.5px}
    .course .info small{color:var(--mut);font-size:13px}
    .course .price{flex:none;font:700 14px "DM Sans",sans-serif;background:var(--brand-l);color:var(--brand-d);padding:5px 11px;border-radius:999px}
    .course:has(input:checked){border-color:var(--brand);background:#f5f3ff;box-shadow:0 0 0 3px var(--brand-l)}
    .course:has(input:checked) .dot{border-color:var(--brand)}
    .course:has(input:checked) .dot::after{transform:scale(1)}
    .course:has(input:focus-visible){outline:2px solid var(--brand);outline-offset:2px}

    .field{margin-top:14px}
    .field label{display:block;font-size:14px;font-weight:700;margin-bottom:6px}
    .field label small{font-weight:400;color:var(--mut)}
    .field input{width:100%;padding:13px 15px;border:1.5px solid var(--line);border-radius:13px;font:16px "DM Sans",sans-serif;color:var(--ink);background:#fff;transition:.15s}
    .field input:focus{outline:0;border-color:var(--brand);box-shadow:0 0 0 3px var(--brand-l)}
    .field input.invalid{border-color:var(--red)}
    .err{color:var(--red);font-size:13.5px;margin-top:6px}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    @media(max-width:560px){.row{grid-template-columns:1fr}.form-card{padding:24px 20px}}

    .drop{display:flex;align-items:center;gap:16px;border:1.5px dashed #c4b8e6;border-radius:16px;padding:14px 16px;background:#faf8ff}
    .drop img{flex:none;width:64px;height:64px;border-radius:50%;object-fit:cover;background:var(--brand-l);border:3px solid #fff;box-shadow:0 0 0 1.5px var(--line)}
    .drop .pick{display:inline-block;font-size:14px;font-weight:700;color:var(--brand-d);background:var(--brand-l);padding:8px 14px;border-radius:10px;cursor:pointer}
    .drop .pick:hover{background:#ddd6fe}
    .drop input[type=file]{position:absolute;width:1px;height:1px;opacity:0}
    .drop .fname{display:block;margin-top:6px;font-size:13px;color:var(--mut);word-break:break-all}
    .submit{margin-top:28px;width:100%;padding:16px;font-size:17px;border-radius:16px}
    .submit[disabled]{opacity:.7;cursor:wait;transform:none}
    .safe{margin:12px 0 0;text-align:center;font-size:13px;color:var(--mut)}
</style>
@endpush

@section('content')
<main class="wrap hero">
    <section class="left">
        <h1>Satu formulir, satu kursi di kelasmu.</h1>
        <p class="lead">Pilih course yang sedang dibuka, isi data singkat, dan kamu langsung terdaftar. Tanpa akun, tanpa antre.</p>

        <p class="live-note"><i></i> Kartu pesertamu terisi otomatis saat kamu mengetik</p>
        <div class="pass" aria-hidden="true">
            <div class="pass-head"><b>KursusKu</b><span>Kartu Peserta</span></div>
            <div class="pass-who">
                <img id="cardPhoto" src="{{ asset('images/default-avatar.svg') }}" alt="">
                <div>
                    <h3 id="cardName" class="ph">Nama lengkapmu</h3>
                    <p id="cardEmail" class="ph">email@kamu.com</p>
                </div>
            </div>
            <div class="tear"></div>
            <div class="pass-course">
                <small>Course yang dipilih</small>
                <h4 id="cardCourse" class="ph">Belum dipilih</h4>
                <div id="cardMeta" class="muted">Pilih salah satu course di formulir</div>
            </div>
        </div>
    </section>

    <section class="form-card">
        <h2>Formulir Pendaftaran</h2>
        <p class="sub">Kolom bertanda * wajib diisi.</p>

        @if ($errors->any())
            <div class="alert">Pendaftaran belum berhasil. Periksa kembali isian di bawah.</div>
        @endif

        @if ($courses->isEmpty())
            <div class="empty">Saat ini belum ada course yang dibuka pendaftarannya. Silakan kembali lagi nanti.</div>
        @else
        <form id="regForm" method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <fieldset>
                <legend><span class="n">1</span> Pilih course *</legend>
                <div class="courses">
                    @foreach ($courses as $c)
                        @php
                            $title = $c->name ?? $c->title;
                            $fee   = !empty($c->fee) ? 'Rp ' . number_format($c->fee, 0, ',', '.') : 'Gratis';
                            $start = !empty($c->start_date) ? \Illuminate\Support\Carbon::parse($c->start_date)->format('d/m/Y') : null;
                            $meta  = trim(($c->code ?? '') . ($start ? ' · Mulai ' . $start : ''), ' ·');
                        @endphp
                        <label class="course">
                            <input type="radio" name="course_id" value="{{ $c->id }}"
                                   data-title="{{ $title }}" data-meta="{{ $meta }}" data-fee="{{ $fee }}"
                                   @checked((string) $selected === (string) $c->id)>
                            <span class="dot"></span>
                            <span class="info">
                                <b>{{ $title }}</b>
                                @if ($meta !== '')<small>{{ $meta }}</small>@endif
                            </span>
                            <span class="price">{{ $fee }}</span>
                        </label>
                    @endforeach
                </div>
                @error('course_id')<div class="err">{{ $message }}</div>@enderror
            </fieldset>

            <fieldset>
                <legend><span class="n">2</span> Data diri</legend>
                <div class="field">
                    <label for="name">Nama lengkap *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Contoh: Budi Santoso" class="@error('name') invalid @enderror">
                    @error('name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="field">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="budi@email.com" class="@error('email') invalid @enderror">
                        @error('email')<div class="err">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="phone">No. HP *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="081234567890" class="@error('phone') invalid @enderror">
                        @error('phone')<div class="err">{{ $message }}</div>@enderror
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend><span class="n">3</span> Foto peserta <small style="font:400 13px 'DM Sans',sans-serif;color:var(--mut)">(opsional)</small></legend>
                <div class="drop">
                    <img id="preview" src="{{ asset('images/default-avatar.svg') }}" alt="Pratinjau foto">
                    <div>
                        <label class="pick" for="photo">Pilih foto</label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="fname" id="fname">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                    </div>
                </div>
                @error('photo')<div class="err">{{ $message }}</div>@enderror
            </fieldset>

            <button type="submit" class="btn submit" id="submitBtn">Daftar Sekarang</button>
            <p class="safe">Data kamu hanya dipakai untuk keperluan pendaftaran course.</p>
        </form>
        @endif
    </section>
</main>
@endsection

@push('scripts')
<script>
    // Hanya peningkatan tampilan. Validasi yang sebenarnya tetap di server.
    (function () {
        const $ = (id) => document.getElementById(id);
        const defaults = {
            name: 'Nama lengkapmu', email: 'email@kamu.com',
            course: 'Belum dipilih', meta: 'Pilih salah satu course di formulir'
        };
        function setText(el, value, fallback) {
            el.textContent = value && value.trim() ? value.trim() : fallback;
            el.classList.toggle('ph', !(value && value.trim()));
        }
        function syncCourse() {
            const r = document.querySelector('input[name=course_id]:checked');
            if (!r) { setText($('cardCourse'), '', defaults.course); $('cardMeta').textContent = defaults.meta; return; }
            setText($('cardCourse'), r.dataset.title, defaults.course);
            $('cardMeta').textContent = [r.dataset.meta, r.dataset.fee].filter(Boolean).join(' · ');
        }
        $('name')?.addEventListener('input', e => setText($('cardName'), e.target.value, defaults.name));
        $('email')?.addEventListener('input', e => setText($('cardEmail'), e.target.value, defaults.email));
        document.querySelectorAll('input[name=course_id]').forEach(r => r.addEventListener('change', syncCourse));

        $('photo')?.addEventListener('change', function () {
            const f = this.files && this.files[0];
            if (f && f.type.startsWith('image/')) {
                const url = URL.createObjectURL(f);
                $('preview').src = url; $('cardPhoto').src = url;
                $('fname').textContent = f.name + ' (' + (f.size / 1024 / 1024).toFixed(2) + ' MB)';
            }
        });

        // isi awal (mis. setelah validasi gagal atau /daftar?course=ID)
        setText($('cardName'), $('name')?.value, defaults.name);
        setText($('cardEmail'), $('email')?.value, defaults.email);
        syncCourse();

        // cegah klik ganda
        $('regForm')?.addEventListener('submit', function () {
            const b = $('submitBtn'); b.disabled = true; b.textContent = 'Memproses...';
        });
    })();
</script>
@endpush
