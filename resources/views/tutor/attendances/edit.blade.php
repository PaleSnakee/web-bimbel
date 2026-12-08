@extends('layouts.tutor')

@section('title', 'Isi Absensi')
@section('page_title', 'Isi Absensi')

@section('content')
    @php
        $schedule = $learningSession->learningSchedule;
        $sessionStatus = match ($learningSession->status) {
            'scheduled' => ['Terjadwal', 'badge-warning'],
            'completed' => ['Selesai', 'badge-active'],
            default => ['Dibatalkan', 'badge-inactive'],
        };
        $attendanceLabels = [
            'present' => 'Hadir',
            'absent' => 'Tidak Hadir',
            'late' => 'Terlambat',
            'permission' => 'Izin',
            'sick' => 'Sakit',
        ];
    @endphp

    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK / ABSENSI</p>
            <h1>Isi Absensi Siswa</h1>
            <p>Catat kehadiran siswa untuk sesi pembelajaran yang dipilih.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('tutor.sessions.show', $learningSession) }}">Detail Sesi</a>
            <a class="button button-secondary" href="{{ route('tutor.attendances.index') }}">Kembali</a>
        </div>
    </section>

    <section class="panel" style="margin-bottom: 20px;">
        <div class="panel-header">
            <div>
                <h2>Informasi Sesi</h2>
                <p>Pastikan data sesi sebelum menyimpan absensi.</p>
            </div>
            <span class="badge {{ $sessionStatus[1] }}">{{ $sessionStatus[0] }}</span>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span>Tanggal</span>
                <strong>{{ $learningSession->session_date->translatedFormat('d M Y') }}</strong>
            </div>
            <div class="detail-item">
                <span>Waktu</span>
                <strong>{{ $learningSession->start_time->format('H:i') }}–{{ $learningSession->end_time->format('H:i') }}
                    WIB</strong>
            </div>
            <div class="detail-item">
                <span>Kelas</span>
                <strong>{{ $schedule->classRoom->code }} — {{ $schedule->classRoom->name }}</strong>
            </div>
            <div class="detail-item">
                <span>Mata Pelajaran</span>
                <strong>{{ $schedule->subject->code }} — {{ $schedule->subject->name }}</strong>
            </div>
        </div>
    </section>

    @if ($learningSession->status === 'cancelled')
        <section class="panel">
            <div class="empty-state compact">
                <span class="empty-icon">!</span>
                <strong>Sesi pembelajaran dibatalkan</strong>
                <p>Absensi tidak dapat dicatat untuk sesi yang sudah dibatalkan.</p>
                <a class="button button-secondary" href="{{ route('tutor.attendances.index') }}">Kembali ke Daftar
                    Absensi</a>
            </div>
        </section>
    @else
        <form method="POST" action="{{ route('tutor.attendances.update', $learningSession) }}">
            @csrf
            @method('PUT')

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Daftar Kehadiran Siswa</h2>
                        <p>Pilih status kehadiran dan tambahkan catatan bila diperlukan.</p>
                    </div>
                    <span class="field-hint">{{ $students->count() }} siswa</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Status Kehadiran</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $studentIndex => $student)
                                @php($attendance = $learningSession->attendances->firstWhere('student_id', $student->id))
                                <tr>
                                    <td>
                                        {{ $student->nis }}
                                        <input type="hidden" name="attendances[{{ $studentIndex }}][student_id]"
                                            value="{{ $student->id }}">
                                    </td>
                                    <td><strong>{{ $student->user->name }}</strong></td>
                                    <td>
                                        <label class="sr-only" for="attendance-status-{{ $student->id }}">
                                            Status kehadiran {{ $student->user->name }}
                                        </label>
                                        <select id="attendance-status-{{ $student->id }}" class="form-control"
                                            name="attendances[{{ $studentIndex }}][status]">
                                            @foreach (\App\Models\StudentAttendance::STATUSES as $status)
                                                <option value="{{ $status }}" @selected(old("attendances.{$studentIndex}.status", $attendance?->status ?? 'present') === $status)>
                                                    {{ $attendanceLabels[$status] ?? ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <label class="sr-only" for="attendance-notes-{{ $student->id }}">
                                            Catatan kehadiran {{ $student->user->name }}
                                        </label>
                                        <input id="attendance-notes-{{ $student->id }}" class="form-control"
                                            maxlength="1000" name="attendances[{{ $studentIndex }}][notes]"
                                            value="{{ old("attendances.{$studentIndex}.notes", $attendance?->notes) }}"
                                            placeholder="Opsional">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state compact">
                                            <span class="empty-icon">👥</span>
                                            <strong>Belum ada siswa aktif</strong>
                                            <p>Belum ada siswa aktif yang terdaftar pada kelas sesi ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="form-actions">
                    <a class="button button-secondary" href="{{ route('tutor.attendances.index') }}">Batal</a>
                    @if ($students->isNotEmpty())
                        <button class="button button-primary" type="submit">Simpan Absensi</button>
                    @endif
                </div>
            </section>
        </form>
    @endif
@endsection
