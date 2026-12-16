{{-- Ortak sayfalama: <div id="xxxPagination"></div> + renderPagination('xxxPagination', meta, sayfa => ...) --}}
<script>
/**
 * Laravel paginate() yanıtından sayfalama çubuğu çizer.
 * meta: { current_page, last_page, per_page, total, from, to }
 * 10 kayıt veya daha azsa (tek sayfa) hiçbir şey göstermez.
 */
function renderPagination(containerId, meta, onPage) {
    const box = document.getElementById(containerId);
    if (!box) return;

    if (!meta || meta.last_page <= 1) {
        box.innerHTML = '';
        return;
    }

    const cur  = meta.current_page;
    const last = meta.last_page;

    // 1 … 4 5 [6] 7 8 … 20 biçiminde gösterilecek sayfalar
    const shown = new Set([1, last]);
    for (let p = cur - 1; p <= cur + 1; p++) {
        if (p >= 1 && p <= last) shown.add(p);
    }
    const pages = [...shown].sort((a, b) => a - b);

    const base = 'inline-flex min-w-[2.25rem] items-center justify-center rounded-md border px-3 py-1.5 text-sm font-medium transition';
    const btn = (label, page, { active = false, disabled = false } = {}) => `
        <button type="button" data-page="${page}" ${disabled ? 'disabled' : ''}
            class="${base} ${active
                ? 'border-blue-600 bg-blue-600 text-white'
                : disabled
                    ? 'cursor-not-allowed border-gray-200 bg-gray-50 text-gray-300'
                    : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-100'}">
            ${label}
        </button>`;

    let html = btn('&laquo; Prev', cur - 1, { disabled: cur === 1 });

    let prev = 0;
    pages.forEach(p => {
        if (p - prev > 1) {
            html += `<span class="px-1 text-gray-400">…</span>`;
        }
        html += btn(p, p, { active: p === cur });
        prev = p;
    });

    html += btn('Next &raquo;', cur + 1, { disabled: cur === last });

    box.innerHTML = `
        <div class="flex flex-col items-center justify-between gap-3 px-1 pt-4 sm:flex-row">
            <p class="text-sm text-gray-500">Showing ${meta.from ?? 0}–${meta.to ?? 0} of ${meta.total}</p>
            <div class="flex flex-wrap items-center justify-center gap-1">${html}</div>
        </div>`;

    box.querySelectorAll('button[data-page]:not([disabled])').forEach(b => {
        b.addEventListener('click', () => onPage(parseInt(b.dataset.page, 10)));
    });
}
</script>