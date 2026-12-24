@php
    $selectedProfessorId = old('professor_id', $teachingAssignment->professor_id ?? '');
    $selectedProfessor = $professors->firstWhere('id', $selectedProfessorId);
    $selectedSchoolClassId = old('school_class_id', $teachingAssignment->school_class_id ?? '');
    $selectedAcademicYearId = old('academic_year_id', $teachingAssignment->academic_year_id ?? '');
    $isEditing = isset($teachingAssignment);
@endphp

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $isEditing ? route('teachingAssignments.update', $teachingAssignment) : route('teachingAssignments.store') }}"
    method="POST">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="school_class_id" class="form-label">Turma</label>
            <select name="school_class_id" id="school_class_id" class="form-select" required>
                <option value="">Selecione...</option>
                @foreach ($schoolClasses as $schoolClass)
                    <option value="{{ $schoolClass->id }}"
                        data-subject-ids="{{ implode(',', $curricularSubjectsByClass[$schoolClass->course_id . ':' . $schoolClass->class_level_id] ?? []) }}"
                        @selected((string) $selectedSchoolClassId === (string) $schoolClass->id)>
                        {{ $schoolClass->className }} — {{ $schoolClass->course->courseName }}
                        ({{ $schoolClass->classLevel?->classLevelName ?? 'Sem classe' }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="professor_id" class="form-label">Professor</label>
            <select name="professor_id" id="professor_id" class="form-select" required disabled>
                <option value="">Selecione...</option>
                @foreach ($professors as $professor)
                    <option value="{{ $professor->id }}" data-subject-id="{{ $professor->subject_id }}"
                        data-subject-name="{{ $professor->subject->name }}"
                        @selected((string) $selectedProfessorId === (string) $professor->id)>
                        {{ $professor->fullName }} — {{ $professor->subject->name }}
                    </option>
                @endforeach
            </select>
            <small id="professorHelp" class="form-text text-muted">Escolha primeiro uma turma.</small>
        </div>
        <div class="col-md-6">
            <label for="subject_name" class="form-label">Disciplina do professor</label>
            <input type="text" id="subject_name" class="form-control"
                value="{{ $selectedProfessor?->subject?->name ?? '' }}" readonly>
        </div>
        <div class="col-md-6">
            <label for="academic_year_id" class="form-label">Ano letivo</label>
            <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                <option value="">Selecione...</option>
                @foreach ($academicYears as $academicYear)
                    <option value="{{ $academicYear->id }}"
                        @selected((string) $selectedAcademicYearId === (string) $academicYear->id)>
                        {{ $academicYear->designation }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                {{ $isEditing ? 'Guardar alterações' : 'Guardar atribuição' }}
            </button>
            <a href="{{ route('teachingAssignments.index') }}" class="btn btn-light">Cancelar</a>
        </div>
    </div>
</form>

<script>
    // Mostra apenas professores cuja disciplina existe no plano da turma escolhida.
    const schoolClassSelect = document.getElementById('school_class_id');
    const professorSelect = document.getElementById('professor_id');
    const subjectNameInput = document.getElementById('subject_name');
    const professorHelp = document.getElementById('professorHelp');

    function filterProfessors() {
        const classOption = schoolClassSelect.options[schoolClassSelect.selectedIndex];
        const subjectIds = classOption && classOption.dataset.subjectIds
            ? classOption.dataset.subjectIds.split(',')
            : [];
        let visibleProfessors = 0;

        Array.from(professorSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const isAvailable = subjectIds.includes(option.dataset.subjectId);
            option.hidden = !isAvailable;
            option.disabled = !isAvailable;

            if (isAvailable) {
                visibleProfessors++;
            }
        });

        professorSelect.disabled = !classOption || !classOption.value;

        if (professorSelect.selectedOptions.length > 0 && professorSelect.selectedOptions[0].hidden) {
            professorSelect.value = '';
        }

        professorHelp.textContent = visibleProfessors > 0
            ? 'Só são apresentados professores ativos com disciplina no plano da turma.'
            : 'Não há professores elegíveis para esta turma.';
        subjectNameInput.value = professorSelect.selectedOptions[0]?.dataset.subjectName || '';
    }

    schoolClassSelect.addEventListener('change', filterProfessors);
    professorSelect.addEventListener('change', filterProfessors);
    filterProfessors();
</script>
