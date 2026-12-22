(() => {
    const keywordInput = document.getElementById('keyword');
    const listContainer = document.getElementById('article-list');
    const paginationContainer = document.getElementById('pagination');
    const statusElement = document.getElementById('status');
    if (!keywordInput || !listContainer || !paginationContainer || !statusElement) return;

    let currentPage = 1;
    let debounceTimer = null;

    async function loadArticles(page = 1) {
        currentPage = page;
        const params = new URLSearchParams({ q: keywordInput.value.trim(), page: String(currentPage) });
        statusElement.textContent = 'Memuat data...';
        try {
            const response = await fetch(`api/artikel-list.php?${params}`);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Permintaan gagal');
            renderArticles(result.data);
            renderPagination(result.pagination);
            statusElement.textContent = `${result.pagination.total} data ditemukan.`;
        } catch (error) {
            listContainer.textContent = 'Data gagal dimuat.';
            paginationContainer.replaceChildren();
            statusElement.textContent = 'Terjadi kesalahan saat mengambil data. Periksa koneksi database/server.';
            console.error(error);
        }
    }

    function renderArticles(items) {
        listContainer.replaceChildren();
        if (items.length === 0) {
            listContainer.textContent = 'Data tidak ditemukan.';
            return;
        }
        items.forEach(item => {
            const article = document.createElement('article');
            const title = document.createElement('h3');
            const body = document.createElement('p');
            title.textContent = item.judul;
            body.textContent = item.isi;
            article.append(title, body);
            listContainer.append(article);
        });
    }

    function renderPagination(info) {
        paginationContainer.replaceChildren();
        if (info.total_pages <= 1) return;
        const prev = document.createElement('button');
        prev.textContent = 'Sebelumnya';
        prev.disabled = info.current_page <= 1;
        prev.addEventListener('click', () => loadArticles(info.current_page - 1));
        const label = document.createElement('span');
        label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;
        const next = document.createElement('button');
        next.textContent = 'Berikutnya';
        next.disabled = info.current_page >= info.total_pages;
        next.addEventListener('click', () => loadArticles(info.current_page + 1));
        paginationContainer.append(prev, label, next);
    }

    keywordInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadArticles(1), 350);
    });
    loadArticles(1);
})();
