<script>
    document.querySelectorAll('a[data-pdf-filters]').forEach(function (link) {
        const filters = JSON.parse(link.dataset.pdfFilters);

        function updatePdfLink() {
            const url = new URL(link.href, window.location.origin);
            url.searchParams.delete('page');

            Object.entries(filters).forEach(function ([parameter, selector]) {
                const control = document.querySelector(selector);
                if (!control) {
                    return;
                }

                const value = control.value;
                if (value === '') {
                    url.searchParams.delete(parameter);
                } else {
                    url.searchParams.set(parameter, value);
                }
            });

            link.href = url.toString();
        }

        Object.values(filters).forEach(function (selector) {
            const control = document.querySelector(selector);
            if (control) {
                control.addEventListener('input', updatePdfLink);
                control.addEventListener('change', updatePdfLink);
            }
        });

        link.addEventListener('click', updatePdfLink);
        updatePdfLink();
    });
</script>
