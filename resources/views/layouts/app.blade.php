<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMA 2026 — Salon International de la Musique d\'Abidjan')</title>
    <meta name="description" content="@yield('meta_description', '12 et 13 novembre 2026 · Sofitel Cotonou, Bénin. Musique Africaine : De la scène au pouvoir d’influence. Rendez-vous incontournable des professionnels.')">
    
    <!-- Open Graph / Meta Réseaux Sociaux -->
    <meta property="og:title" content="@yield('title', 'SIMA 2026 — Salon International de la Musique d\'Abidjan')">
    <meta property="og:description" content="12 et 13 novembre 2026 · Sofitel Cotonou, Bénin. Musique Africaine : De la scène au pouvoir d’influence. Rendez-vous incontournable des professionnels.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/sima-hero-panel.jpg') }}">

    <link rel="icon" href="/favicon.ico" sizes="48x48" type="image/x-icon">
    <link rel="apple-touch-icon" href="/brand/sima-logo-header.png">

    <!-- Typographies Officielles : Montserrat, Saira & Inter (Groupe ADECO) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Saira:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Feuille de style originale SIMA 100% fidèle avec les directives couleurs de l'utilisateur -->
    <link rel="stylesheet" href="{{ asset('sima-original.css') }}?v={{ file_exists(public_path('sima-original.css')) ? filemtime(public_path('sima-original.css')) : time() }}">

    <!-- Styles et Scripts compilés par Vite (Tailwind CSS v4 & Alpine.js) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Déclaration des polices officielles Gotham de simaonline.net (400, 500, 600, 700, 800) */
        @font-face {
            font-family: 'Gotham';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url('{{ asset("fonts/Gotham-Book.otf") }}') format('opentype');
        }

        @font-face {
            font-family: 'Gotham';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url('{{ asset("fonts/Gotham-Book.otf") }}') format('opentype');
        }

        @font-face {
            font-family: 'Gotham';
            font-style: normal;
            font-weight: 600;
            font-display: swap;
            src: url('{{ asset("fonts/Gotham-Bold.otf") }}') format('opentype');
        }

        @font-face {
            font-family: 'Gotham';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url('{{ asset("fonts/Gotham-Bold.otf") }}') format('opentype');
        }

        @font-face {
            font-family: 'Gotham';
            font-style: normal;
            font-weight: 800;
            font-display: swap;
            src: url('{{ asset("fonts/Gotham-Bold.otf") }}') format('opentype');
        }

        /* Respect strict de la directive utilisateur :
           1. Header en BLANC avec écritures en BLEU.
           2. ZERO couleur jaune ou or nulle part.
        */
        :root {
            --sima-yellow: #0284c7 !important;
            --yellow: #0284c7 !important;
            --sima-offset-shadow: 7px 5px 0 #014e93 !important;
        }

        .site-header {
            background: #ffffff !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border-bottom: 1px solid #d9e0e6 !important;
            box-shadow: 0 2px 10px rgba(1, 57, 107, 0.06) !important;
        }

        /* Suppression absolue de la barre de progression au-dessus du header */
        .scroll-progress,
        .site-header .scroll-progress {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            width: 0 !important;
            height: 0 !important;
            position: absolute !important;
            pointer-events: none !important;
        }

        .vitrine .nav-links {
            text-transform: none !important;
            font-family: 'Gotham', 'Montserrat', -apple-system, sans-serif !important;
            font-size: 14px !important;
            gap: 32px !important;
            white-space: nowrap !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .vitrine .nav-links > a,
        .vitrine .nav-links > a:not(.nav-cta) {
            color: #01396b !important;
            font-family: 'Gotham', 'Montserrat', -apple-system, sans-serif !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            letter-spacing: 0.02em !important;
            padding: 8px 0 !important;
            display: inline-block !important;
            width: auto !important;
            max-width: max-content !important;
            min-width: 0 !important;
            flex: 0 0 auto !important;
            white-space: nowrap !important;
            word-spacing: normal !important;
            text-align: center !important;
            text-decoration: none !important;
            position: relative !important;
            box-sizing: border-box !important;
            transition: color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .vitrine .nav-links > a:hover,
        .vitrine .nav-links > a:focus-visible {
            color: #014e93 !important;
            transform: translateY(-2px) !important;
        }

        .vitrine .nav-links > a:after {
            content: "" !important;
            background: #014e93 !important;
            height: 2.5px !important;
            border-radius: 99px !important;
            position: absolute !important;
            bottom: 0 !important;
            left: 0 !important;
            width: 100% !important;
            right: auto !important;
            transform: scaleX(0) !important;
            transform-origin: center !important;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.25s ease !important;
        }

        /* Au survol (hover) des autres menus : ligne BLEUE comme de base */
        .vitrine .nav-links > a:hover:after,
        .vitrine .nav-links > a:focus-visible:after {
            background: #014e93 !important;
            box-shadow: none !important;
            transform: scaleX(1) !important;
        }

        /* Sur le menu ACTIF (ex: Accueil) : ligne JAUNE dorée */
        .vitrine .nav-links > a.active:after {
            background: #f2ba0d !important;
            height: 3px !important;
            box-shadow: 0 1px 3px rgba(242, 186, 13, 0.35) !important;
            transform: scaleX(1) !important;
        }

        .vitrine .nav-links > a.active {
            color: #014e93 !important;
            font-family: 'Gotham', 'Montserrat', -apple-system, sans-serif !important;
            font-weight: 700 !important;
        }

        .vitrine .nav-links > a .nav-text {
            display: inline !important;
            white-space: nowrap !important;
        }

        /* Agrandissement et mise en valeur du Logo */
        .vitrine .logo--header .logo-image {
            height: 76px !important;
            max-height: 80px !important;
            width: auto !important;
            object-fit: contain !important;
            transition: transform 0.25s ease !important;
        }

        .vitrine .logo--header:hover .logo-image {
            transform: scale(1.03) !important;
        }

        .menu-toggle span {
            background: #01396b !important;
        }

        .nav-cta {
            background: #014e93 !important;
            color: #ffffff !important;
        }

        .nav-cta:hover,
        .nav-cta:focus-visible {
            box-shadow: 7px 5px 0 #01396b !important;
        }

        /* ========================================================
           CUSTOMISATION SÉLECTEUR DE LANGUE (SEGMENTED CONTROL VIP)
           ======================================================== */
        .vitrine .languages {
            display: inline-flex !important;
            align-items: center !important;
            position: relative !important;
            background: #f1f5f9 !important;
            border: 1px solid rgba(1, 78, 147, 0.16) !important;
            border-radius: 9999px !important;
            padding: 3px !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(1, 78, 147, 0.05) !important;
            height: 36px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            gap: 0 !important;
            transition: border-color 0.25s ease, box-shadow 0.25s ease !important;
        }

        .vitrine .languages:hover {
            border-color: rgba(1, 78, 147, 0.35) !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.06), 0 3px 10px rgba(1, 78, 147, 0.12) !important;
        }

        /* Curseur glissant animé fluide */
        .vitrine .languages .language-indicator {
            position: absolute !important;
            top: 3px !important;
            left: 3px !important;
            bottom: 3px !important;
            width: calc(50% - 3px) !important;
            height: calc(100% - 6px) !important;
            background: linear-gradient(135deg, #014e93 0%, #01396b 100%) !important;
            border-radius: 9999px !important;
            box-shadow: 0 2px 6px rgba(1, 78, 147, 0.35) !important;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
            z-index: 1 !important;
            pointer-events: none !important;
            transform: translateX(0) !important;
        }

        .vitrine .languages.language-en .language-indicator {
            transform: translateX(100%) !important;
        }

        /* Boutons de langue */
        .vitrine .languages button {
            position: relative !important;
            z-index: 2 !important;
            background: transparent !important;
            border: none !important;
            border-radius: 9999px !important;
            padding: 0 13px !important;
            height: 100% !important;
            min-width: 38px !important;
            font-family: 'Gotham', 'Montserrat', 'Inter', sans-serif !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            color: #64748b !important;
            cursor: pointer !important;
            transition: color 0.25s ease, transform 0.15s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            outline: none !important;
            user-select: none !important;
        }

        .vitrine .languages button:hover {
            color: #01396b !important;
        }

        .vitrine .languages button:active {
            transform: scale(0.93) !important;
        }

        .vitrine .languages button.active {
            color: #ffffff !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
            background: transparent !important; /* L'arrière-plan bleu est assuré par le curseur glissant ! */
        }

        /* Centrage absolu et parfait des menus du header sur grand écran */
        @media (min-width: 981px) {
            .nav-wrap {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                position: relative !important;
                width: min(1180px, 100% - 48px) !important;
                height: 88px !important;
                margin: auto !important;
            }

            .nav-links {
                position: absolute !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 32px !important;
                text-transform: none !important;
                margin: 0 !important;
            }
        }

        /* Mobile menu open state */
        @media (max-width: 980px) {
            .nav-wrap {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                height: 80px !important;
            }
            .vitrine .logo--header .logo-image {
                height: 66px !important;
            }
            .nav-links {
                display: none !important;
                flex-direction: column !important;
                position: absolute !important;
                top: 80px !important;
                left: 0 !important;
                right: 0 !important;
                background: #ffffff !important;
                padding: 24px !important;
                border-bottom: 1px solid #d9e0e6 !important;
                box-shadow: 0 10px 25px rgba(1, 57, 107, 0.1) !important;
                gap: 16px !important;
                text-align: center !important;
                align-items: center !important;
            }
            .nav-links.is-open,
            .nav-links.open {
                display: flex !important;
            }
        }

        /* Toast notification */
        .sima-toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #014e93;
            color: #ffffff;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(1, 57, 107, 0.3);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.3s ease, opacity 0.3s ease;
            transform: translateY(100px);
            opacity: 0;
        }
        .sima-toast.visible {
            transform: translateY(0);
            opacity: 1;
        }

        /* ========================================================
           GROUPE ADECO — Hero Slider & Stats Banner 100% Fidèle
           ======================================================== */
        .adeco-hero-section {
            position: relative;
            width: 100%;
            overflow: hidden;
            background-color: #0b1727;
        }

        .adeco-hero-carousel {
            position: relative;
            width: 100%;
            height: 600px;
            min-height: 600px;
            overflow: hidden;
        }

        .adeco-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1;
        }

        .adeco-slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }

        .adeco-slide-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1);
            transition: transform 6.5s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .adeco-slide.active .adeco-slide-img {
            transform: scale(1.06);
        }

        .adeco-slide::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.52), rgba(1, 78, 147, 0.32));
            z-index: 1;
        }

        .adeco-caption {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
            padding: 20px 24px;
        }

        .adeco-content {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            color: #ffffff;
        }

        .adeco-title {
            font-family: 'Saira', sans-serif !important;
            font-size: 58px !important;
            font-weight: 700 !important;
            line-height: 1.18 !important;
            color: #ffffff !important;
            margin: 0 0 20px !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
            letter-spacing: -0.01em;
        }

        .adeco-subtitle {
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 20px !important;
            font-weight: 400 !important;
            line-height: 1.6 !important;
            color: rgba(255, 255, 255, 0.95) !important;
            max-width: 720px;
            margin: 0 auto 36px !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
        }

        .adeco-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 10px !important;
            background: linear-gradient(135deg, #1254a0 0%, #0a58ca 100%) !important;
            color: #ffffff !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            padding: 16px 48px !important;
            border-radius: 9999px !important;
            text-decoration: none !important;
            box-shadow: 0 4px 18px rgba(18, 84, 160, 0.45) !important;
            transition: all 0.3s ease !important;
            cursor: pointer !important;
        }

        .adeco-btn:hover {
            background: linear-gradient(135deg, #01396b 0%, #014e93 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 24px rgba(1, 78, 147, 0.55) !important;
            color: #ffffff !important;
        }

        /* Indicators */
        .adeco-indicators {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 10;
        }

        .adeco-dot {
            width: 12px;
            height: 12px;
            border-radius: 9999px;
            background-color: rgba(255, 255, 255, 0.5);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
        }

        .adeco-dot.active {
            width: 40px;
            border-radius: 6px;
            background-color: #014e93;
            box-shadow: 0 0 10px rgba(1, 78, 147, 0.6);
        }

        /* Prev / Next controls */
        .adeco-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background-color: rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .adeco-control:hover {
            background-color: #014e93;
            border-color: #014e93;
            transform: translateY(-50%) scale(1.08);
            opacity: 1;
        }

        .adeco-control-prev {
            left: 24px;
        }

        .adeco-control-next {
            right: 24px;
        }

        /* ========================================================
           CUSTOMISATION BANDEAU & CARTES STATISTIQUES VIP PRESTIGE
           ======================================================== */
        .adeco-stats-banner {
            background: linear-gradient(135deg, #012444 0%, #01396b 50%, #014e93 100%) !important;
            padding: 30px 0 !important;
            width: 100% !important;
            position: relative !important;
            z-index: 5 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.18) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), 0 10px 35px rgba(0, 0, 0, 0.22) !important;
        }

        .adeco-stats-container {
            width: min(1200px, 100% - 48px) !important;
            margin: 0 auto !important;
        }

        .adeco-stats-grid {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 18px !important;
        }

        .adeco-stat-card {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            border: 1px solid rgba(255, 255, 255, 0.85) !important;
            border-radius: 18px !important;
            padding: 20px 22px !important;
            box-shadow: 0 12px 28px -6px rgba(1, 43, 82, 0.22), 0 4px 10px -2px rgba(0, 0, 0, 0.06) !important;
            display: flex !important;
            align-items: center !important;
            gap: 16px !important;
            position: relative !important;
            overflow: hidden !important;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, background 0.3s ease, border-color 0.3s ease !important;
        }

        /* Liseré d'accent supérieur doré/bleu souverain */
        .adeco-stat-card::after {
            content: "" !important;
            position: absolute !important;
            top: 0 !important;
            left: 20px !important;
            right: 20px !important;
            height: 3px !important;
            background: linear-gradient(90deg, #014e93 0%, #0284c7 60%, #f2ba0d 100%) !important;
            border-radius: 0 0 4px 4px !important;
            opacity: 0.85 !important;
            transition: opacity 0.3s ease, left 0.3s ease, right 0.3s ease !important;
        }

        /* Reflet lumineux balayant au survol */
        .adeco-stat-card::before {
            content: "" !important;
            position: absolute !important;
            top: 0 !important;
            left: -100% !important;
            width: 100% !important;
            height: 100% !important;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.55), transparent) !important;
            transition: left 0.7s ease !important;
            pointer-events: none !important;
            z-index: 3 !important;
        }

        .adeco-stat-card:hover::before {
            left: 100% !important;
        }

        .adeco-stat-card:hover {
            transform: translateY(-6px) !important;
            box-shadow: 0 20px 38px -8px rgba(1, 43, 82, 0.32), 0 8px 16px -4px rgba(0, 0, 0, 0.08) !important;
            background: #ffffff !important;
            border-color: #ffffff !important;
        }

        .adeco-stat-card:hover::after {
            left: 12px !important;
            right: 12px !important;
            opacity: 1 !important;
        }

        /* Icône pastille Squircle moderne */
        .adeco-stat-icon {
            width: 50px !important;
            height: 50px !important;
            border-radius: 14px !important;
            background: linear-gradient(135deg, rgba(1, 78, 147, 0.1) 0%, rgba(2, 132, 199, 0.05) 100%) !important;
            border: 1px solid rgba(1, 78, 147, 0.14) !important;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.8), 0 2px 6px rgba(1, 78, 147, 0.08) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
            color: #014e93 !important;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.3s ease, border-color 0.3s ease !important;
        }

        .adeco-stat-card:hover .adeco-stat-icon {
            transform: scale(1.1) rotate(4deg) !important;
            background: linear-gradient(135deg, rgba(1, 78, 147, 0.16) 0%, rgba(2, 132, 199, 0.1) 100%) !important;
            border-color: rgba(1, 78, 147, 0.28) !important;
        }

        .adeco-stat-info {
            display: flex !important;
            flex-direction: column !important;
        }

        /* Chiffre royal en dégradé métallique Saira */
        .adeco-stat-number {
            font-family: 'Saira', sans-serif !important;
            font-size: 32px !important;
            font-weight: 800 !important;
            line-height: 1.1 !important;
            background: linear-gradient(135deg, #012b52 0%, #014e93 55%, #0284c7 100%) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            display: inline-block !important;
            letter-spacing: -0.02em !important;
            margin: 0 !important;
        }

        /* Libellé ardoise chic haute lisibilité */
        .adeco-stat-label {
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            margin: 4px 0 0 !important;
            line-height: 1.25 !important;
            letter-spacing: -0.01em !important;
        }

        /* Responsive breakpoints */
        @media (max-width: 980px) {
            .adeco-hero-carousel {
                height: 480px;
                min-height: 480px;
            }
            .adeco-title {
                font-size: 34px !important;
            }
            .adeco-subtitle {
                font-size: 16px !important;
                margin-bottom: 24px !important;
            }
            .adeco-btn {
                padding: 12px 30px !important;
                font-size: 16px !important;
            }
            .adeco-stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 14px !important;
            }
            .adeco-control {
                width: 42px;
                height: 42px;
            }
            .adeco-control-prev {
                left: 12px;
            }
            .adeco-control-next {
                right: 12px;
            }
        }

        @media (max-width: 600px) {
            .adeco-hero-carousel {
                height: 420px;
                min-height: 420px;
            }
            .adeco-title {
                font-size: 26px !important;
            }
            .adeco-subtitle {
                font-size: 14px !important;
            }
            .adeco-stats-banner {
                padding: 20px 0 !important;
            }
            .adeco-stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
            }
            .adeco-stat-card {
                padding: 12px 12px !important;
                gap: 10px !important;
                border-radius: 14px !important;
            }
            .adeco-stat-card::after {
                left: 12px !important;
                right: 12px !important;
                height: 2.5px !important;
            }
            .adeco-stat-icon {
                width: 38px !important;
                height: 38px !important;
                border-radius: 10px !important;
            }
            .adeco-stat-icon svg {
                width: 18px !important;
                height: 18px !important;
            }
            .adeco-stat-number {
                font-size: 22px !important;
            }
            .adeco-stat-label {
                font-size: 11.5px !important;
                line-height: 1.2 !important;
            }
        }

        /* ========================================================
           AMÉLIORATIONS ÉLÉGANCE, DÉGRADÉS & ACCENTS DORÉS
           ======================================================== */

        /* Touches Dorées Prestige (#f2ba0d) */
        .vitrine .eyebrow.pill {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            background: rgba(242, 186, 13, 0.12) !important;
            color: #b8860b !important;
            border: 1px solid rgba(242, 186, 13, 0.35) !important;
            font-weight: 700 !important;
            letter-spacing: 0.05em !important;
            padding: 5px 16px !important;
            border-radius: 9999px !important;
            box-shadow: 0 2px 6px rgba(242, 186, 13, 0.12) !important;
        }

        /* Finitions Typographiques H2 Saira & Espacement des Sections */
        .section {
            padding: 95px 0 !important;
        }

        .section h2, .center-heading h2, .section-intro h2 {
            font-family: 'Saira', sans-serif !important;
            font-weight: 700 !important;
            letter-spacing: -0.015em !important;
            color: #01396b !important;
        }

        /* Dégradés Subtils et Alternance des Sections */
        #apropos {
            background: #ffffff !important;
        }

        #programme {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
        }

        #speakers {
            background: #ffffff !important;
        }

        #impact {
            background: linear-gradient(135deg, #01396b 0%, #014e93 100%) !important;
        }

        #entites {
            background: #f8fafc !important;
        }

        #partenaires {
            background: #ffffff !important;
        }

        #editions {
            background: linear-gradient(180deg, #012b52 0%, #01396b 100%) !important;
        }

        /* Bouton d'Action Rapide Discret (Flottant) */
        .floating-quick-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9998;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        }

        .floating-quick-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, #014e93 0%, #01396b 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(1, 78, 147, 0.35);
            border: 2px solid rgba(255, 255, 255, 0.9);
            transition: transform 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-quick-tooltip {
            background: #ffffff;
            color: #01396b;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 9999px;
            box-shadow: 0 4px 18px rgba(1, 57, 107, 0.12);
            border: 1px solid rgba(1, 57, 107, 0.1);
            opacity: 0;
            transform: translateX(12px);
            pointer-events: none;
            transition: opacity 0.25s ease, transform 0.25s ease;
            white-space: nowrap;
        }

        .floating-quick-action:hover .floating-quick-tooltip {
            opacity: 1;
            transform: translateX(0);
        }

        .floating-quick-action:hover .floating-quick-icon {
            transform: scale(1.08) rotate(4deg);
            background: linear-gradient(135deg, #1254a0 0%, #014e93 100%);
            box-shadow: 0 12px 30px rgba(1, 78, 147, 0.45);
        }

        @media (max-width: 768px) {
            .section {
                padding: 60px 0 !important;
            }
            .floating-quick-action {
                bottom: 20px;
                right: 20px;
            }
            .floating-quick-icon {
                width: 48px;
                height: 48px;
            }
            .floating-quick-tooltip {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="vitrine antialiased">

    <a class="skip-link" href="#content">Aller au contenu</a>

    <!-- Header Officiel SIMA (Blanc avec écritures bleues) -->
    <div class="vitrine vitrine-chrome">
        <header class="site-header">
            <div class="nav-wrap">
                <a class="logo logo--header" aria-label="Groupe ADECO, retour à l’accueil" href="/">
                    <img class="managed-image logo-image" src="{{ asset('brand/adeco-logo-cropped.png') }}" alt="Logo Groupe ADECO" style="height: 76px; width: auto; object-fit: contain;" />
                </a>

                <!-- Menus de navigation centrés -->
                <nav class="nav-links" id="siteNavLinks" aria-label="Navigation">
                    <a href="#accueil" class="active"><span class="nav-text">Accueil</span></a>
                    <a href="#apropos"><span class="nav-text">À propos</span></a>
                    <a href="#programme"><span class="nav-text">Événements</span></a>
                    <a href="#speakers"><span class="nav-text">Actualités</span></a>
                    <a href="#editions"><span class="nav-text">Médiathèque</span></a>
                    <a href="#contact"><span class="nav-text">Contact</span></a>
                </nav>

                <div class="nav-actions" style="display: flex; align-items: center; gap: 14px;">
                    <span class="languages language-fr" role="group" aria-label="Choix de la langue" id="languageSwitcher">
                        <span class="language-indicator" aria-hidden="true"></span>
                        <button type="button" lang="fr" class="active" aria-pressed="true">FR</button>
                        <button type="button" lang="en" class="" aria-pressed="false">EN</button>
                    </span>

                    <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" id="menuToggleBtn">
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </div>
        </header>
    </div>

    <!-- Contenu Principal -->
    <main id="content">
        @yield('content')
    </main>

    <!-- Bouton d'action rapide discret (Flottant) -->
    <a href="#contact" class="floating-quick-action" aria-label="Contacter le Groupe ADECO" id="floatingContactBtn">
        <span class="floating-quick-tooltip">Nous contacter</span>
        <div class="floating-quick-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
        </div>
    </a>

    <!-- Footer Officiel SIMA -->
    @include('components.footer')

    <!-- Toast Notification Interactive -->
    <div id="simaToast" class="sima-toast" role="alert" aria-live="assertive">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6L9 17l-5-5"/>
        </svg>
        <span id="toastMessage">Action effectuée avec succès !</span>
    </div>

    <!-- Scripts interactifs pour 100% de fidélité et interactivité réelle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 0. Sanitize spaces in nav links to prevent font glyph bugs with non-breaking spaces
            const navLinksContainer = document.getElementById('siteNavLinks');
            if (navLinksContainer) {
                navLinksContainer.querySelectorAll('a').forEach(a => {
                    a.innerHTML = a.innerHTML.replace(/&nbsp;|\u00a0/g, ' ');
                });
            }

            // 1. Toast helper
            window.showSimaToast = function(msg) {
                const toast = document.getElementById('simaToast');
                const text = document.getElementById('toastMessage');
                if (toast && text) {
                    text.textContent = msg;
                    toast.classList.add('visible');
                    setTimeout(() => toast.classList.remove('visible'), 4000);
                }
            };

            // 2. Mobile Menu Toggle
            const menuBtn = document.getElementById('menuToggleBtn');
            const navLinks = document.getElementById('siteNavLinks');
            if (menuBtn && navLinks) {
                menuBtn.addEventListener('click', function() {
                    const isOpen = navLinks.classList.toggle('is-open');
                    navLinks.classList.toggle('open', isOpen);
                    menuBtn.setAttribute('aria-expanded', isOpen);
                });
                navLinks.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', () => {
                        navLinks.classList.remove('is-open');
                        navLinks.classList.remove('open');
                        menuBtn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // 3. Page Loader Simulation (0 to 100% then fade out)
            const loader = document.querySelector('.page-loader');
            const loaderPercentage = document.querySelector('.page-loader-percentage');
            const loaderBar = document.querySelector('.page-loader-bar span');
            if (loader) {
                let progress = 0;
                const interval = setInterval(() => {
                    progress += Math.floor(Math.random() * 20) + 10;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(interval);
                        if (loaderPercentage) loaderPercentage.textContent = '100%';
                        if (loaderBar) loaderBar.style.width = '100%';
                        setTimeout(() => {
                            loader.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                            loader.style.opacity = '0';
                            loader.style.pointerEvents = 'none';
                            setTimeout(() => loader.remove(), 650);
                        }, 250);
                    } else {
                        if (loaderPercentage) loaderPercentage.textContent = progress + '%';
                        if (loaderBar) loaderBar.style.width = progress + '%';
                    }
                }, 40);
            }

            // 4. Countdown Timer vers le 12 Novembre 2026 à 09:00:00 (Cotonou, UTC+1)
            const countdownEl = document.querySelector('.countdown');
            if (countdownEl) {
                const targetDate = new Date('2026-11-12T09:00:00+01:00').getTime();
                const strongs = countdownEl.querySelectorAll('div strong');
                function updateCountdown() {
                    const now = new Date().getTime();
                    const diff = targetDate - now;
                    if (diff > 0 && strongs.length >= 4) {
                        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                        strongs[0].textContent = String(days).padStart(2, '0');
                        strongs[1].textContent = String(hours).padStart(2, '0');
                        strongs[2].textContent = String(minutes).padStart(2, '0');
                        strongs[3].textContent = String(seconds).padStart(2, '0');
                    }
                }
                updateCountdown();
                setInterval(updateCountdown, 1000);
            }

            // 5. Day Tabs Interactive Switcher in Programme
            const dayTabs = document.querySelectorAll('.day-tabs button');
            const scheduleDetail = document.getElementById('programme-detail');
            const scheduleContentByDay = {
                0: {
                    time: "11:00 – 12:30",
                    title: "Diffusion d'un film BOSS vs BOSS de Ben Sangaré avec Kane MAHOULA, SINDIKA, LILIANE MAROUNE",
                    place: "Auditorium Centre Culturel Eya de Cotonou"
                },
                1: {
                    time: "09:30 – 11:00",
                    title: "Conférence d'ouverture : La monétisation du streaming en Afrique Francophone",
                    place: "Grande Salle Sofitel Cotonou"
                },
                2: {
                    time: "14:00 – 16:30",
                    title: "Masterclass Droits d'auteur & Contrats d'édition avec Marc-André NIANG (Warner Music Africa)",
                    place: "Salle Prestige Sofitel Cotonou"
                },
                3: {
                    time: "17:00 – 20:00",
                    title: "Showcases Live & Cérémonie de Clôture SIMA 2026",
                    place: "Scène Principale Esplanade Sofitel Cotonou"
                }
            };

            if (dayTabs.length > 0) {
                dayTabs.forEach((tab, index) => {
                    tab.addEventListener('click', () => {
                        dayTabs.forEach(t => {
                            t.classList.remove('active');
                            t.setAttribute('aria-selected', 'false');
                        });
                        tab.classList.add('active');
                        tab.setAttribute('aria-selected', 'true');

                        const data = scheduleContentByDay[index];
                        if (data && scheduleDetail) {
                            const timeEl = scheduleDetail.querySelector('time');
                            const titleEl = scheduleDetail.querySelector('span strong');
                            const placeEl = scheduleDetail.querySelector('span small');
                            if (timeEl) timeEl.textContent = data.time;
                            if (titleEl) titleEl.textContent = data.title;
                            if (placeEl) placeEl.textContent = data.place;
                        }
                    });
                });
            }

            // 6. Schedule Row Accordion
            const scheduleBtn = document.querySelector('.schedule-row button');
            if (scheduleBtn) {
                scheduleBtn.addEventListener('click', () => {
                    const expanded = scheduleBtn.getAttribute('aria-expanded') === 'true';
                    scheduleBtn.setAttribute('aria-expanded', !expanded);
                    const icon = scheduleBtn.querySelector('i');
                    if (icon) icon.textContent = expanded ? '+' : '−';
                });
            }

            // 7. Partner Tabs Interactive Switcher
            const partnerTabs = document.querySelectorAll('.partner-tabs button');
            const partnerGrid = document.querySelector('.partner-grid');
            if (partnerTabs.length > 0 && partnerGrid) {
                const partnerLogos = partnerGrid.querySelectorAll('div');
                partnerTabs.forEach((btn, idx) => {
                    btn.addEventListener('click', () => {
                        partnerTabs.forEach(b => {
                            b.classList.remove('active');
                            b.setAttribute('aria-pressed', 'false');
                        });
                        btn.classList.add('active');
                        btn.setAttribute('aria-pressed', 'true');

                        // Smooth filter display animation
                        partnerLogos.forEach((logo, lIdx) => {
                            if (idx === 0) {
                                logo.style.display = 'block';
                            } else if (idx === 1) {
                                logo.style.display = (lIdx % 2 === 0) ? 'block' : 'none';
                            } else {
                                logo.style.display = (lIdx % 3 === 0) ? 'block' : 'none';
                            }
                        });
                    });
                });
            }

            // 8. Editions Gallery Interactive Switcher
            const editionThumbs = document.querySelectorAll('.edition-thumbs button');
            const stageSlides = document.querySelectorAll('.edition-stage .edition-slide');
            const overlayTitle = document.querySelector('.edition-overlay strong');
            if (editionThumbs.length > 0 && stageSlides.length > 0) {
                editionThumbs.forEach((btn, idx) => {
                    btn.addEventListener('click', () => {
                        editionThumbs.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');

                        stageSlides.forEach((slide, sIdx) => {
                            if (sIdx === idx) {
                                slide.classList.add('active');
                                slide.setAttribute('aria-hidden', 'false');
                            } else {
                                slide.classList.remove('active');
                                slide.setAttribute('aria-hidden', 'true');
                            }
                        });

                        const label = btn.getAttribute('aria-label') || '';
                        const title = label.split(': ')[1] || 'Édition 2025';
                        if (overlayTitle) overlayTitle.textContent = title;
                    });
                });
            }

            // 9. Interactive Newsletter Form
            const newsletterForm = document.querySelector('.newsletter form');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const input = newsletterForm.querySelector('input[type="email"]');
                    const val = input ? input.value.trim() : '';
                    if (val) {
                        window.showSimaToast('Merci ! Votre inscription à la newsletter SIMA a été enregistrée avec succès.');
                        if (input) input.value = '';
                    }
                });
            }

            // 10. Active nav spy on scroll
            const sectionTargetMap = {
                'accueil': '#accueil',
                'apropos': '#apropos',
                'programme': '#programme',
                'speakers': '#speakers',
                'impact': '#speakers',
                'entites': '#speakers',
                'partenaires': '#speakers',
                'editions': '#editions',
                'contact': '#contact',
                'inscription': '#contact'
            };
            const navAnchors = document.querySelectorAll('.nav-links > a[href^="#"]');
            window.addEventListener('scroll', () => {
                let currentHref = '#accueil';
                const scrollPos = window.pageYOffset + 140;

                if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 100)) {
                    currentHref = '#contact';
                } else {
                    for (const [secId, targetHref] of Object.entries(sectionTargetMap)) {
                        const secEl = document.getElementById(secId);
                        if (secEl && scrollPos >= secEl.offsetTop) {
                            currentHref = targetHref;
                        }
                    }
                }

                navAnchors.forEach(a => {
                    if (a.getAttribute('href') === currentHref) {
                        a.classList.add('active');
                    } else {
                        a.classList.remove('active');
                    }
                });
            });

            // 11. Groupe ADECO Hero Slider Controller
            const heroSlider = document.getElementById('adecoHeroSlider');
            if (heroSlider) {
                const slides = heroSlider.querySelectorAll('.adeco-slide');
                const dots = heroSlider.querySelectorAll('.adeco-dot');
                const prevBtn = heroSlider.querySelector('.adeco-control-prev');
                const nextBtn = heroSlider.querySelector('.adeco-control-next');
                let currentIndex = 0;
                let autoPlayTimer = null;
                const total = slides.length;

                function showSlide(index) {
                    currentIndex = (index + total) % total;
                    slides.forEach((slide, idx) => {
                        slide.classList.toggle('active', idx === currentIndex);
                    });
                    dots.forEach((dot, idx) => {
                        dot.classList.toggle('active', idx === currentIndex);
                        dot.setAttribute('aria-current', idx === currentIndex ? 'true' : 'false');
                    });
                }

                function nextSlide() {
                    showSlide(currentIndex + 1);
                }

                function prevSlide() {
                    showSlide(currentIndex - 1);
                }

                function startAutoPlay() {
                    stopAutoPlay();
                    autoPlayTimer = setInterval(nextSlide, 6000);
                }

                function stopAutoPlay() {
                    if (autoPlayTimer) {
                        clearInterval(autoPlayTimer);
                        autoPlayTimer = null;
                    }
                }

                if (prevBtn) prevBtn.addEventListener('click', (e) => { e.preventDefault(); prevSlide(); startAutoPlay(); });
                if (nextBtn) nextBtn.addEventListener('click', (e) => { e.preventDefault(); nextSlide(); startAutoPlay(); });

                dots.forEach((dot, idx) => {
                    dot.addEventListener('click', (e) => {
                        e.preventDefault();
                        showSlide(idx);
                        startAutoPlay();
                    });
                });

                heroSlider.addEventListener('mouseenter', stopAutoPlay);
                heroSlider.addEventListener('mouseleave', startAutoPlay);

                // Support Swipe tactile mobile
                let touchStartX = 0;
                let touchEndX = 0;
                heroSlider.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                heroSlider.addEventListener('touchend', (e) => {
                    touchEndX = e.changedTouches[0].screenX;
                    if (touchStartX - touchEndX > 50) {
                        nextSlide();
                        startAutoPlay();
                    } else if (touchEndX - touchStartX > 50) {
                        prevSlide();
                        startAutoPlay();
                    }
                }, { passive: true });

                startAutoPlay();
            }

            // 12. Counter-up Animation fluide pour les Statistiques Clés
            const statNumbers = document.querySelectorAll('.adeco-stat-number[data-target]');
            const statsBanner = document.querySelector('.adeco-stats-banner');
            if (statNumbers.length > 0 && statsBanner && 'IntersectionObserver' in window) {
                let hasAnimated = false;
                const statsObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !hasAnimated) {
                            hasAnimated = true;
                            statNumbers.forEach(el => {
                                const target = parseInt(el.getAttribute('data-target'), 10);
                                const prefix = el.getAttribute('data-prefix') || '';
                                const suffix = el.getAttribute('data-suffix') || '';
                                const duration = 1800;
                                const startTime = performance.now();

                                function updateCount(currentTime) {
                                    const elapsed = currentTime - startTime;
                                    const progress = Math.min(elapsed / duration, 1);
                                    // Courbe d'atténuation cubique (ease-out cubic)
                                    const easeOut = 1 - Math.pow(1 - progress, 3);
                                    const currentVal = Math.floor(easeOut * target);
                                    el.textContent = `${prefix}${currentVal}${suffix}`;
                                    if (progress < 1) {
                                        requestAnimationFrame(updateCount);
                                    } else {
                                        el.textContent = `${prefix}${target}${suffix}`;
                                    }
                                }
                                requestAnimationFrame(updateCount);
                            });
                        }
                    });
                }, { threshold: 0.25 });
                statsObserver.observe(statsBanner);
            }

            // 14. Sélecteur de Langue Interactif et Fluide (Capsule Segmentée)
            const langSwitcher = document.getElementById('languageSwitcher') || document.querySelector('.languages');
            if (langSwitcher) {
                const btnFr = langSwitcher.querySelector('button[lang="fr"]');
                const btnEn = langSwitcher.querySelector('button[lang="en"]');

                function setLang(lang) {
                    if (lang === 'en') {
                        langSwitcher.classList.remove('language-fr');
                        langSwitcher.classList.add('language-en');
                        if (btnEn) {
                            btnEn.classList.add('active');
                            btnEn.setAttribute('aria-pressed', 'true');
                        }
                        if (btnFr) {
                            btnFr.classList.remove('active');
                            btnFr.setAttribute('aria-pressed', 'false');
                        }
                        if (window.showSimaToast) window.showSimaToast('Langue : English (Version internationale)');
                    } else {
                        langSwitcher.classList.remove('language-en');
                        langSwitcher.classList.add('language-fr');
                        if (btnFr) {
                            btnFr.classList.add('active');
                            btnFr.setAttribute('aria-pressed', 'true');
                        }
                        if (btnEn) {
                            btnEn.classList.remove('active');
                            btnEn.setAttribute('aria-pressed', 'false');
                        }
                        if (window.showSimaToast) window.showSimaToast('Langue : Français');
                    }
                }

                if (btnFr) btnFr.addEventListener('click', (e) => { e.preventDefault(); setLang('fr'); });
                if (btnEn) btnEn.addEventListener('click', (e) => { e.preventDefault(); setLang('en'); });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
