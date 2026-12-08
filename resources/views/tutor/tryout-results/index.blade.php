@extends('layouts.tutor')

@section('title', 'Rekap Hasil Try Out')
@section('page_title', 'Rekap Hasil Try Out')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT</p>
            <h1>Rekap Hasil Try Out</h1>
            <p>Lihat dan saring hasil Try Out yang menjadi tanggung jawab Anda.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.tryouts.index') }}">Kelola Try Out</a>
        </div>
    </section>

    <section class="panel" style="margin-bottom: 20px;">
        <div class="panel-header">
            <div>
                <h2>Filter Hasil</h2>
                <p>Gunakan filter untuk menemukan hasil siswa dengan lebih cepat.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('tutor.tryout-results.index') }}">
            <div class="form-grid">
                <div class="form-field">
                    <label for="search">Nama Siswa</label>
                    <input id="search" name="search" type="search" value="{{ request('search') }}"
                        placeholder="Cari nama siswa">
                </div>

                <div class="form-field">
                    <label for="tryout_id">Try Out</label>
                    <select id="tryout_id" name="tryout_id">
                        <option value="">Semua Try Out</option>
                        @foreach ($tryouts as $tryout)
                            <option value="{{ $tryout->id }}" @selected((string) request('tryout_id') === (string) $tryout->id)>
                                {{ $tryout->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="class_room_id">Kelas</label>
                    <select id="class_room_id" name="class_room_id">
                        <option value="">Semua kelas</option>
                        @foreach ($classRooms as $classRoom)
                            <option value="{{ $classRoom->id }}" @selected((string) request('class_room_id') === (string) $classRoom->id)>
                                {{ $classRoom->code }} — {{ $classRoom->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Terapkan Filter</button>
                @if (request()->hasAny(['search', 'tryout_id', 'class_room_id']))
                    <a class="button button-secondary" href="{{ route('tutor.tryout-results.index') }}">Reset Filter</a>
                @endif
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Daftar Hasil</h2>
                <p>Rekap nilai dan status pengerjaan peserta Try Out.</p>
            </div>
            <span class="field-hint">{{ $results->total() }} hasil</span>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Try Out</th>
                        <th>Nilai</th>
                        <th>Benar / Salah / Kosong</th>
                        <th>Waktu Pengerjaan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($results as $result)
                        <tr>
                            <td>
                                <strong>{{ $result->student->user->name }}</strong>
                                <br><span class="field-hint">{{ $result->student->nis }}</span>
                            </td>
                            <td>{{ $result->student->classRoom?->name ?? '-' }}</td>
                            <td>
                                <strong>{{ $result->tryout->title }}</strong>
                                <br><span class="field-hint">{{ $result->tryout->subject?->name ?? '-' }}</span>
                            </td>
                            <td><strong>{{ rtrim(rtrim($result->final_score, '0'), '.') }}</strong></td>
                            <td>{{ $result->correct_answers }} / {{ $result->incorrect_answers }} /
                                {{ $result->unanswered_questions }}</td>
                            <td>
                                {{ $result->started_at->translatedFormat('d M Y, H:i') }} WIB
                                <br><span class="field-hint">
                                    {{ ($result->submitted_at ?? $result->graded_at)->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            </td>
                            <td>
                                <span
                                    class="badge {{ $result->status === 'submitted' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $result->status === 'submitted' ? 'Dikumpulkan' : 'Waktu habis' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state compact">
                                    <span class="empty-icon">📊</span>
                                    <strong>Belum ada hasil Try Out</strong>
                                    <p>Hasil akan tampil setelah siswa menyelesaikan dan mengumpulkan Try Out.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $results->links() }}</div>
    </section>
@endsection
