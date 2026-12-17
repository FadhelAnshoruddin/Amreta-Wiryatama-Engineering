@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">{{ config('amreta.nama') }}</p>
            <h1>Air bersih yang <em>dirancang</em>, dibangun, dan dirawat dengan benar.</h1>
            <p class="lead">{{ config('amreta.ringkasan') }}</p>
            <div class="actions">
                <a class="btn" href="#lingkup-bisnis">Lihat Lingkup Bisnis</a>
                <a class="btn btn-ghost" href="{{ route('kontak') }}">Hubungi Kami</a>
            </div>
        </div>
        <figure class="hero-media">
            <img src="{{ asset('images/brand/gedung.jpg') }}" alt="Gedung perkantoran dilihat dari udara" width="1280" height="719">
        </figure>
    </div>
    @include('partials.wave')
</section>

<section class="section" id="lingkup-bisnis">
    <div class="wrap">
        <header class="section-head">
            <p class="eyebrow">Layanan</p>
            <h2>Lingkup Bisnis</h2>
            <p>Dari perencanaan sumber daya air hingga instalasi pengolahan air, berikut bidang yang kami kerjakan.</p>
        </header>
        <div class="filters" role="group" aria-label="Filter kategori" data-filters>
            <button type="button" class="chip is-on" data-filter="semua">Semua</button>
            @foreach (collect($layanan)->pluck('kategori')->unique() as $kat)
                <button type="button" class="chip" data-filter="{{ $kat }}">{{ $kat }}</button>
            @endforeach
        </div>
        <div class="cards">
            @foreach ($layanan as $l)
                <a class="card" href="{{ route('layanan', $l['slug']) }}" data-kategori="{{ $l['kategori'] }}">
                    <div class="card-img"><img src="{{ asset($l['gambar']) }}" alt="" loading="lazy"></div>
                    <div class="card-body">
                        <span class="tag">{{ $l['kategori'] }}</span>
                        <h3>{{ $l['judul'] }}</h3>
                        <span class="more">Selengkapnya <b aria-hidden="true">→</b></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-tint partners-section">
    <div class="wrap">
        <header class="section-head">
            <p class="eyebrow">Jaringan</p>
            <h2>Partners</h2>
        </header>
        <ul class="partners">
            @foreach ($mitra as $m)
                <li><a @class(['gelap' => $m['gelap'] ?? false]) href="{{ $m['url'] }}" target="_blank" rel="noopener"><img src="{{ asset($m['logo']) }}" alt="{{ $m['nama'] }}" loading="lazy"></a></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap map-block">
        <div class="map-info">
            <p class="eyebrow">Lokasi</p>
            <h2>Lokasi Perusahaan</h2>
            <p>{{ config('amreta.kontak.alamat') }}</p>
            <a class="btn btn-ghost" href="{{ route('kontak') }}">Detail kontak</a>
        </div>
        <div class="map-frame">
            <iframe title="Peta lokasi perusahaan" src="{{ config('amreta.kontak.peta') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </div>
</section>
@endsection
