@extends('layouts.tutor')

@section('title', 'Detail Try Out')
@section('page_title', 'Detail Try Out')

@section('content')
    @php
        $status = match ($tryout->status) {
            'draft' => ['Draft', 'badge-warning'],
            'published' => ['Dipublikasikan', 'badge-active'],
            'completed' => ['Selesai', 'badge-inactive'],
            default => ['Dibatalkan', 'badge-inactive'],
        };
    @endphp

    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT</p>
            <h1>{{ $tryout->title }}</h1>
            <p>{{ $tryout->subject->code }} — {{ $tryout->subject->name }}</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.index') }}">Kembali ke Daftar</a>
        </div>
    </section>

    <section class="panel" style="margin-bottom: 20px;">
        <div class="panel-header">
            <div>
                <h2>Informasi Try Out</h2>
                <p>Rincian pelaksanaan dan peserta Try Out.</p>
            </div>
            <span class="badge {{ $status[1] }}">{{ $status[0] }}</span>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Waktu Mulai</span>
                <strong>{{ $tryout->start_at->translatedFormat('d M Y, H:i') }} WIB</strong>
            </div>
            <div class="detail-item">
                <span>Waktu Selesai</span>
                <strong>{{ $tryout->end_at->translatedFormat('d M Y, H:i') }} WIB</strong>
            </div>
            <div class="detail-item">
                <span>Durasi Pengerjaan</span>
                <strong>{{ $tryout->duration_minutes }} menit</strong>
            </div>
            <div class="detail-item">
                <span>Kelas Peserta</span>
                <strong>{{ $tryout->classRooms->pluck('code')->join(', ') }}</strong>
            </div>
        </div>
    </section>

    @if ($tryout->description)
        <section class="panel" style="margin-bottom: 20px;">
            <div class="panel-header">
                <div>
                    <h2>Deskripsi</h2>

                </div>
            </div>
            <p style="margin: 0; white-space: pre-line;">{{ $tryout->description }}</p>
        </section>
    @endif

    <section class="panel">


        <div class="form-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.questions.index', $tryout) }}">Lihat Soal</a>
            @if ($tryout->status === 'draft')
                <a class="button button-secondary" href="{{ route('tutor.tryouts.edit', $tryout) }}">Edit Try Out</a>
                <a class="button button-primary" href="{{ route('tutor.tryouts.questions.index', $tryout) }}">Kelola
                    Soal</a>
            @endif
        </div>
    </section>
@endsection
