@extends('layouts.tutor')

@section('title', 'Edit Soal Try Out')
@section('page_title', 'Edit Soal Try Out')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT / BANK SOAL</p>
            <h1>Edit Soal Nomor {{ $question->order_number }}</h1>
            <p>{{ $tryout->title }} — perbarui pertanyaan, pilihan jawaban, atau bobot nilai.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.questions.index', $tryout) }}">Kembali ke Bank
                Soal</a>
        </div>
    </section>

    <form method="POST" action="{{ route('tutor.tryouts.questions.update', [$tryout, $question]) }}">
        @csrf
        @method('PUT')

        <section class="panel form-panel">
            @include('tutor.tryout-questions._form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('tutor.tryouts.questions.index', $tryout) }}">Batal</a>
                <button class="button button-primary" type="submit">Simpan Perubahan</button>
            </div>
        </section>
    </form>
@endsection
