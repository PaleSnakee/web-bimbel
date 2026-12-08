@extends('layouts.tutor')

@section('title', 'Edit Sesi Pembelajaran')
@section('page_title', 'Edit Sesi')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / SESI PEMBELAJARAN</p>
            <h1>Edit Sesi Pembelajaran</h1>
            <p>Perbarui tanggal, status, materi, atau catatan sesi Anda.</p>
        </div>
        <a class="button button-secondary" href="{{ route('tutor.sessions.show', $learningSession) }}">Kembali</a>
    </section>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('tutor.sessions.update', $learningSession) }}">
            @csrf
            @method('PUT')
            @include('tutor.learning-sessions._form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('tutor.sessions.show', $learningSession) }}">Batal</a>
                <button class="button button-primary" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>
@endsection
