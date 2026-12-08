@extends('layouts.tutor')

@section('title', 'Bank Soal Try Out')
@section('page_title', 'Bank Soal Try Out')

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
            <p class="eyebrow">AKADEMIK / TRY OUT / BANK SOAL</p>
            <h1>Bank Soal: {{ $tryout->title }}</h1>
            <p>{{ $tryout->subject->code }} — {{ $tryout->subject->name }}</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.show', $tryout) }}">Kembali ke Detail</a>
            @if ($tryout->status === 'draft')
                <a class="button button-primary" href="{{ route('tutor.tryouts.questions.create', $tryout) }}">+ Tambah
                    Soal</a>
            @endif
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Daftar Soal</h2>
                <p>Kelola soal pilihan ganda sesuai urutan pengerjaan siswa.</p>
            </div>
            <span class="badge {{ $status[1] }}">{{ $status[0] }}</span>
        </div>

        @if ($questions->count())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Pertanyaan dan Pilihan Jawaban</th>
                            <th>Bobot</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($questions as $question)
                            <tr>
                                <td><strong>{{ $question->order_number }}</strong></td>
                                <td>
                                    <strong>{{ $question->question_text }}</strong>
                                    <ol type="A" style="margin: 10px 0 0; padding-left: 20px;">
                                        @foreach ($question->options as $option)
                                            <li style="margin: 4px 0;">
                                                {{ $option->option_text }}
                                                @if ($option->is_correct)
                                                    <span class="badge badge-active">Jawaban benar</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ol>
                                </td>
                                <td>{{ $question->points }} poin</td>
                                <td>
                                    @if ($tryout->status === 'draft')
                                        <div class="table-actions">
                                            <a
                                                href="{{ route('tutor.tryouts.questions.edit', [$tryout, $question]) }}">Edit</a>
                                            <form method="POST"
                                                action="{{ route('tutor.tryouts.questions.destroy', [$tryout, $question]) }}"
                                                onsubmit="return confirm('Hapus soal ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="field-hint">Tidak dapat diubah</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">{{ $questions->links() }}</div>
        @else
            <div class="empty-state">
                <span class="empty-icon">📝</span>
                <strong>Belum ada soal</strong>
                <p>Tambahkan soal pilihan ganda untuk melengkapi Try Out ini.</p>
                @if ($tryout->status === 'draft')
                    <a class="button button-primary" href="{{ route('tutor.tryouts.questions.create', $tryout) }}">+ Tambah
                        Soal</a>
                @endif
            </div>
        @endif
    </section>
@endsection
