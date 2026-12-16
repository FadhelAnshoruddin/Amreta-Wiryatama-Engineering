@php($k = config('amreta.kontak'))
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <img class="footer-logo" src="{{ asset('images/brand/logo.png') }}" alt="Logo Amreta Viryatama Engineering" width="116" height="60">
            <p class="footer-tag">{{ config('amreta.tagline') }}</p>
        </div>
        <div>
            <h3>Jelajahi</h3>
            <ul>
                <li><a href="{{ route('beranda') }}">Beranda</a></li>
                <li><a href="{{ route('profil') }}">Profil Perusahaan</a></li>
                <li><a href="{{ route('beranda') }}#lingkup-bisnis">Lingkup Bisnis</a></li>
                <li><a href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
        </div>
        <div>
            <h3>Kontak</h3>
            <ul class="contact-list">
                <li><a href="tel:{{ $k['telepon_link'] }}">{{ $k['telepon'] }}</a></li>
                <li><a href="mailto:{{ $k['email'] }}">{{ $k['email'] }}</a></li>
                <li>{{ $k['alamat'] }}</li>
            </ul>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <p>© {{ date('Y') }} {{ config('amreta.nama') }}</p>
    </div>
</footer>
