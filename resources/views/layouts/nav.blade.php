<nav aria-label="Utama">
    <a href="{{ route('home') }}#tiket">Tiket</a>
    <a href="{{ route('home') }}#faq">Info</a>
    @if ($me = session('sb_user'))
        <a href="{{ route('orders.mine') }}">Pesanan Saya</a>
        @if ($me['is_admin'])
            <a href="{{ route('orders.admin') }}">Dashboard Admin</a>
        @endif
        <span class="who">{{ $me['email'] }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="link-btn">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a class="btn" href="{{ route('register') }}">Daftar Akun</a>
    @endif
</nav>
