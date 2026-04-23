@extends('frontend.layout')

@section('title', 'Accueil - Tribunal de Commerce de Lomé')

@section('meta_description', 'Bienvenue au Tribunal de Commerce de Lomé. Découvrez nos services de justice commerciale, suivez vos dossiers en ligne et accédez aux ressources juridiques OHADA.')

@section('content')
    <!-- Slider principal -->
    <section class="position-relative overflow-hidden">
        <div id="mainSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="slide-bg" style="background-image: linear-gradient(135deg, rgba(0, 107, 63, 0.85), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=1600');">
                        <div class="container h-100">
                            <div class="row h-100 align-items-center">
                                <div class="col-lg-8 text-white" data-aos="fade-right">
                                <span class="badge-togo mb-3">
                                    <i class="fas fa-gavel me-2 text-warning"></i>Institution de la République
                                </span>
                                    <h1 class="display-3 fw-bold mb-4">Justice Commerciale <br><span class="text-warning">Moderne & Efficace</span></h1>
                                    <p class="lead mb-5 opacity-90">Le Tribunal de Commerce de Lomé digitalise ses procédures pour accompagner l'essor économique du Togo.</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="https://saisine-tc.tg/insolvabilite/auth/login?returnUrl=%2Fdashboard" class="btn-custom">
                                            <i class="fas fa-file-signature me-2"></i>Saisine en ligne pour les Procédures Collectives
                                        </a>
                                        <!--<a href="#" class="btn-outline-light-custom">
                                            <i class="fas fa-info-circle me-2"></i>Nos missions
                                        </a>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="slide-bg" style="background-image: linear-gradient(135deg, rgba(0, 107, 63, 0.85), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1600');">
                        <div class="container h-100">
                            <div class="row h-100 align-items-center">
                                <div class="col-lg-8 text-white" data-aos="fade-up">
                                    <i class="fas fa-balance-scale display-4 mb-3 text-warning"></i>
                                    <h1 class="display-3 fw-bold mb-4">La Justice <span class="text-warning">à portée de clic</span></h1>
                                    <p class="lead mb-5">Transparence et célérité au service des justiciables et des professionnels du droit OHADA.</p>
                                    <!--<div class="d-flex flex-wrap gap-3">
                                        <a href="#" class="btn-custom">
                                            <i class="fas fa-chart-line me-2"></i>Suivre mon dossier
                                        </a>
                                        <a href="#" class="btn-outline-light-custom">
                                            <i class="fas fa-users me-2"></i>Espace Magistrat
                                        </a>
                                    </div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="slide-bg" style="background-image: linear-gradient(135deg, rgba(0, 107, 63, 0.85), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1505664194779-8beaceb93744?w=1600');">
                        <div class="container h-100">
                            <div class="row h-100 align-items-center">
                                <div class="col-lg-8 text-white" data-aos="fade-left">
                                   <!-- <i class="fas fa-clock display-4 mb-3 text-warning"></i>-->
                                    <h1 class="display-3 fw-bold mb-4"><a href="https://saisine-tc.tg/insolvabilite/auth/login?returnUrl=%2Fdashboard" class="btn-outline-light-custom">
                                            <i class="fas fa-headset me-2"></i>Régistre du Commerce et du Crédit Mobilier
                                        </a> <span class="text-warning"></span></h1>
                                    <p class="lead mb-5">Accédez à vos dossiers et aux services du tribunal à tout moment, où que vous soyez.</p>
                                   <!-- <div class="d-flex flex-wrap gap-3">
                                        <a href="#" class="btn-custom">
                                            <i class="fas fa-mobile-alt me-2"></i>Application mobile
                                        </a>
                                        <a href="#" class="btn-outline-light-custom">
                                            <i class="fas fa-headset me-2"></i>Assistance
                                        </a>
                                    </div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                <span class="carousel-control-custom"><i class="fas fa-chevron-left"></i></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                <span class="carousel-control-custom"><i class="fas fa-chevron-right"></i></span>
            </button>
        </div>
    </section>

    <!-- Bandeau de contact rapide -->
    <div class="quick-contact-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-9 d-flex align-items-center">
                    <div class="contact-item me-4 d-none d-lg-block">
                        <i class="fas fa-phone-alt text-warning me-2"></i>
                        <span>Besoin d'aide ? <strong>+228 22 21 21 38</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock text-warning me-2"></i>
                        <span>Horaires d'audience : <strong>Lun - Ven | 08h00 - 17h00</strong></span>
                    </div>
                </div>
               <!-- <div class="col-md-3 text-md-end mt-2 mt-md-0">
                    <a href="#" class="btn-live-chat">
                        <i class="fas fa-comment-dots me-2"></i>Assistance en ligne
                    </a>-->
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Services -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h6 class="text-uppercase fw-bold text-success mb-2" style="letter-spacing: 2px;">Plateforme Numérique</h6>
                <h2 class="display-5 fw-bold mb-3">Nos <span class="text-success">Services en ligne</span></h2>
                <div class="title-divider mx-auto"></div>
                <p class="text-muted mt-3">Des services innovants pour une justice accessible et transparente</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card-new h-100">
                        <div class="icon-box-new mb-4">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h4 class="h5 fw-bold mb-3">Saisine en ligne</h4>
                        <p class="text-muted small mb-4">Déposez vos requêtes commerciales de manière sécurisée sans déplacement.</p>
                        <a href="#" class="link-arrow">Accéder au service <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card-new h-100">
                        <div class="icon-box-new mb-4">
                            <i class="fas fa-search-location"></i>
                        </div>
                       <!-- <h4 class="h5 fw-bold mb-3">Suivi de Dossier</h4>-->
                        <p class="text-muted small mb-4">Consultez l'état d'avancement de vos procédures en temps réel.</p>
                        <a href="#" class="link-arrow">Accéder au service <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card-new h-100">
                        <div class="icon-box-new mb-4">
                            <i class="fas fa-gavel"></i>
                        </div>
                        <h4 class="h5 fw-bold mb-3">Ventes aux Enchères</h4>
                        <p class="text-muted small mb-4">Accédez au calendrier officiel et participez aux ventes judiciaires.</p>
                        <a href="#" class="link-arrow">Accéder au service <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-card-new h-100">
                        <div class="icon-box-new mb-4">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4 class="h5 fw-bold mb-3">Jurisprudence</h4>
                        <p class="text-muted small mb-4">Base documentaire complète sur les décisions du Tribunal et l'OHADA.</p>
                        <a href="#" class="link-arrow">Accéder au service <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Chiffres clés -->
    <section class="counter-section py-5 text-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3 text-center" data-aos="zoom-in">
                    <div class="counter-item">
                        <h2 class="display-4 fw-bold counter" data-target="15000">0</h2>
                        <p class="text-warning text-uppercase small fw-bold">Dossiers traités</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center" data-aos="zoom-in" data-aos-delay="100">
                    <div class="counter-item">
                        <h2 class="display-4 fw-bold counter" data-target="98">0</h2>
                        <p class="text-warning text-uppercase small fw-bold">% de satisfaction</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center" data-aos="zoom-in" data-aos-delay="200">
                    <div class="counter-item">
                        <h2 class="display-4 fw-bold counter" data-target="45">0</h2>
                        <p class="text-warning text-uppercase small fw-bold">Jours de délai moyen</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center" data-aos="zoom-in" data-aos-delay="300">
                    <div class="counter-item">
                        <h2 class="display-4 fw-bold counter" data-target="100">0</h2>
                        <p class="text-warning text-uppercase small fw-bold">Avocats inscrits</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: À propos -->
    <section class="py-5 overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <div class="image-stack">
                        <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600" alt="Tribunal de Commerce de Lomé" class="img-fluid rounded-4 shadow-lg main-img">
                        <div class="experience-badge bg-warning p-4 rounded-4 shadow">
                            <h3 class="fw-bold mb-0">35+</h3>
                            <p class="mb-0 text-dark small fw-bold">Années d'Expérience</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <h6 class="text-success fw-bold text-uppercase mb-3">Notre Institution</h6>
                    <h2 class="display-6 fw-bold mb-4">Le moteur d'une justice <span class="text-success">commerciale sécurisée</span></h2>
                    <p class="text-muted mb-4">En tant qu'acteur majeur de l'économie nationale, nous nous engageons à offrir une sécurité juridique optimale aux investisseurs locaux et internationaux.</p>

                    <ul class="list-unstyled mb-5">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Respect rigoureux des délais de l'Acte Uniforme OHADA</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Digitalisation complète du Greffe et des Archives</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Médiation et Conciliation comme priorité</span>
                        </li>
                    </ul>

                    <a href="#" class="btn-custom">Découvrir l'organigramme</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Actualités -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h6 class="text-uppercase fw-bold text-success mb-2">Actualités</h6>
                <h2 class="display-5 fw-bold mb-3">Dernières <span class="text-success">Nouvelles</span></h2>
                <div class="title-divider mx-auto"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-hover bg-white rounded-4 overflow-hidden h-100 shadow-sm">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=400" class="card-img-top" alt="Actualité" style="height: 200px; object-fit: cover;">
                            <span class="badge bg-success position-absolute top-0 end-0 m-3">Nouveauté</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i> 15 Mars 2026</small>
                            </div>
                            <h5 class="card-title fw-bold">Nouvelle plateforme de saisine en ligne</h5>
                            <p class="card-text text-muted small">Désormais, déposez vos dossiers 100% en ligne et suivez leur traitement en temps réel...</p>
                            <a href="#" class="link-arrow">Lire la suite <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-hover bg-white rounded-4 overflow-hidden h-100 shadow-sm">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=400" class="card-img-top" alt="Actualité" style="height: 200px; object-fit: cover;">
                            <span class="badge bg-success position-absolute top-0 end-0 m-3">OHADA</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i> 10 Mars 2026</small>
                            </div>
                            <h5 class="card-title fw-bold">Réforme de l'Acte Uniforme OHADA</h5>
                            <p class="card-text text-muted small">Découvrez les nouvelles dispositions de l'Acte Uniforme sur les procédures simplifiées...</p>
                            <a href="#" class="link-arrow">Lire la suite <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-hover bg-white rounded-4 overflow-hidden h-100 shadow-sm">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?w=400" class="card-img-top" alt="Actualité" style="height: 200px; object-fit: cover;">
                            <span class="badge bg-success position-absolute top-0 end-0 m-3">Formation</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i> 5 Mars 2026</small>
                            </div>
                            <h5 class="card-title fw-bold">Formation des avocats aux outils numériques</h5>
                            <p class="card-text text-muted small">Le Tribunal organise une formation gratuite sur l'utilisation de la plateforme...</p>
                            <a href="#" class="link-arrow">Lire la suite <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5" data-aos="fade-up">
                <a href="#" class="btn-custom">Voir toutes les actualités</a>
            </div>
        </div>
    </section>

    <!-- Section: FAQ & Contact -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2 class="fw-bold mb-4">Questions <span class="text-success">Fréquentes</span></h2>
                    <div class="accordion accordion-flush" id="faqTCL">
                        <div class="accordion-item rounded-3 mb-3 border-0 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                    Quels sont les frais de saisine ?
                                </button>
                            </h2>
                            <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqTCL">
                                <div class="accordion-body text-muted small">
                                    Les droits de greffe varient selon la nature du litige. Pour une saisine ordinaire, les frais de base s'élèvent à 20 000 FCFA payables en ligne. Pour les affaires concernant les mineurs, les frais sont de 9 000 FCFA.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item rounded-3 mb-3 border-0 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                    Quels sont les délais de traitement OHADA ?
                                </button>
                            </h2>
                            <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqTCL">
                                <div class="accordion-body text-muted small">
                                    Conformément aux textes OHADA, le délai maximum est de 100 jours pour les affaires ordinaires et 65 jours pour les affaires concernant les mineurs.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item rounded-3 mb-3 border-0 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                                    Comment suivre mon dossier en ligne ?
                                </button>
                            </h2>
                            <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqTCL">
                                <div class="accordion-body text-muted small">
                                    Connectez-vous à votre espace personnel avec vos identifiants. Vous pourrez consulter l'état d'avancement de votre dossier, les dates d'audience et télécharger les décisions rendues.
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="btn-outline-custom mt-4">Voir toutes les FAQ</a>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="contact-card bg-white p-5 rounded-4 shadow-sm">
                        <h4 class="fw-bold mb-4">Nous écrire</h4>
                        <form id="contact-form">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control bg-light border-0 py-3" placeholder="Votre nom">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" class="form-control bg-light border-0 py-3" placeholder="Votre email">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control bg-light border-0 py-3" placeholder="Numéro de dossier (optionnel)">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control bg-light border-0 py-3" rows="4" placeholder="Votre message"></textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn-custom w-100 py-3">Envoyer la demande</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Styles supplémentaires pour la page d'accueil -->
    <style>
        /* Animation Background Slider */
        .slide-bg {
            height: 80vh;
            background-size: cover;
            background-position: center;
            transition: transform 6s ease-out;
        }
        .carousel-item.active .slide-bg {
            transform: scale(1.05);
        }

        /* Badge Togo Style */
        .badge-togo {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            border-left: 4px solid var(--secondary-color, #FFD700);
        }

        /* Boutons Custom Améliorés */
        .btn-outline-light-custom {
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-light-custom:hover {
            background: white;
            color: var(--primary-color, #006B3F);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Quick Contact Bar */
        .quick-contact-bar {
            background: var(--primary-dark, #004D2E);
            color: white;
            padding: 15px 0;
            border-bottom: 4px solid var(--secondary-color, #FFD700);
            position: relative;
            z-index: 10;
        }

        .btn-live-chat {
            background: rgba(255,255,255,0.15);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-live-chat:hover {
            background: var(--secondary-color, #FFD700);
            color: var(--primary-dark, #004D2E);
        }

        /* Service Card Nouveau Design */
        .service-card-new {
            padding: 40px 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            transition: all 0.4s ease;
            border-bottom: 4px solid transparent;
        }
        .service-card-new:hover {
            transform: translateY(-10px);
            border-color: var(--primary-color, #006B3F);
            box-shadow: 0 20px 50px rgba(0, 107, 63, 0.1);
        }
        .icon-box-new {
            width: 70px;
            height: 70px;
            background: rgba(0, 107, 63, 0.08);
            color: var(--primary-color, #006B3F);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            border-radius: 15px;
            transition: 0.3s;
        }
        .service-card-new:hover .icon-box-new {
            background: var(--primary-color, #006B3F);
            color: white;
        }
        .link-arrow {
            color: var(--primary-color, #006B3F);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            transition: all 0.3s;
        }
        .link-arrow:hover {
            gap: 10px;
            letter-spacing: 1px;
        }
        .link-arrow:hover i {
            transform: translateX(5px);
        }
        .link-arrow i {
            transition: transform 0.3s;
        }

        /* Counter Section */
        .counter-section {
            background: linear-gradient(135deg, #004D2E 0%, #006B3F 100%);
            position: relative;
        }

        /* Image Stack Effect */
        .image-stack {
            position: relative;
            padding: 20px;
        }
        .experience-badge {
            position: absolute;
            bottom: -20px;
            right: 0;
            z-index: 2;
            text-align: center;
            min-width: 150px;
        }

        /* Carousel Controls */
        .carousel-control-custom {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            backdrop-filter: blur(5px);
            transition: 0.3s;
        }
        .carousel-control-custom:hover {
            background: var(--secondary-color, #FFD700);
            color: #000;
        }

        /* Accordion Custom */
        .accordion-button:not(.collapsed) {
            background-color: rgba(0, 107, 63, 0.05);
            color: var(--primary-color, #006B3F);
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: none;
        }

        /* Contact Card */
        .contact-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }

        /* Section Title */
        .section-title h6 {
            letter-spacing: 2px;
        }

        .title-divider {
            width: 60px;
            height: 3px;
            background: var(--secondary-color, #FFD700);
            margin: 15px auto;
            border-radius: 3px;
        }

        /* Card Hover */
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
    </style>

    <script>
        // Animation des compteurs
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter');

            const animateCounter = (counter) => {
                const target = parseInt(counter.getAttribute('data-target'));
                let count = 0;
                const increment = target / 100;

                const updateCount = () => {
                    if (count < target) {
                        count += increment;
                        counter.innerText = Math.ceil(count);
                        setTimeout(updateCount, 20);
                    } else {
                        counter.innerText = target;
                    }
                };

                updateCount();
            };

            // Observer pour déclencher l'animation
            const observerOptions = { threshold: 0.5 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            counters.forEach(counter => observer.observe(counter));
        });
    </script>
@endsection
