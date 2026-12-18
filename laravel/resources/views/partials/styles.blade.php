    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;900&family=IBM+Plex+Mono:wght@400;500&family=Schibsted+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Golden-ratio palette from the brand indigo (H235 S70): main, accent (H - 137.5deg), light, dark. */
            --main: #353fb3;
            --accent: #87f248;
            --haze: #979bcf;
            --night: #141844;
            --night-deep: #0e1135;
            --paper: #f1eef8;
            --paper-line: #d9d3ea;
            --ink: #15122e;
            --ink-soft: #5d5880;
            --vip: #e0337e;
            --gold: #f0b134;
            --reg: #38b6c6;
            --error: #c4214f;
            --tier: var(--vip);

            --display: "Big Shoulders Display", "Arial Narrow", sans-serif;
            --body: "Schibsted Grotesk", system-ui, sans-serif;
            --mono: "IBM Plex Mono", ui-monospace, monospace;
        }

        * { box-sizing: border-box; }

        html { overflow-x: clip; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--night);
            color: var(--paper);
            font-family: var(--body);
            font-size: 16px;
            line-height: 1.5;
            overflow-x: clip;
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            padding: clamp(40px, 7vw, 88px) 24px 0;
            max-width: 1120px;
            margin: 0 auto;
            isolation: isolate;
        }

        .rings {
            position: absolute;
            z-index: -1;
            left: 0;
            top: 0;
            width: min(900px, 140vw);
            aspect-ratio: 1;
            transform: translate(-38%, -42%);
            border-radius: 50%;
            background: repeating-radial-gradient(circle, transparent 0 46px, rgba(154, 157, 214, 0.09) 46px 47px);
            mask-image: radial-gradient(circle, #000 30%, transparent 70%);
            -webkit-mask-image: radial-gradient(circle, #000 30%, transparent 70%);
            pointer-events: none;
        }

        .eyebrow {
            font-family: var(--mono);
            font-size: 13px;
            letter-spacing: 0.08em;
            color: var(--haze);
            margin: 0 0 18px;
        }

        .title {
            margin: 0;
            font-family: var(--display);
            font-weight: 900;
            text-transform: uppercase;
            line-height: 0.82;
            letter-spacing: 0.01em;
        }

        .title .word {
            display: block;
            font-size: clamp(4.5rem, 15vw, 11rem);
        }

        .echo {
            display: flex;
            align-items: baseline;
            gap: 0.12em;
            white-space: nowrap;
        }

        .echo span {
            font-size: clamp(4.5rem, 15vw, 11rem);
            color: transparent;
            -webkit-text-stroke: 2px var(--paper);
        }

        .echo span:first-child { color: var(--paper); -webkit-text-stroke: 0; }
        .echo span:nth-child(2) { opacity: 0.55; }
        .echo span:nth-child(3) { opacity: 0.28; }
        .echo span:nth-child(4) { opacity: 0.12; }

        .facts {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 32px;
            margin: 32px 0 0;
            padding: 0;
            list-style: none;
        }

        .facts li { display: flex; flex-direction: column; }

        .facts small {
            font-family: var(--mono);
            font-size: 12px;
            color: var(--haze);
        }

        .facts strong { font-size: 1.05rem; font-weight: 500; }

        /* ---------- Ticket ---------- */
        .wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 40px 24px 72px;
        }

        .ticket {
            display: grid;
            grid-template-columns: 1fr 300px;
            background: var(--paper);
            color: var(--ink);
            border-radius: 18px;
            box-shadow: 0 30px 60px -20px rgba(5, 6, 30, 0.7);
            overflow: hidden;
        }

        .ticket-main { padding: clamp(24px, 4vw, 44px); }

        .ticket-main h2 {
            margin: 0;
            font-family: var(--display);
            font-weight: 700;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            line-height: 1;
        }

        .lede { margin: 8px 0 28px; color: var(--ink-soft); }

        .notice {
            margin: 0 0 24px;
            padding: 14px 16px;
            border-radius: 10px;
            border-left: 4px solid currentColor;
            background: #fff;
        }

        .notice-success { color: #1d7a52; }
        .notice-error { color: var(--error); }
        .notice p, .notice ul { margin: 0; color: var(--ink); }
        .notice strong { display: block; margin-bottom: 2px; }
        .notice ul { padding-left: 18px; }

        fieldset { border: 0; margin: 0 0 28px; padding: 0; min-width: 0; }

        legend {
            padding: 0;
            margin-bottom: 14px;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--ink);
        }

        .label {
            display: block;
            margin-bottom: 8px;
            font-family: var(--mono);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.04em;
            color: var(--ink-soft);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .grid .wide { grid-column: 1 / -1; }

        input[type="text"], input[type="tel"], input[type="email"], input[type="number"], input[type="password"], select {
            width: 100%;
            padding: 12px 14px;
            font: inherit;
            color: var(--ink);
            background: #fff;
            border: 1.5px solid var(--paper-line);
            border-radius: 10px;
            transition: border-color 0.15s;
        }

        input::placeholder { color: #a7a2c0; }

        input:focus-visible, select:focus-visible {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(21, 18, 46, 0.12);
        }

        input[aria-invalid="true"], select[aria-invalid="true"] { border-color: var(--error); }

        .field-error { margin: 6px 0 0; font-size: 14px; color: var(--error); }

        /* Tier cards: each tier wears its wristband color */
        .tiers {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .tier { position: relative; display: block; cursor: pointer; }

        .tier input { position: absolute; opacity: 0; pointer-events: none; }

        .tier-card {
            display: block;
            height: 100%;
            padding: 16px 14px 14px;
            background: #fff;
            border: 1.5px solid var(--paper-line);
            border-top: 6px solid var(--band);
            border-radius: 10px;
            transition: border-color 0.15s, transform 0.15s;
        }

        .tier:hover .tier-card { transform: translateY(-2px); }
        .tier input:checked + .tier-card { border-color: var(--band); box-shadow: inset 0 0 0 1.5px var(--band); }
        .tier input:focus-visible + .tier-card { outline: 3px solid var(--ink); outline-offset: 2px; }

        .tier-name { display: block; font-weight: 700; }
        .tier-price { display: block; font-family: var(--mono); font-size: 14px; margin-top: 2px; }
        .tier-perk { display: block; font-size: 13px; color: var(--ink-soft); margin-top: 8px; line-height: 1.35; }

        .tier-vip { --band: var(--vip); }
        .tier-gold { --band: var(--gold); }
        .tier-reg { --band: var(--reg); }

        .submit {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 28px;
            font: inherit;
            font-weight: 700;
            color: var(--paper);
            background: var(--main);
            border: 0;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.15s;
        }

        .submit:hover { background: var(--night); }
        .submit:focus-visible { outline: 3px solid var(--tier); outline-offset: 3px; }

        /* ---------- Stub ---------- */
        .stub {
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 32px 26px 26px;
            background: var(--paper);
            border-left: 2px dashed var(--paper-line);
        }

        /* punched notches where the stub tears off */
        .stub::before, .stub::after {
            content: "";
            position: absolute;
            left: -15px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--night);
        }
        .stub::before { top: -14px; }
        .stub::after { bottom: -14px; }

        .band {
            height: 10px;
            border-radius: 99px;
            background: var(--tier);
            transition: background 0.25s;
        }

        .stub-tier {
            margin: 14px 0 0;
            font-family: var(--display);
            font-weight: 900;
            font-size: 2.2rem;
            line-height: 0.95;
            text-transform: uppercase;
        }

        .stub dl { margin: 22px 0 0; display: grid; gap: 12px; }
        .stub dt { font-family: var(--mono); font-size: 11px; color: var(--ink-soft); }
        .stub dd { margin: 0; font-weight: 500; overflow-wrap: anywhere; }

        .stub-cost {
            margin-top: 22px;
            padding-top: 14px;
            border-top: 1px solid var(--paper-line);
            font-size: 14px;
        }

        .stub-cost div { display: flex; justify-content: space-between; gap: 8px; color: var(--ink-soft); }
        .stub-cost .total { margin-top: 8px; color: var(--ink); font-weight: 700; font-size: 1.15rem; }
        .stub-cost span:last-child { font-family: var(--mono); }

        .barcode {
            margin-top: auto;
            padding-top: 24px;
        }

        .barcode-bars {
            height: 46px;
            background: repeating-linear-gradient(90deg,
                var(--ink) 0 2px, transparent 2px 4px, var(--ink) 4px 5px, transparent 5px 8px,
                var(--ink) 8px 11px, transparent 11px 12px, var(--ink) 12px 13px, transparent 13px 17px);
        }

        .barcode-code {
            display: block;
            margin-top: 6px;
            font-family: var(--mono);
            font-size: 12px;
            letter-spacing: 0.2em;
            text-align: center;
        }

        .flash { animation: flash 0.4s ease-out; }
        @keyframes flash { from { background: rgba(240, 177, 52, 0.35); } to { background: transparent; } }

        .footnote {
            margin: 20px 0 0;
            font-family: var(--mono);
            font-size: 12px;
            color: var(--haze);
        }

        /* ---------- Live feed (Supabase Realtime) ---------- */
        .live { margin-top: 48px; }

        .live h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 14px;
            font-family: var(--display);
            font-weight: 700;
            font-size: 1.6rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .live-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 0 4px rgba(135, 242, 72, 0.25);
        }

        .live-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; }

        .live-empty { color: var(--haze); font-family: var(--mono); font-size: 13px; }

        .live-item {
            display: grid;
            grid-template-columns: 6px 1fr auto auto;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border: 1px solid rgba(154, 157, 214, 0.22);
            border-radius: 10px;
        }

        .live-band { align-self: stretch; border-radius: 3px; background: var(--band); }
        .live-what { font-weight: 500; }
        .live-seat, .live-item time { font-family: var(--mono); font-size: 13px; color: var(--haze); }

        @media (max-width: 900px) {
            .ticket { grid-template-columns: 1fr; }
            .stub { border-left: 0; border-top: 2px dashed var(--paper-line); }
            .stub::before, .stub::after { top: -15px; bottom: auto; left: auto; }
            .stub::before { left: -14px; }
            .stub::after { right: -14px; }
        }

        @media (max-width: 600px) {
            .hero, .wrap { padding-left: 16px; padding-right: 16px; }
            .grid, .tiers { grid-template-columns: 1fr; }
            .echo span:nth-child(4) { display: none; }
            .submit { width: 100%; justify-content: center; }
        }

        @media (max-width: 600px) {
            .live-item { grid-template-columns: 6px 1fr auto; }
            .live-seat { grid-column: 2; grid-row: 2; }
        }

        @media (prefers-reduced-motion: no-preference) {
            .live-dot { animation: pulse 1.6s ease-in-out infinite; }
            .live-new { animation: arrive 0.5s ease-out both; }
            .rings { animation: ripple 2.4s ease-out both; }
            .echo span { animation: echo-in 0.7s ease-out both; }
            .echo span:nth-child(2) { animation-delay: 0.15s; }
            .echo span:nth-child(3) { animation-delay: 0.3s; }
            .echo span:nth-child(4) { animation-delay: 0.45s; }
        }

        @keyframes ripple { from { opacity: 0; transform: translate(-38%, -42%) scale(0.85); } }
        @keyframes pulse { 50% { box-shadow: 0 0 0 8px rgba(135, 242, 72, 0); } }
        @keyframes arrive { from { opacity: 0; transform: translateY(-8px); background: rgba(240, 177, 52, 0.2); } }
        @keyframes echo-in { from { opacity: 0; transform: translateX(-0.3em); } }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
        /* ---------- Account ---------- */
        /* ---------- Stage spotlight: a soft beam follows the pointer over the hero ---------- */
        .hero::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: 0 -40vw;
            mask-image: linear-gradient(#000 55%, transparent);
            -webkit-mask-image: linear-gradient(#000 55%, transparent);
            background:
                radial-gradient(260px circle at calc(40vw + var(--spot-x, 70%)) var(--spot-y, 35%), rgba(135, 242, 72, 0.16), transparent 70%),
                radial-gradient(520px circle at calc(40vw + var(--spot-x, 70%)) var(--spot-y, 35%), rgba(53, 63, 179, 0.45), transparent 70%);
            pointer-events: none;
        }

        .account { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; margin: 0 0 18px; font-family: var(--mono); font-size: 13px; color: var(--haze); }
        .account form { margin: 0; }
        .link-button { padding: 0; border: 0; background: none; color: var(--paper); font: inherit; text-decoration: underline; cursor: pointer; }
        .ticket.auth { grid-template-columns: 1fr; max-width: 480px; margin: 0 auto; }
        .auth .grid { grid-template-columns: 1fr; }
        .auth-switch { margin: 20px 0 0; color: var(--ink-soft); }
        .auth-switch a { color: var(--ink); font-weight: 700; }
    </style>
    <script>
        // Spotlight follows the pointer; reduced-motion and touch users keep the static beam.
        if (matchMedia('(prefers-reduced-motion: no-preference) and (hover: hover)').matches) {
            let frame = 0;
            addEventListener('pointermove', (event) => {
                cancelAnimationFrame(frame);
                frame = requestAnimationFrame(() => {
                    const hero = document.querySelector('.hero');
                    if (!hero) return;
                    const box = hero.getBoundingClientRect();
                    hero.style.setProperty('--spot-x', `${event.clientX - box.left}px`);
                    hero.style.setProperty('--spot-y', `${event.clientY - box.top}px`);
                });
            }, { passive: true });
        }
    </script>
