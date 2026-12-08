@extends('layouts.tutor')

@section('title', 'Sesi Pembelajaran')
@section('page_title', 'Sesi Pembelajaran')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AKADEMIK</p>
            <h1>Sesi Pembelajaran</h1>
            <p>Kelola sesi berdasarkan jadwal mengajar aktif Anda dan lanjutkan pencatatan absensi siswa.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-primary" href="{{ route('tutor.sessions.create') }}">+ Tambah Sesi</a>
        </div>
    </section>

    <section class="panel">
        <form class="filter-bar" method="GET" action="{{ route('tutor.sessions.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari kelas, mata pelajaran, atau topik">
            <input name="session_date" type="date" value="{{ request('session_date') }}"
                aria-label="Filter tanggal sesi">
            <select name="class_room_id" aria-label="Filter kelas">
                <option value="">Semua kelas</option>
                @foreach ($classRooms as $classRoom)
                    <option value="{{ $classRoom->id }}" @selected((string) request('class_room_id') === (string) $classRoom->id)>
                        {{ $classRoom->code }} — {{ $classRoom->name }}
                    </option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter status sesi">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ match ($status) {'scheduled' => 'Terjadwal','completed' => 'Selesai','cancelled' => 'Dibatalkan'} }}
                    </option>
                @endforeach
            </select>
            <button class="button button-secondary" type="submit">Terapkan</button>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Waktu</th>
                        <th>Topik</th>
                        <th>Status</th>
                        <th>Siswa / Absensi</th>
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
                            <td>
                                <strong>{{ $session->session_date->translatedFormat('d M Y') }}</strong>
                                <small
                                    style="display:block; color:var(--muted);">{{ $session->session_date->translatedFormat('l') }}</small>
                            </td>
                            <td>{{ $schedule->classRoom->code }} — {{ $schedule->classRoom->name }}</td>
                            <td>{{ $schedule->subject->code }} — {{ $schedule->subject->name }}</td>
                            <td>{{ $session->start_time->format('H:i') }}–{{ $session->end_time->format('H:i') }} WIB</td>
                            <td>{{ $session->topic ?: '—' }}</td>
                            <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td>
                                {{ $schedule->classRoom->active_students_count }} siswa
                                <small style="display:block; color:var(--muted);">{{ $session->attendances_count }}
                                    tercatat</small>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('tutor.sessions.show', $session) }}">Detail</a>
                                    @if ($session->status !== 'cancelled')
                                        <a href="{{ route('tutor.attendances.edit', $session) }}">Absensi</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state compact">
                                    <span class="empty-icon">⏱</span>
                                    <strong>Belum ada sesi pembelajaran</strong>
                                    <p>Buat sesi dari jadwal mengajar aktif Anda agar absensi siswa dapat dicatat.</p>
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
