@extends('layouts.plain')
@section('title', 'Tiket Konser')

@section('content')
<main>
    <h1 class="monument">Neon Horizon</h1>
    <div class="hero-photo">
        <img src="{{ asset('assets/light-festival-unsplash.jpg') }}" alt="Deretan payung disinari lampu biru di festival cahaya">
    </div>
    <div class="hero-info">
        <p>Konser audiovisual, 24 Oktober 2026 di Gelora Bung Karno. Gerbang dibuka 16:00 WIB.</p>
        <p>Empat kategori, mulai Rp 750.000.</p>
        <a class="btn" href="#tiket">Pilih tiket</a>
    </div>

    <div class="wrap">
        @if (session('success'))<p role="status" class="alert">{{ session('success') }}</p>@endif
        @if (session('warning'))<p role="alert" class="alert bad">{{ session('warning') }}</p>@endif
        @if (session('error'))<p role="alert" class="alert bad">{{ session('error') }}</p>@endif
        @foreach ($errors->all() as $error)<p role="alert" class="alert bad">{{ $error }}</p>@endforeach
    </div>

    <section id="tiket" class="wrap">
        <div class="intro rise">
            <h2>Tiket dan harga</h2>
            <p>Sisa kuota berubah langsung saat orang lain memesan.
                @unless (session('sb_user'))<a href="{{ route('login') }}">Login</a> atau <a href="{{ route('register') }}">daftar akun</a> dulu untuk memesan.@endunless
            </p>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" id="ticketForm" class="order">
            @csrf
            <div>
                <fieldset data-ui>
                    <legend>Kategori</legend>
                    <label class="cat rise">
                        <input type="radio" name="ticket_category" value="VIP" data-price="2500000" class="ticket-radio" @checked(old('ticket_category', 'VIP') === 'VIP')>
                        <h3>VIP Diamond</h3>
                        <strong>Rp 2.500.000</strong>
                        <p class="desc">Kursi baris depan, akses soundcheck, paket merchandise eksklusif.</p>
                        <p class="left" data-left="VIP"></p>
                    </label>
                    <label class="cat rise">
                        <input type="radio" name="ticket_category" value="FESTIVAL_A" data-price="1650000" class="ticket-radio" @checked(old('ticket_category', 'VIP') === 'FESTIVAL_A')>
                        <h3>Festival A</h3>
                        <strong>Rp 1.650.000</strong>
                        <p class="desc">Area berdiri persis di depan panggung utama.</p>
                        <p class="left" data-left="FESTIVAL_A"></p>
                    </label>
                    <label class="cat rise">
                        <input type="radio" name="ticket_category" value="CAT_1" data-price="1200000" class="ticket-radio" @checked(old('ticket_category', 'VIP') === 'CAT_1')>
                        <h3>CAT 1</h3>
                        <strong>Rp 1.200.000</strong>
                        <p class="desc">Tribune bawah, kursi bernomor, panggung di tengah pandangan.</p>
                        <p class="left" data-left="CAT_1"></p>
                    </label>
                    <label class="cat rise">
                        <input type="radio" name="ticket_category" value="CAT_2" data-price="750000" class="ticket-radio" @checked(old('ticket_category', 'VIP') === 'CAT_2')>
                        <h3>CAT 2</h3>
                        <strong>Rp 750.000</strong>
                        <p class="desc">Tribune atas, kursi bernomor, pandangan luas.</p>
                        <p class="left" data-left="CAT_2"></p>
                    </label>
                    <div class="qty">
                        <p>Jumlah tiket, maksimal 4 per pesanan</p>
                        <div class="stepper">
                            <button type="button" id="btnDecrease" aria-label="Kurangi jumlah">&minus;</button>
                            <input type="number" id="ticketQuantity" name="quantity" min="1" max="4" value="{{ old('quantity', 1) }}" readonly aria-label="Jumlah tiket">
                            <button type="button" id="btnIncrease" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="rise">
                    <legend>Data pemesan</legend>
                    <div class="fields">
                        <label class="field wide">Nama lengkap (sesuai KTP/paspor)
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required autocomplete="name">
                        </label>
                        <label class="field">Email untuk e-ticket
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        </label>
                        <label class="field">Nomor WhatsApp / HP
                            <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required autocomplete="tel">
                        </label>
                        <label class="field">NIK / KTP / paspor
                            <input type="text" id="identity_number" name="identity_number" value="{{ old('identity_number') }}" required >
                        </label>
                        <label class="field">Tanggal lahir
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required >
                        </label>
                    </div>
                </fieldset>

                <label class="agree">
                    <input type="checkbox" name="terms_agreement" value="1" required>
                    <span>Data saya benar sesuai identitas resmi, dan saya menyetujui <a href="#faq">ketentuan tiket</a>.</span>
                </label>
            </div>

            <aside class="stub" data-ui aria-label="Ringkasan pesanan">
                <div class="stub-top">
                    <p class="stub-name" id="stubName">Nama Anda</p>
                    <p>Neon Horizon Fest, 24 Oktober 2026</p>
                    <p><span id="summaryCategoryName">VIP Diamond</span></p>
                </div>
                <div class="tear" aria-hidden="true"></div>
                <div class="stub-bottom" aria-live="polite">
                    <p class="line"><span><span id="summaryQuantity">1</span> x <span id="summaryUnitPrice"></span></span> <span id="summarySubtotal"></span></p>
                    <p class="line"><span>Pajak (11%)</span> <span id="summaryTax"></span></p>
                    <p class="line"><span>Biaya layanan</span> <span id="summaryPlatformFee"></span></p>
                    <p class="total"><span>Total</span> <strong id="summaryTotal"></strong></p>
                    <button type="submit" class="btn">Pesan tiket sekarang</button>
                </div>
            </aside>
        </form>
    </section>

    <section id="faq" class="wrap">
        <div class="intro rise"><h2>Sebelum datang</h2></div>
        <div class="gallery rise">
            <img src="{{ asset('assets/gov-ball-flume-unsplash.jpg') }}" alt="Penonton memadati lapangan di depan panggung konser" loading="lazy">
            <img src="{{ asset('assets/ripe-in-concert-nov-2025.jpg') }}" alt="Band tampil di bawah sorot lampu panggung" loading="lazy">
        </div>
        <div class="faq">
            <div class="rise"><h3>Di mana dan jam berapa?</h3><p>Gelora Bung Karno (GBK), 24 Oktober 2026. Gerbang dibuka pukul 16:00 WIB.</p></div>
            <div class="rise"><h3>Bagaimana e-ticket dikirim?</h3><p>Konfirmasi dikirim ke email yang Anda isi di formulir. Pesanan juga muncul di halaman Pesanan Saya.</p></div>
            <div class="rise"><h3>Berapa tiket per pesanan?</h3><p>Maksimal 4 tiket dalam satu pesanan, selama kuota kategorinya masih ada.</p></div>
            <div class="rise"><h3>Bisa dipindahtangankan?</h3><p>Tidak, kecuali dengan surat kuasa resmi. Nama di tiket harus sesuai identitas pemesan.</p></div>
        </div>
    </section>
</main>

<img class="wide-photo rise" style="margin-top:clamp(72px,10vw,150px)" src="{{ asset('assets/watergate-nightclub-berlin-led-lights.jpg') }}" alt="Langit-langit lampu LED berwarna di ruang konser" loading="lazy">

<footer class="foot" style="margin-top:0">
    <a href="#tiket" class="btn">Pesan tiket</a>
    <p class="monument" aria-hidden="true">Neon Horizon</p>
    <small>Foto CC0 via Wikimedia Commons: Jakub Jacobsky, Andre Benz, Pbritti, foldscheap.</small>
</footer>

    <!-- Supabase Realtime: live remaining quota per category + live order toast -->
    <script type="module">
        import { createClient } from 'https://esm.sh/@supabase/supabase-js@2';

        const cfg = @json(['url' => config('services.supabase.url'), 'key' => config('services.supabase.anon_key'), 'quotas' => config('services.supabase.quotas')]);
        if (cfg.url && cfg.key) {
            const sb = createClient(cfg.url, cfg.key);
            const sold = {};
            const radios = document.querySelectorAll('.ticket-radio');

            document.body.insertAdjacentHTML('beforeend', '<div id="liveToast" class="toast" role="status" hidden></div>');

            const render = () => radios.forEach(r => {
                const left = Math.max(0, cfg.quotas[r.value] - (sold[r.value] || 0));
                const el = document.querySelector(`[data-left="${r.value}"]`);
                el.textContent = left ? `Sisa ${left} tiket` : 'HABIS';
                            });
            const add = o => sold[o.ticket_category] = (sold[o.ticket_category] || 0) + o.quantity;

            // shortcut: initial load downloads every row, switch to a per-category sum view/RPC past a few thousand orders
            const { data } = await sb.from('ticket_orders').select('ticket_category,quantity');
            (data || []).forEach(add);
            render();

            const toast = document.getElementById('liveToast');
            sb.channel('ticket_orders').on('postgres_changes',
                { event: 'INSERT', schema: 'public', table: 'ticket_orders' },
                ({ new: o }) => {
                    add(o);
                    render();
                    toast.textContent = `Baru saja: ${o.quantity} tiket ${o.ticket_category} dipesan`;
                    toast.hidden = false;
                    setTimeout(() => toast.hidden = true, 4000);
                }).subscribe();
        }
    </script>

    <script>
        const formatIDR = n => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
        const $ = id => document.getElementById(id);
        const qtyInput = $('ticketQuantity');

        const calculateSummary = () => {
            const radio = document.querySelector('.ticket-radio:checked');
            const unit = +radio.dataset.price;
            const subtotal = unit * +qtyInput.value;
            const tax = Math.round(subtotal * 0.11); // must match TicketController::store
            const fee = 25000;
            $('summaryCategoryName').textContent = radio.closest('label').querySelector('h3').textContent;
            $('summaryQuantity').textContent = qtyInput.value;
            $('summaryUnitPrice').textContent = formatIDR(unit);
            $('summarySubtotal').textContent = formatIDR(subtotal);
            $('summaryTax').textContent = formatIDR(tax);
            $('summaryPlatformFee').textContent = formatIDR(fee);
            $('summaryTotal').textContent = formatIDR(subtotal + tax + fee);
        };
        const step = d => { qtyInput.value = Math.min(4, Math.max(1, +qtyInput.value + d)); calculateSummary(); };
        const printName = () => $('stubName').textContent = $('full_name').value.trim() || 'Nama Anda';

        document.querySelectorAll('.ticket-radio').forEach(r => r.addEventListener('change', calculateSummary));
        $('btnIncrease').addEventListener('click', () => step(1));
        $('btnDecrease').addEventListener('click', () => step(-1));
        $('full_name').addEventListener('input', printName);
        calculateSummary();
        printName();
    </script>
@endsection
