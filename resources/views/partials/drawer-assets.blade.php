{{-- Mobile helper for sidebar pages (admin + staff): top bar with a menu button, and a slide-in sidebar. --}}
<style>
    .app-topbar{display:none}
    .app-overlay{display:none}

    @media (max-width: 767px) {
        .app-topbar{display:flex;position:fixed;top:0;left:0;right:0;height:56px;z-index:40;align-items:center;gap:.75rem;padding:0 1rem;background:#111111;border-bottom:1px solid #1f2937}
        .app-topbar button{width:40px;height:40px;display:flex;align-items:center;justify-content:center;border-radius:.5rem;background:#1a1a1a;border:1px solid #2a2a2a;color:#fff}
        .app-aside{position:fixed !important;top:0;bottom:0;left:0;z-index:60 !important;width:16rem;max-width:85vw;transform:translateX(-100%);transition:transform .25s ease}
        .app-aside.open{transform:translateX(0)}
        .app-overlay.open{display:block;position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:50}

        /* page content */
        main{padding-top:56px}
        main table{display:block;max-width:100%;overflow-x:auto;white-space:nowrap}
        main .flex.justify-between{flex-wrap:wrap;gap:.75rem}
        main .p-8{padding:1rem}
        main .py-10{padding-top:1.5rem;padding-bottom:1.5rem}
    }
</style>

<div class="app-topbar">
    <button type="button" onclick="toggleDrawer()" aria-label="Open menu">
        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <span style="font-weight:900;font-size:18px;color:#f97316">{{ \App\Models\Setting::get('site_name', 'RentHUB') }}</span>
    <span style="margin-left:auto;font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:#6b7280;font-weight:700">{{ $panel ?? '' }}</span>
</div>
<div id="appOverlay" class="app-overlay" onclick="toggleDrawer(false)"></div>

<script>
    function toggleDrawer(force) {
        var aside = document.getElementById('appSidebar');
        var overlay = document.getElementById('appOverlay');
        var open = (typeof force === 'boolean') ? force : !aside.classList.contains('open');
        aside.classList.toggle('open', open);
        overlay.classList.toggle('open', open);
    }
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#appSidebar a').forEach(function (a) {
            a.addEventListener('click', function () { toggleDrawer(false); });
        });
    });
</script>
