@extends('layouts.tutor')

@section('title', 'Detail Sesi Pembelajaran')
@section('page_title', 'Detail Sesi')

@section('content')
    @php
        $schedule = $learningSession->learningSchedule;
        $statusClass = match ($learningSession->status) {
            'scheduled' => 'badge-warning',
            'completed' => 'badge-active',
            default => 'badge-inactive',
        };
        $statusLabel = match ($learningSession->status) {
            'scheduled' => 'Terjadwal',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        };
    @endphp

    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / SESI PEMBELAJARAN</p>
            <h1>Detail Sesi Pembelajaran</h1>
            <p>{{ $learningSession->session_date->translatedFormat('l, d F Y') }} · {{ $schedule->classRoom->name }}</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.sessions.index') }}">Kembali</a>
            @if ($learningSession->status !== 'cancelled')
                <a class="button button-primary" href="{{ route('tutor.attendances.edit', $learningSession) }}">Kelola Absensi</a>
            @endif
        </div>
    </section>

    <section class="detail-grid">
        <article class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Informasi Sesi</h2>
                    <p>Detail jadwal dan pelaksanaan pembelajaran.</p>
                </div>
                <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>

            <dl class="detail-list">
                <div>
                    <dt>Tanggal dan Hari</dt>
                    <dd>{{ $learningSession->session_date->translatedFormat('l, d M Y') }}</dd>
                </div>
                <div>
                    <dt>Waktu</dt>
                    <dd>{{ $learningSession->start_time->format('H:i') }}–{{ $learningSession->end_time->format('H:i') }} WIB</dd>
                </div>
                <div>
                    <dt>Kelas</dt>
                    <dd>{{ $schedule->classRoom->code }} — {{ $schedule->classRoom->name }}</dd>
                </div>
                <div>
                    <dt>Mata Pelajaran</dt>
                    <dd>{{ $schedule->subject->code }} — {{ $schedule->subject->name }}</dd>
                </div>
                <div>
                    <dt>Tutor</dt>
                    <dd>{{ $schedule->tutor->user->name }}</dd>
                </div>
                <div>
                    <dt>Jadwal Rutin</dt>
                    <dd>{{ \App\Models\LearningSchedule::dayLabel($schedule->day_of_week) }}, {{ $schedule->start_time->format('H:i') }}–{{ $schedule->end_time->format('H:i') }} WIB</dd>
                </div>
                <div class="detail-full">
                    <dt>Topik atau Materi</dt>
                    <dd>{{ $learningSession->topic ?: 'Belum diisi' }}</dd>
                </div>
                @if ($learningSession->notes)
                    <div class="detail-full">
                        <dt>Catatan</dt>
                        <dd>{{ $learningSession->notes }}</dd>
                    </div>
                @endif
            </dl>

            @if ($learningSession->status === 'scheduled')
                <div class="form-actions">
                    <a class="button button-secondary" href="{{ route('tutor.sessions.edit', $learningSession) }}">Edit Sesi</a>
                </div>
            @endif
        </article>

        <article class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Ringkasan Absensi</h2>
                    <p>Rekap kehadiran peserta sesi.</p>
                </div>
            </div>

            <div class="metric-grid" style="margin-top: 18px;">
                <div class="metric-box"><p>Peserta Aktif</p><strong>{{ $students->count() }}</strong></div>
                <div class="metric-box"><p>Sudah Dicatat</p><strong>{{ $learningSession->attendances->count() }}</strong></div>
                <div class="metric-box"><p>Hadir</p><strong>{{ $attendanceSummary['present'] ?? 0 }}</strong></div>
                <div class="metric-box"><p>Tidak Hadir</p><strong>{{ $attendanceSummary['absent'] ?? 0 }}</strong></div>
            </div>

            @if ($learningSession->status === 'cancelled')
                <p class="module-note">Sesi dibatalkan. Absensi tidak dapat dicatat.</p>
            @elseif ($learningSession->attendances->isEmpty())
                <div class="empty-state compact">
                    <span class="empty-icon">📋</span>
                    <strong>Absensi belum diisi</strong>
                    <p>Isi absensi untuk mencatat kehadiran peserta aktif di kelas ini.</p>
                </div>
            @endif
        </article>
    </section>

    <section class="panel" style="margin-top: 18px;">
        <div class="panel-heading" style="margin-bottom: 16px;">
            <div>
                <h2>Daftar Siswa Aktif</h2>
                <p>Peserta yang dapat dicatat absensinya untuk sesi ini.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>NIS</th><th>Nama Siswa</th><th>Status Absensi</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse ($students as $student)
                        @php($attendance = $learningSession->attendances->firstWhere('student_id', $student->id))
                        <tr>
                            <td>{{ $student->nis }}</td>
                            <td>{{ $student->user->name }}</td>
                            <td>{{ $attendance ? ucfirst($attendance->status) : 'Belum dicatat' }}</td>
                            <td>{{ $attendance?->notes ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state compact"><strong>Belum ada siswa aktif</strong><p>Kelas ini belum memiliki siswa aktif untuk dicatat absensinya.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
