<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MetalCycle ERP — Système d'Information Industriel de Recyclage</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        :root {
            --primary: #C1121F;
            --primary-hover: #9B0E18;
            --primary-light: #FEE2E2;
            --primary-soft: #FEF2F2;
            --dark-950: #0B1120;
            --dark-900: #0F172A;
            --dark-800: #1E293B;
            --dark-700: #334155;
            --slate-500: #64748B;
            --slate-400: #94A3B8;
            --slate-200: #E2E8F0;
            --slate-100: #F1F5F9;
            --bg-light: #F8FAFC;
            --white: #FFFFFF;
            --success: #059669;
            --success-light: #DCFCE7;
            --warning: #D97706;
            --warning-light: #FEF3C7;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-light);
            color: var(--dark-900);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* 📐 Blueprint Grid Texture */
        .blueprint-bg {
            background-color: var(--dark-950);
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 32px 32px;
            background-position: -1px -1px;
        }

        .blueprint-light {
            background-image: 
                linear-gradient(rgba(15, 23, 42, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15, 23, 42, 0.03) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        /* 🪟 Glassmorphism */
        .glass-nav {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border: 1px solid var(--slate-200);
        }

        .glass-card-dark {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* 🔘 Custom Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 14px rgba(193, 18, 31, 0.35);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(193, 18, 31, 0.45);
            color: var(--white);
        }

        .btn-outline-white {
            background: rgba(255, 255, 255, 0.08);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-outline-white:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-2px);
            color: var(--white);
        }

        .btn-outline-dark {
            background: transparent;
            color: var(--dark-800);
            border: 1px solid var(--slate-200);
        }

        .btn-outline-dark:hover {
            background: var(--slate-100);
            border-color: var(--slate-400);
        }

        /* 🏷️ Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-crimson {
            background: rgba(193, 18, 31, 0.12);
            color: #DC2626;
            border: 1px solid rgba(193, 18, 31, 0.25);
        }

        .badge-emerald {
            background: rgba(5, 150, 105, 0.12);
            color: var(--success);
            border: 1px solid rgba(5, 150, 105, 0.25);
        }

        .badge-amber {
            background: rgba(217, 119, 6, 0.12);
            color: var(--warning);
            border: 1px solid rgba(217, 119, 6, 0.25);
        }

        /* 🔢 Monospace Typography */
        .font-mono {
            font-family: var(--font-mono);
        }

        /* ⚡ Pulse Indicator */
        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #22C55E;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        /* 📐 Layout Container */
        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* 🍱 Bento Grid */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 20px;
        }

        .col-span-8 { grid-column: span 8; }
        .col-span-4 { grid-column: span 4; }
        .col-span-6 { grid-column: span 6; }
        .col-span-12 { grid-column: span 12; }

        @media (max-width: 992px) {
            .col-span-8, .col-span-4, .col-span-6 { grid-column: span 12; }
            .hero-grid { grid-template-columns: 1fr !important; }
        }

        /* 🪜 Stepper Tabs */
        .step-pill {
            cursor: pointer;
            transition: all 0.25s ease;
            border: 1px solid var(--slate-200);
            background: var(--white);
        }

        .step-pill:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .step-pill.active {
            background: var(--dark-900);
            color: var(--white);
            border-color: var(--dark-900);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.2);
        }

        .step-pill.active .step-num {
            background: var(--primary);
            color: var(--white);
        }

        .step-pill.active .step-role {
            color: var(--slate-400);
        }

        /* Card Hover Micro-Interaction */
        .module-card {
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            padding: 28px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .module-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.08);
            border-color: rgba(193, 18, 31, 0.3);
        }

        .module-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .module-card:hover::before {
            opacity: 1;
        }
    </style>
</head>
<body>

    <!-- ========================================================================= -->
    <!-- 1. STICKY GLASSMORPHIC TOP NAVBAR                                          -->
    <!-- ========================================================================= -->
    <header style="position: sticky; top: 0; z-index: 1000;" class="glass-nav">
        <div class="container" style="display: flex; align-items: center; justify-content: space-between; height: 72px;">
            <!-- Brand Logo -->
            <a href="/" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #C1121F, #7F0E16); display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; box-shadow: 0 4px 10px rgba(193, 18, 31, 0.4);">
                    <i class="fa-solid fa-arrows-spin"></i>
                </div>
                <div>
                    <div style="font-size: 19px; font-weight: 800; color: #FFFFFF; letter-spacing: -0.5px; line-height: 1.1;">
                        Metal<span style="color: #EF4444;">Cycle</span>
                    </div>
                    <div style="font-size: 9.5px; font-weight: 700; color: #94A3B8; letter-spacing: 1.2px; text-transform: uppercase;">
                        ERP INDUSTRIEL
                    </div>
                </div>
            </a>

            <!-- Anchor Navigation Links -->
            <nav style="display: flex; align-items: center; gap: 28px;" class="desktop-nav">
                <a href="#workflow" style="color: #CBD5E1; text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='#CBD5E1'">Flux Opérationnel</a>
                <a href="#modules" style="color: #CBD5E1; text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='#CBD5E1'">Modules Clés</a>
                <a href="#tracabilite" style="color: #CBD5E1; text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='#CBD5E1'">Traçabilité & Documents</a>
                <a href="#securite" style="color: #CBD5E1; text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='#CBD5E1'">Sécurité RBAC</a>
            </nav>

            <!-- Authentication CTA Button -->
            <div style="display: flex; align-items: center; gap: 12px;">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 10px 18px; font-size: 13.5px;">
                        <i class="fa-solid fa-gauge-high"></i> Accéder au Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 10px 18px; font-size: 13.5px;">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Connexion Espace Pro
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- 2. ASYMMETRIC ENTERPRISE HERO SECTION                                     -->
    <!-- ========================================================================= -->
    <section class="blueprint-bg" style="padding: 80px 0 100px 0; position: relative; overflow: hidden; border-bottom: 1px solid rgba(255,255,255,0.08);">
        <!-- Subtle ambient radial gradient -->
        <div style="position: absolute; top: -150px; right: -150px; width: 600px; height: 600px; background: radial-gradient(circle, rgba(193, 18, 31, 0.15) 0%, transparent 70%); pointer-events: none;"></div>
        <div style="position: absolute; bottom: -200px; left: -200px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(2, 132, 199, 0.1) 0%, transparent 70%); pointer-events: none;"></div>

        <div class="container">
            <div class="hero-grid" style="display: grid; grid-template-columns: 1.15fr 0.95fr; gap: 48px; align-items: center;">
                
                <!-- Left Column: Value Proposition -->
                <div>
                    <!-- Status Eyebrow Badge -->
                    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(193, 18, 31, 0.15); border: 1px solid rgba(193, 18, 31, 0.35); padding: 6px 14px; border-radius: 20px; margin-bottom: 24px;">
                        <span class="pulse-dot"></span>
                        <span style="font-size: 11.5px; font-weight: 700; color: #FCA5A5; letter-spacing: 1px; text-transform: uppercase;">
                            SYSTÈME D'INFORMATION • MÉTAUX FERREUX & NON-FERREUX
                        </span>
                    </div>

                    <!-- Headline -->
                    <h1 style="font-size: clamp(34px, 4.2vw, 52px); font-weight: 800; color: #FFFFFF; line-height: 1.15; letter-spacing: -1px; margin-bottom: 22px;">
                        Maîtrisez chaque tonne,<br>
                        <span style="background: linear-gradient(90deg, #FFFFFF, #E2E8F0 60%, #F87171); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">de la collecte jusqu'à la valorisation en stock.</span>
                    </h1>

                    <!-- Subtitle -->
                    <p style="font-size: 17px; color: #94A3B8; line-height: 1.65; margin-bottom: 34px; max-width: 580px;">
                        La plateforme unifiée pour la digitalisation intégrale des missions de collecte, du pesage pont-bascule, du contrôle qualité et de la gestion des stocks de matières premières.
                    </p>

                    <!-- CTAs -->
                    <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 40px;">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 14px 26px; font-size: 15px;">
                                <i class="fa-solid fa-gauge"></i> Ouvrir le Tableau de Bord
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 14px 26px; font-size: 15px;">
                                <i class="fa-solid fa-right-to-bracket"></i> Démarrer une session
                            </a>
                        @endauth

                        <a href="#workflow" class="btn btn-outline-white" style="padding: 14px 24px; font-size: 15px;">
                            <i class="fa-solid fa-diagram-project"></i> Découvrir le Workflow
                        </a>
                    </div>

                    <!-- Trust Micro-Badges -->
                    <div style="display: flex; gap: 24px; padding-top: 24px; border-top: 1px solid rgba(255, 255, 255, 0.1); flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="color: #38BDF8; font-size: 16px;"><i class="fa-solid fa-scale-balanced"></i></div>
                            <span style="font-size: 12.5px; color: #CBD5E1; font-weight: 500;">Double Pesée Brut / Tare</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="color: #4ADE80; font-size: 16px;"><i class="fa-solid fa-shield-halved"></i></div>
                            <span style="font-size: 12.5px; color: #CBD5E1; font-weight: 500;">Ségrégation des Tâches (SoD)</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="color: #F87171; font-size: 16px;"><i class="fa-solid fa-file-pdf"></i></div>
                            <span style="font-size: 12.5px; color: #CBD5E1; font-weight: 500;">Bons de Réception PDF</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Live UI Preview Widget -->
                <div style="position: relative;">
                    <!-- Floating decorative pill -->
                    <div style="position: absolute; top: -16px; right: 24px; background: #0F172A; border: 1px solid rgba(255,255,255,0.15); border-radius: 20px; padding: 6px 14px; font-size: 11px; font-weight: 700; color: #38BDF8; display: flex; align-items: center; gap: 6px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); z-index: 10;">
                        <i class="fa-solid fa-satellite-dish"></i> PONT-BASCULE ACTIF • VOIE 01
                    </div>

                    <!-- Main Widget Card -->
                    <div class="glass-card-dark" style="border-radius: 20px; padding: 26px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.6); position: relative; overflow: hidden;">
                        
                        <!-- Console Header -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 18px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="display: flex; gap: 6px;">
                                    <span style="width: 10px; height: 10px; border-radius: 50%; background: #EF4444; display: inline-block;"></span>
                                    <span style="width: 10px; height: 10px; border-radius: 50%; background: #F59E0B; display: inline-block;"></span>
                                    <span style="width: 10px; height: 10px; border-radius: 50%; background: #10B981; display: inline-block;"></span>
                                </div>
                                <span style="font-size: 11.5px; font-weight: 600; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.5px;">Bordereau Numérisé</span>
                            </div>
                            <div class="badge badge-emerald" style="font-size: 10.5px;">
                                <i class="fa-solid fa-circle-check"></i> Statut : Acceptée
                            </div>
                        </div>

                        <!-- Ticket Identification -->
                        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.06); border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                                <div>
                                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">N° de Réception Officiel</div>
                                    <div class="font-mono" style="font-size: 17px; font-weight: 700; color: #FCA5A5; letter-spacing: 0.5px;">2026/00004</div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Matière</div>
                                    <div style="font-size: 13.5px; font-weight: 700; color: #FFFFFF;">Ferraille Lourde (E3)</div>
                                </div>
                            </div>

                            <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #CBD5E1; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.1);">
                                <span><i class="fa-solid fa-building" style="color: #94A3B8; margin-right: 4px;"></i> <strong>Fournisseur:</strong> EURL FER PLUS</span>
                                <span><i class="fa-solid fa-truck" style="color: #94A3B8; margin-right: 4px;"></i> <strong>Mission:</strong> 2026/00002</span>
                            </div>
                        </div>

                        <!-- 4-Box Weights Matrix -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 16px;">
                            <div style="background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.06); border-radius: 10px; padding: 10px 12px;">
                                <div style="font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase;">1. Poids Brut (Entrée)</div>
                                <div class="font-mono" style="font-size: 16px; font-weight: 700; color: #FFFFFF; margin-top: 2px;">1,800.00 <span style="font-size: 11px; color: #94A3B8;">kg</span></div>
                            </div>
                            <div style="background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.06); border-radius: 10px; padding: 10px 12px;">
                                <div style="font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase;">2. Tare (Sortie)</div>
                                <div class="font-mono" style="font-size: 16px; font-weight: 700; color: #FFFFFF; margin-top: 2px;">1,000.00 <span style="font-size: 11px; color: #94A3B8;">kg</span></div>
                            </div>
                            <div style="background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.06); border-radius: 10px; padding: 10px 12px;">
                                <div style="font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase;">Poids Fournisseur</div>
                                <div class="font-mono" style="font-size: 16px; font-weight: 700; color: #94A3B8; margin-top: 2px;">800.00 <span style="font-size: 11px;">kg</span></div>
                            </div>
                            <div style="background: rgba(193, 18, 31, 0.15); border: 1px solid rgba(193, 18, 31, 0.4); border-radius: 10px; padding: 10px 12px;">
                                <div style="font-size: 10px; font-weight: 800; color: #FCA5A5; text-transform: uppercase;">Poids Net Calculé</div>
                                <div class="font-mono" style="font-size: 18px; font-weight: 800; color: #F87171; margin-top: 2px;">800.00 <span style="font-size: 11px;">kg</span></div>
                            </div>
                        </div>

                        <!-- Real-Time Weight Conformity Alert -->
                        <div style="background: rgba(5, 150, 105, 0.15); border: 1px solid rgba(5, 150, 105, 0.35); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-circle-check" style="color: #34D399; font-size: 14px;"></i>
                                <span style="font-size: 11.5px; font-weight: 700; color: #D1FAE5;">Poids Net Parfaitement Conforme</span>
                            </div>
                            <span class="font-mono" style="font-size: 10.5px; color: #6EE7B7; font-weight: 600;">Écart: 0.00 kg (0.00%)</span>
                        </div>

                        <!-- Actor Chain Audit Footer -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.08); font-size: 11px; color: #94A3B8;">
                            <span title="Chauffeur validé"><i class="fa-solid fa-user-check" style="color: #38BDF8;"></i> Ali Mansouri</span>
                            <span title="Contrôleur validé"><i class="fa-solid fa-clipboard-check" style="color: #34D399;"></i> Samir Contrôle</span>
                            <span class="badge" style="background: rgba(255,255,255,0.08); color: #E2E8F0; font-size: 9.5px;">
                                <i class="fa-solid fa-file-pdf"></i> Bon PDF Validé
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 3. INTERACTIVE 5-STEP OPERATIONAL WORKFLOW                                 -->
    <!-- ========================================================================= -->
    <section id="workflow" style="padding: 100px 0; background-color: var(--white); border-bottom: 1px solid var(--slate-200);">
        <div class="container">
            <!-- Section Header -->
            <div style="text-align: center; max-width: 760px; margin: 0 auto 50px auto;">
                <div class="badge badge-crimson" style="margin-bottom: 12px;">
                    <i class="fa-solid fa-network-wired"></i> PROCESSUS OPÉRATIONNEL END-TO-END
                </div>
                <h2 style="font-size: 34px; font-weight: 800; color: var(--dark-950); letter-spacing: -0.5px; margin-bottom: 16px;">
                    La chaîne de valeur du recyclage en 5 étapes synchronisées
                </h2>
                <p style="font-size: 16px; color: var(--slate-500); line-height: 1.6;">
                    De la demande initiale d'enlèvement jusqu'à l'affectation en stock et la valorisation financière, chaque acteur opère avec des contrôles stricts et des pièces justificatives immuables.
                </p>
            </div>

            <!-- Stepper Horizontal Tabs -->
            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-bottom: 36px;" id="stepper-nav">
                <div class="step-pill active" onclick="switchWorkflowStep(1)" style="padding: 14px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px;" data-step="1">
                    <div class="step-num font-mono" style="width: 32px; height: 32px; border-radius: 8px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">01</div>
                    <div style="overflow: hidden;">
                        <div style="font-size: 13px; font-weight: 700; white-space: nowrap; text-overflow: ellipsis;">Collecte</div>
                        <div class="step-role" style="font-size: 11px; color: var(--slate-500); white-space: nowrap;">Planification</div>
                    </div>
                </div>

                <div class="step-pill" onclick="switchWorkflowStep(2)" style="padding: 14px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px;" data-step="2">
                    <div class="step-num font-mono" style="width: 32px; height: 32px; border-radius: 8px; background: var(--slate-100); color: var(--dark-800); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">02</div>
                    <div style="overflow: hidden;">
                        <div style="font-size: 13px; font-weight: 700; white-space: nowrap; text-overflow: ellipsis;">Chargement</div>
                        <div class="step-role" style="font-size: 11px; color: var(--slate-500); white-space: nowrap;">Fournisseur & BSD</div>
                    </div>
                </div>

                <div class="step-pill" onclick="switchWorkflowStep(3)" style="padding: 14px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px;" data-step="3">
                    <div class="step-num font-mono" style="width: 32px; height: 32px; border-radius: 8px; background: var(--slate-100); color: var(--dark-800); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">03</div>
                    <div style="overflow: hidden;">
                        <div style="font-size: 13px; font-weight: 700; white-space: nowrap; text-overflow: ellipsis;">Double Pesée</div>
                        <div class="step-role" style="font-size: 11px; color: var(--slate-500); white-space: nowrap;">Pont-Bascule</div>
                    </div>
                </div>

                <div class="step-pill" onclick="switchWorkflowStep(4)" style="padding: 14px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px;" data-step="4">
                    <div class="step-num font-mono" style="width: 32px; height: 32px; border-radius: 8px; background: var(--slate-100); color: var(--dark-800); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">04</div>
                    <div style="overflow: hidden;">
                        <div style="font-size: 13px; font-weight: 700; white-space: nowrap; text-overflow: ellipsis;">Contrôle & Tri</div>
                        <div class="step-role" style="font-size: 11px; color: var(--slate-500); white-space: nowrap;">Validation Stock MP</div>
                    </div>
                </div>

                <div class="step-pill" onclick="switchWorkflowStep(5)" style="padding: 14px 16px; border-radius: 12px; display: flex; align-items: center; gap: 12px;" data-step="5">
                    <div class="step-num font-mono" style="width: 32px; height: 32px; border-radius: 8px; background: var(--slate-100); color: var(--dark-800); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">05</div>
                    <div style="overflow: hidden;">
                        <div style="font-size: 13px; font-weight: 700; white-space: nowrap; text-overflow: ellipsis;">Valorisation</div>
                        <div class="step-role" style="font-size: 11px; color: var(--slate-500); white-space: nowrap;">Comptabilité CMP</div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Step Details Container -->
            <div id="step-content-display" class="module-card" style="padding: 36px; border: 1px solid var(--slate-200); box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <!-- Injected via JavaScript below -->
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. BENTO GRID OF CORE FUNCTIONAL MODULES                                   -->
    <!-- ========================================================================= -->
    <section id="modules" style="padding: 100px 0; background-color: var(--bg-light); border-bottom: 1px solid var(--slate-200);">
        <div class="container">
            <div style="text-align: center; max-width: 720px; margin: 0 auto 50px auto;">
                <div class="badge badge-crimson" style="margin-bottom: 12px;">
                    <i class="fa-solid fa-cubes-stacked"></i> ARCHITECTURE FONCTIONNELLE
                </div>
                <h2 style="font-size: 34px; font-weight: 800; color: var(--dark-950); letter-spacing: -0.5px; margin-bottom: 16px;">
                    Les 6 piliers intégrés de MetalCycle ERP
                </h2>
                <p style="font-size: 16px; color: var(--slate-500);">
                    Chaque composant logiciel communique en temps réel avec le référentiel central pour garantir l'absence de rupture de données.
                </p>
            </div>

            <div class="bento-grid">
                
                <!-- Pillar 1: Collectes & Missions (8 Columns) -->
                <div class="col-span-8 module-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(193, 18, 31, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                <i class="fa-solid fa-truck-ramp-box"></i>
                            </div>
                            <span class="badge badge-crimson">Collecte Interne & Directe</span>
                        </div>
                        <h3 style="font-size: 20px; font-weight: 800; color: var(--dark-950); margin-bottom: 10px;">Gestion des Collectes & Ordres de Mission</h3>
                        <p style="font-size: 14px; color: var(--slate-500); line-height: 1.6; margin-bottom: 20px;">
                            Planification intelligente des tournées par zone géographique et filiale. Regroupement multi-demandes par camion, assignation des chauffeurs avec contrôle des habilitations, et génération automatique de l'Ordre de Mission légal.
                        </p>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <span style="font-size: 11.5px; background: var(--slate-100); padding: 5px 12px; border-radius: 6px; font-weight: 600; color: var(--dark-700);">Numérotation automatique</span>
                        <span style="font-size: 11.5px; background: var(--slate-100); padding: 5px 12px; border-radius: 6px; font-weight: 600; color: var(--dark-700);">Multi-fournisseurs par tournée</span>
                        <span style="font-size: 11.5px; background: var(--slate-100); padding: 5px 12px; border-radius: 6px; font-weight: 600; color: var(--dark-700);">Bordereau de suivi des déchets (BSD)</span>
                    </div>
                </div>

                <!-- Pillar 2: Pesage Pont-Bascule (4 Columns) -->
                <div class="col-span-4 module-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(2, 132, 199, 0.1); color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>
                            <span class="badge" style="background: rgba(2, 132, 199, 0.1); color: #0284C7;">Précision Kilogramme</span>
                        </div>
                        <h3 style="font-size: 20px; font-weight: 800; color: var(--dark-950); margin-bottom: 10px;">Double Pesée Pont-Bascule</h3>
                        <p style="font-size: 14px; color: var(--slate-500); line-height: 1.6; margin-bottom: 20px;">
                            Saisie du poids d'entrée (Brut), déchargement en zone tampon, puis pesée de sortie (Tare). Détection immédiate des écarts avec le tonnage annoncé par le fournisseur.
                        </p>
                    </div>
                    <div class="font-mono" style="font-size: 12px; color: #0284C7; background: #F0F9FF; padding: 8px 12px; border-radius: 8px; font-weight: 600;">
                        Net = |Poids Brut - Tare|
                    </div>
                </div>

                <!-- Pillar 3: Stocks Matières Premières (4 Columns) -->
                <div class="col-span-4 module-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(16, 185, 129, 0.1); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </div>
                            <span class="badge badge-emerald">Temps Réel</span>
                        </div>
                        <h3 style="font-size: 20px; font-weight: 800; color: var(--dark-950); margin-bottom: 10px;">Stock Matières Premières & CMP</h3>
                        <p style="font-size: 14px; color: var(--slate-500); line-height: 1.6; margin-bottom: 20px;">
                            Affectation précise par zone de stockage (Ferreux, Non-ferreux, Inox, Alu, Cuivre). Recalcul automatique et continu du Coût Moyen Pondéré lors de chaque entrée validée.
                        </p>
                    </div>
                    <div style="font-size: 12px; color: var(--slate-500); font-weight: 600;">
                        <i class="fa-solid fa-triangle-exclamation" style="color: var(--warning); margin-right: 4px;"></i> Alertes de seuils critiques de capacité
                    </div>
                </div>

                <!-- Pillar 4: Contrôle Qualité & Traçabilité (8 Columns) -->
                <div class="col-span-8 module-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(217, 119, 6, 0.1); color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>
                            <span class="badge badge-amber">Contrôle à Réception</span>
                        </div>
                        <h3 style="font-size: 20px; font-weight: 800; color: var(--dark-950); margin-bottom: 10px;">Inspection Qualité & Gestion des Refus</h3>
                        <p style="font-size: 14px; color: var(--slate-500); line-height: 1.6; margin-bottom: 20px;">
                            Ségrégation inviolable des pouvoirs : l'agent de bascule pèse, mais seul le Contrôleur Qualité certifié peut autoriser l'entrée en stock. En cas de non-conformité (corps creux, métaux radioactifs, impuretés excessives), génération immédiate d'un Bon de Refus motivé.
                        </p>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <span style="font-size: 11.5px; background: var(--slate-100); padding: 5px 12px; border-radius: 6px; font-weight: 600; color: var(--dark-700);">Audit Trail de signature</span>
                        <span style="font-size: 11.5px; background: var(--slate-100); padding: 5px 12px; border-radius: 6px; font-weight: 600; color: var(--dark-700);">Re-validation bloquée</span>
                        <span style="font-size: 11.5px; background: var(--slate-100); padding: 5px 12px; border-radius: 6px; font-weight: 600; color: var(--dark-700);">Contrôleur nominativement tracé</span>
                    </div>
                </div>

                <!-- Pillar 5: Reporting & États PDF (6 Columns) -->
                <div class="col-span-6 module-card">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(193, 18, 31, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 18px;">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--dark-950); margin-bottom: 10px;">Éditions Officielles & Bons de Réception PDF</h3>
                    <p style="font-size: 14px; color: var(--slate-500); line-height: 1.6; margin-bottom: 16px;">
                        Moteur vectoriel DomPDF générant instantanément le Bon de Réception tripartite complet (pesée, valorisation, conformité, observations, 3 pavés de signature). États des collectes, missions et stocks téléchargeables et archivés.
                    </p>
                    <div class="font-mono" style="font-size: 12px; color: var(--primary); font-weight: 600;">
                        <i class="fa-solid fa-print"></i> Bon_Reception_2026_00004.pdf
                    </div>
                </div>

                <!-- Pillar 6: Sécurité RBAC & Propriété des Données (6 Columns) -->
                <div class="col-span-6 module-card" id="securite">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(15, 23, 42, 0.1); color: var(--dark-900); display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 18px;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--dark-950); margin-bottom: 10px;">Gouvernance RBAC & Data Ownership</h3>
                    <p style="font-size: 14px; color: var(--slate-500); line-height: 1.6; margin-bottom: 16px;">
                        Modèle de permissions granulaire (Page x Action x Rôle). Contrôle strict de la propriété des données : les chauffeurs ne peuvent consulter et démarrer que leurs propres missions assignées, éliminant tout risque d'usurpation horizontale (IDOR).
                    </p>
                    <div style="display: flex; gap: 8px;">
                        <span class="badge" style="background: #F1F5F9; color: var(--dark-800);">SUPER_ADMIN</span>
                        <span class="badge" style="background: #F1F5F9; color: var(--dark-800);">RESP_COL</span>
                        <span class="badge" style="background: #F1F5F9; color: var(--dark-800);">RECEPTION_AGENT</span>
                        <span class="badge" style="background: #F1F5F9; color: var(--dark-800);">CONTROLEUR</span>
                        <span class="badge" style="background: #F1F5F9; color: var(--dark-800);">CHAUFFEUR</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. ENTERPRISE IMPACT METRICS STRIP                                         -->
    <!-- ========================================================================= -->
    <section style="background-color: var(--dark-950); color: white; padding: 70px 0; border-top: 1px solid rgba(255,255,255,0.08); border-bottom: 1px solid rgba(255,255,255,0.08);">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 32px; text-align: center;">
                
                <div>
                    <div class="font-mono" style="font-size: 44px; font-weight: 800; color: #FFFFFF; letter-spacing: -1px; margin-bottom: 6px;">100%</div>
                    <div style="font-size: 13.5px; font-weight: 700; color: #FCA5A5; text-transform: uppercase; letter-spacing: 0.5px;">Traçabilité Matière</div>
                    <p style="font-size: 12.5px; color: #94A3B8; margin-top: 6px;">Du site d'enlèvement jusqu'à l'entrée en stock MP</p>
                </div>

                <div>
                    <div class="font-mono" style="font-size: 44px; font-weight: 800; color: #FFFFFF; letter-spacing: -1px; margin-bottom: 6px;">0 <span style="font-size: 26px; color: #34D399;">kg</span></div>
                    <div style="font-size: 13.5px; font-weight: 700; color: #6EE7B7; text-transform: uppercase; letter-spacing: 0.5px;">Écart Non Détecté</div>
                    <p style="font-size: 12.5px; color: #94A3B8; margin-top: 6px;">Contrôle instantané du différentiel Brut / Tare / Fournisseur</p>
                </div>

                <div>
                    <div class="font-mono" style="font-size: 44px; font-weight: 800; color: #FFFFFF; letter-spacing: -1px; margin-bottom: 6px;">5 Rôles</div>
                    <div style="font-size: 13.5px; font-weight: 700; color: #38BDF8; text-transform: uppercase; letter-spacing: 0.5px;">Ségrégation des Tâches</div>
                    <p style="font-size: 12.5px; color: #94A3B8; margin-top: 6px;">Barrières étanches entre logistique, pesage et contrôle qualité</p>
                </div>

                <div>
                    <div class="font-mono" style="font-size: 44px; font-weight: 800; color: #FFFFFF; letter-spacing: -1px; margin-bottom: 6px;">&lt; 30 <span style="font-size: 26px; color: #FBBF24;">sec</span></div>
                    <div style="font-size: 13.5px; font-weight: 700; color: #FCD34D; text-transform: uppercase; letter-spacing: 0.5px;">Édition Officielle PDF</div>
                    <p style="font-size: 12.5px; color: #94A3B8; margin-top: 6px;">Génération vectorielle tripartite prête à émarger</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. TRAÇABILITÉ & DOCUMENTS SECTION                                        -->
    <!-- ========================================================================= -->
    <section id="tracabilite" style="padding: 100px 0; background-color: var(--white); border-bottom: 1px solid var(--slate-200);">
        <div class="container">
            <div style="text-align: center; max-width: 720px; margin: 0 auto 50px auto;">
                <div class="badge badge-crimson" style="margin-bottom: 12px;">
                    <i class="fa-solid fa-stamp"></i> INTÉGRITÉ DOCUMENTAIRE
                </div>
                <h2 style="font-size: 34px; font-weight: 800; color: var(--dark-950); letter-spacing: -0.5px; margin-bottom: 16px;">
                    La chaîne documentaire officielle sous contrôle strict
                </h2>
                <p style="font-size: 16px; color: var(--slate-500);">
                    Chaque statut système conditionne l'émission d'une pièce comptable et opérationnelle infalsifiable.
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                
                <!-- Doc 1 -->
                <div class="module-card">
                    <div style="font-size: 28px; color: var(--primary); margin-bottom: 14px;"><i class="fa-solid fa-file-signature"></i></div>
                    <h4 style="font-size: 16px; font-weight: 800; color: var(--dark-950); margin-bottom: 6px;">Ordre de Mission (OM)</h4>
                    <p style="font-size: 13px; color: var(--slate-500); line-height: 1.5; margin-bottom: 14px;">
                        Document légal de transport autorisant le chauffeur à circuler avec le véhicule assigné et à réaliser les enlèvements planifiés.
                    </p>
                    <span class="font-mono" style="font-size: 11px; background: var(--slate-100); padding: 4px 8px; border-radius: 4px; color: var(--dark-700);">Émetteur : Resp. Collecte</span>
                </div>

                <!-- Doc 2 -->
                <div class="module-card">
                    <div style="font-size: 28px; color: #0284C7; margin-bottom: 14px;"><i class="fa-solid fa-file-lines"></i></div>
                    <h4 style="font-size: 16px; font-weight: 800; color: var(--dark-950); margin-bottom: 6px;">Bordereau de Transfert Déchet</h4>
                    <p style="font-size: 13px; color: var(--slate-500); line-height: 1.5; margin-bottom: 14px;">
                        Attestation d'enlèvement signée conjointement par le représentant du fournisseur et le chauffeur collecteur au moment du chargement.
                    </p>
                    <span class="font-mono" style="font-size: 11px; background: var(--slate-100); padding: 4px 8px; border-radius: 4px; color: var(--dark-700);">Émetteur : Fournisseur / Chauffeur</span>
                </div>

                <!-- Doc 3 -->
                <div class="module-card">
                    <div style="font-size: 28px; color: #10B981; margin-bottom: 14px;"><i class="fa-solid fa-file-invoice"></i></div>
                    <h4 style="font-size: 16px; font-weight: 800; color: var(--dark-950); margin-bottom: 6px;">Bordereau de Pesée Pont-Bascule</h4>
                    <p style="font-size: 13px; color: var(--slate-500); line-height: 1.5; margin-bottom: 14px;">
                        Ticket officiel certifiant le poids brut à l'entrée et le poids tare à la sortie pour dégager la quantité nette exacte.
                    </p>
                    <span class="font-mono" style="font-size: 11px; background: var(--slate-100); padding: 4px 8px; border-radius: 4px; color: var(--dark-700);">Émetteur : Agent de Pesée</span>
                </div>

                <!-- Doc 4 -->
                <div class="module-card" style="border: 2px solid var(--primary); background: #FFF5F5;">
                    <div style="font-size: 28px; color: var(--primary); margin-bottom: 14px;"><i class="fa-solid fa-file-pdf"></i></div>
                    <h4 style="font-size: 16px; font-weight: 800; color: var(--dark-950); margin-bottom: 6px;">Bon de Réception Officiel</h4>
                    <p style="font-size: 13px; color: var(--slate-500); line-height: 1.5; margin-bottom: 14px;">
                        Acte final d'acceptation qualitative et quantitative validant l'intégration en stock MP et servant de pièce justificative comptable.
                    </p>
                    <span class="font-mono" style="font-size: 11px; background: rgba(193,18,31,0.12); color: var(--primary); padding: 4px 8px; border-radius: 4px; font-weight: 700;">Émetteur : Contrôleur Qualité</span>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. BOTTOM CTA BANNER & INSTITUTIONAL FOOTER                               -->
    <!-- ========================================================================= -->
    <section style="padding: 80px 0; background: var(--dark-950);">
        <div class="container">
            <div style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.95)); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 50px 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 30px; position: relative; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                <div style="position: absolute; right: -50px; bottom: -50px; font-size: 220px; color: rgba(255,255,255,0.02); pointer-events: none;">
                    <i class="fa-solid fa-recycle"></i>
                </div>

                <div style="max-width: 650px;">
                    <div class="badge badge-crimson" style="margin-bottom: 14px;">ESPACE SÉCURISÉ ENTREPRISE</div>
                    <h3 style="font-size: 30px; font-weight: 800; color: #FFFFFF; letter-spacing: -0.5px; margin-bottom: 12px;">
                        Prêt à administrer vos flux de recyclage ?
                    </h3>
                    <p style="font-size: 15px; color: #94A3B8; line-height: 1.6;">
                        Connectez-vous à votre espace opérationnel avec vos identifiants d'entreprise pour gérer les tournées, bascules et niveaux de stock en temps réel.
                    </p>
                </div>

                <div>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 16px 32px; font-size: 15px;">
                            <i class="fa-solid fa-gauge-high"></i> Accéder au Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 16px 32px; font-size: 15px;">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Connexion Espace Pro
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Institutional Footer -->
    <footer style="background-color: #070B14; color: #64748B; padding: 40px 0; border-top: 1px solid rgba(255,255,255,0.06); font-size: 13px;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 28px; height: 28px; border-radius: 6px; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 12px;">
                    <i class="fa-solid fa-arrows-spin"></i>
                </div>
                <span style="font-weight: 700; color: #E2E8F0;">MetalCycle ERP</span>
                <span>— Système d'Information pour la Gestion du Recyclage des Matériaux Ferreux & Non-Ferreux</span>
            </div>

            <div style="display: flex; align-items: center; gap: 24px;">
                <span class="font-mono" style="font-size: 11px; color: #94A3B8;">Version 2.4-Enterprise</span>
                <span>© {{ date('Y') }} MetalCycle. Tous droits réservés.</span>
            </div>
        </div>
    </footer>

    <!-- ========================================================================= -->
    <!-- INTERACTIVE WORKFLOW STEPPER SCRIPT                                       -->
    <!-- ========================================================================= -->
    <script>
        const workflowData = {
            1: {
                title: "Étape 01 — Responsable Collecte : Planification & Lancement",
                actor: "Responsable Collecte (RESP_COL)",
                badge: "Planification des flux",
                description: "Le Responsable Collecte centralise l'ensemble des demandes d'enlèvement transmises par les fournisseurs industriels ou chantiers. Après validation des volumes estimés, il procède à l'affectation optimale des véhicules (camions ampliroll, plateaux) et des chauffeurs habilités. L'ordre de mission officiel est généré avec un numéro séquentiel unique.",
                responsibilities: [
                    "Vérification de l'état des demandes (statut 'En attente' vers 'Validée')",
                    "Constitution de tournées optimisées (multi-demandes et multi-fournisseurs)",
                    "Vérification de la disponibilité du chauffeur et du matériel roulant",
                    "Génération automatique de l'Ordre de Mission (OM)"
                ],
                controls: "Verrouillage anti-collision : un camion ou un chauffeur déjà affecté à une mission active ne peut être assigné à une nouvelle tournée simultanée.",
                documents: ["Ordre de Mission (OM) Numéroté", "Planning des Tournées de Collecte"]
            },
            2: {
                title: "Étape 02 — Fournisseur & Chargement : Enlèvement sur Site",
                actor: "Chauffeur & Représentant Fournisseur",
                badge: "Opérations sur site",
                description: "Le chauffeur se présente sur le site d'enlèvement muni de son ordre de mission. Il procède au chargement sécurisé des déchets métalliques (ferraille, chutes d'acier, moteurs, câbles de cuivre). Le fournisseur fournit son estimation de poids ou son ticket de pesage de sortie si son site est équipé.",
                responsibilities: [
                    "Inspection visuelle sommaire pour exclure tout produit prohibé ou radioactif",
                    "Arrimage et bâchage conforme aux normes de sécurité routière",
                    "Saisie du poids fournisseur déclaré dans la fiche de chargement",
                    "Émargement conjoint de l'enlèvement sur site"
                ],
                controls: "Data Ownership : le chauffeur authentifié sur l'ERP ne peut visualiser, démarrer et clore que ses propres missions assignées.",
                documents: ["Bordereau de Transfert Déchet (BSD)", "Ordre de Mission Émargé sur Site"]
            },
            3: {
                title: "Étape 03 — Agent de Pesée : Double Pesée Pont-Bascule",
                actor: "Agent de Réception / Pesage (RECEPTION_AGENT)",
                badge: "Double Pesée Pont-Bascule",
                description: "À l'entrée de l'usine de recyclage, le camion est positionné sur le pont-bascule certifié. L'agent enregistre le Poids Brut (Entrée Camion). Le camion décharge sa cargaison dans la zone tampon de tri, puis repasse sur la bascule pour la pesée Tare (Sortie Camion). Le système calcule immédiatement le Poids Net exact.",
                responsibilities: [
                    "Pesage d'entrée Brut obligatoire avant déchargement",
                    "Déchargement en benne ou parc à matières",
                    "Pesage de sortie Tare et calcul automatique du Net (|Brut - Tare|)",
                    "Comparaison temps réel avec le poids annoncé par le fournisseur"
                ],
                controls: "Garde-fou physique : impossibilité logique de valider une tare supérieure ou égale au poids d'entrée (Brut). Détection automatique des écarts en pourcentage.",
                documents: ["Bordereau de Pesée Pont-Bascule", "Ticket de Mesure Horodaté"]
            },
            4: {
                title: "Étape 04 — Contrôle Qualité & Stock MP : Inspection & Affectation",
                actor: "Contrôleur Qualité (CONTROLEUR) & Gestionnaire Stock",
                badge: "Ségrégation des Tâches",
                description: "L'équipe de contrôle inspecte la matière déchargée : spectrométrie pour les non-ferreux, contrôle magnétoscopique, vérification du taux d'humidité et de terre. En cas de conformité, le lot est affecté à sa zone de stockage spécifique (Zone Ferreux, Non-Ferreux, etc.) et le Bon de Réception officiel est émis.",
                responsibilities: [
                    "Inspection qualitative et vérification des impuretés",
                    "Décision formelle de réception : Acceptée (Approuvée) ou Refusée (Rejetée)",
                    "Affectation à la zone de stockage physique dédiée",
                    "Émission et signature du Bon de Réception tripartite"
                ],
                controls: "Ségrégation stricte des tâches : l'agent de pesage ne peut pas valider la réception. Seul le profil Contrôleur peut autoriser l'incrémentation définitive du stock.",
                documents: ["Bon de Réception Officiel (PDF Vectoriel)", "Bon de Retour / Fiche de Non-Conformité (en cas de refus)"]
            },
            5: {
                title: "Étape 05 — Comptabilité & Clôture : Valorisation au Coût Moyen Pondéré (CMP)",
                actor: "Comptabilité Matière & Responsable Financier",
                badge: "Valorisation & Clôture",
                description: "La validation de la réception clôture le dossier logistique et transmet les pièces au service financier. Le système recalcule automatiquement le Coût Moyen Pondéré (CMP) des matières premières stockées selon la formule : CMP = (Valeur Stock Ancien + Valeur Lot Entrant) / Quantité Totale.",
                responsibilities: [
                    "Rapprochement Bon de Réception PDF / Facturation Fournisseur",
                    "Actualisation automatique du CMP pour chaque nuance de matière",
                    "Archivage de l'historique complet dans le journal d'audit (Audit Trail)",
                    "Clôture définitive de la réception (verrouillage contre toute modification ultérieure)"
                ],
                controls: "Immutabilité comptable : une réception acceptée ne peut être modifiée ni supprimée. Le stock ne peut pas subir de double incrémentation accidentelle.",
                documents: ["Fiche de Valorisation Stock MP", "Journal d'Audit des Mouvements de Matières"]
            }
        };

        function switchWorkflowStep(stepNum) {
            // Update tabs UI
            document.querySelectorAll('#stepper-nav .step-pill').forEach(pill => {
                pill.classList.remove('active');
                const num = pill.querySelector('.step-num');
                num.style.background = 'var(--slate-100)';
                num.style.color = 'var(--dark-800)';
            });

            const activePill = document.querySelector(`#stepper-nav [data-step="${stepNum}"]`);
            if (activePill) {
                activePill.classList.add('active');
                const num = activePill.querySelector('.step-num');
                num.style.background = 'var(--primary)';
                num.style.color = 'white';
            }

            // Render details
            const data = workflowData[stepNum];
            const container = document.getElementById('step-content-display');
            if (!data || !container) return;

            let responsibilitiesHtml = data.responsibilities.map(r => `
                <div style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px;">
                    <div style="color: var(--success); font-size: 13px; margin-top: 2px;"><i class="fa-solid fa-check"></i></div>
                    <span style="font-size: 13.5px; color: var(--dark-700);">${r}</span>
                </div>
            `).join('');

            let documentsHtml = data.documents.map(d => `
                <span class="badge" style="background: rgba(193, 18, 31, 0.08); color: var(--primary); border: 1px solid rgba(193, 18, 31, 0.2); font-size: 11px; padding: 6px 12px;">
                    <i class="fa-solid fa-file-lines"></i> ${d}
                </span>
            `).join(' ');

            container.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
                    <div>
                        <div class="badge badge-crimson" style="margin-bottom: 8px;">${data.badge}</div>
                        <h3 style="font-size: 24px; font-weight: 800; color: var(--dark-950); margin: 0;">${data.title}</h3>
                    </div>
                    <div style="background: var(--slate-100); padding: 8px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; color: var(--dark-800);">
                        <i class="fa-solid fa-user-gear" style="color: var(--primary); margin-right: 6px;"></i> Acteur clé : ${data.actor}
                    </div>
                </div>

                <p style="font-size: 15px; color: var(--slate-500); line-height: 1.65; margin-bottom: 24px;">
                    ${data.description}
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; padding-top: 20px; border-top: 1px solid var(--slate-200); margin-bottom: 24px;">
                    <div>
                        <div style="font-size: 12px; font-weight: 800; color: var(--dark-950); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
                            Actions & Responsabilités Système :
                        </div>
                        ${responsibilitiesHtml}
                    </div>
                    <div>
                        <div style="font-size: 12px; font-weight: 800; color: var(--dark-950); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
                            Règles Métier & Contrôles Système :
                        </div>
                        <div style="background: #F8FAFC; border-left: 3px solid var(--warning); padding: 14px 16px; border-radius: 8px; font-size: 13px; color: var(--dark-700); line-height: 1.6;">
                            <i class="fa-solid fa-shield-halved" style="color: var(--warning); margin-right: 6px;"></i>
                            ${data.controls}
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; padding-top: 16px; border-top: 1px dashed var(--slate-200);">
                    <span style="font-size: 12px; font-weight: 700; color: var(--dark-700); text-transform: uppercase;">Documents Générés :</span>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        ${documentsHtml}
                    </div>
                </div>
            `;
        }

        // Initialize with Step 1
        document.addEventListener('DOMContentLoaded', () => {
            switchWorkflowStep(1);
        });
    </script>
</body>
</html>
