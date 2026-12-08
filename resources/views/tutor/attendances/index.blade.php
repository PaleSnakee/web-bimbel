@extends('layouts.tutor')

@section('title', 'Kelola Absensi')
@section('page_title', 'Kelola Absensi')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / ABSENSI</p>
            <h1>Kelola Absensi Siswa</h1>
            <p>Pilih sesi pembelajaran Anda untuk mencatat atau memperbarui kehadiran siswa.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.sessions.index') }}">Daftar Sesi</a>
            <a class="button button-primary" href="{{ route('tutor.sessions.create') }}">+ Tambah Sesi</a>
        </div>
    </section>

    <section class="panel">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Waktu</th>
                        <th>Status Sesi</th>
                        <th>Absensi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sessions as $session)
                        @php
                            $schedule = $session->learningSchedule;
                            $statusClass = match ($session->status) {
                                'scheduled' => 'badge-warning',
                                'completed' => 'badge-active',
                                default => 'badge-inactive',
                            };
                            $statusLabel = match ($session->status) {
                                'scheduled' => 'Terjadwal',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            };
                        @endphp
                        <tr>
                            <td>{{ $session->session_date->translatedFormat('d M Y') }}</td>
                            <td>{{ $schedule->classRoom->code }} — {{ $schedule->classRoom->name }}</td>
                            <td>{{ $schedule->subject->code }} — {{ $schedule->subject->name }}</td>
                            <td>{{ $session->start_time->format('H:i') }}–{{ $session->end_time->format('H:i') }} WIB</td>
                            <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td>
                                @if ($session->status === 'cancelled')
                                    <span class="field-hint">Sesi dibatalkan</span>
                                @elseif ($session->attendances_count > 0)
                                    <span style="color:#157a4d; font-weight:600;">{{ $session->attendances_count }} siswa
                                        tercatat</span>
                                @else
                                    <span class="field-hint">Belum diisi</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('tutor.sessions.show', $session) }}">Detail</a>
                                    @if ($session->status !== 'cancelled')
                                        <a href="{{ route('tutor.attendances.edit', $session) }}">Isi / Ubah</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state compact">
                                    <span class="empty-icon">📋</span>
                                    <strong>Belum ada sesi pembelajaran</strong>
                                    <p>Buat sesi dari jadwal mengajar aktif Anda untuk mulai mencatat absensi siswa.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $sessions->links() }}</div>
    </section>
@endsection
