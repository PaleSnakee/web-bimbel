@extends('layouts.tutor')

@section('title', 'Tambah Soal Try Out')
@section('page_title', 'Tambah Soal Try Out')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT / BANK SOAL</p>
            <h1>Tambah Soal</h1>
            <p>{{ $tryout->title }} — tambahkan soal pilihan ganda untuk Try Out ini.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.questions.index', $tryout) }}">Kembali ke Bank
                Soal</a>
        </div>
    </section>

    <form method="POST" action="{{ route('tutor.tryouts.questions.store', $tryout) }}">
        @csrf

        <section class="panel form-panel">
            @include('tutor.tryout-questions._form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('tutor.tryouts.questions.index', $tryout) }}">Batal</a>
                <button class="button button-primary" type="submit">Simpan Soal</button>
            </div>
        </section>
    </form>
@endsection
