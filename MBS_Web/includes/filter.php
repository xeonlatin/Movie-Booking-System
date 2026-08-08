<script>
(function () {
    const searchInput   = document.getElementById('searchInput');
    const genreFilter   = document.getElementById('genreFilter');
    const languageFilter= document.getElementById('languageFilter');
    const statusFilter  = document.getElementById('statusFilter');
    const sortFilter    = document.getElementById('sortFilter');

    // Collect all cards AND remember their original DOM position
    const cards = Array.from(document.querySelectorAll('.movie-card')).map((card, i) => ({
        el:           card,
        originalIndex: i,
        title:        card.querySelector('h3')?.textContent.toLowerCase().trim() || '',
        genre: card.querySelector('.btn-favorite')?.dataset.genre?.toLowerCase() || '',
        status:       card.dataset.status || 'now-showing',
        rating:       parseFloat(card.dataset.rating) || 0,
        year:         parseInt(card.querySelector('.movie-meta span')?.textContent) || 0,
        language:     card.dataset.language?.toLowerCase() || 'english',
    }));

    // Find or create the "no results" message
    const grids = Array.from(document.querySelectorAll('.movie-grid, #moviesGrid'));
    let noResults = document.getElementById('noResultsMsg');
    if (!noResults) {
        noResults = document.createElement('div');
        noResults.id = 'noResultsMsg';
        noResults.style.cssText = 'display:none;text-align:center;padding:60px 20px;color:#888;font-size:1.1rem;width:100%;';
        noResults.innerHTML = '<i class="fas fa-film" style="font-size:3rem;margin-bottom:16px;display:block;color:#444;"></i>No movies match your search.';
        grids[grids.length - 1]?.after(noResults);
    }

    function filterAndSort() {
        const search   = searchInput?.value.toLowerCase().trim() || '';
        const genre    = genreFilter?.value.toLowerCase() || '';
        const language = languageFilter?.value.toLowerCase() || '';
        const status   = statusFilter?.value || 'all';
        const sort     = sortFilter?.value || 'popular';

        // ── Filter ──────────────────────────────────────────
        const visible = cards.filter(({ el, title, genre: g, status: s, language: l }) => {
            const matchSearch   = !search   || title.includes(search);
            const matchGenre    = !genre    || g === genre;
            const matchLanguage = !language || l === language;
            const matchStatus   = status === 'all'
                                || s === status
                                || (status === 'now-showing' && s !== 'coming-soon');

            const show = matchSearch && matchGenre && matchLanguage && matchStatus;
            el.style.display = show ? '' : 'none';
            return show;
        });

        // ── No results message ───────────────────────────────
        noResults.style.display = visible.length === 0 ? 'block' : 'none';

        // ── Sort ─────────────────────────────────────────────
        visible.sort((a, b) => {
            switch (sort) {
                case 'rating':  return b.rating - a.rating;
                case 'newest':  return b.year   - a.year;
                case 'name':    return a.title.localeCompare(b.title);
                default:        return a.originalIndex - b.originalIndex; // popular = original order
            }
        });

        // Reattach sorted cards — works across multiple grids
        visible.forEach(({ el }) => el.parentElement.appendChild(el));
    }

    // ── Event listeners ──────────────────────────────────────
    [searchInput, genreFilter, languageFilter, statusFilter, sortFilter]
        .forEach(el => el?.addEventListener(
            el === searchInput ? 'input' : 'change',
            filterAndSort
        ));

    filterAndSort();
})();
</script>