@extends('layouts.plain')
@section('title', $title)

@section('content')
    <main class="page">
    <h1 style="font-size:var(--head)">{{ $title }}</h1>
    <p class="muted">{{ count($orders) }} pesanan, {{ array_sum(array_column($orders, 'quantity')) }} tiket</p>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    @foreach (['No. Pesanan', 'Nama', 'Kontak', 'NIK', 'Kategori', 'Jumlah', 'Total', 'Waktu'] as $heading)
                        <th scope="col">{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td>{{ $o['order_id'] }}</td>
                        <td>{{ $o['full_name'] }}</td>
                        <td>{{ $o['email'] }}<br>{{ $o['phone_number'] }}</td>
                        <td>{{ $o['identity_number'] }}</td>
                        <td>{{ $o['ticket_category'] }}</td>
                        <td>{{ $o['quantity'] }}</td>
                        <td>Rp {{ number_format($o['total_price'], 0, ',', '.') }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($o['created_at'])->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
                    </tr>
                @empty
                    <tr><td colspan="8">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    </main>

    @if ($live)
        {{-- The public ticket_orders feed only signals "something changed"; personal data is re-fetched server-side. --}}
        <script type="module">
            import { createClient } from 'https://esm.sh/@supabase/supabase-js@2';
            createClient(@json(config('services.supabase.url')), @json(config('services.supabase.anon_key')))
                .channel('ticket_orders')
                .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'ticket_orders' }, async () => {
                    // Swap only the content; a redirect means the session ended, so leave the page as is.
                    const res = await fetch(location.href);
                    if (!res.ok || res.redirected) return;
                    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                    document.querySelector('main').replaceWith(doc.querySelector('main'));
                })
                .subscribe();
        </script>
    @endif
@endsection
