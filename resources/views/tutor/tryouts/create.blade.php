@extends('layouts.tutor')

@section('title', 'Tambah Try Out')
@section('page_title', 'Tambah Try Out')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT</p>
            <h1>Tambah Try Out</h1>
            <p>Siapkan evaluasi baru untuk siswa. Try Out akan disimpan sebagai draft.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.index') }}">Kembali ke Daftar</a>
        </div>
    </section>

    <form method="POST" action="{{ route('tutor.tryouts.store') }}">
        @csrf

        <section class="panel">
            @include('tutor.tryouts._form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('tutor.tryouts.index') }}">Batal</a>
                <button class="button button-primary" type="submit">Simpan Draft</button>
            </div>
        </section>
    </form>
@endsection
