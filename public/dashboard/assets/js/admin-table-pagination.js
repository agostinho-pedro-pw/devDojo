(function () {
    const pageSize = 10;

    function createControls(table) {
        const container = document.createElement('div');
        container.className = 'd-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 px-4 py-3 no-print';
        container.hidden = true;

        const summary = document.createElement('p');
        summary.className = 'text-muted mb-0 text-start';
        summary.setAttribute('aria-live', 'polite');
        container.appendChild(summary);

        const nav = document.createElement('nav');
        nav.setAttribute('aria-label', 'Paginação');
        const pagination = document.createElement('ul');
        pagination.className = 'pagination mb-0';

        const previousItem = document.createElement('li');
        previousItem.className = 'page-item';
        const previousButton = document.createElement('button');
        previousButton.type = 'button';
        previousButton.className = 'page-link';
        previousButton.textContent = 'Anterior';
        previousItem.appendChild(previousButton);

        const nextItem = document.createElement('li');
        nextItem.className = 'page-item';
        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'page-link';
        nextButton.textContent = 'Seguinte';
        nextItem.appendChild(nextButton);

        pagination.append(previousItem, nextItem);
        nav.appendChild(pagination);
        container.appendChild(nav);

        const tableContainer = table.closest('.table-responsive') || table;
        tableContainer.insertAdjacentElement('afterend', container);

        return {
            container,
            summary,
            previousButton,
            previousItem,
            nextButton,
            nextItem,
        };
    }

    function initializeClientTable(table) {
        const body = table.tBodies[0];
        if (!body) {
            return;
        }

        const emptyRow = table.dataset.paginationEmpty
            ? table.querySelector(table.dataset.paginationEmpty)
            : null;
        const rows = Array.from(body.rows).filter((row) => row !== emptyRow);
        const searchInput = table.dataset.searchInput
            ? document.querySelector(table.dataset.searchInput)
            : null;
        const controls = createControls(table);
        let currentPage = 1;
        let filteredRows = rows;

        function render() {
            const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstIndex = (currentPage - 1) * pageSize;
            const visibleRows = new Set(filteredRows.slice(firstIndex, firstIndex + pageSize));

            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });

            if (emptyRow) {
                emptyRow.hidden = filteredRows.length !== 0;
            }

            const total = filteredRows.length;
            controls.container.hidden = total <= pageSize;
            if (total > pageSize) {
                controls.summary.textContent = `Mostrando ${Math.min(firstIndex + pageSize, total)} de ${total}`;
            }

            controls.previousButton.disabled = currentPage === 1;
            controls.previousItem.classList.toggle('disabled', currentPage === 1);
            controls.nextButton.disabled = currentPage === pageCount;
            controls.nextItem.classList.toggle('disabled', currentPage === pageCount);
        }

        function applyFilters() {
            const searchTerm = searchInput ? searchInput.value.trim().toLocaleLowerCase() : '';
            filteredRows = rows.filter((row) => {
                const searchableText = Array.from(row.cells)
                    .slice(0, -1)
                    .map((cell) => cell.textContent)
                    .join(' ')
                    .toLocaleLowerCase();

                return searchableText.includes(searchTerm);
            });
            currentPage = 1;
            render();
        }

        controls.previousButton.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                render();
            }
        });

        controls.nextButton.addEventListener('click', () => {
            if (currentPage < Math.ceil(filteredRows.length / pageSize)) {
                currentPage++;
                render();
            }
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
            searchInput.addEventListener('change', applyFilters);
        }

        applyFilters();
    }

    function initializeBootstrapTable(table) {
        if (!window.jQuery || !window.jQuery.fn.bootstrapTable) {
            return;
        }

        const $table = window.jQuery(table);
        const controls = createControls(table);

        function render() {
            const options = $table.bootstrapTable('getOptions');
            const total = options.totalRows;
            const currentPage = options.pageNumber;
            const size = options.pageSize;
            const pageCount = Math.max(1, Math.ceil(total / size));
            const firstIndex = (currentPage - 1) * size;

            const plugin = table.closest('.bootstrap-table');
            if (plugin) {
                plugin.classList.add('admin-pagination-managed');
                const pagination = plugin.querySelector('.fixed-table-pagination');
                if (pagination && controls.container.previousElementSibling !== pagination) {
                    pagination.insertAdjacentElement('afterend', controls.container);
                }
            }

            controls.container.hidden = total <= size;
            if (total > size) {
                controls.summary.textContent = `Mostrando ${Math.min(firstIndex + size, total)} de ${total}`;
            }

            controls.previousButton.disabled = currentPage === 1;
            controls.previousItem.classList.toggle('disabled', currentPage === 1);
            controls.nextButton.disabled = currentPage >= pageCount;
            controls.nextItem.classList.toggle('disabled', currentPage >= pageCount);
        }

        controls.previousButton.addEventListener('click', () => $table.bootstrapTable('prev'));
        controls.nextButton.addEventListener('click', () => $table.bootstrapTable('next'));

        $table.on('post-body.bs.table page-change.bs.table search.bs.table column-search.bs.table', function (event) {
            if (event.type === 'search' || event.type === 'column-search') {
                $table.bootstrapTable('selectPage', 1);
            }
            render();
        });
    }

    const style = document.createElement('style');
    style.textContent = '.admin-pagination-managed .fixed-table-pagination .pagination, .admin-pagination-managed .fixed-table-pagination .pagination-detail, .admin-pagination-managed .fixed-table-pagination .page-list { display: none !important; }';
    document.head.appendChild(style);

    document.querySelectorAll('table[data-admin-client-pagination]').forEach(initializeClientTable);
    document.querySelectorAll('table[data-admin-bootstrap-pagination]').forEach(initializeBootstrapTable);
})();
