@extends('layouts.tutor')

@section('title', 'Try Out Online')
@section('page_title', 'Try Out Online')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / TRY OUT</p>
            <h1>Try Out Online</h1>
            <p>Kelola paket Try Out yang Anda buat dan pantau status pelaksanaannya.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-primary" href="{{ route('tutor.tryouts.create') }}">+ Tambah Try Out</a>
        </div>
    </section>

    <section class="panel">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Pelaksanaan</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tryouts as $tryout)
                        @php
                            $status = match ($tryout->status) {
                                'draft' => ['Draft', 'badge-warning'],
                                'published' => ['Dipublikasikan', 'badge-active'],
                                'completed' => ['Selesai', 'badge-inactive'],
                                default => ['Dibatalkan', 'badge-inactive'],
                            };
                        @endphp
                        <tr>
                            <td><strong>{{ $tryout->title }}</strong></td>
                            <td>{{ $tryout->subject->code }} — {{ $tryout->subject->name }}</td>
                            <td>{{ $tryout->class_rooms_count }} kelas</td>
                            <td>{{ $tryout->start_at->translatedFormat('d M Y, H:i') }} WIB</td>
                            <td>{{ $tryout->duration_minutes }} menit</td>
                            <td><span class="badge {{ $status[1] }}">{{ $status[0] }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('tutor.tryouts.show', $tryout) }}">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state compact">
                                    <span class="empty-icon">📝</span>
                                    <strong>Belum ada Try Out</strong>
                                    <p>Buat Try Out baru untuk menyiapkan evaluasi bagi siswa Anda.</p>
                                    <a class="button button-primary" href="{{ route('tutor.tryouts.create') }}">+ Tambah
                                        Try Out</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $tryouts->links() }}</div>
    </section>
@endsection
