@extends('layouts.tutor')

@section('title', 'Tambah Sesi Pembelajaran')
@section('page_title', 'Tambah Sesi')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / SESI PEMBELAJARAN</p>
            <h1>Tambah Sesi Pembelajaran</h1>
            <p>Pilih jadwal mengajar aktif Anda, lalu tentukan tanggal dan materi pembelajaran.</p>
        </div>
        <a class="button button-secondary" href="{{ route('tutor.sessions.index') }}">Kembali</a>
    </section>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('tutor.sessions.store') }}">
            @csrf
            @include('tutor.learning-sessions._form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('tutor.sessions.index') }}">Batal</a>
                <button class="button button-primary" type="submit">Simpan Sesi</button>
            </div>
        </form>
    </section>
@endsection
