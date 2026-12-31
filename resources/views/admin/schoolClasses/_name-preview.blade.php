<script>
    document.addEventListener('DOMContentLoaded', function () {
        const course = document.getElementById('course_id');
        const classLevel = document.getElementById('class_level_id');
        const academicYear = document.getElementById('academic_year_id');
        const periodInputs = document.querySelectorAll('input[name="period"]');
        const className = document.getElementById('className');
        const errorMessage = document.getElementById('classNameError');
        const previewUrl = @json(route('schoolClasses.previewName'));
        const schoolClassId = className.dataset.schoolClassId;
        let currentRequest = 0;

        async function updateClassName() {
            const selectedPeriod = document.querySelector('input[name="period"]:checked');
            const requestId = ++currentRequest;

            if (!course.value || !classLevel.value || !academicYear.value || !selectedPeriod) {
                className.value = '';
                errorMessage.textContent = '';
                return;
            }

            const parameters = new URLSearchParams({
                course_id: course.value,
                class_level_id: classLevel.value,
                academic_year_id: academicYear.value,
                period: selectedPeriod.value
            });

            if (schoolClassId) {
                parameters.set('school_class_id', schoolClassId);
            }

            try {
                const response = await fetch(`${previewUrl}?${parameters.toString()}`, {
                    headers: { Accept: 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('A pré-visualização da turma não foi gerada.');
                }

                const result = await response.json();

                if (requestId !== currentRequest) {
                    return;
                }

                className.value = result.className;
                errorMessage.textContent = '';
            } catch (error) {
                if (requestId !== currentRequest) {
                    return;
                }

                className.value = '';
                errorMessage.textContent = 'Não foi possível gerar o nome da turma. Tente novamente.';
                console.error(error);
            }
        }

        [course, classLevel, academicYear].forEach(function (field) {
            field.addEventListener('change', updateClassName);
        });
        periodInputs.forEach(function (field) {
            field.addEventListener('change', updateClassName);
        });
        updateClassName();
    });
</script>
