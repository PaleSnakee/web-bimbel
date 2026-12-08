@extends('layouts.tutor')

@section('title', 'Edit Try Out')
@section('page_title', 'Edit Try Out')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT</p>
            <h1>Edit Try Out</h1>
            <p>Perbarui informasi Try Out yang masih berstatus draft.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.show', $tryout) }}">Kembali ke Detail</a>
        </div>
    </section>

    <form method="POST" action="{{ route('tutor.tryouts.update', $tryout) }}">
        @csrf
        @method('PUT')

        <section class="panel">
            @include('tutor.tryouts._form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('tutor.tryouts.show', $tryout) }}">Batal</a>
                <button class="button button-primary" type="submit">Simpan Perubahan</button>
            </div>
        </section>
    </form>
@endsection
