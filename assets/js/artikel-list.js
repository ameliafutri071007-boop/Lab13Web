(() => {
    const apiUrl = '/lab10_php_oop/api/artikel-list.php';
    const tbody = document.getElementById('daftarArtikel');
    const searchInput = document.getElementById('searchArtikel');
    const status = document.getElementById('statusArtikel');
    const pagination = document.getElementById('paginationArtikel');

    if (!tbody || !searchInput || !status || !pagination) return;

    let currentPage = 1;
    let currentSearch = '';
    let debounceTimer = null;
    let activeController = null;

    const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[char]));

    async function loadArticles(page = 1) {
        currentPage = page;
        if (activeController) activeController.abort();
        activeController = new AbortController();
        status.textContent = 'Memuat data artikel...';
        tbody.innerHTML = '<tr><td colspan="5">Memuat data...</td></tr>';

        try {
            const params = new URLSearchParams({ page: String(page), search: currentSearch });
            const response = await fetch(`${apiUrl}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
                signal: activeController.signal
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            const rows = result.data;
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="5">Artikel tidak ditemukan.</td></tr>';
            } else {
                tbody.innerHTML = rows.map((item, index) => `
                    <tr>
                        <td>${((result.pagination.page - 1) * result.pagination.per_page) + index + 1}</td>
                        <td>${escapeHTML(item.judul)}</td>
                        <td>${escapeHTML(item.isi)}</td>
                        <td>${escapeHTML(item.created_at || '-')}</td>
                        <td>
                            <a href="/lab10_php_oop/artikel/ubah?id=${encodeURIComponent(item.id)}">Ubah</a>
                            <button type="button" data-delete-id="${Number(item.id)}">Hapus</button>
                        </td>
                    </tr>`).join('');
            }

            status.textContent = `Menampilkan ${rows.length} dari ${result.pagination.total} artikel.`;
            renderPagination(result.pagination);
        } catch (error) {
            if (error.name === 'AbortError') return;
            tbody.innerHTML = '<tr><td colspan="5">Gagal memuat data artikel.</td></tr>';
            status.textContent = `Terjadi kesalahan: ${error.message}`;
            pagination.innerHTML = '';
        }
    }

    function renderPagination(info) {
        pagination.innerHTML = '';
        const addButton = (label, page, disabled, active = false) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled;
            if (active) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => loadArticles(page));
            pagination.appendChild(button);
        };
        addButton('Sebelumnya', info.page - 1, info.page <= 1);
        for (let page = 1; page <= info.total_pages; page++) {
            addButton(String(page), page, page === info.page, page === info.page);
        }
        addButton('Berikutnya', info.page + 1, info.page >= info.total_pages);
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            currentSearch = searchInput.value.trim();
            loadArticles(1);
        }, 350);
    });

    tbody.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-delete-id]');
        if (!button) return;
        const id = button.dataset.deleteId;
        if (!window.confirm('Yakin ingin menghapus artikel ini?')) return;

        const body = new URLSearchParams({ action: 'delete', id });
        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
                body
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Gagal menghapus artikel.');
            status.textContent = result.message;
            loadArticles(currentPage);
        } catch (error) {
            status.textContent = error.message;
        }
    });

    loadArticles(1);
})();
