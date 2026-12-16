@extends('layouts.app')
@section('title', 'Profil Perusahaan')

@section('content')

{{-- HERO --}}
<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">Tentang Kami</p>
        <h1>Profil Perusahaan</h1>
    </div>

    @include('partials.wave')
</section>


{{-- LATAR BELAKANG PERUSAHAAN --}}
<section class="section">
    <div class="wrap two-col">

        <div class="prose text-justify">
            <p class="eyebrow">Tentang Perusahaan</p>
            <h2>Latar Belakang Perusahaan</h2>

            <p>
                Air merupakan sumber daya yang dibutuhkan umat manusia
                yang bermanfaat sekaligus bisa menjadi ancaman jika tidak
                dikelola dengan baik. Oleh karena itu sumber daya air perlu
                dikelola secara menyeluruh dan terintegrasi.
            </p>

            <p>
                Indonesia merupakan negara kepulauan dan agraris dengan
                potensi sumber daya air yang melimpah dan mempunyai kontur
                lahan yang beragam. Oleh karena itu dalam pengolahan sumber
                daya airnya dibutuhkan pemantauan dan pengendalian yang
                intensif dan secara real time berbasis IoT.
            </p>

            <p>
                Dengan berbagai masalah seperti penurunan kualitas air,
                kekurangan pasokan air bersih, dan perubahan iklim yang
                mempengaruhi siklus air, kami percaya bahwa implementasi
                teknologi Internet of Things (IoT) dalam instrumentasi
                pengelolaan air dapat memberikan informasi yang
                komprehensif sehingga dapat menjadi solusi yang inovatif
                dan berkelanjutan.
            </p>
        </div>

        <figure class="side-img">
            <img
                src="{{ asset('images/brand/gedung.jpg') }}"
                alt="Gedung PT Amreta Viryatama Engineering"
                loading="lazy"
            >
        </figure>

    </div>
</section>


{{-- VISI --}}
<section class="section section-tint">
    <div class="wrap">
        <header class="section-head">
            <p class="eyebrow">Arah Perusahaan</p>
            <h2>Visi</h2>
        </header>

        <div class="prose">
            <p>
                Menjadi perusahaan yang dapat memberikan nilai tambah
                terhadap sumber daya air di Indonesia dan solusi atas
                permasalahan dalam pengelolaannya yang berkelanjutan
                di Indonesia dengan menggunakan teknologi berbasis IoT.
            </p>
        </div>
    </div>
</section>


{{-- MISI --}}
<section class="section">
    <div class="wrap">
        <header class="section-head">
            <p class="eyebrow">Komitmen Perusahaan</p>
            <h2>Misi</h2>
        </header>

        <div class="prose">
            <ol>
                <li>
                    Mengembangkan dan menerapkan teknologi instrumentasi
                    berbasis IoT untuk pemantauan dan pengelolaan sumber
                    daya air yang efektif dan berkelanjutan.
                </li>

                <li>
                    Menyediakan layanan konsultasi yang berkualitas tinggi
                    untuk membantu pemerintah, industri, dan masyarakat
                    dalam merencanakan dan mengimplementasikan solusi
                    pengelolaan air yang efisien.
                </li>

                <li>
                    Mendorong kesadaran akan pentingnya pengelolaan air
                    yang berkelanjutan dan perlindungan lingkungan melalui
                    pendidikan dan advokasi.
                </li>

                <li>
                    Berkontribusi pada pembangunan Indonesia yang lebih
                    berkelanjutan melalui pengelolaan sumber daya air
                    yang bertanggung jawab dan inovatif.
                </li>

                <li>
                    Turut serta dalam meningkatkan kualitas dan kuantitas
                    pangan melalui pengelolaan air yang berbasis sistem
                    informasi.
                </li>
            </ol>
        </div>
    </div>
</section>


{{-- TUJUAN DAN MAKSUD --}}
<section class="section section-tint">
    <div class="wrap">

        <header class="section-head">
            <p class="eyebrow">Ruang Lingkup Perusahaan</p>
            <h2>Tujuan dan Maksud</h2>
            <p class = "section-description">
                Bidang kegiatan dan ruang lingkup usaha PT Amreta
                Viryatama Engineering meliputi:
            </p>
        </header>

        <div class="prose">
            <ol class="check-list">
                <li>Aktivitas Profesional, Ilmiah dan Teknis</li>

                <li>Konstruksi</li>

                <li>
                    Treatment Air, Treatment Air Limbah, Treatment dan
                    Pemulihan Material Sampah dan Aktivitas Remediasi
                </li>

                <li>Pertanian, Kehutanan, Perikanan</li>

                <li>Informasi dan Komunikasi</li>

                <li>
                    Perdagangan Besar dan Eceran Reparasi dan Perawatan
                    Mobil dan Sepeda Motor
                </li>

                <li>Industri Pengolahan</li>

                <li>
                    Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi,
                    Ketenagakerjaan, Agen Perjalanan dan Penunjang
                    Usaha Lainnya
                </li>

                <li>
                    Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin
                </li>
            </ol>
        </div>

    </div>
</section>

@endsection