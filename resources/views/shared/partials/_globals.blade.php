{{-- ═══════════════════════════════════════════════════════
     Partial global : Loader de chargement uniquement.
     Le bouton Actualiser est placé dans l'en-tête de chaque page.
     Inclure via @include('shared.partials._globals') juste après <body>
     ═══════════════════════════════════════════════════════ --}}

{{-- ── Loader overlay ─────────────────────────────────── --}}
<div id="page-loader" style="
    position: fixed; inset: 0; z-index: 9999;
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(4px);
    display: flex; align-items: center; justify-content: center;
    transition: opacity 0.3s ease;
">
    <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
        <div style="
            width: 48px; height: 48px;
            border: 3px solid rgba(255,255,255,0.15);
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: g-spin 0.7s linear infinite;
        "></div>
        <p style="color: #94a3b8; font-size: 0.85rem; font-family: 'Inter', sans-serif;">Chargement…</p>
    </div>
</div>

<style>
    @keyframes g-spin { to { transform: rotate(360deg); } }
</style>

<script>
    (function () {
        var loader = document.getElementById('page-loader');
        function hideLoader() {
            if (!loader) return;
            loader.style.opacity = '0';
            loader.style.pointerEvents = 'none';
            setTimeout(function () { loader.style.display = 'none'; }, 350);
        }
        if (document.readyState === 'complete') {
            hideLoader();
        } else {
            window.addEventListener('load', hideLoader);
        }
        document.addEventListener('submit', function () {
            if (!loader) return;
            loader.style.display = 'flex';
            loader.style.opacity = '1';
            loader.style.pointerEvents = 'all';
        });
        document.addEventListener('click', function (e) {
            var link = e.target.closest('a[href]');
            if (!link) return;
            var href = link.getAttribute('href');
            
            // Exclure : ancres, javascript, nouvel onglet, attribut download ou URL de téléchargement
            if (!href || 
                href.startsWith('#') || 
                href.startsWith('javascript') || 
                link.target === '_blank' || 
                link.hasAttribute('download') ||
                href.toLowerCase().indexOf('download') !== -1 ||
                href.toLowerCase().indexOf('export') !== -1
            ) return;

            if (!loader) return;
            loader.style.display = 'flex';
            loader.style.opacity = '1';
            loader.style.pointerEvents = 'all';
        });
    })();
</script>
