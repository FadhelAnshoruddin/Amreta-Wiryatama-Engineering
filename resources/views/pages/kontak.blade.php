@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
@php($k = config('amreta.kontak'))
<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">Kontak</p>
        <h1>Mari berdiskusi tentang kebutuhan air Anda</h1>
    </div>
    @include('partials.wave')
</section>

<section class="section">
    <div class="wrap">
        <div class="info-cards">
            <a class="info" href="tel:{{ $k['telepon_link'] }}"><span>Telepon</span><strong>{{ $k['telepon'] }}</strong></a>
            <a class="info" href="mailto:{{ $k['email'] }}"><span>Email</span><strong>{{ $k['email'] }}</strong></a>
            <div class="info"><span>Alamat</span><strong>{{ $k['alamat'] }}</strong></div>
        </div>
        <div class="map-frame map-wide">
            <iframe title="Peta lokasi perusahaan" src="{{ $k['peta'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </div>
</section>
@endsection
