<header class="site-header" data-header>
    <div class="wrap header-inner">
        <a class="brand" href="{{ route('beranda') }}" aria-label="{{ config('amreta.nama') }} — beranda">
            <img src="{{ asset('images/brand/logo.png') }}" alt="Logo Amreta Viryatama Engineering" width="116" height="60">
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu" data-nav-toggle>
            <span class="sr">Buka menu</span><i></i><i></i><i></i>
        </button>
        <nav id="menu" class="nav" aria-label="Menu utama">
            <a href="{{ route('beranda') }}" @class(['active' => request()->routeIs('beranda')])>Beranda</a>
            <div class="has-sub">
                <a href="{{ route('profil') }}" @class(['active' => request()->routeIs('profil')])>Tentang Kami</a>
                <div class="sub">
                    <a href="{{ route('profil') }}">Profil Perusahaan</a>
                </div>
            </div>
            <a href="{{ route('beranda') }}#lingkup-bisnis" @class(['active' => request()->routeIs('layanan')])>Lingkup Bisnis</a>
            <a href="{{ route('kontak') }}" @class(['active' => request()->routeIs('kontak')])>Kontak</a>
            <a class="btn btn-sm" href="{{ route('kontak') }}">Hubungi Kami</a>
        </nav>
    </div>
</header>
