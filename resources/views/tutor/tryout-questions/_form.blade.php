@php
    $optionValues = isset($question) ? $question->options->keyBy('option_label') : collect();
    $correctLabel = old('correct_option', $optionValues->firstWhere('is_correct', true)?->option_label ?? 'A');
@endphp

<div class="form-section">
    <h2 class="form-section-title">Informasi Soal</h2>

    <div class="form-grid">
        <div class="form-field form-field-full">
            <label for="question_text">Pertanyaan <span aria-hidden="true">*</span></label>
            <textarea id="question_text" name="question_text" rows="5" required
                @error('question_text') aria-invalid="true" @enderror>{{ old('question_text', $question->question_text ?? '') }}</textarea>
            @error('question_text')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="points">Bobot Nilai <span aria-hidden="true">*</span></label>
            <input id="points" type="number" min="1" name="points"
                value="{{ old('points', $question->points ?? 1) }}" required
                @error('points') aria-invalid="true" @enderror>
            @error('points')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-field">
            <label for="order_number">Urutan Soal <span aria-hidden="true">*</span></label>
            <input id="order_number" type="number" min="1" name="order_number"
                value="{{ old('order_number', $question->order_number ?? $tryout->questions()->max('order_number') + 1) }}"
                required @error('order_number') aria-invalid="true" @enderror>
            @error('order_number')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section-title">Pilihan Jawaban</h2>
    <p class="field-hint">Isi seluruh pilihan jawaban dan tandai satu jawaban yang benar.</p>

    <div class="form-grid">
        @foreach (['A', 'B', 'C', 'D'] as $optionIndex => $label)
            @php($option = $optionValues->get($label))
            <div class="form-field">
                <label for="option_{{ $label }}">Pilihan {{ $label }} <span
                        aria-hidden="true">*</span></label>
                <input type="hidden" name="options[{{ $optionIndex }}][option_label]" value="{{ $label }}">
                <input id="option_{{ $label }}" name="options[{{ $optionIndex }}][option_text]"
                    value="{{ old("options.{$optionIndex}.option_text", $option?->option_text) }}" required
                    @error("options.{$optionIndex}.option_text") aria-invalid="true" @enderror>
                <input type="hidden" name="options[{{ $optionIndex }}][order_number]"
                    value="{{ $optionIndex + 1 }}">
                <input type="hidden" name="options[{{ $optionIndex }}][is_correct]" value="0">

                <label class="radio-option" for="correct_{{ $label }}">
                    <input type="radio" name="correct_option" value="{{ $label }}"
                        id="correct_{{ $label }}" @checked($correctLabel === $label)>
                    <span>Tandai sebagai jawaban benar</span>
                </label>

                @error("options.{$optionIndex}.option_text")
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        @endforeach
    </div>

    @error('correct_option')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<script>
    document.querySelectorAll('input[name="correct_option"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('input[name$="[is_correct]"]').forEach((input) => input.value =
                '0');
            document.querySelector(
                `input[name="options[${radio.value.charCodeAt(0) - 65}][is_correct]"]`).value = '1';
        });
    });
    document.querySelector('input[name="correct_option"]:checked')?.dispatchEvent(new Event('change'));
</script>
