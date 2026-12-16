@extends('layouts.app')
@section('title', $item['judul'])

@section('content')
<section class="page-hero">
    <div class="wrap">
        <p class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <a href="{{ route('beranda') }}#lingkup-bisnis">Lingkup Bisnis</a></p>
        <span class="tag tag-light">{{ $item['kategori'] }}</span>
        <h1>{{ $item['judul'] }}</h1>
    </div>
    @include('partials.wave')
</section>

<section class="section">
    <div class="wrap two-col">
        <div class="prose">
            @if ($item['deskripsi'])
                <p>{{ $item['deskripsi'] }}</p>
            @else
                <p>{{ config('amreta.nama') }} menyediakan layanan <strong>{{ $item['judul'] }}</strong>. Hubungi kami untuk membahas kebutuhan dan lingkup pekerjaan proyek Anda.</p>
                {{-- TODO PKL: isi 'deskripsi' tiap layanan di config/amreta.php. --}}
            @endif
            <a class="btn" href="{{ route('kontak') }}">Konsultasi dengan kami</a>
        </div>
        <figure class="side-img"><img src="{{ asset($item['gambar']) }}" alt="{{ $item['judul'] }}"></figure>
    </div>
</section>

<section class="section section-tint">
    <div class="wrap">
        <header class="section-head"><h2>Layanan lainnya</h2></header>
        <div class="cards cards-3">
            @foreach ($lainnya as $l)
                <a class="card" href="{{ route('layanan', $l['slug']) }}">
                    <div class="card-img"><img src="{{ asset($l['gambar']) }}" alt="" loading="lazy"></div>
                    <div class="card-body"><span class="tag">{{ $l['kategori'] }}</span><h3>{{ $l['judul'] }}</h3><span class="more">Selengkapnya <b aria-hidden="true">→</b></span></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
