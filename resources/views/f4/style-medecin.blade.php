<style>
    @font-face { font-family: 'Albert Sans'; font-weight: 400; font-display: swap; src: url('/fonts/albert-sans-400.woff2') format('woff2'); }
    @font-face { font-family: 'Albert Sans'; font-weight: 600; font-display: swap; src: url('/fonts/albert-sans-600.woff2') format('woff2'); }
    @font-face { font-family: 'Albert Sans'; font-weight: 700; font-display: swap; src: url('/fonts/albert-sans-700.woff2') format('woff2'); }
    @font-face { font-family: 'Newsreader'; font-weight: 600; font-display: swap; src: url('/fonts/newsreader-600.woff2') format('woff2'); }
    :root { --font-body: 'Albert Sans', system-ui, sans-serif; --font: var(--font-body); }
    body.app-body { background: #f2f7fc radial-gradient(60rem 24rem at 100% 0, #cbe0f5, transparent 70%) no-repeat !important; }
    .app-shell, .app-main { background: transparent !important; }
    .app-main h1, .app-main h2, .app-main h3 { font-family: 'Newsreader', Georgia, serif; font-weight: 600; color: #1e3a5f; }
    .app-sidebar--light .brand { gap: .55rem; }
    .app-sidebar--light .brand__name { font-size: 1.02rem; font-weight: 700; white-space: nowrap; color: #1f4e8c; }
    .app-sidebar--light .brand__sub { font-size: .65rem; letter-spacing: .04em; white-space: nowrap; color: #1f4e8c; }
    .app-sidebar--light .brand__icon { color: #1f4e8c; }
    .mc-btn { display: inline-flex; align-items: center; justify-content: center; padding: .65rem 1.4rem; border: 1.5px solid #1f4e8c; border-radius: 999px; background: #fff; color: #1f4e8c; font: 700 .9rem/1.4 var(--font-body); text-decoration: none; cursor: pointer; }
    .mc-btn--plein { border-color: #2d6cbe; background: #2d6cbe; color: #fff; box-shadow: 0 8px 18px rgba(45, 108, 190, .3); }
    .mc-btn--discret { border-color: #8aa0b8; font-size: .85rem; padding: .5rem 1rem; }
    .mc-btn[aria-disabled='true'] { opacity: .45; cursor: not-allowed; box-shadow: none; }
    .mc-actions { display: flex; flex-wrap: wrap; gap: .65rem; align-items: center; }
    .mc-champ { display: grid; gap: .35rem; margin: 0 0 1rem; }
    .mc-champ label { font-weight: 700; font-size: .875rem; color: #1e3a5f; }
    .mc-champ input, .mc-champ select, .mc-champ textarea { width: 100%; box-sizing: border-box; padding: .75rem 1.15rem; border: 1.5px solid #8aa0b8; border-radius: 16px; background: #fff; color: #1e3a5f; font: inherit; resize: vertical; }
    .mc-note { padding: .9rem 1rem; border-radius: 14px; background: #e6f1f8; font-size: .875rem; margin: 0 0 1.1rem; }
    .app-content .card.mc-carte { margin: 0; align-content: start; border-radius: 24px; padding: 1.5rem; }
    .mc-carte h3 { margin: 0 0 .9rem; font-size: 1.3rem; }
</style>
