@extends('layouts.eduextra')

@section('title', 'Pusat Bantuan')

@section('content')
<section class="py-16">
    <div class="max-w-container-max mx-auto px-margin-desktop">
        <div class="mb-12 text-center">
            <span class="material-symbols-outlined text-primary text-6xl mb-4">help</span>
            <h1 class="font-headline-lg text-headline-lg text-on-background mb-2">Pusat Bantuan</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Temukan bantuan untuk fitur-fitur yang tersedia.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                <span class="material-symbols-outlined text-primary text-3xl mb-3">explore</span>
                <h3 class="font-title-md text-title-md text-on-surface mb-2">Cari Ekskul</h3>
                <p class="text-body-md text-on-surface-variant">Jelajahi semua ekskul yang tersedia, filter berdasarkan kategori, dan cari nama ekskul yang Anda minati.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                <span class="material-symbols-outlined text-primary text-3xl mb-3">how_to_reg</span>
                <h3 class="font-title-md text-title-md text-on-surface mb-2">Pendaftaran</h3>
                <p class="text-body-md text-on-surface-variant">Klik "Gabung" pada ekskul yang diinginkan, isi formulir data diri dan alasan, lalu submit. Anda akan terdaftar secara otomatis.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                <span class="material-symbols-outlined text-primary text-3xl mb-3">hourglass_empty</span>
                <h3 class="font-title-md text-title-md text-on-surface mb-2">Waiting List</h3>
                <p class="text-body-md text-on-surface-variant">Jika kuota penuh, Anda bisa masuk waiting list. Anda akan dipromosikan secara otomatis jika ada kursi kosong.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                <span class="material-symbols-outlined text-primary text-3xl mb-3">dashboard</span>
                <h3 class="font-title-md text-title-md text-on-surface mb-2">Dashboard</h3>
                <p class="text-body-md text-on-surface-variant">Pantau ekskul yang Anda ikuti, cek jadwal, lihat waiting list, dan notifikasi terbaru di dashboard pribadi Anda.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                <span class="material-symbols-outlined text-primary text-3xl mb-3">person</span>
                <h3 class="font-title-md text-title-md text-on-surface mb-2">Profil</h3>
                <p class="text-body-md text-on-surface-variant">Kelola data diri seperti nama, kelas, jurusan, nomor telepon, alamat, dan foto profil.</p>
            </div>
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                <span class="material-symbols-outlined text-primary text-3xl mb-3">logout</span>
                <h3 class="font-title-md text-title-md text-on-surface mb-2">Keluar dari Ekskul</h3>
                <p class="text-body-md text-on-surface-variant">Anda bisa keluar dari ekskul kapan saja melalui dashboard atau halaman katalog. Kursi Anda akan diberikan ke waiting list.</p>
            </div>
        </div>

        <div class="mt-12 bg-surface-container-low border border-outline-variant rounded-xl p-8 text-center">
            <span class="material-symbols-outlined text-primary text-5xl mb-3">play_circle</span>
            <h3 class="font-title-md text-title-md text-on-surface mb-2">Lihat Demo Aplikasi</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-4">Tonton video tutorial penggunaan XKUL.id.</p>
            <a href="https://youtu.be/PMEhsPUcdmY?si=-Yy6By-Oz6KUMjki" target="_blank" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-bold hover:opacity-90 transition-all">
                <span class="material-symbols-outlined">smart_display</span> Tonton Demo
            </a>
        </div>

        <div class="mt-6 bg-primary-container rounded-xl p-8 text-center">
            <h3 class="font-title-md text-title-md text-on-primary mb-2">Butuh Bantuan Lebih Lanjut?</h3>
            <p class="font-body-md text-body-md text-on-primary/80 mb-4">Hubungi admin sekolah atau pembina ekskul untuk pertanyaan lebih detail.</p>
            <a href="mailto:admin@xkul.id" class="inline-flex items-center gap-2 bg-on-primary text-primary px-6 py-3 rounded-lg font-bold hover:opacity-90 transition-all">
                <span class="material-symbols-outlined">mail</span> Hubungi Admin
            </a>
        </div>
    </div>
</section>
@endsection
