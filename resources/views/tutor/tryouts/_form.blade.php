<div class="form-section">
    <h2 class="form-section-title">Informasi Try Out</h2>

    <div class="form-grid">
        <div class="form-field form-field-full">
            <label for="title">Judul Try Out <span aria-hidden="true">*</span></label>
            <input id="title" name="title" value="{{ old('title', $tryout->title ?? '') }}" maxlength="255" required
                @error('title') aria-invalid="true" @enderror>
            @error('title')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field form-field-full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4" @error('description') aria-invalid="true" @enderror>{{ old('description', $tryout->description ?? '') }}</textarea>
            @error('description')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="subject_id">Mata Pelajaran <span aria-hidden="true">*</span></label>
            <select id="subject_id" name="subject_id" required @error('subject_id') aria-invalid="true" @enderror>
                <option value="">Pilih mata pelajaran</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((string) old('subject_id', $tryout->subject_id ?? '') === (string) $subject->id)>
                        {{ $subject->code }} — {{ $subject->name }}
                    </option>
                @endforeach
            </select>
            @error('subject_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="duration_minutes">Durasi <span aria-hidden="true">*</span></label>
            <input id="duration_minutes" type="number" min="1" name="duration_minutes"
                value="{{ old('duration_minutes', $tryout->duration_minutes ?? '') }}" required
                @error('duration_minutes') aria-invalid="true" @enderror>
            <small class="field-hint">Durasi pengerjaan dalam menit.</small>
            @error('duration_minutes')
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

        <div class="form-field form-field-full">
            <label for="class_room_ids">Kelas Peserta <span aria-hidden="true">*</span></label>
            @php($selectedClassRooms = old('class_room_ids', isset($tryout) ? $tryout->classRooms->pluck('id')->all() : []))
            <select id="class_room_ids" name="class_room_ids[]" multiple size="5" required
                @error('class_room_ids') aria-invalid="true" @enderror>
                @foreach ($classRooms as $classRoom)
                    <option value="{{ $classRoom->id }}" @selected(in_array($classRoom->id, array_map('intval', $selectedClassRooms), true))>
                        {{ $classRoom->code }} — {{ $classRoom->name }}
                    </option>
                @endforeach
            </select>
            <small class="field-hint">Pilih minimal satu kelas yang memiliki jadwal aktif Anda.</small>
            @error('class_room_ids')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
