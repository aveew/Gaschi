@php
    $existingCourses = old('required_courses', $rule?->conditions['required_courses'] ?? [['course_id' => '', 'min_grade' => 'B']]);
    if ($existingCourses === []) {
        $existingCourses = [['course_id' => '', 'min_grade' => 'B']];
    }
    $existingInterests = array_map('intval', old('required_interests', $rule?->conditions['required_interests'] ?? []));
@endphp

<div class="flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <label for="recommendation_id" class="font-label text-label-sm uppercase text-light-on-surface-variant">
                TARGET REKOMENDASI (THEN)
            </label>
            <select id="recommendation_id" name="recommendation_id" required
                    class="w-full bg-light-surface-container-low border border-light-outline px-gutter-sm py-gutter-sm rounded-none font-title text-title-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">
                <option value="">-- PILIH KONSENTRASI --</option>
                @foreach ($recommendations as $rec)
                    <option value="{{ $rec->id }}" @selected((int) old('recommendation_id', $rule?->recommendation_id) === $rec->id)>
                        {{ $rec->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="cf_weight" class="font-label text-label-sm uppercase text-light-on-surface-variant">
                BOBOT CERTAINTY FACTOR (0.01 - 1.00)
            </label>
            <input type="number"
                   id="cf_weight"
                   name="cf_weight"
                   step="0.01"
                   min="0.01"
                   max="1"
                   value="{{ old('cf_weight', $rule?->cf_weight ?? 0.85) }}"
                   required
                   class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-label text-label-md text-light-on-surface tabular-nums focus:ring-0 focus:outline-none focus:border-vermilion">
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="description" class="font-label text-label-sm uppercase text-light-on-surface-variant">DESKRIPSI ATURAN (OPSIONAL)</label>
        <textarea id="description" name="description" rows="2"
                  placeholder="Kosongkan untuk generate deskripsi otomatis dari syarat mata kuliah & minat"
                  class="w-full bg-light-surface-container-low border border-light-outline p-gutter-sm rounded-none font-body text-body-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">{{ old('description', $rule?->description) }}</textarea>
    </div>

    {{-- Friendly Course Requirements Builder --}}
    <div class="p-gutter-md bg-light-surface-container-low border border-light-outline flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
            <div>
                <h2 class="font-label text-label-sm uppercase text-light-on-surface">SYARAT MATA KULIAH &amp; NILAI MINIMUM (IF)</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Pilih mata kuliah dan nilai minimum tanpa menulis JSON.</p>
            </div>
            <button type="button" id="add-course-row"
                    class="px-gutter-md py-gutter-xs bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                + TAMBAH MATA KULIAH
            </button>
        </div>

        <div id="course-rows-container" class="flex flex-col gap-gutter-sm">
            @foreach ($existingCourses as $idx => $row)
                <div class="course-row flex flex-col sm:flex-row gap-gutter-sm items-stretch sm:items-center">
                    <select name="required_courses[{{ $idx }}][course_id]"
                            class="flex-1 bg-light-surface border border-light-outline px-gutter-sm py-gutter-xs rounded-none font-body text-body-md text-light-on-surface">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((int) ($row['course_id'] ?? 0) === $course->id)>
                                {{ $course->code }} — {{ $course->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="required_courses[{{ $idx }}][min_grade]"
                            class="w-full sm:w-36 bg-light-surface border border-light-outline px-gutter-sm py-gutter-xs rounded-none font-label text-label-sm uppercase text-light-on-surface">
                        @foreach (['A', 'B', 'C', 'D'] as $grade)
                            <option value="{{ $grade }}" @selected(($row['min_grade'] ?? 'B') === $grade)>
                                MIN: {{ $grade }}
                            </option>
                        @endforeach
                    </select>

                    <button type="button"
                            onclick="this.closest('.course-row').remove()"
                            class="px-gutter-sm py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                        HAPUS
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Friendly Interests Checkboxes --}}
    <div class="p-gutter-md bg-light-surface-container-low border border-light-outline flex flex-col gap-gutter-sm">
        <div>
            <h2 class="font-label text-label-sm uppercase text-light-on-surface">SYARAT MINAT BIDANG (IF)</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Centang minat yang harus dipilih oleh mahasiswa.</p>
        </div>

        <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs">
            @foreach ($interests as $interest)
                <label class="cursor-pointer">
                    <input type="checkbox"
                           name="required_interests[]"
                           value="{{ $interest->id }}"
                           @checked(in_array($interest->id, $existingInterests, true))
                           class="sr-only peer">
                    <span class="inline-block px-gutter-md py-gutter-xs border border-light-outline rounded-none font-label text-label-sm uppercase bg-light-surface text-light-on-surface hover:bg-light-surface-container peer-checked:bg-vermilion peer-checked:text-on-vermilion transition-colors">
                        {{ $interest->name }}
                    </span>
                </label>
            @endforeach
        </div>
    </div>
</div>

<template id="course-row-template">
    <div class="course-row flex flex-col sm:flex-row gap-gutter-sm items-stretch sm:items-center">
        <select name="required_courses[__INDEX__][course_id]"
                class="flex-1 bg-light-surface border border-light-outline px-gutter-sm py-gutter-xs rounded-none font-body text-body-md text-light-on-surface">
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">{{ $course->code }} — {{ $course->name }}</option>
            @endforeach
        </select>

        <select name="required_courses[__INDEX__][min_grade]"
                class="w-full sm:w-36 bg-light-surface border border-light-outline px-gutter-sm py-gutter-xs rounded-none font-label text-label-sm uppercase text-light-on-surface">
            @foreach (['A', 'B', 'C', 'D'] as $grade)
                <option value="{{ $grade }}" @selected($grade === 'B')>MIN: {{ $grade }}</option>
            @endforeach
        </select>

        <button type="button"
                onclick="this.closest('.course-row').remove()"
                class="px-gutter-sm py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
            HAPUS
        </button>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('course-rows-container');
        const template = document.getElementById('course-row-template');
        const addBtn = document.getElementById('add-course-row');
        let nextIndex = {{ count($existingCourses) }};

        addBtn?.addEventListener('click', () => {
            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
            container.insertAdjacentHTML('beforeend', html);
        });
    });
</script>
