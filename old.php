<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gift Sunday Abeng — Full Stack Developer | IBM & Luzoma Micro Systems Certified</title>
    <meta name="title" content="Gift Sunday Abeng — Full Stack Developer | IBM & Luzoma Certified">
    <meta name="description"
        content="Gift Sunday Abeng is an IBM Certified Full Stack Developer based in Port Harcourt, Nigeria. Also certified with Luzoma Micro Systems. He builds live production systems including marketplaces, recruitment portals, and institutional websites.">
    <meta name="keywords"
        content="Full Stack Developer, Port Harcourt, Nigeria, IBM Certified, Luzoma Micro Systems Certified, Web Developer, PHP, React, MySQL, JavaScript, Gift Sunday Abeng">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="author" content="Gift Sunday Abeng">
    <link rel="canonical" href="https://gift-dev.netlify.app/">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://gift-dev.netlify.app/">
    <meta property="og:title" content="Gift Sunday Abeng — Full Stack Developer | IBM & Luzoma Certified">
    <meta property="og:description"
        content="Gift Sunday Abeng is an IBM Certified Full Stack Developer, also certified with Luzoma Micro Systems. He builds live production systems including marketplaces, recruitment portals, and institutional websites.">
    <meta property="og:image" content="gift.png">
    
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://gift-dev.netlify.app/">
    <meta property="twitter:title" content="Gift Sunday Abeng — Full Stack Developer | IBM & Luzoma Certified">
    <meta property="twitter:description"
        content="Gift Sunday Abeng is an IBM Certified Full Stack Developer, also certified with Luzoma Micro Systems. He builds live production systems including marketplaces, recruitment portals, and institutional websites.">
    <meta property="twitter:image" content="gift.png">
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap');

    :root {
        --ink: oklch(0.19 0.03 264.45);
        --surface: oklch(0.235 0.028 264.45);
        --surface-2: oklch(0.29 0.03 264.45);
        --line: oklch(1 0 0 / 10%);
        --line-2: oklch(1 0 0 / 18%);
        --live: oklch(0.72 0.15 161.89);
        --live-dim: oklch(0.72 0.15 161.89 / 15%);
        --paper: oklch(0.95 0.01 264);
        --muted: oklch(0.68 0.02 264);
        --muted-2: oklch(0.52 0.02 264);
    }

    * {
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    ::selection {
        background: var(--live);
        color: var(--ink);
    }

    body {
        margin: 0;
        background: var(--ink);
        color: var(--paper);
        font-family: 'Inter', sans-serif;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    .mono {
        font-family: 'JetBrains Mono', monospace;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
            box-shadow: 0 0 0 0 var(--live-dim);
        }

        50% {
            opacity: .55;
            box-shadow: 0 0 0 6px transparent;
        }
    }

    .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--live);
        display: inline-block;
        animation: pulse 2.2s ease-in-out infinite;
        flex-shrink: 0;
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }
    }

    .cursor {
        display: inline-block;
        width: 7px;
        height: 15px;
        background: var(--live);
        animation: blink 1s step-end infinite;
        vertical-align: -2px;
        margin-left: 2px;
    }

    @keyframes fadeInOut {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .45;
        }
    }

    .pulse-cta {
        animation: fadeInOut 2.6s ease-in-out infinite;
    }

    /* ---------------- scroll reveal ---------------- */
    .reveal {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity .7s ease, transform .7s ease;
    }

    .reveal.in-view {
        opacity: 1;
        transform: translateY(0);
    }

    .reveal-stagger.in-view>* {
        opacity: 1;
        transform: translateY(0);
    }

    .reveal-stagger>* {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity .6s ease, transform .6s ease;
    }

    .reveal-stagger.in-view>*:nth-child(1) {
        transition-delay: .05s;
    }

    .reveal-stagger.in-view>*:nth-child(2) {
        transition-delay: .12s;
    }

    .reveal-stagger.in-view>*:nth-child(3) {
        transition-delay: .19s;
    }

    .reveal-stagger.in-view>*:nth-child(4) {
        transition-delay: .26s;
    }

    .reveal-stagger.in-view>*:nth-child(5) {
        transition-delay: .33s;
    }

    .reveal-stagger.in-view>*:nth-child(6) {
        transition-delay: .40s;
    }

    .reveal-stagger.in-view>*:nth-child(7) {
        transition-delay: .47s;
    }

    .reveal-stagger.in-view>*:nth-child(8) {
        transition-delay: .54s;
    }

    @media (prefers-reduced-motion: reduce) {

        .dot,
        .cursor,
        .pulse-cta {
            animation: none;
        }

        html {
            scroll-behavior: auto;
        }

        .reveal,
        .reveal-stagger>* {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }

    /* ---------------- topbar ---------------- */
    .topbar {
        position: sticky;
        top: 0;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 6vw;
        background: oklch(0.19 0.03 264.45 / 88%);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--line);
    }

    .logo {
        font-size: 14px;
        letter-spacing: .02em;
        font-weight: 600;
    }

    .logo span {
        color: var(--live);
    }

    .nav-links {
        display: flex;
        gap: 26px;
    }

    nav a {
        font-size: 13px;
        color: var(--muted);
        transition: color .2s ease;
    }

    nav a:hover {
        color: var(--paper);
    }

    .status-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11.5px;
        color: var(--muted);
        border: 1px solid var(--line-2);
        padding: 6px 12px;
        border-radius: 100px;
    }

    .status-chip b {
        color: var(--paper);
        font-weight: 600;
    }

    @media (max-width:820px) {
        .nav-links {
            display: none;
        }
    }

    /* ---------------- hero ---------------- */
    .hero {
        padding: 90px 6vw 0;
        position: relative;
        border-bottom: 1px solid var(--line);
        background-image:
            linear-gradient(var(--line) 1px, transparent 1px),
            linear-gradient(90deg, var(--line) 1px, transparent 1px);
        background-size: 64px 64px;
        background-position: center top;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 56px;
        align-items: center;
        max-width: 1180px;
        margin: 0 auto;
        padding-bottom: 70px;
    }

    @media (max-width:900px) {
        .hero-grid {
            grid-template-columns: 1fr;
            padding-bottom: 40px;
        }
    }

    .eyebrow {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12.5px;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--live);
        margin-bottom: 22px;
    }

    .eyebrow::before {
        content: "●";
        font-size: 8px;
    }

    h1.headline {
        font-family: 'Fraunces', serif;
        font-weight: 500;
        font-size: clamp(36px, 5.4vw, 62px);
        line-height: 1.07;
        letter-spacing: -0.015em;
        margin: 0 0 22px;
        max-width: 15ch;
    }

    h1.headline em {
        font-style: normal;
        color: var(--live);
    }

    .hero p.lede {
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        max-width: 56ch;
        margin: 0 0 32px;
    }

    .hero-ctas {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 38px;
    }

    .btn {
        font-size: 13.5px;
        font-weight: 600;
        padding: 13px 22px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all .2s ease;
        border: 1px solid transparent;
        cursor: pointer;
        font-family: inherit;
    }

    .btn.primary {
        background: var(--live);
        color: var(--ink);
    }

    .btn.primary:hover {
        background: oklch(0.78 0.15 161.89);
    }

    .btn.ghost {
        border-color: var(--line-2);
        color: var(--paper);
        background: transparent;
    }

    .btn.ghost:hover {
        border-color: var(--live);
        color: var(--live);
    }

    .social-row {
        display: flex;
        gap: 16px;
    }

    .social-row a {
        width: 38px;
        height: 38px;
        border: 1px solid var(--line-2);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--muted);
        font-size: 12px;
        transition: all .2s ease;
    }

    .social-row a:hover {
        border-color: var(--live);
        color: var(--live);
    }

    /* code / status panel */
    .code-panel {
        background: var(--surface);
        border: 1px solid var(--line-2);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 30px 60px -20px oklch(0.05 0.02 264 / 60%);
    }

    .code-head {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        border-bottom: 1px solid var(--line);
        background: var(--surface-2);
    }

    .code-head span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--line-2);
    }

    .code-head .file {
        margin-left: 8px;
        font-size: 11.5px;
        color: var(--muted-2);
    }

    .code-body {
        padding: 22px 20px;
        font-size: 12.8px;
        line-height: 1.85;
        color: var(--muted);
    }

    .code-body .k {
        color: var(--live);
    }

    .code-body .s {
        color: oklch(0.78 0.1 70);
    }

    .code-body .c {
        color: var(--muted-2);
    }

    /* learning progress bar (about section) */
    .progress-track {
        width: 100%;
        height: 6px;
        border-radius: 100px;
        background: var(--surface-2);
        overflow: hidden;
        margin-top: 10px;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 100px;
        background: var(--live);
        transition: width 1.4s cubic-bezier(.2, .8, .2, 1);
    }

    .in-view .progress-fill {
        width: 60%;
    }

    /* ---------------- stat strip ---------------- */
    .stat-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        border-bottom: 1px solid var(--line);
    }

    .stat {
        padding: 30px 6vw;
        border-right: 1px solid var(--line);
        border-top: 1px solid var(--line);
    }

    .stat:last-child {
        border-right: none;
    }

    .stat b {
        font-family: 'Fraunces', serif;
        font-size: 30px;
        font-weight: 500;
        display: block;
        color: var(--live);
    }

    .stat span {
        font-size: 12.5px;
        color: var(--muted);
        letter-spacing: .02em;
    }

    /* ---------------- section shell ---------------- */
    section {
        padding: 80px 6vw;
    }

    .section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 44px;
    }

    .section-tag {
        font-size: 12px;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--live);
        margin-bottom: 10px;
        display: block;
    }

    h2.section-title {
        font-family: 'Fraunces', serif;
        font-weight: 500;
        font-size: clamp(26px, 3.4vw, 38px);
        margin: 0;
        letter-spacing: -0.01em;
    }

    .section-note {
        font-size: 13px;
        color: var(--muted-2);
        max-width: 34ch;
        text-align: right;
    }

    @media (max-width:640px) {
        .section-note {
            text-align: left;
        }
    }

    /* ---------------- skills ---------------- */
    #skills {
        border-top: 1px solid var(--line);
        background: var(--surface);
    }

    .skills-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
    }

    .skill-group {
        background: var(--surface);
        padding: 26px 24px;
    }

    .skill-group h4 {
        margin: 0 0 16px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 12.5px;
        color: var(--live);
        font-weight: 500;
    }

    .skill-group h4::before {
        content: "> ";
        color: var(--muted-2);
    }

    .skill-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .skill-pill {
        font-size: 12px;
        padding: 7px 12px;
        border: 1px solid var(--line-2);
        border-radius: 100px;
        color: var(--paper);
    }

    /* ---------------- projects (status dashboard) ---------------- */
    #work {
        border-top: 1px solid var(--line);
    }

    .project-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
    }

    .p-card {
        background: var(--surface);
        padding: 28px 26px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        transition: background .2s ease;
    }

    .p-card:hover {
        background: var(--surface-2);
    }

    .p-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .p-status {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--live);
    }

    .p-url {
        font-size: 11px;
        color: var(--muted-2);
        max-width: 170px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .p-name {
        font-family: 'Fraunces', serif;
        font-size: 21px;
        font-weight: 500;
        margin: 0;
    }

    .p-desc {
        font-size: 13.5px;
        line-height: 1.65;
        color: var(--muted);
        margin: 0;
    }

    .p-features {
        margin: 0;
        padding-left: 16px;
        font-size: 12.3px;
        line-height: 1.9;
        color: var(--muted-2);
    }

    .p-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .tag {
        font-size: 10.5px;
        padding: 5px 9px;
        border: 1px solid var(--line-2);
        border-radius: 5px;
        color: var(--muted);
    }

    .p-visit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--paper);
        padding-top: 6px;
        border-top: 1px solid var(--line);
        margin-top: auto;
    }

    .p-visit:hover {
        color: var(--live);
    }

    .p-card.more {
        align-items: flex-start;
        justify-content: center;
        color: var(--muted-2);
    }

    .p-card.more .plus {
        width: 38px;
        height: 38px;
        border: 1px solid var(--line-2);
        border-radius: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
    }

    /* ---------------- services ---------------- */
    #services {
        border-top: 1px solid var(--line);
        background: var(--surface);
    }

    .service-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
    }

    .svc-card {
        background: var(--surface);
        padding: 26px 24px;
    }

    .svc-num {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        color: var(--live);
        margin-bottom: 14px;
        display: block;
    }

    .svc-card h4 {
        margin: 0 0 8px;
        font-family: 'Fraunces', serif;
        font-size: 17px;
        font-weight: 500;
    }

    .svc-card p {
        margin: 0;
        font-size: 13px;
        line-height: 1.65;
        color: var(--muted);
    }

    /* ---------------- about ---------------- */
    #about {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 60px;
        border-top: 1px solid var(--line);
    }

    @media (max-width:820px) {
        #about {
            grid-template-columns: 1fr;
        }
    }

    .about-text p {
        font-size: 15px;
        line-height: 1.75;
        color: var(--muted);
        max-width: 56ch;
    }

    .cert-strip {
        margin-top: 30px;
        padding: 18px 20px;
        border: 1px solid var(--line-2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .cert-strip .badge {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: var(--live-dim);
        color: var(--live);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 600;
        font-size: 13px;
        flex-shrink: 0;
    }

    .cert-strip b {
        display: block;
        font-size: 14px;
        font-weight: 600;
    }

    .cert-strip span {
        font-size: 12px;
        color: var(--muted-2);
    }

    /* ---------------- experience timeline ---------------- */
    #experience {
        border-top: 1px solid var(--line);
        background: var(--surface);
    }

    .timeline {
        max-width: 760px;
    }

    .t-row {
        display: grid;
        grid-template-columns: 150px 1fr;
        gap: 28px;
        padding: 26px 0;
        border-top: 1px solid var(--line);
    }

    .t-row:first-child {
        border-top: none;
    }

    .t-when {
        font-size: 12.5px;
        color: var(--live);
    }

    .t-role {
        font-family: 'Fraunces', serif;
        font-size: 19px;
        font-weight: 500;
        margin: 0 0 4px;
    }

    .t-org {
        font-size: 13px;
        color: var(--muted-2);
        margin-bottom: 14px;
    }

    .t-list {
        margin: 0;
        padding-left: 18px;
        color: var(--muted);
        font-size: 13.5px;
        line-height: 1.9;
    }

    @media (max-width:560px) {
        .t-row {
            grid-template-columns: 1fr;
            gap: 8px;
        }
    }

    /* ---------------- education ---------------- */
    #education {
        border-top: 1px solid var(--line);
    }

    .edu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
        max-width: 900px;
    }

    .edu-card {
        background: var(--surface);
        padding: 26px 24px;
        position: relative;
    }

    .edu-status {
        position: absolute;
        top: 24px;
        right: 24px;
        font-size: 10.5px;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: var(--live);
        border: 1px solid var(--line-2);
        padding: 4px 10px;
        border-radius: 100px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .edu-card h4 {
        margin: 0 0 6px 0;
        font-family: 'Fraunces', serif;
        font-size: 18px;
        font-weight: 500;
        max-width: 80%;
    }

    .edu-card .org {
        font-size: 13px;
        color: var(--muted-2);
        margin-bottom: 4px;
    }

    .edu-card .when {
        font-size: 12px;
        color: var(--muted-2);
    }

    /* ---------------- contact / footer ---------------- */
    #contact {
        border-top: 1px solid var(--line);
        text-align: center;
        padding: 100px 6vw;
    }

    #contact h2 {
        font-family: 'Fraunces', serif;
        font-weight: 500;
        font-size: clamp(30px, 5vw, 50px);
        max-width: 16ch;
        margin: 0 auto 20px;
    }

    #contact h2 em {
        font-style: normal;
        color: var(--live);
    }

    #contact p {
        color: var(--muted);
        font-size: 15px;
        margin-bottom: 12px;
    }

    .avail-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--muted-2);
        margin-bottom: 36px;
    }

    .contact-ctas {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    footer {
        border-top: 1px solid var(--line);
        padding: 26px 6vw;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 12px;
        color: var(--muted-2);
    }
</style>

<body>
    <div class="topbar">
        <div class="logo">Gift<span>.</span>dev</div>
        <div class="nav-links">
            <a href="#work">Work</a>
            <a href="#skills">Skills</a>
            <a href="#services">Services</a>
            <a href="#experience">Experience</a>
            <a href="#education">Education</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="status-chip"><span class="dot"></span> <b>7</b>&nbsp;systems live</div>
    </div>

    <header class="hero">
        <div class="hero-grid">
            <div>
                <div class="eyebrow">Full Stack Developer — Port Harcourt, NG</div>
                <h1 class="headline">I build products that stay <em>online</em>.</h1>
                <p class="lede">
                    I'm Gift Sunday Abeng, an IBM Certified Full Stack Developer. I design and ship
                    web platforms — marketplaces, recruitment systems, and institutional websites —
                    that real businesses depend on every day, from schema to deployment.
                </p>
                <div class="hero-ctas">
                    <a class="btn primary pulse-cta" href="#contact">Hire me →</a>
                    <a class="btn ghost" href="Gift_Sunday_Abeng_CV_01.pdf" target="_blank" rel="noopener">Download CV</a>
                </div>
                <div class="social-row">
                    <a href="https://github.com/giftsunni" target="_blank" rel="noopener" title="GitHub">GH</a>
                    <a href="https://www.linkedin.com/in/gift-sunday-abeng-0a3180322" target="_blank" rel="noopener"
                        title="LinkedIn">in</a>
                    <a href="mailto:sundaygift34@gmail.com" title="Email">@</a>
                </div>
            </div>

            <div class="code-panel">
                <div class="code-head">
                    <span></span><span></span><span></span>
                    <div class="file mono">status.json</div>
                </div>
                <div class="code-body mono">
                    {<br>
                    &nbsp;&nbsp;<span class="k">"developer"</span>: <span class="s">"Gift Sunday Abeng"</span>,<br>
                    &nbsp;&nbsp;<span class="k">"role"</span>: <span class="s">"Full Stack Developer"</span>,<br>
                    &nbsp;&nbsp;<span class="k">"location"</span>: <span class="s">"Port Harcourt, NG"</span>,<br>
                    &nbsp;&nbsp;<span class="k">"education"</span>: <span class="s">"B.Sc CS — RSU (in
                        view)"</span>,<br>
                    &nbsp;&nbsp;<span class="k">"certified"</span>: [<span class="s">"IBM"</span>, <span
                        class="s">"Luzoma"</span>, <span class="s">"freeCodeCamp"</span>],<br>
                    &nbsp;&nbsp;<span class="k">"currently_learning"</span>: <span class="s">"Flutter"</span>,<br>
                    &nbsp;&nbsp;<span class="k">"systems_live"</span>: 7,<br>
                    &nbsp;&nbsp;<span class="k">"status"</span>: <span class="s">"online"</span><br>
                    }<span class="cursor"></span>
                    <div class="c" style="margin-top:14px;">// 200 OK — response time 12ms</div>
                </div>
            </div>
        </div>
    </header>

    <div class="stat-strip reveal-stagger">
        <div class="stat"><b>5+ yrs</b><span>Hands-on experience</span></div>
        <div class="stat"><b>7+</b><span>Live production systems</span></div>
        <div class="stat"><b>IBM</b><span>Certified Full Stack Dev</span></div>
        <div class="stat"><b>RSU</b><span>B.Sc Computer Science, in view</span></div>
    </div>

    <section id="skills" class="reveal">
        <div class="section-head">
            <div>
                <span class="section-tag">Toolkit</span>
                <h2 class="section-title">Tech stack</h2>
            </div>
            <p class="section-note">The languages, frameworks, and tools behind every system I ship.</p>
        </div>
        <div class="skills-grid reveal-stagger">
            <div class="skill-group">
                <h4>Frontend</h4>
                <div class="skill-list">
                    <span class="skill-pill">HTML5</span>
                    <span class="skill-pill">CSS3</span>
                    <span class="skill-pill">JavaScript</span>
                    <span class="skill-pill">React</span>
                    <span class="skill-pill">jQuery</span>
                    <span class="skill-pill">Bootstrap</span>
                </div>
            </div>
            <div class="skill-group">
                <h4>Backend</h4>
                <div class="skill-list">
                    <span class="skill-pill">PHP</span>
                    <span class="skill-pill">Node.js</span>
                    <span class="skill-pill">Express</span>
                    <span class="skill-pill">REST APIs</span>
                </div>
            </div>
            <div class="skill-group">
                <h4>Database</h4>
                <div class="skill-list">
                    <span class="skill-pill">MySQL</span>
                    <span class="skill-pill">Schema Design</span>
                    <span class="skill-pill">Query Optimization</span>
                </div>
            </div>
            <div class="skill-group">
                <h4>Tools &amp; Workflow</h4>
                <div class="skill-list">
                    <span class="skill-pill">Git &amp; GitHub</span>
                    <span class="skill-pill">Agile</span>
                    <span class="skill-pill">Admin Dashboards</span>
                    <span class="skill-pill">Auth Systems</span>
                </div>
            </div>
        </div>
    </section>

    <section id="work" class="reveal">
        <div class="section-head">
            <div>
                <span class="section-tag">Deployed &amp; in production</span>
                <h2 class="section-title">Systems I've shipped</h2>
            </div>
            <p class="section-note">Live platforms built end-to-end — frontend, backend, and database.</p>
        </div>

        <div class="project-grid reveal-stagger">

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">mutiuhub.com</div>
                </div>
                <h3 class="p-name">MutiuHub</h3>
                <p class="p-desc">A multi-vendor e-commerce marketplace spanning electronics, fashion, health &amp;
                    beauty, agriculture, vehicles, and property.</p>
                <ul class="p-features">
                    <li>Vendor storefronts &amp; onboarding</li>
                    <li>Category-based product search</li>
                    <li>Buyer accounts &amp; listings</li>
                </ul>
                <div class="p-tags"><span class="tag">Marketplace</span><span class="tag">PHP</span><span
                        class="tag">MySQL</span></div>
                <a class="p-visit" href="https://mutiuhub.com/" target="_blank" rel="noopener">Visit site ↗</a>
            </article>

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">sundryjobs.com.ng</div>
                </div>
                <h3 class="p-name">Sundry Foods Recruiter Portal</h3>
                <p class="p-desc">Internal recruitment portal for one of Nigeria's largest restaurant groups, spanning
                    brands like Kilimanjaro Restaurants and Pizza Jungle.</p>
                <ul class="p-features">
                    <li>Job posting &amp; applicant management</li>
                    <li>Staff hiring workflow</li>
                    <li>Admin access controls</li>
                </ul>
                <div class="p-tags"><span class="tag">HR Tech</span><span class="tag">Bootstrap</span><span
                        class="tag">MySQL</span></div>
                <a class="p-visit" href="https://sundryjobs.com.ng/private/index" target="_blank" rel="noopener">Visit
                    site ↗</a>
            </article>

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">capinta.com.ng</div>
                </div>
                <h3 class="p-name">Capinta Consult App</h3>
                <p class="p-desc">Recruitment and job-consulting web app for a Port Harcourt-based staffing agency,
                    connecting employers with job seekers.</p>
                <ul class="p-features">
                    <li>Candidate applications</li>
                    <li>Employer job listings</li>
                    <li>Recruitment workflow</li>
                </ul>
                <div class="p-tags"><span class="tag">Recruitment</span><span class="tag">JavaScript</span><span
                        class="tag">PHP</span></div>
                <a class="p-visit" href="https://www.capinta.com.ng/app/" target="_blank" rel="noopener">Visit site
                    ↗</a>
            </article>

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">trot.com.ng</div>
                </div>
                <h3 class="p-name">Trot</h3>
                <p class="p-desc">Platform connecting job seekers with employers, and everyday users with local repair
                    technicians.</p>
                <ul class="p-features">
                    <li>Job listings &amp; applications</li>
                    <li>Technician discovery &amp; booking</li>
                </ul>
                <div class="p-tags"><span class="tag">Jobs</span><span class="tag">Services</span><span
                        class="tag">jQuery</span></div>
                <a class="p-visit" href="http://trot.com.ng/" target="_blank" rel="noopener">Visit site ↗</a>
            </article>

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">allnationsimt.edu.ng</div>
                </div>
                <h3 class="p-name">All Nations Institute of Marine &amp; Technology</h3>
                <p class="p-desc">Admissions and information site for a maritime training institute in Delta State,
                    covering Nautical Science and Computer Science programs.</p>
                <ul class="p-features">
                    <li>Programme &amp; admissions info</li>
                    <li>Responsive institutional layout</li>
                </ul>
                <div class="p-tags"><span class="tag">Education</span><span class="tag">CMS</span><span
                        class="tag">Responsive</span></div>
                <a class="p-visit" href="https://allnationsimt.edu.ng/" target="_blank" rel="noopener">Visit site ↗</a>
            </article>

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">gojehotaschools.com</div>
                </div>
                <h3 class="p-name">Gojehota International Schools</h3>
                <p class="p-desc">Website for a private Christian secondary school in Port Harcourt running two
                    campuses, built for parent-facing admissions.</p>
                <ul class="p-features">
                    <li>Academics &amp; facilities showcase</li>
                    <li>Online admissions process</li>
                </ul>
                <div class="p-tags"><span class="tag">Education</span><span class="tag">Bootstrap</span></div>
                <a class="p-visit" href="https://gojehotaschools.com/" target="_blank" rel="noopener">Visit site ↗</a>
            </article>

            <article class="p-card">
                <div class="p-top">
                    <div class="p-status"><span class="dot"></span> Live</div>
                    <div class="p-url mono">dollarconstructiongroup.com</div>
                </div>
                <h3 class="p-name">Dollar Construction Group</h3>
                <p class="p-desc">Corporate website for a Nigerian construction and civil engineering firm delivering
                    residential, commercial and infrastructure projects.</p>
                <ul class="p-features">
                    <li>Project &amp; service presentation</li>
                    <li>Client enquiry handling</li>
                </ul>
                <div class="p-tags"><span class="tag">Corporate</span><span class="tag">JavaScript</span></div>
                <a class="p-visit" href="https://dollarconstructiongroup.com/" target="_blank" rel="noopener">Visit site
                    ↗</a>
            </article>

            <article class="p-card more">
                <div class="plus">+</div>
                <p class="p-desc">More systems currently in development — this dashboard grows with every project
                    shipped.</p>
            </article>

        </div>
    </section>

    <section id="services" class="reveal">
        <div class="section-head">
            <div>
                <span class="section-tag">What I offer</span>
                <h2 class="section-title">Services</h2>
            </div>
        </div>
        <div class="service-grid reveal-stagger">
            <div class="svc-card">
                <span class="svc-num mono">01</span>
                <h4>Web Development</h4>
                <p>Responsive, SEO-ready websites with custom CMS or e-commerce integration, built for speed and
                    security.</p>
            </div>
            <div class="svc-card">
                <span class="svc-num mono">02</span>
                <h4>Full Stack Web Applications</h4>
                <p>End-to-end platforms combining a PHP/Node backend with a React or jQuery frontend — marketplaces,
                    portals, dashboards.</p>
            </div>
            <div class="svc-card">
                <span class="svc-num mono">03</span>
                <h4>Database &amp; Backend Systems</h4>
                <p>MySQL schema design, REST APIs, secure authentication, and admin dashboards that scale with real
                    traffic.</p>
            </div>
            <div class="svc-card">
                <span class="svc-num mono">04</span>
                <h4>IT Consulting &amp; Maintenance</h4>
                <p>Ongoing technical support, performance optimisation, and strategic guidance for platforms already in
                    production.</p>
            </div>
        </div>
    </section>

    <section id="about" class="reveal">
        <div class="code-panel" style="align-self:start;">
            <div class="code-head">
                <span></span><span></span><span></span>
                <div class="file mono">learning.log</div>
            </div>
            <div class="code-body mono">
                $ status --check<br><br>
                &gt; <span class="k">currently_learning</span>: <span class="s">"Flutter"</span><br>
                &gt; <span class="k">goal</span>: <span class="s">"cross-platform mobile apps"</span><br>
                &gt; <span class="k">progress</span>:
                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>
                <div class="c" style="margin-top:14px;">// building toward mobile — one commit at a time</div>
            </div>
        </div>
        <div class="about-text">
            <span class="section-tag">About</span>
            <h2 class="section-title" style="margin-bottom:20px;">Software Development Engineer</h2>
            <p>I'm a Software Development Engineer at Luzoma Microsystems, where I design and build
                full-stack web platforms for real businesses — marketplaces, recruitment systems,
                institutional websites, and internal tools. I'm currently studying for my B.Sc. in
                Computer Science at River State University, and expanding into mobile development
                with Flutter.</p>
            <p>I care about shipping things that actually stay live: clean code, secure
                authentication, responsive interfaces, and systems that are easy to maintain long
                after launch.</p>
        </div>
    </section>

    <section id="experience" class="reveal">
        <div class="section-head">
            <div>
                <span class="section-tag">Career</span>
                <h2 class="section-title">Work experience</h2>
            </div>
        </div>
        <div class="timeline">
            <div class="t-row reveal">

                <div class="t-when mono">Nov 2024 — Present</div>
                <div>
                    <h3 class="t-role">Full Stack Web Developer</h3>
                    <div class="t-org">Luzoma Microsystems Technologies</div>
                    <ul class="t-list">
                        <li>Built and maintained scalable web applications using HTML, CSS, JavaScript, PHP, and MySQL
                        </li>
                        <li>Integrated frontend frameworks like React with backend REST APIs</li>
                        <li>Collaborated with cross-functional teams to design responsive UIs</li>
                        <li>Implemented secure authentication systems and admin dashboards</li>
                        <li>Used Git/GitHub and Agile methodologies for project management</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="education" class="reveal">
        <div class="section-head">
            <div>
                <span class="section-tag">Education &amp; certificates</span>
                <h2 class="section-title">Education</h2>
            </div>
        </div>
        <div class="edu-grid reveal-stagger">
            <div class="edu-card">
                <div class="edu-status"><span class="dot"></span> In progress</div>
                <h4>B.Sc. Computer Science</h4>
                <div class="org">River State University</div>
                <div class="when">Currently studying</div>
            </div>
            <div class="edu-card">
                <div class="edu-status" style="color:var(--muted-2); border-color:var(--line-2);">Issued</div>
                <h4>IBM Full Stack Developer Certificate</h4>
                <div class="org">IBM · via Coursera</div>
                <div class="when">2025</div>
            </div>
            <div class="edu-card">
                <div class="edu-status" style="color:var(--muted-2); border-color:var(--line-2);">Issued</div>
                <h4>Software Development Certification</h4>
                <div class="org">Luzoma Microsystems · Luzoma Innovation Hub</div>
                <div class="when">2023</div>
            </div>
            <div class="edu-card">
                <div class="edu-status" style="color:var(--muted-2); border-color:var(--line-2);">Issued</div>
                <h4>freeCodeCamp Certification</h4>
                <div class="org">freeCodeCamp</div>
                <div class="when">2024</div>
            </div>
        </div>
    </section>

    <section id="contact" class="reveal">
        <span class="section-tag">Get in touch</span>
        <h2>Let's build your next <em>system</em>.</h2>
        <p>Have a project in mind? I'm open to freelance work, full-time roles, and collaborations.</p>
        <div class="avail-tag"><span class="dot"></span> Port Harcourt, Nigeria · Available for remote work</div>
        <div class="contact-ctas">
            <a class="btn primary" href="mailto:sundaygift34@gmail.com">✉ sundaygift34@gmail.com</a>
            <a class="btn ghost" href="https://www.linkedin.com/in/gift-sunday-abeng-0a3180322" target="_blank"
                rel="noopener">Connect on LinkedIn ↗</a>
        </div>
    </section>

    <footer>
        <span>© 2026 Gift Sunday Abeng. All rights reserved.</span>
        <span class="mono">Built &amp; maintained by Gift Sunday Abeng</span>
    </footer>

    <script>
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

        document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => io.observe(el));
    </script>

</body>

</html>