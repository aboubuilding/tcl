<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Tribunal de Commerce de Lomé - Gérez vos dossiers judiciaires en ligne')">
    <meta name="keywords" content="@yield('meta_keywords', 'tribunal, commerce, lomé, togo, justice, ohada')">
    <meta name="author" content="Tribunal de Commerce de Lomé">

    <title>@yield('title', 'Tribunal de Commerce de Lomé - Togo')</title>

    <!-- Favicon (CDN fiable) -->
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/1903/1903293.png">

    <!-- Police Kumbh Sans - CDN unique -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght,YOPQ@100..900,300&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 (CDN fiable) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Bootstrap 5 (CDN fiable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --togo-green: #006B3F;
            --togo-green-dark: #004D2E;
            --togo-yellow: #FFD700;
            --togo-red: #E2001A;
            --primary-color: var(--togo-green);
            --primary-dark: var(--togo-green-dark);
            --secondary-color: var(--togo-yellow);
        }

        * {
            font-family: 'Kumbh Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            font-family: "Kumbh Sans", sans-serif;
            overflow-x: hidden;
        }

        /* Header */
        .header-top {
            background: linear-gradient(135deg, var(--togo-green), var(--primary-dark));
            padding: 10px 0;
            border-bottom: 3px solid var(--secondary-color);
            color: white;
        }

        .header-top a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s;
        }

        .header-top a:hover {
            color: var(--secondary-color);
        }

        .navbar {
            background: white;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            padding: 15px 0;
            transition: all 0.3s;
        }

        .navbar-scrolled {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            padding: 10px 0;
            background: rgba(255,255,255,0.98);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .nav-link {
            font-weight: 600;
            color: var(--primary-color) !important;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 10px 15px !important;
        }

        .nav-link:hover {
            color: var(--primary-dark) !important;
            background-color: rgba(0, 107, 63, 0.05);
            border-radius: 5px;
        }

        /* Boutons */
        .btn-custom {
            background: linear-gradient(135deg, var(--togo-green), var(--primary-dark));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 107, 63, 0.3);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--togo-green);
            background: transparent;
            color: var(--togo-green);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline-custom:hover {
            background: var(--togo-green);
            color: white;
        }

        /* Footer */
        .footer {
            background-color: var(--primary-dark);
            color: rgba(255,255,255,0.8);
            border-top: 5px solid var(--secondary-color);
        }

        .footer h5 {
            color: var(--secondary-color);
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .footer a:hover {
            color: var(--secondary-color);
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: white;
            margin-right: 8px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background: var(--secondary-color);
            color: var(--primary-dark);
        }

        /* Scroll top */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 45px;
            height: 45px;

            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;

            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 1000;
            border: none;
        }

        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            background: white;
        }

        /* Preloader */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--togo-green);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 991px) {
            .navbar-brand span { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Preloader -->
<div id="preloader">
    <div class="loader"></div>
</div>

<div id="wrapper">
    <!-- Header Top -->
    <div class="header-top d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex gap-4">
                        <i class="fas fa-gavel me-2"></i>
                        <span>République Togolaise</span>
                        <span>|</span>
                        <a href="/faqindex"><i class="fas fa-question-circle me-1"></i> FAQ</a>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <i class="fas fa-phone-alt me-2"></i>
                    <span>+228 22 21 21 38</span>
                    <a href="https://saisine-tc.tg/insolvabilite/auth/login?returnUrl=%2Fdashboard" class="btn-custom py-1 px-3 ms-3 small">Espace Procédure</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <i class="fas fa-balance-scale fa-2x" style="color: var(--togo-green);"></i>
                <span class="ms-2 fw-bold" style="color: var(--togo-green);">
                    Tribunal de Commerce<br>
                    <small class="text-muted" style="font-size: 11px;">de Lomé - Togo</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item"><a class="nav-link" href="/">Accueil</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Notre tribunal</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/bienvenue">Bienvenue au TCL</a></li>
                            <li><a class="dropdown-item" href="/organigramme">Organigramme</a></li>
                            <li><a class="dropdown-item" href="/chambre">Chambres</a></li>
                            <li><a class="dropdown-item" href="/chambre">Liste des Magistrats</a></li>

                            <li class="nav-item dropdown">
                                <a class =" nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Compétences</a>
                                    <ul>                               
                                        <li><a class="dropdown-item" href="/territoire">Territoriale</a></li>
                                        <li><a class="dropdown-item" href="/materiele">Matériele</a></li>
                                    </ul>
                            </li>

                            <li><a class="dropdown-item" href="/chambre">Médiathèque</a>
                                   <ul>                               
                                        <li><a class="dropdown-item" href="#">Galerie</a></li>
                                        <li><a class="dropdown-item" href="#">Vidéothèque</a></li>
                                    </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="/actualite">Actualités</a></li>
                    <!--<li class="nav-item"><a class="nav-link" href="/roleaudience">Rôles</a></li>-->

                    <!--<li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/saisine">Saisine en ligne</a></li>
                            <li><a class="dropdown-item" href="/recouvrement">Recouvrement</a></li>
                            <li><a class="dropdown-item" href="/mediatheque">Médiathèque</a></li>
                        </ul>
                    </li>-->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">RCCM</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/fonctionnement">Fonctionnement du RCCM</a></li>
                            <li><a class="dropdown-item" href="/formalite">Formalités au RCCM</a></li>
                            <li><a class="dropdown-item" href="/registrecom">Régistre du Commerce</a></li>
                            <li><a class="dropdown-item" href="/surete">Sûrétés</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Publications</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/roleaudience">Rôle d'Audience</a></li>
                            <li><a class="dropdown-item" href="/compterendu">Compte rendu audience</a></li>
                            <li><a class="dropdown-item" href="/placards">Placards Judiciaires</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Statistiques</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/tribunalcommerce">Tribunal de <br> Commerce</a></li>
                            <li><a class="dropdown-item" href="/affairefonciece">Affaires Foncières</a></li>
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">INSOLVABILITE</a>
                            <ul>
                                <li><a class="dropdown-item" href="/insolvabilite/listeexperts">Listes des Experts</a></li>
                                <li><a class="dropdown-item" href="/insolvabilite/statspc">Statistiques PC</a></li>
                            </ul>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Jurisprudence</a>
                        <ul class="dropdown-menu">
                            <li><a class="nav-link dropdown-toggle" href="" data-bs-toggle="dropdown">Tribunal de Commerce <br> de Lomé</a>
                                <ul>
                                    <li><a class="dropdown-item" href="/tclome/jugemnts">Jugements</a></li>
                                    <li><a class="dropdown-item" href="/tclome/ordonnances">Ordonnances PC</a></li>
                                </ul>
                            </li>
                            <li><a class="nav-link dropdown-toggle" href="" data-bs-toggle="dropdown">Cour d’Appel de Lomé</a>
                                <ul>
                                    <li><a class="dropdown-item" href="/caplome/arretsca">Arrêts CA</a></li>
                                    <li><a class="dropdown-item" href="/caplome/ordonnancesca">Ordonnance CA</a></li>
                                </ul>
                            </li>
                            <li><a class="nav-link dropdown-toggle" href="" data-bs-toggle="dropdown">Cour Suprême</a>
                                <ul>
                                    <li><a class="dropdown-item" href="/coursupreme/arretscs">Arrêts CS</a></li>
                                    <li><a class="dropdown-item" href="/coursupreme/ordonnancescs">Ordonnance CS</a></li>
                                </ul>
                            </li>
                            <li><a class="nav-link dropdown-toggle" href="" data-bs-toggle="dropdown">Autres Juridictions</a>
                                <ul>
                                    <li><a class="dropdown-item" href="/autrejuridiction/arretccja">Arrêts de la CCJA</a></li>
                                    <li><a class="dropdown-item" href="/autrejuridiction/jugementsplmc">Jugement de petits <br>litiges en matière civile</br> PC</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Règlementation</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/textes">Textes</a></li>
                            <li><a class="dropdown-item" href="/lois">Lois</a></li>
                            <li><a class="dropdown-item" href="/actesuniformes">Actes Uniformes</a></li>
                            <li><a class="dropdown-item" href="/arretes">Arrêtés</a></li>
                            <li><a class="dropdown-item" href="/decrets">Décrets</a></li>
                            <li><a class="dropdown-item" href="/formulaire">Formulaire</a></li>
                            <li><a class="dropdown-item" href="/annonces">Annonces</a></li>
                        </ul>
                    </li>
                </ul>

                <div class="ms-lg-3 mt-3 mt-lg-0">
                    <a href="https://saisine-tc.tg/saisine/auth/login" class="btn-custom">Saisir le tribunal</a>
                </div>
            </div>
        </div>
    </nav> 

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-balance-scale fa-2x text-accent me-3"></i>
                        <div>
                            <strong class="text-accent">Tribunal de Commerce</strong>
                            <p class="small mb-0 text-white-50">de Lomé - Togo</p>
                        </div>
                    </div>
                    <p class="small text-white-50">
                        Institution judiciaire spécialisée de la République Togolaise, dédiée au règlement des litiges commerciaux.
                    </p>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>LIENS UTILES</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="https://presidence.gouv.tg/">SERVICE PUBLIC</a></li>
                        <li class="mb-2"><a href="https://justice.gouv.tg/">MINISTERE DE LA JUSTICE ET DES DROITS HUMAINS</a></li>
                        <li class="mb-2"><a href="#">COUR SUPRÊME</a></li>
                        <li class="mb-2"><a href="#">COUR D'APPEL</a></li>
                        <li class="mb-2"><a href="#">NOUS CONTACTER</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>AUTRES LIENS</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="https://www.ohada.org/">OHADA</a></li>
                        <li class="mb-2"><a href="https://www.ohada.org/ccja-en-bref/">CCJA</a></li>
                        <li class="mb-2"><a href="#">RCCM-OHADA</a></li>
                        <li class="mb-2"><a href="#">RCCM-TOGO</a></li>
                        <li class="mb-2"><a href="#">SERVICE</a></li>
                        <li class="mb-2"><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <!--<div class="col-lg-3 col-md-6">
                    <h5>Contact</h5>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-accent"></i> Lomé, Togo</li>
                        <li class="mb-2"><i class="fas fa-phone-alt me-2 text-accent"></i> +228 22 21 00 00</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2 text-accent"></i> contact@tribunal.tg</li>
                    </ul>
                </div>-->

                <!--<div class="col-lg-3 col-md-6">
                    <h5>Newsletter</h5>
                    <form action="#" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="email" class="form-control form-control-sm bg-dark text-white border-0" placeholder="Votre email">
                            <button class="btn btn-custom btn-sm" type="submit"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                    <p class="small text-white-50 mt-3">
                        <i class="fas fa-flag-checkered me-2 text-accent"></i> Justice - Travail - Solidarité
                    </p>
                </div>-->
            </div>

            <hr class="bg-white-50 mt-4">

            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small text-white-50 mb-0">&copy; {{ date('Y') }} <b>Tribunal de Commerce de Lomé - Togo.</b>Tous les droits réservés</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="list-inline small mb-0">
                        <li class="list-inline-item"><a href="#" class="text-white-50">Mentions légales</a></li>
                        <li class="list-inline-item text-white-50">|</li>
                        <li class="list-inline-item"><a href="#" class="text-white-50">Confidentialité</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</div>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Scripts (uniquement CDN fiables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialisation AOS
    AOS.init({ duration: 800, once: true, offset: 100 });

    // Preloader
    window.addEventListener('load', function() {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.style.transition = 'opacity 0.5s';
            preloader.style.opacity = '0';
            setTimeout(() => preloader.style.display = 'none', 500);
        }
    });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 80) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });

    // Scroll to top
    const scrollTop = document.getElementById('scrollTop');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            scrollTop.classList.add('show');
        } else {
            scrollTop.classList.remove('show');
        }
    });

    scrollTop.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

@stack('scripts')
</body>
</html>
