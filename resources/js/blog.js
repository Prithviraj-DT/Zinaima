(function () {
    let activeThumb = null;

    document.querySelectorAll('.blog-row').forEach(row => {
        const thumb    = row.querySelector('.blog-thumb');
        const thumbImg = row.querySelector('.blog-thumb-img');
        if (!thumb || !thumbImg) return;

        row.addEventListener('mouseenter', () => {
            if (activeThumb && activeThumb !== thumb) {
                activeThumb.style.zIndex = '60';
            }
            thumb.style.zIndex  = '61';
            thumb.style.opacity = '1';
            activeThumb = thumb;
        });

        row.addEventListener('mouseleave', () => {
            thumb.style.opacity = '0';
            setTimeout(() => { thumb.style.zIndex = '60'; }, 400);
        });
    });
})();
