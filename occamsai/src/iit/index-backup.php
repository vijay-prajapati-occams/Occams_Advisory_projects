<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Occams AI × IIT2026 | Platinum Sponsor</title>
  <meta name="description" content="Occams AI is a Platinum Sponsor at the IIT Alumni Conference 2026 in Long Beach, CA. Discover AI-powered workflows and innovations.">
  <link rel="shortcut icon" href="https://occams.ai/assets/icons/Fevicon.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <style>
    :root {
      --blue: #1485BD;
      --blue-dark: #0F6A99;
      --blue-light: #1a9ad6;
      --blue-pale: #e8f5fc;
      --blue-tint: #f0f9ff;
      --orange: #EF6A24;
      --orange-dark: #d45c1a;
      --orange-pale: #fef3ec;
      --orange-light: #f5903c;
      --white: #ffffff;
      --off: #f7fbfe;
      --ink: #0d2535;
      --ink-mid: #2c5068;
      --ink-light: #6b93aa;
      --border: rgba(20, 133, 189, 0.14);
      --shadow: 0 4px 32px rgba(20, 133, 189, 0.09), 0 1px 4px rgba(0, 0, 0, 0.04);
    }

    *,
    *::before,
    *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--off);
      color: var(--ink);
      overflow-x: hidden;
    }

    /*  BACKGROUND  */
    .bg-fixed {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      overflow: hidden;
    }

    .bg-mesh {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 65% 50% at 10% 8%, rgba(20, 133, 189, .09) 0%, transparent 55%),
        radial-gradient(ellipse 55% 45% at 92% 88%, rgba(239, 106, 36, .08) 0%, transparent 50%),
        radial-gradient(ellipse 50% 40% at 80% 5%, rgba(20, 133, 189, .05) 0%, transparent 45%),
        linear-gradient(160deg, #f0f9ff 0%, #f7fbfe 45%, #fef8f4 100%);
    }

    .bg-dots {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(20, 133, 189, .10) 1px, transparent 1px);
      background-size: 38px 38px;
    }

    .orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(70px);
      animation: orbFloat 12s ease-in-out infinite;
    }

    .orb1 {
      width: 500px;
      height: 500px;
      background: rgba(20, 133, 189, .06);
      top: -130px;
      right: -100px;
      animation-delay: 0s;
    }

    .orb2 {
      width: 400px;
      height: 400px;
      background: rgba(239, 106, 36, .06);
      bottom: -80px;
      left: -80px;
      animation-delay: 5s;
    }

    .orb3 {
      width: 260px;
      height: 260px;
      background: rgba(20, 133, 189, .04);
      top: 45%;
      left: 60%;
      animation-delay: 9s;
    }

    @keyframes orbFloat {

      0%,
      100% {
        transform: translate(0, 0);
      }

      33% {
        transform: translate(20px, -24px);
      }

      66% {
        transform: translate(-14px, 18px);
      }
    }

    .arc {
      position: fixed;
      top: 0;
      right: 0;
      width: 460px;
      height: 460px;
      opacity: .065;
      pointer-events: none;
      z-index: 1;
    }

    .arc-bl {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 340px;
      height: 340px;
      opacity: .05;
      pointer-events: none;
      z-index: 1;
      transform: rotate(180deg);
    }

    /*  HEADER  */
    .header {
      position: sticky;
      top: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 48px;
      background: rgba(247, 251, 254, .85);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--border);
      animation: slideDown .6s ease forwards;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-14px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .logo-svg {
      height: 36px;
      width: auto;
      display: block;
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .pill-badge {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: var(--orange-pale);
      border: 1px solid rgba(239, 106, 36, .25);
      border-radius: 40px;
      padding: 6px 14px;
    }

    .pulse-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--orange);
      box-shadow: 0 0 0 3px rgba(239, 106, 36, .2);
      animation: pulse 2.2s ease-in-out infinite;
    }

    @keyframes pulse {

      0%,
      100% {
        box-shadow: 0 0 0 3px rgba(239, 106, 36, .2);
      }

      50% {
        box-shadow: 0 0 0 7px rgba(239, 106, 36, .06);
      }
    }

    .pill-badge span {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .16em;
      text-transform: uppercase;
      color: var(--orange-dark);
    }

    .header-link {
      font-size: 12px;
      font-weight: 600;
      color: var(--blue);
      text-decoration: none;
      letter-spacing: .06em;
      padding: 7px 16px;
      border: 1px solid rgba(20, 133, 189, .25);
      border-radius: 8px;
      transition: all .2s;
    }

    .header-link:hover {
      background: var(--blue);
      color: #fff;
    }

    /*  HERO  */
    .hero {
      position: relative;
      z-index: 10;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 80px 32px 60px;
      text-align: center;
    }

    .hero-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--blue-tint);
      border: 1px solid rgba(20, 133, 189, .2);
      border-radius: 40px;
      padding: 8px 20px;
      margin-bottom: 36px;
      opacity: 0;
      animation: fadeUp .7s ease forwards .3s;
    }

    .hero-eyebrow-star {
      color: var(--blue);
      font-size: 12px;
    }

    .hero-eyebrow span {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--blue);
    }

    .hero-headline {
      font-family: 'Playfair Display', serif;
      font-size: clamp(44px, 8vw, 82px);
      font-weight: 400;
      line-height: 1.06;
      letter-spacing: -.025em;
      color: var(--ink);
      margin-bottom: 10px;
      opacity: 0;
      animation: fadeUp .85s ease forwards .5s;
    }

    .hero-headline em {
      font-style: italic;
      color: var(--blue);
      position: relative;
      display: inline-block;
    }

    .hero-headline em::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--blue), var(--orange));
      border-radius: 2px;
      transform: scaleX(0);
      transform-origin: left;
      animation: lineGrow .7s ease forwards 1.3s;
    }

    @keyframes lineGrow {
      to {
        transform: scaleX(1);
      }
    }

    .hero-sub {
      font-size: clamp(15px, 2vw, 19px);
      color: var(--ink-mid);
      font-weight: 400;
      line-height: 1.65;
      max-width: 580px;
      margin: 0 auto 48px;
      opacity: 0;
      animation: fadeUp .85s ease forwards .7s;
    }

    .hero-sub strong {
      color: var(--ink);
      font-weight: 600;
    }

    .hero-cta-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      flex-wrap: wrap;
      opacity: 0;
      animation: fadeUp .85s ease forwards .9s;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: linear-gradient(135deg, var(--blue), var(--blue-light));
      color: #fff;
      font-size: 14px;
      font-weight: 600;
      letter-spacing: .06em;
      text-decoration: none;
      padding: 15px 32px;
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(20, 133, 189, .35);
      transition: all .25s;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 32px rgba(20, 133, 189, .45);
    }

    .btn-secondary {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: var(--white);
      color: var(--blue);
      font-size: 14px;
      font-weight: 600;
      letter-spacing: .06em;
      text-decoration: none;
      padding: 14px 28px;
      border-radius: 12px;
      border: 1.5px solid rgba(20, 133, 189, .25);
      transition: all .25s;
    }

    .btn-secondary:hover {
      background: var(--blue-tint);
      border-color: var(--blue);
    }

    /* Stat chips */
    .hero-stats {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      flex-wrap: wrap;
      margin-top: 52px;
      opacity: 0;
      animation: fadeUp .85s ease forwards 1.1s;
    }

    .stat-chip {
      display: flex;
      flex-direction: column;
      align-items: center;
      background: rgba(255, 255, 255, .8);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 16px 24px;
      min-width: 110px;
      box-shadow: 0 2px 12px rgba(20, 133, 189, .06);
    }

    .stat-chip .num {
      font-family: 'Playfair Display', serif;
      font-size: 26px;
      font-weight: 700;
      background: linear-gradient(135deg, var(--blue), var(--blue-light));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-chip .lbl {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--ink-light);
      margin-top: 2px;
    }

    .stat-sep {
      width: 1px;
      height: 40px;
      background: var(--border);
    }

    /* Conference info bar */
    .conf-bar {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
      background: rgba(255, 255, 255, .75);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 0;
      overflow: hidden;
      margin-top: 36px;
      max-width: 640px;
      width: 100%;
      box-shadow: 0 2px 16px rgba(20, 133, 189, .07);
      opacity: 0;
      animation: fadeUp .85s ease forwards 1.3s;
    }

    .conf-cell {
      flex: 1;
      padding: 16px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3px;
      transition: background .2s;
    }

    .conf-cell:hover {
      background: var(--blue-tint);
    }

    .conf-cell+.conf-cell {
      border-left: 1px solid var(--border);
    }

    .conf-cell .clbl {
      font-size: 9px;
      font-weight: 700;
      letter-spacing: .2em;
      text-transform: uppercase;
      color: var(--ink-light);
    }

    .conf-cell .cval {
      font-family: 'Playfair Display', serif;
      font-size: 15px;
      font-weight: 600;
      color: var(--ink);
    }

    /*  SECTION COMMONS  */
    .section {
      position: relative;
      z-index: 10;
      padding: 80px 32px;
    }

    .section-inner {
      max-width: 1080px;
      margin: 0 auto;
    }

    .section-tag {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: var(--blue-tint);
      border: 1px solid rgba(20, 133, 189, .18);
      border-radius: 40px;
      padding: 6px 16px;
      margin-bottom: 20px;
    }

    .section-tag span {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .2em;
      text-transform: uppercase;
      color: var(--blue);
    }

    .section-tag .dot {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: var(--orange);
    }

    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(28px, 4vw, 42px);
      font-weight: 600;
      color: var(--ink);
      line-height: 1.2;
      margin-bottom: 14px;
    }

    .section-title em {
      font-style: italic;
      color: var(--blue);
    }

    .section-sub {
      font-size: 16px;
      color: var(--ink-mid);
      line-height: 1.7;
      max-width: 560px;
    }

    /*  ABOUT CONFERENCE  */
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-top: 48px;
    }

    .about-card {
      background: rgba(255, 255, 255, .8);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      box-shadow: var(--shadow);
      transition: transform .25s, box-shadow .25s;
    }

    .about-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 40px rgba(20, 133, 189, .13);
    }

    /* about-card-icon moved below */
    /* icon-blue moved below */
    /* icon-orange moved below */
    .about-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 19px;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 8px;
    }

    .about-card p {
      font-size: 14px;
      color: var(--ink-mid);
      line-height: 1.7;
    }

    /* About highlight — clean quote design */
    .about-highlight {
      grid-column: span 2;
      background: linear-gradient(135deg, var(--blue-tint) 0%, rgba(255, 255, 255, .95) 100%);
      border: 1px solid rgba(20, 133, 189, .18);
      border-radius: 20px;
      padding: 40px 48px;
      display: flex;
      align-items: flex-start;
      gap: 40px;
      position: relative;
      overflow: hidden;
    }

    .about-highlight::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: linear-gradient(180deg, var(--blue), var(--orange));
      border-radius: 4px 0 0 4px;
    }

    .quote-mark {
      font-family: 'Playfair Display', serif;
      font-size: 120px;
      line-height: .75;
      color: var(--blue);
      opacity: .15;
      font-weight: 700;
      flex-shrink: 0;
      user-select: none;
      margin-top: -4px;
    }

    .hl-body {
      flex: 1;
      min-width: 200px;
    }

    .hl-quote {
      font-family: 'Playfair Display', serif;
      font-size: clamp(15px, 2vw, 20px);
      font-weight: 600;
      color: var(--ink);
      line-height: 1.55;
      margin-bottom: 24px;
      font-style: italic;
    }

    .hl-attribution {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .hl-attr-line {
      width: 28px;
      height: 2px;
      background: var(--orange);
      flex-shrink: 0;
      border-radius: 2px;
    }

    .hl-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--ink);
    }

    .hl-title {
      font-size: 12px;
      color: var(--ink-light);
      margin-top: 3px;
      letter-spacing: .02em;
    }

    .hl-tagline {
      flex-shrink: 0;
      padding-left: 40px;
      border-left: 1px solid rgba(20, 133, 189, .15);
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 8px;
    }

    .hl-tag-pre {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .2em;
      text-transform: uppercase;
      color: var(--ink-light);
    }

    .hl-tag-main {
      font-family: 'Playfair Display', serif;
      font-size: clamp(18px, 2.2vw, 26px);
      font-weight: 700;
      color: var(--blue);
      line-height: 1.35;
      text-align: left;
    }

    @media(max-width:700px) {
      .about-highlight {
        flex-wrap: wrap;
        padding: 28px;
      }

      .quote-mark {
        font-size: 80px;
      }

      .hl-tagline {
        padding-left: 0;
        border-left: none;
        border-top: 1px solid rgba(20, 133, 189, .15);
        padding-top: 20px;
      }
    }

    /*  TRACKS  */
    .tracks-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-top: 40px;
    }

    .track-card {
      background: rgba(255, 255, 255, .8);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 28px 24px;
      text-align: center;
      transition: all .25s;
      cursor: default;
    }

    .track-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(20, 133, 189, .14);
      border-color: var(--blue);
    }

    /* track-icon moved below */
    .track-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 17px;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 8px;
    }

    .track-card p {
      font-size: 13px;
      color: var(--ink-mid);
      line-height: 1.6;
    }

    .track-card .track-tag {
      display: inline-block;
      margin-top: 12px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--blue);
      background: var(--blue-tint);
      border-radius: 20px;
      padding: 4px 12px;
    }

    /*  WORKFLOWS  */
    .workflows-bg {
      background: linear-gradient(155deg, var(--ink) 0%, #0d2d42 50%, #0a1e2e 100%);
      position: relative;
      overflow: hidden;
    }

    .workflows-bg::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse 60% 50% at 20% 30%, rgba(20, 133, 189, .15) 0%, transparent 60%),
        radial-gradient(ellipse 40% 35% at 85% 75%, rgba(239, 106, 36, .10) 0%, transparent 50%);
      pointer-events: none;
    }

    .workflows-bg .bg-dots {
      background-image: radial-gradient(circle, rgba(255, 255, 255, .06) 1px, transparent 1px);
    }

    .workflows-bg .section-tag {
      background: rgba(20, 133, 189, .2);
      border-color: rgba(20, 133, 189, .3);
    }

    .workflows-bg .section-title {
      color: #fff;
    }

    .workflows-bg .section-title em {
      color: var(--orange-light);
    }

    .workflows-bg .section-sub {
      color: rgba(255, 255, 255, .65);
    }

    .wf-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 48px;
    }

    .wf-card {
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .1);
      border-radius: 20px;
      padding: 32px;
      backdrop-filter: blur(8px);
      transition: all .3s;
      position: relative;
      overflow: hidden;
    }

    .wf-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--blue), var(--orange));
      opacity: 0;
      transition: opacity .3s;
    }

    .wf-card:hover {
      background: rgba(255, 255, 255, .1);
      border-color: rgba(20, 133, 189, .4);
      transform: translateY(-4px);
    }

    .wf-card:hover::before {
      opacity: 1;
    }

    .wf-num {
      font-family: 'Playfair Display', serif;
      font-size: 42px;
      font-weight: 700;
      color: rgba(255, 255, 255, .08);
      line-height: 1;
      margin-bottom: 12px;
    }

    /* wf-icon moved below */
    .wf-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      font-weight: 600;
      color: #fff;
      margin-bottom: 10px;
    }

    .wf-card p {
      font-size: 13px;
      color: rgba(255, 255, 255, .6);
      line-height: 1.7;
    }

    .wf-tag {
      display: inline-block;
      margin-top: 16px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--orange-light);
      background: rgba(239, 106, 36, .15);
      border-radius: 20px;
      padding: 4px 12px;
    }

    .wf-demo-strip {
      margin-top: 40px;
      background: rgba(255, 255, 255, .05);
      border: 1px solid rgba(255, 255, 255, .1);
      border-radius: 16px;
      padding: 28px 36px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
    }

    .wf-demo-strip h3 {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 600;
      color: #fff;
      margin-bottom: 6px;
    }

    .wf-demo-strip p {
      font-size: 13px;
      color: rgba(255, 255, 255, .55);
    }

    .btn-demo {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: linear-gradient(135deg, var(--orange), var(--orange-dark));
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .08em;
      text-decoration: none;
      padding: 14px 28px;
      border-radius: 12px;
      white-space: nowrap;
      box-shadow: 0 6px 24px rgba(239, 106, 36, .35);
      transition: all .25s;
    }

    .btn-demo:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(239, 106, 36, .45);
    }

    /*  WHY OCCAMS  */
    .why-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px;
      margin-top: 48px;
    }

    .why-card {
      background: rgba(255, 255, 255, .85);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 28px;
      transition: all .25s;
    }

    .why-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 36px rgba(20, 133, 189, .12);
    }

    .why-card-top {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
    }

    /* why-icon-wrap moved below */
    .why-card h3 {
      font-weight: 700;
      font-size: 15px;
      color: var(--ink);
    }

    .why-card p {
      font-size: 13px;
      color: var(--ink-mid);
      line-height: 1.7;
    }

    /*  MEET AT BOOTH  */
    .booth-section {
      background: linear-gradient(135deg, var(--blue-tint) 0%, #fff 60%, var(--orange-pale) 100%);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }

    .booth-inner {
      display: flex;
      align-items: center;
      gap: 60px;
      max-width: 1080px;
      margin: 0 auto;
    }

    .booth-text {
      flex: 1;
    }

    .booth-text h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(28px, 4vw, 40px);
      font-weight: 600;
      color: var(--ink);
      line-height: 1.25;
      margin-bottom: 16px;
    }

    .booth-text h2 em {
      font-style: italic;
      color: var(--orange);
    }

    .booth-text p {
      font-size: 15px;
      color: var(--ink-mid);
      line-height: 1.7;
      margin-bottom: 0px;
      max-width: 480px;
    }

    .booth-details {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 15px;
    }

    .booth-item {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    /* booth-item-icon moved below */
    .booth-item p {
      font-size: 14px;
      color: var(--ink-mid);
    }

    .booth-item p strong {
      color: var(--ink);
    }

    .booth-visual {
      flex-shrink: 0;
      width: 420px;
    }

    .booth-card {
      background: rgba(255, 255, 255, .92);
      border: 1px solid var(--border);
      border-radius: 24px;
      padding: 36px 40px;
      box-shadow: var(--shadow);
      text-align: center;
    }

    .booth-card .plat-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(135deg, var(--orange-pale), #fff);
      border: 1.5px solid rgba(239, 106, 36, .3);
      border-radius: 40px;
      padding: 10px 20px;
      margin-bottom: 24px;
    }

    .booth-card .plat-badge span {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--orange-dark);
    }

    .booth-card .plat-trophy {
      font-size: 20px;
    }

    .booth-logo-wrap {
      margin-bottom: 24px;
    }

    .booth-logo-wrap img {
      width: 260px !important;
      height: auto !important;
      display: block !important;
      margin: 0 auto !important;
    }

    .booth-card-divider {
      height: 1px;
      background: var(--border);
      margin: 20px 0;
    }

    .booth-info-row {
      display: flex;
      justify-content: space-around;
      gap: 12px;
    }

    .booth-info-item {
      text-align: center;
    }

    .booth-info-item .b-num {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--blue);
    }

    .booth-info-item .b-lbl {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: .15em;
      text-transform: uppercase;
      color: var(--ink-light);
    }

    /*  EVENT AGENDA  */
    .agenda-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 40px;
    }

    .agenda-card {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      background: rgba(255, 255, 255, .85);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px;
    }

    .agenda-date-badge {
      min-width: 56px;
      background: linear-gradient(135deg, var(--blue), var(--blue-light));
      border-radius: 12px;
      padding: 10px 8px;
      text-align: center;
      flex-shrink: 0;
    }

    .agenda-date-badge .aday {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      font-weight: 700;
      color: #fff;
      line-height: 1;
    }

    .agenda-date-badge .amon {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .75);
    }

    .agenda-content h4 {
      font-weight: 700;
      font-size: 15px;
      color: var(--ink);
      margin-bottom: 6px;
    }

    .agenda-content p {
      font-size: 13px;
      color: var(--ink-mid);
      line-height: 1.65;
    }

    .agenda-tag {
      display: inline-block;
      margin-top: 8px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      border-radius: 20px;
      padding: 3px 10px;
    }

    .tag-blue {
      color: var(--blue);
      background: var(--blue-tint);
    }

    .tag-orange {
      color: var(--orange-dark);
      background: var(--orange-pale);
    }



    /*  FOOTER  */
    .footer {
      position: relative;
      z-index: 10;
      padding: 24px 48px;
      border-top: 1px solid var(--border);
      background: rgba(255, 255, 255, .55);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }

    .footer-left {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .footer-left svg {
      height: 28px;
      width: auto;
      opacity: .9;
    }

    .footer-copy {
      font-size: 11px;
      color: var(--ink-light);
      letter-spacing: .07em;
    }

    .footer-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .footer-link {
      font-size: 11px;
      color: var(--blue);
      text-decoration: none;
      letter-spacing: .06em;
      font-weight: 500;
    }

    .footer-link:hover {
      color: var(--orange);
    }

    /*  ANIMATIONS  */
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity .7s ease, transform .7s ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /*  RESPONSIVE  */
    @media(max-width:900px) {
      .about-grid {
        grid-template-columns: 1fr;
      }

      .about-highlight {
        grid-column: span 1;
      }

      .tracks-grid {
        grid-template-columns: 1fr 1fr;
      }

      .wf-grid {
        grid-template-columns: 1fr 1fr;
      }

      .why-grid {
        grid-template-columns: 1fr 1fr;
      }

      .booth-inner {
        flex-direction: column;
        gap: 40px;
      }

      .booth-visual {
        flex-shrink: 0;
        width: 420px;
      }

      .agenda-grid {
        grid-template-columns: 1fr;
      }
    }

    @media(max-width:600px) {
      .header {
        padding: 14px 20px;
      }

      .header-link {
        display: none;
      }

      .tracks-grid,
      .wf-grid,
      .why-grid {
        grid-template-columns: 1fr;
      }

      .hero-stats {
        gap: 6px;
      }

      .stat-sep {
        display: none;
      }

      .section {
        padding: 60px 20px;
      }

      .footer {
        padding: 20px;
      }
    }

    .btn-demo-final:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 36px rgba(239, 106, 36, .45);
    }

    /* Icon color & sizing fixes */
    .about-card-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }

    .icon-blue {
      background: var(--blue-tint);
      border: 1px solid rgba(20, 133, 189, .18);
      color: var(--blue);
    }

    .icon-orange {
      background: var(--orange-pale);
      border: 1px solid rgba(239, 106, 36, .18);
      color: var(--orange);
    }

    .track-icon {
      width: 52px;
      height: 52px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 14px;
      color: var(--blue);
    }

    .wf-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 14px;
      color: rgba(255, 255, 255, .8);
    }

    .why-icon-wrap {
      width: 44px;
      height: 44px;
      border-radius: 11px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .why-icon-wrap.icon-blue {
      color: var(--blue);
    }

    .why-icon-wrap.icon-orange {
      color: var(--orange);
    }

    .booth-item-icon {
      width: 36px;
      height: 36px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--blue-tint);
      border: 1px solid rgba(20, 133, 189, .18);
      flex-shrink: 0;
      color: var(--blue);
    }

    /* Poppins global */
    body {
      font-family: 'Poppins', sans-serif;
    }

    .hero-sub,
    .section-sub,
    .about-card p,
    .about-card h3,
    .track-card p,
    .track-card h3,
    .why-card p,
    .why-card h3,
    .agenda-content p,
    .agenda-content h4,
    .booth-text p,
    .feat-desc,
    .feat-title,
    .step-desc,
    .step-title,
    .meta-label,
    .meta-value,
    .stat-chip .lbl,
    .conf-cell .clbl,
    .conf-cell .cval,
    .pill-badge span,
    .header-link,
    .section-tag span,
    .footer-copy,
    .footer-link,
    .hero-trust,
    .hero-eyebrow span,
    .b-lbl,
    .b-num {
      font-family: 'Poppins', sans-serif !important;
    }

    /* Footer logo */
    .footer-left {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .footer-left svg {
      display: none !important;
    }

    .footer-logo-img {
      height: 34px !important;
      width: auto !important;
      display: block !important;
      flex-shrink: 0 !important;
    }

    /* Workflow section */
    .wf-section {
      position: relative;
      z-index: 10;
      padding: 80px 48px 88px;
      background: #fff;
      border-bottom: 1px solid rgba(20, 133, 189, .12);
    }

    .wf-section-inner {
      max-width: 1080px;
      margin: 0 auto;
      text-align: center;
    }

    .wf-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: #f0f9ff;
      border: 1px solid rgba(20, 133, 189, .2);
      border-radius: 40px;
      padding: 6px 16px;
      margin-bottom: 14px;
    }

    .wf-eyebrow-dot {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: #EF6A24;
      flex-shrink: 0;
    }

    .wf-eyebrow span {
      font-family: 'Poppins', sans-serif;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: #1485BD;
    }

    .wf-heading {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(26px, 3.5vw, 38px);
      font-weight: 700;
      color: #0d2535;
      line-height: 1.2;
      letter-spacing: -0.02em;
      margin-bottom: 12px;
    }

    .wf-heading em {
      font-style: italic;
      color: #1485BD;
      font-family: 'Playfair Display', serif;
    }

    .wf-subhead {
      font-family: 'Poppins', sans-serif;
      font-size: 15px;
      color: #2c5068;
      line-height: 1.7;
      max-width: 560px;
      margin: 0 auto 48px;
      text-align: center;
    }

    .wf-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      text-align: left;
    }

    .wfc {
      background: #fff;
      border: 1px solid rgba(20, 133, 189, .13);
      border-radius: 20px;
      padding: 30px 28px 26px;
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
      transition: transform .28s, box-shadow .28s, border-color .28s;
    }

    .wfc::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      border-radius: 20px 20px 0 0;
      opacity: 0;
      transition: opacity .28s;
    }

    .wfc:hover {
      transform: translateY(-6px);
      border-color: rgba(20, 133, 189, .3);
      box-shadow: 0 16px 48px rgba(20, 133, 189, .13);
    }

    .wfc:hover::after {
      opacity: 1;
    }

    .wfc-blue {
      background: linear-gradient(175deg, #f4faff, #fff);
    }

    .wfc-blue::after {
      background: linear-gradient(90deg, #1485BD, #1a9ad6);
    }

    .wfc-blue .wfci {
      background: #e0f2fc;
      color: #1485BD;
    }

    .wfc-blue .wfc-tag {
      background: #e0f2fc;
      color: #0F6A99;
      border-color: rgba(20, 133, 189, .2);
    }

    .wfc-blue .wfc-cta {
      background: linear-gradient(135deg, #1485BD, #1a9ad6);
      box-shadow: 0 4px 16px rgba(20, 133, 189, .35);
    }

    .wfc-orange {
      background: linear-gradient(175deg, #fffaf6, #fff);
    }

    .wfc-orange::after {
      background: linear-gradient(90deg, #EF6A24, #f5903c);
    }

    .wfc-orange .wfci {
      background: #fdeee3;
      color: #EF6A24;
    }

    .wfc-orange .wfc-tag {
      background: #fdeee3;
      color: #d45c1a;
      border-color: rgba(239, 106, 36, .2);
    }

    .wfc-orange .wfc-cta {
      background: linear-gradient(135deg, #EF6A24, #f5903c);
      box-shadow: 0 4px 16px rgba(239, 106, 36, .35);
    }

    .wfc-teal {
      background: linear-gradient(175deg, #f0f8fc, #fff);
    }

    .wfc-teal::after {
      background: linear-gradient(90deg, #0F6A99, #1485BD);
    }

    .wfc-teal .wfci {
      background: #d8eef8;
      color: #0F6A99;
    }

    .wfc-teal .wfc-tag {
      background: #d8eef8;
      color: #0F6A99;
      border-color: rgba(15, 106, 153, .2);
    }

    .wfc-teal .wfc-cta {
      background: linear-gradient(135deg, #0F6A99, #1485BD);
      box-shadow: 0 4px 16px rgba(15, 106, 153, .35);
    }

    .wfci {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      flex-shrink: 0;
    }

    .wfc-title {
      font-family: 'Poppins', sans-serif;
      font-size: 19px;
      font-weight: 700;
      color: #0d2535;
      margin-bottom: 10px;
      letter-spacing: -0.01em;
      text-align: left;
    }

    .wfc-desc {
      font-family: 'Poppins', sans-serif;
      font-size: 13.5px;
      color: #2c5068;
      line-height: 1.75;
      margin-bottom: 20px;
      flex: 1;
      text-align: left;
    }

    .wfc-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin-bottom: 22px;
      justify-content: flex-start;
    }

    .wfc-tag {
      font-family: 'Poppins', sans-serif;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .05em;
      padding: 5px 12px;
      border-radius: 20px;
      border: 1px solid;
    }

    .wfc-cta {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .04em;
      color: #fff;
      text-decoration: none;
      padding: 13px 20px;
      border-radius: 10px;
      transition: transform .2s, box-shadow .2s;
      margin-top: auto;
    }

    .wfc-cta:hover {
      transform: translateY(-2px);
    }

    .wfc-cta svg {
      flex-shrink: 0;
      transition: transform .2s;
    }

    .wfc-cta:hover svg {
      transform: translateX(4px);
    }

    .qr-code {
      margin-bottom: 10px;
    }

    .qr-code img {
      width: 100%;
    }

    @media(max-width:860px) {
      .wf-section {
        padding: 60px 20px;
      }

      .wf-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body> <!-- Fixed BG -->
  <div class="bg-fixed">
    <div class="bg-mesh"></div>
    <div class="bg-dots"></div>
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>
  </div> <!-- Decorative arcs -->
  <svg class="arc" viewBox="0 0 460 460" fill="none">
    <circle cx="460" cy="0" r="420" stroke="#1485BD" stroke-width="1.2" fill="none" />
    <circle cx="460" cy="0" r="330" stroke="#EF6A24" stroke-width=".8" fill="none" />
    <circle cx="460" cy="0" r="240" stroke="#1485BD" stroke-width=".5" fill="none" />
  </svg>
  <svg class="arc-bl" viewBox="0 0 340 340" fill="none">
    <circle cx="340" cy="0" r="300" stroke="#1485BD" stroke-width="1" fill="none" />
    <circle cx="340" cy="0" r="210" stroke="#EF6A24" stroke-width=".6" fill="none" />
  </svg> <!-- HEADER -->
  <header class="header"> <svg class="logo-svg" viewBox="0 0 169 37" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path
        d="M160.12 4.59243C159.554 6.35245 158.285 7.72575 156.52 8.32257C156.392 8.3652 156.167 8.40783 156.064 8.4596C155.918 8.53572 155.915 8.75192 156.064 8.82804C156.164 8.87981 156.399 8.92244 156.523 8.96507C158.197 9.5284 159.527 10.8804 160.08 12.5582C160.117 12.6739 160.15 12.8596 160.199 12.9601C160.233 13.0271 160.29 13.0576 160.357 13.0819H160.415C160.482 13.0606 160.54 13.0271 160.573 12.9601C160.631 12.8353 160.674 12.6039 160.725 12.4607C161.291 10.8347 162.594 9.53753 164.222 8.97725C164.365 8.92853 164.52 8.89808 164.66 8.84936C164.76 8.81282 164.797 8.76105 164.821 8.65752V8.63925L164.797 8.56313C164.782 8.53268 164.763 8.50223 164.736 8.48396C164.672 8.43524 164.456 8.39565 164.365 8.3652C162.551 7.77447 161.246 6.43771 160.662 4.62592C160.613 4.47671 160.601 4.21789 160.394 4.21484H160.391C160.19 4.21484 160.178 4.4554 160.129 4.59852"
        fill="#1485BD" />
      <mask id="hm1" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="155" y="4" width="10" height="10">
        <path
          d="M160.12 4.59243C159.554 6.35245 158.285 7.72575 156.52 8.32257C156.392 8.3652 156.167 8.40783 156.064 8.4596C155.918 8.53572 155.915 8.75192 156.064 8.82804C156.164 8.87981 156.399 8.92244 156.523 8.96507C158.197 9.5284 159.527 10.8804 160.08 12.5582C160.117 12.6739 160.15 12.8596 160.199 12.9601C160.233 13.0271 160.29 13.0576 160.357 13.0819H160.415C160.482 13.0606 160.54 13.0271 160.573 12.9601C160.631 12.8353 160.674 12.6039 160.725 12.4607C161.291 10.8347 162.594 9.53753 164.222 8.97725C164.365 8.92853 164.52 8.89808 164.66 8.84936C164.76 8.81282 164.797 8.76105 164.821 8.65752V8.63925L164.797 8.56313C164.782 8.53268 164.763 8.50223 164.736 8.48396C164.672 8.43524 164.456 8.39565 164.365 8.3652C162.551 7.77447 161.246 6.43771 160.662 4.62592C160.613 4.47671 160.601 4.21789 160.394 4.21484H160.391C160.19 4.21484 160.178 4.4554 160.129 4.59852"
          fill="white" />
      </mask>
      <g mask="url(#hm1)">
        <path d="M161.81 -0.0139532L151.719 7.17578L158.898 17.2666L168.989 10.0769L161.81 -0.0139532Z"
          fill="#1485BD" />
      </g>
      <path d="M44.6952 15.5938L44.1719 16.288C44.3301 16.0444 44.5035 15.813 44.6952 15.5938Z" fill="#1485BD" />
      <path
        d="M54.1182 24.521C53.5035 23.9059 52.5602 23.8115 51.8117 24.25C50.9719 24.7433 49.9921 25.0265 48.9484 25.0265C45.8142 25.0265 43.2735 22.4839 43.2735 19.3475C43.2735 18.2239 43.599 17.1764 44.1589 16.2964L39.8594 22.0058C41.0065 25.943 44.6397 28.8206 48.9453 28.8206C50.7163 28.8206 52.3777 28.3334 53.7956 27.4838C54.8393 26.8596 55.0067 25.4132 54.1486 24.5545L54.1151 24.521H54.1182ZM41.0583 14.1131L41.7338 13.2148C41.4903 13.5011 41.2652 13.7995 41.0583 14.1131Z"
        fill="#EF6A24" />
      <path
        d="M54.1554 14.1419L54.125 14.1724C53.5103 14.7875 52.567 14.8819 51.8185 14.4434C50.9787 13.9501 49.9989 13.67 48.9552 13.67C47.2603 13.67 45.7389 14.4129 44.6982 15.5914C44.5035 15.8106 44.33 16.0451 44.1718 16.2887V16.2948L39.8692 22.0042L36.8264 26.0449C35.1132 27.7592 32.749 28.8189 30.1351 28.8189H30.1017C30.0652 28.8189 30.0317 28.8189 29.9952 28.8189C24.8315 28.7458 20.6719 24.5315 20.6719 19.3489C20.6719 14.1663 24.9106 9.87891 30.1382 9.87891C31.9122 9.87891 33.5705 10.3661 34.9885 11.2157C36.0322 11.8399 36.1995 13.2863 35.3384 14.145L35.3049 14.1785C34.6903 14.7936 33.747 14.888 32.9985 14.4495C32.1586 13.9562 31.1788 13.676 30.1351 13.676C27.001 13.676 24.4602 16.2186 24.4602 19.352C24.4602 22.4853 27.001 25.0309 30.1351 25.0309C31.6261 25.0309 32.9833 24.4554 33.9965 23.5084L34.0756 23.4049L41.0651 14.1206L41.7406 13.2223C43.475 11.1791 46.0645 9.88195 48.9552 9.88195H49.0008C50.7566 9.89109 52.3997 10.3783 53.8055 11.2187C54.8461 11.8429 55.0135 13.2893 54.1554 14.148V14.1419Z"
        fill="#1485BD" />
      <path
        d="M9.46327 9.88195C4.23565 9.88195 0 14.1206 0 19.3489C0 24.5772 4.23565 28.8189 9.46327 28.8189C14.6909 28.8189 18.9235 24.5772 18.9235 19.3489C18.9235 14.1206 14.6878 9.87891 9.46327 9.87891V9.88195ZM9.46327 25.0248C6.32913 25.0248 3.79139 22.4853 3.79139 19.3489C3.79139 16.2125 6.33218 13.673 9.46327 13.673C12.5944 13.673 15.1351 16.2156 15.1351 19.3489C15.1351 22.4822 12.5944 25.0248 9.46327 25.0248Z"
        fill="#1485BD" />
      <path
        d="M65.6893 9.88102C60.3522 9.91147 56.0617 14.3633 56.29 19.7621C56.4969 24.6159 60.4191 28.5713 65.2694 28.8088C67.5789 28.9215 69.7181 28.2059 71.416 26.9301C71.416 27.4477 71.6259 27.9167 71.9637 28.2546C72.3045 28.5957 72.77 28.8027 73.2873 28.8027H73.336C74.3675 28.8027 75.2074 27.9654 75.2074 26.9301V19.5033C75.2074 14.2293 70.9626 9.85057 65.6893 9.88102ZM65.7441 25.0239C62.61 25.0239 60.0722 22.4843 60.0722 19.348C60.0722 16.2116 62.613 13.6721 65.7441 13.6721C68.8752 13.6721 71.416 16.2147 71.416 19.348C71.416 22.4813 68.8752 25.0239 65.7441 25.0239Z"
        fill="#1485BD" />
      <path
        d="M100.948 16.5651V26.912C100.948 27.9565 100.102 28.806 99.0554 28.806C98.0117 28.806 97.1627 27.9595 97.1627 26.912V16.5224C97.1627 14.9634 95.8878 13.6418 94.3298 13.6692C92.8206 13.6966 91.6034 14.9329 91.6034 16.4493V26.912C91.6034 27.9565 90.7575 28.806 89.7108 28.806C88.6671 28.806 87.8181 27.9595 87.8181 26.912V16.5224C87.8181 14.9634 86.5432 13.6388 84.9852 13.6692C83.476 13.6997 82.2619 14.9329 82.2619 16.4493V26.912C82.2619 27.9565 81.416 28.806 80.3692 28.806C79.3255 28.806 78.4766 27.9595 78.4766 26.912V16.5651C78.4766 12.911 81.4646 9.84165 85.113 9.88124C86.9113 9.90255 88.5332 10.6455 89.7077 11.8361C90.8823 10.6455 92.5072 9.90255 94.3085 9.88124C97.9569 9.84165 100.942 12.9141 100.942 16.5651H100.948Z"
        fill="#1485BD" />
      <path
        d="M111.819 17.5707H111.804C108.302 16.7363 107.918 16.1852 107.918 15.2108V15.159C107.918 14.1816 108.923 13.4964 110.362 13.4964C111.238 13.4964 112.111 13.6974 113.006 14.1085C113.161 14.1785 113.675 14.4922 114.223 14.8332C115.106 15.3813 116.265 15.1225 116.831 14.2516C117.415 13.3533 117.147 12.1536 116.238 11.5872C115.699 11.2492 115.197 10.9447 115.042 10.8686C113.633 10.1865 112.105 9.85156 110.41 9.85156C106.592 9.85156 103.923 12.1475 103.923 15.4331V15.4818C103.923 19.0079 106.211 20.2503 110.164 21.2034C113.289 21.9251 113.818 22.4884 113.818 23.4811V23.5328C113.818 24.6016 112.735 25.3202 111.119 25.3202C110.532 25.3202 109.431 25.0614 108.445 24.6199C107.66 24.2697 106.878 23.8373 106.23 23.4537C105.35 22.933 104.215 23.1918 103.658 24.0505L103.643 24.0718C103.068 24.9579 103.324 26.1454 104.215 26.7149C104.879 27.1381 105.545 27.5583 105.767 27.674C107.401 28.5206 109.196 28.9651 111.046 28.9651C115.157 28.9651 117.814 26.7149 117.814 23.2283V23.1796C117.814 20.2259 116.076 18.5999 111.819 17.5585V17.5707Z"
        fill="#1485BD" />
      <path
        d="M134.504 28.8001C135.964 28.8001 137.148 27.6153 137.148 26.1539C137.148 24.6925 135.964 23.5078 134.504 23.5078C133.043 23.5078 131.859 24.6925 131.859 26.1539C131.859 27.6153 133.043 28.8001 134.504 28.8001Z"
        fill="#1485BD" />
      <path
        d="M153.697 36.9996C150.46 36.9996 147.481 35.2335 145.926 32.3894L136.761 15.6235C136.326 14.8288 135.519 14.3538 134.622 14.3629C133.718 14.369 132.924 14.8501 132.498 15.651L123.673 32.2889C122.134 35.1939 119.136 36.9965 115.85 36.9965H2.69866C1.64887 36.9965 0.796875 36.1439 0.796875 35.0934C0.796875 34.0429 1.64887 33.1903 2.69866 33.1903H115.85C117.725 33.1903 119.435 32.161 120.311 30.5045L129.135 13.8666C130.209 11.8386 132.303 10.5719 134.597 10.5566C134.609 10.5566 134.625 10.5566 134.637 10.5566C136.916 10.5566 139.006 11.796 140.099 13.7965L149.264 30.5624C150.149 32.1854 151.847 33.1903 153.697 33.1903C156.481 33.1903 158.748 30.9217 158.748 28.1355V17.8312C158.748 16.7807 159.6 15.9281 160.65 15.9281C161.7 15.9281 162.552 16.7807 162.552 17.8312V28.1355C162.552 33.0228 158.578 36.9996 153.694 36.9996H153.697Z"
        fill="#EF6A24" />
    </svg>
    <div class="header-right">
      <div class="pill-badge"><span class="pulse-dot"></span><span>Platinum Sponsor</span></div>
    </div>
  </header> <!-- HERO -->
  <section class="hero">
    <div class="hero-eyebrow"> <span class="hero-eyebrow-star"
        style="width:6px;height:6px;border-radius:50%;background:var(--orange);display:inline-block;"></span>
      <span>IIT2026 Conference · Long Beach, CA · April 22–25</span>
    </div>
    <h1 class="hero-headline">Where <em>AI Meets</em><br />Innovation at IIT2026
    </h1>
    <p class="hero-sub">Occams AI is proud to be a <strong>Platinum Sponsor</strong> at the IIT Alumni Conference 2026 —
      a historic global gathering of over <strong>1,000 visionaries, entrepreneurs, and technologists</strong>. Come
      explore how AI-powered workflows are reshaping the future.
    </p> <!-- LIVE WORKFLOWS -->
    <section class="wf-section">
      <div class="wf-section-inner">
        <div class="wf-eyebrow reveal"><span class="wf-eyebrow-dot"></span><span>Live at IIT2026 &nbsp;&middot;&nbsp;
            Booth Demo</span></div>
        <h2 class="wf-heading reveal">Choose a Workflow to <em>Experience</em></h2>
        <p class="wf-subhead reveal">Scan the QR code or tap a card below to see Occams AI running live &mdash; real
          systems, real results, in under 5 minutes.</p>
        <div class="wf-grid">
          <div class="wfc wfc-blue reveal">
            <div class="wfci"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <circle cx="12" cy="12" r="6" />
                <circle cx="12" cy="12" r="2" />
              </svg></div>
            <h3 class="wfc-title">Lead Warm-Up</h3>
            <p class="wfc-desc">Fill the form and watch a personalised SMS and email fire to your phone in seconds
              &mdash; researched and written by AI. See how Occams turns cold leads into warm conversations
              automatically.</p>
            <div class="wfc-tags"><span class="wfc-tag">SMS</span><span class="wfc-tag">Email</span><span
                class="wfc-tag">Lead Enrichment</span><span class="wfc-tag">AI Copywriting</span></div>
            <div class="qr-code">
              <img src="https://occams.ai/assets/images/leads-warm-up.png">
            </div>
            <a href="https://occams.ai/iit/leads-warm-up" class="wfc-cta">Try this workflow <svg width="14" height="14"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12" />
                <polyline points="12 5 19 12 12 19" />
              </svg></a>
          </div>
          <div class="wfc wfc-orange reveal">
            <div class="wfci"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <line x1="2" y1="10" x2="22" y2="10" />
                <line x1="6" y1="15" x2="10" y2="15" />
                <line x1="14" y1="15" x2="16" y2="15" />
              </svg></div>
            <h3 class="wfc-title">AR Automation</h3>
            <p class="wfc-desc">We create a dummy invoice in QuickBooks with your details, then trigger the full overdue
              reminder and late fee sequence &mdash; so you see exactly how AI chases receivables without lifting a
              finger.</p>
            <div class="wfc-tags"><span class="wfc-tag">QuickBooks</span><span class="wfc-tag">Invoice</span><span
                class="wfc-tag">Late Fee</span><span class="wfc-tag">Auto-Reminder</span></div>
            <div class="qr-code">
              <img src="https://occams.ai/assets/images/ar-automation.png">
            </div>
            <a href="https://occams.ai/iit/ar-automation" class="wfc-cta">Try this workflow <svg width="14" height="14"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12" />
                <polyline points="12 5 19 12 12 19" />
              </svg></a>
          </div>
          <div class="wfc wfc-teal reveal">
            <div class="wfci"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg></div>
            <h3 class="wfc-title">Retaining Clients</h3>
            <p class="wfc-desc">Register your number, then place a missed call to our demo line. Watch the automated
              re-engagement reply land within 90 seconds &mdash; this is how Occams AI prevents churn before it happens.
            </p>
            <div class="wfc-tags"><span class="wfc-tag">Missed Call</span><span class="wfc-tag">Auto-Reply
                SMS</span><span class="wfc-tag">Churn Prevention</span></div>
            <div class="qr-code">
              <img src="https://occams.ai/assets/images/retaining-clients.png">
            </div>
            <a href="https://occams.ai/iit/retaining-clients" class="wfc-cta">Try this workflow <svg width="14"
                height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12" />
                <polyline points="12 5 19 12 12 19" />
              </svg></a>
          </div>
        </div>
      </div>
    </section>
  </section> <!-- ABOUT THE CONFERENCE -->
  <section class="section reveal" id="about">
    <div class="section-inner">
      <div class="section-tag"><span class="dot"></span><span>About the Conference</span></div>
      <h2 class="section-title">Celebrating <em>75 Years</em> of IIT Excellence</h2>
      <p class="section-sub">A historic global gathering of visionaries, entrepreneurs, technologists, and changemakers
        — open to all professionals, hosted steps from the California coast.</p>
      <div class="about-grid">
        <div class="about-card reveal">
          <div class="about-card-icon icon-blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10" />
              <line x1="2" y1="12" x2="22" y2="12" />
              <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
            </svg></div>
          <h3>Global Scale</h3>
          <p>Connect with over 1,000 leaders from around the world spanning industries from technology and healthcare to
            finance and global policy.</p>
        </div>
        <div class="about-card reveal">
          <div class="about-card-icon icon-orange"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <polygon
                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
            </svg></div>
          <h3>Fortune 500 Leaders</h3>
          <p>Engage with Fortune 500 founders, CEOs, industry influencers and changemakers who are shaping the
            trajectory of global innovation.</p>
        </div>
        <div class="about-card reveal">
          <div class="about-card-icon icon-blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z" />
              <path d="M19 10v2a7 7 0 0 1-14 0v-2" />
              <line x1="12" y1="19" x2="12" y2="23" />
              <line x1="8" y1="23" x2="16" y2="23" />
            </svg></div>
          <h3>World-Class Speakers</h3>
          <p>Keynotes from global thought leaders across artificial intelligence, sustainability, investment, and
            international business development.</p>
        </div>
        <div class="about-card reveal">
          <div class="about-card-icon icon-orange"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="4" />
              <line x1="12" y1="2" x2="12" y2="6" />
              <line x1="12" y1="18" x2="12" y2="22" />
              <line x1="4.93" y1="4.93" x2="7.76" y2="7.76" />
              <line x1="16.24" y1="16.24" x2="19.07" y2="19.07" />
              <line x1="2" y1="12" x2="6" y2="12" />
              <line x1="18" y1="12" x2="22" y2="12" />
              <line x1="4.93" y1="19.07" x2="7.76" y2="16.24" />
              <line x1="16.24" y1="7.76" x2="19.07" y2="4.93" />
            </svg></div>
          <h3>Beyond the Conference</h3>
          <p>Exclusive evening entertainment, cultural celebrations, NVIDIA workshops, GTM sessions, and curated local
            experiences in vibrant Long Beach.</p>
        </div>
        <div class="about-highlight reveal">
          <div class="quote-mark">"</div>
          <div class="hl-body">
            <p class="hl-quote">Have immense respect for the academic and humanitarian work carried out by the IIT
              alumni</p>
            <div class="hl-attribution">
              <div class="hl-attr-line"></div>
              <div>
                <p class="hl-name">Bill Clinton</p>
                <p class="hl-title">42nd President of the United States</p>
              </div>
            </div>
          </div>
          <div class="hl-tagline">
            <p class="hl-tag-pre">IIT2026 Conference</p>
            <p class="hl-tag-main">Innovate.<br />Ignite.<br />Thrive.</p>
          </div>
        </div>
      </div>
    </div>
  </section> <!-- CONFERENCE TRACKS -->
  <section class="section reveal" style="padding-top:0;">
    <div class="section-inner">
      <div class="section-tag"><span class="dot"></span><span>Conference Tracks</span></div>
      <h2 class="section-title">Unlock Your <em>Journey</em></h2>
      <p class="section-sub">Dive into four powerful tracks designed to challenge thinking, spark collaboration, and
        unlock new possibilities.</p>
      <div class="tracks-grid">
        <div class="track-card reveal">
          <div class="track-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="4" y="4" width="16" height="16" rx="2" />
              <rect x="9" y="9" width="6" height="6" />
              <line x1="9" y1="1" x2="9" y2="4" />
              <line x1="15" y1="1" x2="15" y2="4" />
              <line x1="9" y1="20" x2="9" y2="23" />
              <line x1="15" y1="20" x2="15" y2="23" />
              <line x1="20" y1="9" x2="23" y2="9" />
              <line x1="20" y1="14" x2="23" y2="14" />
              <line x1="1" y1="9" x2="4" y2="9" />
              <line x1="1" y1="14" x2="4" y2="14" />
            </svg></div>
          <h3>Artificial Intelligence</h3>
          <p>Explore the frontier of AI — from autonomous systems and generative models to enterprise deployment and
            ethical AI governance.</p> <span class="track-tag">AI Track</span>
        </div>
        <div class="track-card reveal">
          <div class="track-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z" />
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
            </svg></div>
          <h3>Health & Sustainability</h3>
          <p>Discover innovations at the intersection of life sciences, climate tech, and sustainable systems for a
            better tomorrow.</p> <span class="track-tag">Health Track</span>
        </div>
        <div class="track-card reveal">
          <div class="track-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
              <polyline points="17 6 23 6 23 12" />
            </svg></div>
          <h3>Investment</h3>
          <p>Connect with VCs, angel investors, and founders navigating the next wave of capital formation and startup
            ecosystems.</p> <span class="track-tag">Investment Track</span>
        </div>
        <div class="track-card reveal">
          <div class="track-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="5" r="3" />
              <circle cx="19" cy="19" r="3" />
              <circle cx="5" cy="19" r="3" />
              <line x1="12" y1="8" x2="5" y2="16" />
              <line x1="12" y1="8" x2="19" y2="16" />
            </svg></div>
          <h3>Global Connect</h3>
          <p>Bridge continents through conversations on policy, trade, diaspora networks, and international
            collaboration at scale.</p> <span class="track-tag">Global Track</span>
        </div>
      </div>
    </div>
  </section> <!-- WORKFLOWS (DARK) -->
  <section class="section workflows-bg reveal" id="workflows">
    <div class="bg-dots" style="position:absolute;inset:0;pointer-events:none;z-index:0;"></div>
    <div class="section-inner" style="position:relative;z-index:1;">
      <div class="section-tag"><span class="dot"></span><span>Occams AI Workflows</span></div>
      <h2 class="section-title">AI Workflows That <em>Transform</em>How You Work</h2>
      <p class="section-sub">We build intelligent, end-to-end automation workflows that eliminate friction and multiply
        output. See them live at our booth.</p>
      <div class="wf-grid">
        <div class="wf-card reveal">
          <div class="wf-num">01</div>
          <div class="wf-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
            </svg></div>
          <h3>Intelligent Automation</h3>
          <p>End-to-end workflow automation powered by large language models — from intake to output, without manual
            bottlenecks.</p> <span class="wf-tag">Core Platform</span>
        </div>
        <div class="wf-card reveal">
          <div class="wf-num">02</div>
          <div class="wf-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="10" rx="2" />
              <circle cx="12" cy="5" r="2" />
              <path d="M12 7v4" />
              <line x1="8" y1="16" x2="8" y2="16" />
              <line x1="16" y1="16" x2="16" y2="16" />
            </svg></div>
          <h3>Conversational AI Agents</h3>
          <p>Deploy context-aware AI assistants that integrate with your existing systems — CRM, ERP, documents, and
            data sources.</p> <span class="wf-tag">Agent Layer</span>
        </div>
        <div class="wf-card reveal">
          <div class="wf-num">03</div>
          <div class="wf-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path
                d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96-.46 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z" />
              <path
                d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96-.46 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z" />
            </svg></div>
          <h3>Decision Intelligence</h3>
          <p>Transform raw data into actionable insights with AI-driven analysis, pattern recognition, and predictive
            recommendations.</p> <span class="wf-tag">Analytics</span>
        </div>
        <div class="wf-card reveal">
          <div class="wf-num">04</div>
          <div class="wf-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
              <polyline points="14 2 14 8 20 8" />
              <line x1="16" y1="13" x2="8" y2="13" />
              <line x1="16" y1="17" x2="8" y2="17" />
            </svg></div>
          <h3>Document Processing</h3>
          <p>Extract, classify, and act on information from any document type — contracts, reports, emails — at
            enterprise scale.</p> <span class="wf-tag">Data Layer</span>
        </div>
        <div class="wf-card reveal">
          <div class="wf-num">05</div>
          <div class="wf-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
              <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
            </svg></div>
          <h3>System Integration</h3>
          <p>Connect siloed tools and platforms through intelligent middleware — enabling seamless cross-system
            orchestration.</p> <span class="wf-tag">Integration</span>
        </div>
        <div class="wf-card reveal">
          <div class="wf-num">06</div>
          <div class="wf-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10" />
              <polygon points="10 8 16 12 10 16 10 8" />
            </svg></div>
          <h3>Live Demo Experience</h3>
          <p>Walk through real, production-grade workflows solving real business problems — not slide decks, not
            mockups. Live systems.</p> <span class="wf-tag">At Our Booth</span>
        </div>
      </div>
      <div class="wf-demo-strip reveal">
        <div>
          <h3>See It Live at Our Booth</h3>
          <p>Scan to access our interactive workflow demos — or visit us at the IIT2026 conference floor.</p>
        </div> 
        <!-- <span style="font-size:13px;color:rgba(255,255,255,.5);font-style:italic;">Scan the QR code or visit our
          booth</span> -->
      </div>
    </div>
  </section> <!-- WHY OCCAMS AI -->
  <section class="section reveal">
    <div class="section-inner">
      <div class="section-tag"><span class="dot"></span><span>Why Occams AI</span></div>
      <h2 class="section-title">Built for <em>Real-World</em> Impact</h2>
      <p class="section-sub">We don't build AI proofs-of-concept. We deploy production systems that create measurable
        business value from day one.</p>
      <div class="why-grid">
        <div class="why-card reveal">
          <div class="why-card-top">
            <div class="why-icon-wrap icon-blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <circle cx="12" cy="12" r="6" />
                <circle cx="12" cy="12" r="2" />
              </svg></div>
            <h3>Outcome-Focused</h3>
          </div>
          <p>Every workflow is designed around a specific business outcome — reduced cost, faster decisions, higher
            revenue. We measure what matters.</p>
        </div>
        <div class="why-card reveal">
          <div class="why-card-top">
            <div class="why-icon-wrap icon-orange"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
              </svg></div>
            <h3>Enterprise-Ready</h3>
          </div>
          <p>Security-first architecture, compliance-aware deployment, and integration with the tools your teams already
            use.</p>
        </div>
        <div class="why-card reveal">
          <div class="why-card-top">
            <div class="why-icon-wrap icon-blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z" />
                <path
                  d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z" />
                <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0" />
                <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5" />
              </svg></div>
            <h3>Fast to Deploy</h3>
          </div>
          <p>From scoping to live system in weeks, not months. Our modular approach means you see value fast and scale
            on your terms.</p>
        </div>
        <div class="why-card reveal">
          <div class="why-card-top">
            <div class="why-icon-wrap icon-orange"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg></div>
            <h3>Collaborative Approach</h3>
          </div>
          <p>We work as an extension of your team — not a vendor. Deep discovery, co-creation, and ongoing optimization.
          </p>
        </div>
        <div class="why-card reveal">
          <div class="why-card-top">
            <div class="why-icon-wrap icon-blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path
                  d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
              </svg></div>
            <h3>Cutting-Edge Models</h3>
          </div>
          <p>We leverage the best foundation models — GPT-4, Claude, Gemini — and fine-tune them to your domain and
            data.</p>
        </div>
        <div class="why-card reveal">
          <div class="why-card-top">
            <div class="why-icon-wrap icon-orange"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="23 4 23 10 17 10" />
                <polyline points="1 20 1 14 7 14" />
                <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
              </svg></div>
            <h3>Always Evolving</h3>
          </div>
          <p>AI is moving fast. Our systems are built to adapt — model updates, capability expansions, and workflow
            improvements as the landscape shifts.</p>
        </div>
      </div>
    </div>
  </section> <!-- MEET US AT THE BOOTH -->
  <section class="section booth-section reveal" id="booth">
    <div class="booth-inner">
      <div class="booth-text">
        <div class="section-tag" style="margin-bottom:20px;"><span class="dot"></span><span>Find Us at IIT2026</span>
        </div>
        <h2>Meet the Team.<br />See the <em>Demos</em>. Transform Your Business.</h2>
        <p>Visit the Occams AI booth at IIT2026 to see our AI workflows running live. Talk directly with our team, get a
          personalised walkthrough, and discover how we can apply these systems to your specific challenges.</p>
        <div class="booth-details">
          <div class="booth-item">
            <div class="booth-item-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
              </svg></div>
            <p><strong>Dates:</strong> April 22–25, 2026</p>
          </div>
          <div class="booth-item">
            <div class="booth-item-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                <circle cx="12" cy="10" r="3" />
              </svg></div>
            <p><strong>Venue:</strong> Long Beach Convention Center, CA</p>
          </div>
          <div class="booth-item">
            <div class="booth-item-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="6" />
                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
              </svg></div>
            <p><strong>Sponsorship:</strong> Platinum Partner — IIT Alumni Conference</p>
          </div>
          <div class="booth-item">
            <div class="booth-item-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="2" y1="12" x2="22" y2="12" />
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
              </svg></div>
            <p><strong>Learn more:</strong> <a href="https://www.iit2026.org/" target="_blank"
                style="color:var(--blue);font-weight:600;"> www.iit2026.org</a></p>
          </div>
        </div>
      </div>
      <div class="booth-visual">
        <div class="booth-card">
          <div class="plat-badge"> <span>Platinum Sponsor</span> </div>
          <div class="booth-logo-wrap"><img
              src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20169%2037%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M160.12%204.59243C159.554%206.35245%20158.285%207.72575%20156.52%208.32257C156.392%208.3652%20156.167%208.40783%20156.064%208.4596C155.918%208.53572%20155.915%208.75192%20156.064%208.82804C156.164%208.87981%20156.399%208.92244%20156.523%208.96507C158.197%209.5284%20159.527%2010.8804%20160.08%2012.5582C160.117%2012.6739%20160.15%2012.8596%20160.199%2012.9601C160.233%2013.0271%20160.29%2013.0576%20160.357%2013.0819H160.415C160.482%2013.0606%20160.54%2013.0271%20160.573%2012.9601C160.631%2012.8353%20160.674%2012.6039%20160.725%2012.4607C161.291%2010.8347%20162.594%209.53753%20164.222%208.97725C164.365%208.92853%20164.52%208.89808%20164.66%208.84936C164.76%208.81282%20164.797%208.76105%20164.821%208.65752V8.63925L164.797%208.56313C164.782%208.53268%20164.763%208.50223%20164.736%208.48396C164.672%208.43524%20164.456%208.39565%20164.365%208.3652C162.551%207.77447%20161.246%206.43771%20160.662%204.62592C160.613%204.47671%20160.601%204.21789%20160.394%204.21484H160.391C160.19%204.21484%20160.178%204.4554%20160.129%204.59852%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M44.6952%2015.5938L44.1719%2016.288C44.3301%2016.0444%2044.5035%2015.813%2044.6952%2015.5938Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M54.1182%2024.521C53.5035%2023.9059%2052.5602%2023.8115%2051.8117%2024.25C50.9719%2024.7433%2049.9921%2025.0265%2048.9484%2025.0265C45.8142%2025.0265%2043.2735%2022.4839%2043.2735%2019.3475C43.2735%2018.2239%2043.599%2017.1764%2044.1589%2016.2964L39.8594%2022.0058C41.0065%2025.943%2044.6397%2028.8206%2048.9453%2028.8206C50.7163%2028.8206%2052.3777%2028.3334%2053.7956%2027.4838C54.8393%2026.8596%2055.0067%2025.4132%2054.1486%2024.5545L54.1151%2024.521H54.1182ZM41.0583%2014.1131L41.7338%2013.2148C41.4903%2013.5011%2041.2652%2013.7995%2041.0583%2014.1131Z%22%20fill%3D%22%23EF6A24%22/%3E%3Cpath%20d%3D%22M54.1554%2014.1419L54.125%2014.1724C53.5103%2014.7875%2052.567%2014.8819%2051.8185%2014.4434C50.9787%2013.9501%2049.9989%2013.67%2048.9552%2013.67C47.2603%2013.67%2045.7389%2014.4129%2044.6982%2015.5914C44.5035%2015.8106%2044.33%2016.0451%2044.1718%2016.2887V16.2948L39.8692%2022.0042L36.8264%2026.0449C35.1132%2027.7592%2032.749%2028.8189%2030.1351%2028.8189H30.1017C30.0652%2028.8189%2030.0317%2028.8189%2029.9952%2028.8189C24.8315%2028.7458%2020.6719%2024.5315%2020.6719%2019.3489C20.6719%2014.1663%2024.9106%209.87891%2030.1382%209.87891C31.9122%209.87891%2033.5705%2010.3661%2034.9885%2011.2157C36.0322%2011.8399%2036.1995%2013.2863%2035.3384%2014.145L35.3049%2014.1785C34.6903%2014.7936%2033.747%2014.888%2032.9985%2014.4495C32.1586%2013.9562%2031.1788%2013.676%2030.1351%2013.676C27.001%2013.676%2024.4602%2016.2186%2024.4602%2019.352C24.4602%2022.4853%2027.001%2025.0309%2030.1351%2025.0309C31.6261%2025.0309%2032.9833%2024.4554%2033.9965%2023.5084L34.0756%2023.4049L41.0651%2014.1206L41.7406%2013.2223C43.475%2011.1791%2046.0645%209.88195%2048.9552%209.88195H49.0008C50.7566%209.89109%2052.3997%2010.3783%2053.8055%2011.2187C54.8461%2011.8429%2055.0135%2013.2893%2054.1554%2014.148V14.1419Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M9.46327%209.88195C4.23565%209.88195%200%2014.1206%200%2019.3489C0%2024.5772%204.23565%2028.8189%209.46327%2028.8189C14.6909%2028.8189%2018.9235%2024.5772%2018.9235%2019.3489C18.9235%2014.1206%2014.6878%209.87891%209.46327%209.87891V9.88195ZM9.46327%2025.0248C6.32913%2025.0248%203.79139%2022.4853%203.79139%2019.3489C3.79139%2016.2125%206.33218%2013.673%209.46327%2013.673C12.5944%2013.673%2015.1351%2016.2156%2015.1351%2019.3489C15.1351%2022.4822%2012.5944%2025.0248%209.46327%2025.0248Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M65.6893%209.88102C60.3522%209.91147%2056.0617%2014.3633%2056.29%2019.7621C56.4969%2024.6159%2060.4191%2028.5713%2065.2694%2028.8088C67.5789%2028.9215%2069.7181%2028.2059%2071.416%2026.9301C71.416%2027.4477%2071.6259%2027.9167%2071.9637%2028.2546C72.3045%2028.5957%2072.77%2028.8027%2073.2873%2028.8027H73.336C74.3675%2028.8027%2075.2074%2027.9654%2075.2074%2026.9301V19.5033C75.2074%2014.2293%2070.9626%209.85057%2065.6893%209.88102ZM65.7441%2025.0239C62.61%2025.0239%2060.0722%2022.4843%2060.0722%2019.348C60.0722%2016.2116%2062.613%2013.6721%2065.7441%2013.6721C68.8752%2013.6721%2071.416%2016.2147%2071.416%2019.348C71.416%2022.4813%2068.8752%2025.0239%2065.7441%2025.0239Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M100.948%2016.5651V26.912C100.948%2027.9565%20100.102%2028.806%2099.0554%2028.806C98.0117%2028.806%2097.1627%2027.9595%2097.1627%2026.912V16.5224C97.1627%2014.9634%2095.8878%2013.6418%2094.3298%2013.6692C92.8206%2013.6966%2091.6034%2014.9329%2091.6034%2016.4493V26.912C91.6034%2027.9565%2090.7575%2028.806%2089.7108%2028.806C88.6671%2028.806%2087.8181%2027.9595%2087.8181%2026.912V16.5224C87.8181%2014.9634%2086.5432%2013.6388%2084.9852%2013.6692C83.476%2013.6997%2082.2619%2014.9329%2082.2619%2016.4493V26.912C82.2619%2027.9565%2081.416%2028.806%2080.3692%2028.806C79.3255%2028.806%2078.4766%2027.9595%2078.4766%2026.912V16.5651C78.4766%2012.911%2081.4646%209.84165%2085.113%209.88124C86.9113%209.90255%2088.5332%2010.6455%2089.7077%2011.8361C90.8823%2010.6455%2092.5072%209.90255%2094.3085%209.88124C97.9569%209.84165%20100.942%2012.9141%20100.942%2016.5651H100.948Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M111.819%2017.5707H111.804C108.302%2016.7363%20107.918%2016.1852%20107.918%2015.2108V15.159C107.918%2014.1816%20108.923%2013.4964%20110.362%2013.4964C111.238%2013.4964%20112.111%2013.6974%20113.006%2014.1085C113.161%2014.1785%20113.675%2014.4922%20114.223%2014.8332C115.106%2015.3813%20116.265%2015.1225%20116.831%2014.2516C117.415%2013.3533%20117.147%2012.1536%20116.238%2011.5872C115.699%2011.2492%20115.197%2010.9447%20115.042%2010.8686C113.633%2010.1865%20112.105%209.85156%20110.41%209.85156C106.592%209.85156%20103.923%2012.1475%20103.923%2015.4331V15.4818C103.923%2019.0079%20106.211%2020.2503%20110.164%2021.2034C113.289%2021.9251%20113.818%2022.4884%20113.818%2023.4811V23.5328C113.818%2024.6016%20112.735%2025.3202%20111.119%2025.3202C110.532%2025.3202%20109.431%2025.0614%20108.445%2024.6199C107.66%2024.2697%20106.878%2023.8373%20106.23%2023.4537C105.35%2022.933%20104.215%2023.1918%20103.658%2024.0505L103.643%2024.0718C103.068%2024.9579%20103.324%2026.1454%20104.215%2026.7149C104.879%2027.1381%20105.545%2027.5583%20105.767%2027.674C107.401%2028.5206%20109.196%2028.9651%20111.046%2028.9651C115.157%2028.9651%20117.814%2026.7149%20117.814%2023.2283V23.1796C117.814%2020.2259%20116.076%2018.5999%20111.819%2017.5585V17.5707Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M134.504%2028.8001C135.964%2028.8001%20137.148%2027.6153%20137.148%2026.1539C137.148%2024.6925%20135.964%2023.5078%20134.504%2023.5078C133.043%2023.5078%20131.859%2024.6925%20131.859%2026.1539C131.859%2027.6153%20133.043%2028.8001%20134.504%2028.8001Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M153.697%2036.9996C150.46%2036.9996%20147.481%2035.2335%20145.926%2032.3894L136.761%2015.6235C136.326%2014.8288%20135.519%2014.3538%20134.622%2014.3629C133.718%2014.369%20132.924%2014.8501%20132.498%2015.651L123.673%2032.2889C122.134%2035.1939%20119.136%2036.9965%20115.85%2036.9965H2.69866C1.64887%2036.9965%200.796875%2036.1439%200.796875%2035.0934C0.796875%2034.0429%201.64887%2033.1903%202.69866%2033.1903H115.85C117.725%2033.1903%20119.435%2032.161%20120.311%2030.5045L129.135%2013.8666C130.209%2011.8386%20132.303%2010.5719%20134.597%2010.5566C134.609%2010.5566%20134.625%2010.5566%20134.637%2010.5566C136.916%2010.5566%20139.006%2011.796%20140.099%2013.7965L149.264%2030.5624C150.149%2032.1854%20151.847%2033.1903%20153.697%2033.1903C156.481%2033.1903%20158.748%2030.9217%20158.748%2028.1355V17.8312C158.748%2016.7807%20159.6%2015.9281%20160.65%2015.9281C161.7%2015.9281%20162.552%2016.7807%20162.552%2017.8312V28.1355C162.552%2033.0228%20158.578%2036.9996%20153.694%2036.9996H153.697Z%22%20fill%3D%22%23EF6A24%22/%3E%3C/svg%3E"
              alt="Occams AI" style="width:260px;height:auto;display:block;margin:0 auto;" /></div>
          <div class="booth-card-divider"></div>
          <div class="booth-info-row">
            <div class="booth-info-item">
              <div class="b-num">Apr 22</div>
              <div class="b-lbl">Start Date</div>
            </div>
            <div class="booth-info-item">
              <div class="b-num">Apr 25</div>
              <div class="b-lbl">End Date</div>
            </div>
            <div class="booth-info-item">
              <div class="b-num">LB, CA</div>
              <div class="b-lbl">Location</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> <!-- AGENDA HIGHLIGHTS -->
  <section class="section reveal">
    <div class="section-inner">
      <div class="section-tag"><span class="dot"></span><span>Conference Schedule</span></div>
      <h2 class="section-title">4 Days of <em>Inspiration</em></h2>
      <p class="section-sub">A packed agenda of keynotes, workshops, networking sessions, and special evening events
        across four days in Long Beach.</p>
      <div class="agenda-grid">
        <div class="agenda-card reveal">
          <div class="agenda-date-badge">
            <div class="aday">22</div>
            <div class="amon">April</div>
          </div>
          <div class="agenda-content">
            <h4>Opening Day & Keynotes</h4>
            <p>Conference kick-off with opening ceremonies, high-profile keynote speakers, and the launch of all four
              conference tracks.</p> <span class="agenda-tag tag-blue">Day 1</span>
          </div>
        </div>
        <div class="agenda-card reveal">
          <div class="agenda-date-badge">
            <div class="aday">23</div>
            <div class="amon">April</div>
          </div>
          <div class="agenda-content">
            <h4>Deep Dives & NVIDIA Workshop</h4>
            <p>Hands-on NVIDIA AI workshop, GTM Workshop for Founders, and intensive breakout sessions across all
              tracks.</p> <span class="agenda-tag tag-orange">Day 2</span>
          </div>
        </div>
        <div class="agenda-card reveal">
          <div class="agenda-date-badge">
            <div class="aday">24</div>
            <div class="amon">April</div>
          </div>
          <div class="agenda-content">
            <h4>Networking & Special Events</h4>
            <p>Curated networking sessions, Breakfast with Jesse Smith, Youth Workshop, IIT2026 Golf, and an evening of
              Dinner, Comedy & Classical Music.</p> <span class="agenda-tag tag-blue">Day 3</span>
          </div>
        </div>
        <div class="agenda-card reveal">
          <div class="agenda-date-badge">
            <div class="aday">25</div>
            <div class="amon">April</div>
          </div>
          <div class="agenda-content">
            <h4>IIT Impact Awards & Closing</h4>
            <p>Shankar Ehsaan Loy live in concert, IIT Impact Awards ceremony, Yoga & Meditation, and the grand Closing
              Ceremony.</p> <span class="agenda-tag tag-orange">Day 4</span>
          </div>
        </div>
      </div>
    </div>
  </section> <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-left"> <img class="footer-logo-img"
        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20169%2037%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M160.12%204.59243C159.554%206.35245%20158.285%207.72575%20156.52%208.32257C156.392%208.3652%20156.167%208.40783%20156.064%208.4596C155.918%208.53572%20155.915%208.75192%20156.064%208.82804C156.164%208.87981%20156.399%208.92244%20156.523%208.96507C158.197%209.5284%20159.527%2010.8804%20160.08%2012.5582C160.117%2012.6739%20160.15%2012.8596%20160.199%2012.9601C160.233%2013.0271%20160.29%2013.0576%20160.357%2013.0819H160.415C160.482%2013.0606%20160.54%2013.0271%20160.573%2012.9601C160.631%2012.8353%20160.674%2012.6039%20160.725%2012.4607C161.291%2010.8347%20162.594%209.53753%20164.222%208.97725C164.365%208.92853%20164.52%208.89808%20164.66%208.84936C164.76%208.81282%20164.797%208.76105%20164.821%208.65752V8.63925L164.797%208.56313C164.782%208.53268%20164.763%208.50223%20164.736%208.48396C164.672%208.43524%20164.456%208.39565%20164.365%208.3652C162.551%207.77447%20161.246%206.43771%20160.662%204.62592C160.613%204.47671%20160.601%204.21789%20160.394%204.21484H160.391C160.19%204.21484%20160.178%204.4554%20160.129%204.59852%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M44.6952%2015.5938L44.1719%2016.288C44.3301%2016.0444%2044.5035%2015.813%2044.6952%2015.5938Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M54.1182%2024.521C53.5035%2023.9059%2052.5602%2023.8115%2051.8117%2024.25C50.9719%2024.7433%2049.9921%2025.0265%2048.9484%2025.0265C45.8142%2025.0265%2043.2735%2022.4839%2043.2735%2019.3475C43.2735%2018.2239%2043.599%2017.1764%2044.1589%2016.2964L39.8594%2022.0058C41.0065%2025.943%2044.6397%2028.8206%2048.9453%2028.8206C50.7163%2028.8206%2052.3777%2028.3334%2053.7956%2027.4838C54.8393%2026.8596%2055.0067%2025.4132%2054.1486%2024.5545L54.1151%2024.521H54.1182ZM41.0583%2014.1131L41.7338%2013.2148C41.4903%2013.5011%2041.2652%2013.7995%2041.0583%2014.1131Z%22%20fill%3D%22%23EF6A24%22/%3E%3Cpath%20d%3D%22M54.1554%2014.1419L54.125%2014.1724C53.5103%2014.7875%2052.567%2014.8819%2051.8185%2014.4434C50.9787%2013.9501%2049.9989%2013.67%2048.9552%2013.67C47.2603%2013.67%2045.7389%2014.4129%2044.6982%2015.5914C44.5035%2015.8106%2044.33%2016.0451%2044.1718%2016.2887V16.2948L39.8692%2022.0042L36.8264%2026.0449C35.1132%2027.7592%2032.749%2028.8189%2030.1351%2028.8189H30.1017C30.0652%2028.8189%2030.0317%2028.8189%2029.9952%2028.8189C24.8315%2028.7458%2020.6719%2024.5315%2020.6719%2019.3489C20.6719%2014.1663%2024.9106%209.87891%2030.1382%209.87891C31.9122%209.87891%2033.5705%2010.3661%2034.9885%2011.2157C36.0322%2011.8399%2036.1995%2013.2863%2035.3384%2014.145L35.3049%2014.1785C34.6903%2014.7936%2033.747%2014.888%2032.9985%2014.4495C32.1586%2013.9562%2031.1788%2013.676%2030.1351%2013.676C27.001%2013.676%2024.4602%2016.2186%2024.4602%2019.352C24.4602%2022.4853%2027.001%2025.0309%2030.1351%2025.0309C31.6261%2025.0309%2032.9833%2024.4554%2033.9965%2023.5084L34.0756%2023.4049L41.0651%2014.1206L41.7406%2013.2223C43.475%2011.1791%2046.0645%209.88195%2048.9552%209.88195H49.0008C50.7566%209.89109%2052.3997%2010.3783%2053.8055%2011.2187C54.8461%2011.8429%2055.0135%2013.2893%2054.1554%2014.148V14.1419Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M9.46327%209.88195C4.23565%209.88195%200%2014.1206%200%2019.3489C0%2024.5772%204.23565%2028.8189%209.46327%2028.8189C14.6909%2028.8189%2018.9235%2024.5772%2018.9235%2019.3489C18.9235%2014.1206%2014.6878%209.87891%209.46327%209.87891V9.88195ZM9.46327%2025.0248C6.32913%2025.0248%203.79139%2022.4853%203.79139%2019.3489C3.79139%2016.2125%206.33218%2013.673%209.46327%2013.673C12.5944%2013.673%2015.1351%2016.2156%2015.1351%2019.3489C15.1351%2022.4822%2012.5944%2025.0248%209.46327%2025.0248Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M65.6893%209.88102C60.3522%209.91147%2056.0617%2014.3633%2056.29%2019.7621C56.4969%2024.6159%2060.4191%2028.5713%2065.2694%2028.8088C67.5789%2028.9215%2069.7181%2028.2059%2071.416%2026.9301C71.416%2027.4477%2071.6259%2027.9167%2071.9637%2028.2546C72.3045%2028.5957%2072.77%2028.8027%2073.2873%2028.8027H73.336C74.3675%2028.8027%2075.2074%2027.9654%2075.2074%2026.9301V19.5033C75.2074%2014.2293%2070.9626%209.85057%2065.6893%209.88102ZM65.7441%2025.0239C62.61%2025.0239%2060.0722%2022.4843%2060.0722%2019.348C60.0722%2016.2116%2062.613%2013.6721%2065.7441%2013.6721C68.8752%2013.6721%2071.416%2016.2147%2071.416%2019.348C71.416%2022.4813%2068.8752%2025.0239%2065.7441%2025.0239Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M100.948%2016.5651V26.912C100.948%2027.9565%20100.102%2028.806%2099.0554%2028.806C98.0117%2028.806%2097.1627%2027.9595%2097.1627%2026.912V16.5224C97.1627%2014.9634%2095.8878%2013.6418%2094.3298%2013.6692C92.8206%2013.6966%2091.6034%2014.9329%2091.6034%2016.4493V26.912C91.6034%2027.9565%2090.7575%2028.806%2089.7108%2028.806C88.6671%2028.806%2087.8181%2027.9595%2087.8181%2026.912V16.5224C87.8181%2014.9634%2086.5432%2013.6388%2084.9852%2013.6692C83.476%2013.6997%2082.2619%2014.9329%2082.2619%2016.4493V26.912C82.2619%2027.9565%2081.416%2028.806%2080.3692%2028.806C79.3255%2028.806%2078.4766%2027.9595%2078.4766%2026.912V16.5651C78.4766%2012.911%2081.4646%209.84165%2085.113%209.88124C86.9113%209.90255%2088.5332%2010.6455%2089.7077%2011.8361C90.8823%2010.6455%2092.5072%209.90255%2094.3085%209.88124C97.9569%209.84165%20100.942%2012.9141%20100.942%2016.5651H100.948Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M111.819%2017.5707H111.804C108.302%2016.7363%20107.918%2016.1852%20107.918%2015.2108V15.159C107.918%2014.1816%20108.923%2013.4964%20110.362%2013.4964C111.238%2013.4964%20112.111%2013.6974%20113.006%2014.1085C113.161%2014.1785%20113.675%2014.4922%20114.223%2014.8332C115.106%2015.3813%20116.265%2015.1225%20116.831%2014.2516C117.415%2013.3533%20117.147%2012.1536%20116.238%2011.5872C115.699%2011.2492%20115.197%2010.9447%20115.042%2010.8686C113.633%2010.1865%20112.105%209.85156%20110.41%209.85156C106.592%209.85156%20103.923%2012.1475%20103.923%2015.4331V15.4818C103.923%2019.0079%20106.211%2020.2503%20110.164%2021.2034C113.289%2021.9251%20113.818%2022.4884%20113.818%2023.4811V23.5328C113.818%2024.6016%20112.735%2025.3202%20111.119%2025.3202C110.532%2025.3202%20109.431%2025.0614%20108.445%2024.6199C107.66%2024.2697%20106.878%2023.8373%20106.23%2023.4537C105.35%2022.933%20104.215%2023.1918%20103.658%2024.0505L103.643%2024.0718C103.068%2024.9579%20103.324%2026.1454%20104.215%2026.7149C104.879%2027.1381%20105.545%2027.5583%20105.767%2027.674C107.401%2028.5206%20109.196%2028.9651%20111.046%2028.9651C115.157%2028.9651%20117.814%2026.7149%20117.814%2023.2283V23.1796C117.814%2020.2259%20116.076%2018.5999%20111.819%2017.5585V17.5707Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M134.504%2028.8001C135.964%2028.8001%20137.148%2027.6153%20137.148%2026.1539C137.148%2024.6925%20135.964%2023.5078%20134.504%2023.5078C133.043%2023.5078%20131.859%2024.6925%20131.859%2026.1539C131.859%2027.6153%20133.043%2028.8001%20134.504%2028.8001Z%22%20fill%3D%22%231485BD%22/%3E%3Cpath%20d%3D%22M153.697%2036.9996C150.46%2036.9996%20147.481%2035.2335%20145.926%2032.3894L136.761%2015.6235C136.326%2014.8288%20135.519%2014.3538%20134.622%2014.3629C133.718%2014.369%20132.924%2014.8501%20132.498%2015.651L123.673%2032.2889C122.134%2035.1939%20119.136%2036.9965%20115.85%2036.9965H2.69866C1.64887%2036.9965%200.796875%2036.1439%200.796875%2035.0934C0.796875%2034.0429%201.64887%2033.1903%202.69866%2033.1903H115.85C117.725%2033.1903%20119.435%2032.161%20120.311%2030.5045L129.135%2013.8666C130.209%2011.8386%20132.303%2010.5719%20134.597%2010.5566C134.609%2010.5566%20134.625%2010.5566%20134.637%2010.5566C136.916%2010.5566%20139.006%2011.796%20140.099%2013.7965L149.264%2030.5624C150.149%2032.1854%20151.847%2033.1903%20153.697%2033.1903C156.481%2033.1903%20158.748%2030.9217%20158.748%2028.1355V17.8312C158.748%2016.7807%20159.6%2015.9281%20160.65%2015.9281C161.7%2015.9281%20162.552%2016.7807%20162.552%2017.8312V28.1355C162.552%2033.0228%20158.578%2036.9996%20153.694%2036.9996H153.697Z%22%20fill%3D%22%23EF6A24%22/%3E%3C/svg%3E"
        alt="Occams AI" /> <span class="footer-copy"> 2026 Occams AI. Platinum Sponsor, IIT Alumni Conference
        2026.</span> </div>
    <div class="footer-right"> <a href="https://www.iit2026.org/" target="_blank" class="footer-link">IIT2026.org</a>
    </div>
  </footer>
  <script>
    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Stagger child reveals inside grids
    document.querySelectorAll('.tracks-grid, .wf-grid, .why-grid, .agenda-grid, .about-grid').forEach(grid => {
      grid.querySelectorAll('.reveal').forEach((card, i) => {
        card.style.transitionDelay = (i * 0.09) + 's';
      });
    });
  </script>
</body>

</html>