<div class="form-section">
    <h2 class="form-section-title">Jadwal dan Waktu Sesi</h2>

    <div class="form-grid">
        @if (isset($learningSession))
            <div class="form-field form-field-full">
                <label>Jadwal Mengajar</label>
                <div class="field-hint">
                    {{ $learningSession->learningSchedule->classRoom->code }} —
                    {{ $learningSession->learningSchedule->classRoom->name }} ·
                    {{ $learningSession->learningSchedule->subject->name }} ·
                    {{ \App\Models\LearningSchedule::dayLabel($learningSession->learningSchedule->day_of_week) }},
                    {{ $learningSession->learningSchedule->start_time->format('H:i') }}–{{ $learningSession->learningSchedule->end_time->format('H:i') }}
                    WIB
                </div>
            </div>
        @else
            <div class="form-field form-field-full">
                <label for="learning_schedule_id">Jadwal Mengajar <span aria-hidden="true">*</span></label>
                <select id="learning_schedule_id" name="learning_schedule_id" required
                    @error('learning_schedule_id') aria-invalid="true" @enderror>
                    <option value="">Pilih jadwal mengajar aktif</option>
                    @foreach ($schedules as $schedule)
                        <option value="{{ $schedule->id }}" @selected((string) old('learning_schedule_id') === (string) $schedule->id)>
                            {{ $schedule->classRoom->code }} — {{ $schedule->classRoom->name }} ·
                            {{ $schedule->subject->name }}
                            ({{ \App\Models\LearningSchedule::dayLabel($schedule->day_of_week) }},
                            {{ $schedule->start_time->format('H:i') }}–{{ $schedule->end_time->format('H:i') }} WIB)
                        </option>
                    @endforeach
                </select>
                <small class="field-hint">Hanya jadwal aktif milik Anda yang ditampilkan. Kelas, mata pelajaran, dan
                    waktu sesi mengikuti jadwal terpilih.</small>
                @error('learning_schedule_id')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        @endif

        <div class="form-field">
            <label for="session_date">Tanggal Sesi <span aria-hidden="true">*</span></label>
            <input id="session_date" name="session_date" type="date" required
                value="{{ old('session_date', isset($learningSession) ? $learningSession->session_date->format('Y-m-d') : '') }}"
                @error('session_date') aria-invalid="true" @enderror>
            <small class="field-hint">Tanggal harus sesuai hari dan periode berlaku jadwal.</small>
            @error('session_date')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="status">Status Sesi <span aria-hidden="true">*</span></label>
            @if (isset($learningSession))
                <select id="status" name="status" required @error('status') aria-invalid="true" @enderror>
                    @foreach (\App\Models\LearningSession::STATUSES as $status)
                        <option value="{{ $status }}" @selected(old('status', $learningSession->status) === $status)>
                            {{ match ($status) {'scheduled' => 'Terjadwal','completed' => 'Selesai','cancelled' => 'Dibatalkan'} }}
                        </option>
                    @endforeach
                </select>
            @else
                <input id="status" value="Terjadwal" disabled>
                <input type="hidden" name="status" value="scheduled">
                <small class="field-hint">Sesi baru dibuat dengan status terjadwal.</small>
            @endif
            @error('status')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section-title">Materi Pembelajaran</h2>

    <div class="form-grid">
        <div class="form-field form-field-full">
            <label for="topic">Topik atau Materi</label>
            <input id="topic" name="topic" maxlength="255"
                value="{{ old('topic', $learningSession->topic ?? '') }}"
                placeholder="Contoh: Pecahan dan operasi hitung" @error('topic') aria-invalid="true" @enderror>
            @error('topic')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field form-field-full">
            <label for="notes">Catatan Sesi</label>
            <textarea id="notes" name="notes" rows="4" placeholder="Tambahkan catatan sesi bila diperlukan.">{{ old('notes', $learningSession->notes ?? '') }}</textarea>
            @error('notes')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
