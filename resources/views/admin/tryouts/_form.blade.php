<div class="form-section">
    <h2 class="form-section-title">Informasi Try Out</h2>

    <div class="form-grid">
        <div class="form-field form-field-full">
            <label for="title">Judul Try Out <span aria-hidden="true">*</span></label>
            <input id="title" name="title" value="{{ old('title', $tryout->title ?? '') }}" required maxlength="255"
                @error('title') aria-invalid="true" @enderror>
            @error('title')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field form-field-full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4"
                placeholder="Tambahkan deskripsi atau petunjuk pengerjaan Try Out.">{{ old('description', $tryout->description ?? '') }}</textarea>
            <small class="field-hint">Deskripsi membantu peserta memahami tujuan Try Out.</small>
            @error('description')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="subject_id">Mata Pelajaran <span aria-hidden="true">*</span></label>
            <select id="subject_id" name="subject_id" required @error('subject_id') aria-invalid="true" @enderror>
                <option value="">Pilih mata pelajaran</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((string) old('subject_id', $tryout->subject_id ?? '') === (string) $subject->id)>{{ $subject->code }} —
                        {{ $subject->name }}</option>
                @endforeach
            </select>
            @error('subject_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="tutor_id">Tutor Pengelola</label>
            <select id="tutor_id" name="tutor_id" @error('tutor_id') aria-invalid="true" @enderror>
                <option value="">Dikelola admin</option>
                @foreach ($tutors as $tutor)
                    <option value="{{ $tutor->id }}" @selected((string) old('tutor_id', $tryout->tutor_id ?? '') === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                @endforeach
            </select>
            <small class="field-hint">Kosongkan jika dikelola langsung oleh admin.</small>
            @error('tutor_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section-title">Jadwal dan Peserta</h2>

    <div class="form-grid">
        <div class="form-field">
            <label for="start_at">Waktu Mulai <span aria-hidden="true">*</span></label>
            <input id="start_at" type="datetime-local" name="start_at"
                value="{{ old('start_at', isset($tryout) ? $tryout->start_at->format('Y-m-d\TH:i') : '') }}" required
                @error('start_at') aria-invalid="true" @enderror>
            @error('start_at')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="end_at">Waktu Selesai <span aria-hidden="true">*</span></label>
            <input id="end_at" type="datetime-local" name="end_at"
                value="{{ old('end_at', isset($tryout) ? $tryout->end_at->format('Y-m-d\TH:i') : '') }}" required
                @error('end_at') aria-invalid="true" @enderror>
            @error('end_at')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="duration_minutes">Durasi (menit) <span aria-hidden="true">*</span></label>
            <input id="duration_minutes" type="number" name="duration_minutes" min="1"
                value="{{ old('duration_minutes', $tryout->duration_minutes ?? '') }}" required
                @error('duration_minutes') aria-invalid="true" @enderror>
            <small class="field-hint">Batas waktu pengerjaan untuk setiap peserta.</small>
            @error('duration_minutes')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field form-field-full">
            <label for="class_room_ids">Kelas Peserta <span aria-hidden="true">*</span></label>
            @php($selectedClassRooms = old('class_room_ids', isset($tryout) ? $tryout->classRooms->pluck('id')->all() : []))
            <select id="class_room_ids" name="class_room_ids[]" multiple required size="5"
                @error('class_room_ids') aria-invalid="true" @enderror>
                @foreach ($classRooms as $classRoom)
                    <option value="{{ $classRoom->id }}" @selected(in_array($classRoom->id, array_map('intval', $selectedClassRooms), true))>{{ $classRoom->code }} —
                        {{ $classRoom->name }}</option>
                @endforeach
            </select>
            <small class="field-hint">Pilih minimal satu kelas. Gunakan Ctrl atau Cmd untuk memilih lebih dari satu
                kelas.</small>
            @error('class_room_ids')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
