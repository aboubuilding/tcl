@extends('frontend.layout')

@section('title', 'Notre Tribunal - Tribunal de Commerce de Lomé')

@section('meta_description', 'Découvrez le Tribunal de Commerce de Lomé : son histoire, son organisation, ses missions et ses valeurs au service de la justice commerciale au Togo.')

@section('content')
<!-- Page Header avec animation améliorée -->
<section class="page-header position-relative overflow-hidden">
    <div class="page-header-bg" style="background-image: linear-gradient(135deg, rgba(0, 107, 63, 0.92), rgba(0, 77, 46, 0.96)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=1600');">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-8 text-white" data-aos="fade-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-3">
                            <li class="breadcrumb-item"><a href="/" class="text-white"><i class="fas fa-home me-1"></i>Accueil</a></li>
                            <li class="breadcrumb-item active text-warning" aria-current="page">Notre Tribunal</li>
                        </ol>
                    </nav>
                    <h1 class="display-3 fw-bold mb-4 animate_animated animate_fadeInUp">Notre <span class="text-warning">Tribunal</span></h1>
                    <p class="lead mb-0 animate_animated animatefadeInUp animate_delay-1s">Une institution au service de la justice commerciale et du développement économique du Togo</p>
                    <div class="mt-4 animate_animated animatefadeInUp animate_delay-2s">
                        <a href="#presentation" class="btn-scroll">
                            <i class="fas fa-chevron-down me-2"></i>Découvrir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="wave-shape">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</section>

<!-- Section: Présentation avec ID pour ancrage -->
<section id="presentation" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600" alt="Tribunal de Commerce de Lomé" class="img-fluid rounded-4 shadow-lg">
                    <div class="experience-badge">
                        <div class="bg-warning p-3 rounded-4 shadow text-center">
                            <i class="fas fa-calendar-alt fa-2x text-dark mb-2"></i>
                            <h3 class="fw-bold mb-0 text-dark">1986</h3>
                            <small class="text-dark">Année de création</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="section-header mb-4">
                    <span class="section-badge">Bienvenue au TCL</span>
                    <h2 class="display-6 fw-bold mt-2">Qui sommes-<span class="text-success">nous ?</span></h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-4">Le <strong class="text-success">Tribunal de Commerce de Lomé (TCL)</strong> est une juridiction spécialisée de la République Togolaise, créée pour répondre aux besoins spécifiques du monde des affaires.</p>
                <p class="text-muted mb-4">Notre mission est d'assurer une justice commerciale rapide, transparente et efficace, conformément aux normes <strong class="text-success">OHADA</strong>, pour favoriser un environnement des affaires sécurisé et attractif au Togo.</p>
                
                <!-- Timeline simplifiée -->
                <div class="timeline-simple mt-4">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">1986 - Création</h6>
                            <small class="text-muted">Fondation du Tribunal de Commerce de Lomé</small>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">2000 - Digitalisation</h6>
                            <small class="text-muted">Introduction des premières procédures informatisées</small>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">2020 - Saisine en ligne</h6>
                            <small class="text-muted">Lancement de la plateforme de saisine 100% digitale</small>
                        </div>
                    </div>
                </div>
                
                <div class="row g-3 mt-3">
                    <div class="col-sm-6">
                        <div class="feature-item d-flex align-items-center">
                            <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Compétence exclusive</h6>
                                <small class="text-muted">Litiges commerciaux</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-item d-flex align-items-center">
                            <i class="fas fa-laptop-code fa-2x text-success me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Procédures digitalisées</h6>
                                <small class="text-muted">100% en ligne</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="#" class="btn-custom">En savoir plus <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Mission & Vision améliorée -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Notre raison d'être</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Mission & <span class="text-success">Vision</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Des valeurs fortes pour une justice commerciale de qualité</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-mission h-100 p-4 bg-white rounded-4 shadow-sm">
                    <div class="icon-mission mb-4">
                        <i class="fas fa-bullseye fa-3x text-success"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Notre Mission</h3>
                    <p class="text-muted">Assurer une justice commerciale indépendante, impartiale et efficace pour :</p>
                    <ul class="list-unstyled mt-3 mission-list">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Règlement rapide des litiges commerciaux</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Sécurisation du climat des affaires</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Protection des droits des justiciables</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Promotion de l'arbitrage et de la médiation</li>
                    </ul>
                    <div class="mission-stats mt-3 pt-3 border-top">
                        <div class="row text-center">
                            <div class="col-4">
                                <h4 class="text-success fw-bold mb-0">98%</h4>
                                <small>Satisfaction</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-success fw-bold mb-0">45j</h4>
                                <small>Délai moyen</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-success fw-bold mb-0">100%</h4>
                                <small>Digitalisé</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-vision h-100 p-4 bg-white rounded-4 shadow-sm">
                    <div class="icon-vision mb-4">
                        <i class="fas fa-eye fa-3x text-success"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Notre Vision</h3>
                    <p class="text-muted">Devenir une référence en matière de justice commerciale en Afrique de l'Ouest, reconnue pour :</p>
                    <ul class="list-unstyled mt-3 vision-list">
                        <li class="mb-2"><i class="fas fa-star text-success me-2"></i> L'excellence de ses services</li>
                        <li class="mb-2"><i class="fas fa-star text-success me-2"></i> La célérité de ses procédures</li>
                        <li class="mb-2"><i class="fas fa-star text-success me-2"></i> L'innovation technologique</li>
                        <li class="mb-2"><i class="fas fa-star text-success me-2"></i> La transparence judiciaire</li>
                    </ul>
                    <div class="vision-quote mt-3 p-3 bg-light rounded-3">
                        <i class="fas fa-quote-left text-success me-2"></i>
                        <small class="text-muted">"La justice est le fondement de toute société prospère"</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Valeurs avec animations -->
<section class="py-5">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Nos fondamentaux</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Nos <span class="text-success">Valeurs</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Les principes qui guident notre action au quotidien</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="100">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-3">
                        <i class="fas fa-balance-scale fa-3x text-success"></i>
                    </div>
                    <h4 class="h5 fw-bold mb-2">Indépendance</h4>
                    <p class="small text-muted">Justice rendue en toute impartialité, sans pression extérieure</p>
                    <div class="value-hover">
                        <span class="badge bg-success">Valeur clé</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="200">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-3">
                        <i class="fas fa-bolt fa-3x text-success"></i>
                    </div>
                    <h4 class="h5 fw-bold mb-2">Célérité</h4>
                    <p class="small text-muted">Traitement rapide des dossiers dans les délais OHADA</p>
                    <div class="value-hover">
                        <span class="badge bg-success">Valeur clé</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="300">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-3">
                        <i class="fas fa-chart-line fa-3x text-success"></i>
                    </div>
                    <h4 class="h5 fw-bold mb-2">Excellence</h4>
                    <p class="small text-muted">Qualité de service optimale et amélioration continue</p>
                    <div class="value-hover">
                        <span class="badge bg-success">Valeur clé</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="400">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-3">
                        <i class="fas fa-handshake fa-3x text-success"></i>
                    </div>
                    <h4 class="h5 fw-bold mb-2">Proximité</h4>
                    <p class="small text-muted">À l'écoute des justiciables et des professionnels du droit</p>
                    <div class="value-hover">
                        <span class="badge bg-success">Valeur clé</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Organisation améliorée -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Structure</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Notre <span class="text-success">Organisation</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Une organisation structurée pour une efficacité optimale</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="org-card h-100 p-4 bg-white rounded-4 shadow-sm text-center">
                    <div class="org-icon mb-3">
                        <i class="fas fa-gavel fa-3x text-success"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-3">Présidence</h3>
                    <p class="small text-muted">Direction et supervision des activités judiciaires</p>
                    <hr>
                    <div class="text-start">
                        <div class="org-person-list">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-success me-2"></i>
                                <div>
                                    <small class="fw-bold">Président du Tribunal</small>
                                    <br><small class="text-muted">M. Koffi AMOUSSOU</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-success me-2"></i>
                                <div>
                                    <small class="fw-bold">Vice-Présidents</small>
                                    <br><small class="text-muted">3 magistrats</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="org-card h-100 p-4 bg-white rounded-4 shadow-sm text-center">
                    <div class="org-icon mb-3">
                        <i class="fas fa-file-signature fa-3x text-success"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-3">Parquet</h3>
                    <p class="small text-muted">Ministère public et poursuites</p>
                    <hr>
                    <div class="text-start">
                        <div class="org-person-list">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-success me-2"></i>
                                <div>
                                    <small class="fw-bold">Procureur de la République</small>
                                    <br><small class="text-muted">Chef du Parquet</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-success me-2"></i>
                                <div>
                                    <small class="fw-bold">Substituts</small>
                                    <br><small class="text-muted">3 magistrats</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="org-card h-100 p-4 bg-white rounded-4 shadow-sm text-center">
                    <div class="org-icon mb-3">
                        <i class="fas fa-archive fa-3x text-success"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-3">Greffe</h3>
                    <p class="small text-muted">Administration et gestion des dossiers</p>
                    <hr>
                    <div class="text-start">
                        <div class="org-person-list">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-success me-2"></i>
                                <div>
                                    <small class="fw-bold">Greffier en Chef</small>
                                    <br><small class="text-muted">Direction du Greffe</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-success me-2"></i>
                                <div>
                                    <small class="fw-bold">Greffiers</small>
                                    <br><small class="text-muted">12 agents</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="org-card h-100 p-4 bg-white rounded-4 shadow-sm text-center">
                    <div class="org-icon mb-3">
                        <i class="fas fa-building fa-3x text-success"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-3">Chambres</h3>
                    <p class="small text-muted">Chambres civiles et commerciales</p>
                    <div class="text-start mt-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Chambre Ordinaire</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Chambre des Mineurs</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Chambre des Référés</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Chambre des Procédures Collectives</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="org-card h-100 p-4 bg-white rounded-4 shadow-sm text-center">
                    <div class="org-icon mb-3">
                        <i class="fas fa-users fa-3x text-success"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-3">Magistrats</h3>
                    <p class="small text-muted">Juges et conseillers</p>
                    <div class="text-start mt-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user-graduate text-success me-2"></i>
                            <div>
                                <small class="fw-bold">Juges Consulaires</small>
                                <br><small class="text-muted">8 magistrats</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user-graduate text-success me-2"></i>
                            <div>
                                <small class="fw-bold">Juges Suppléants</small>
                                <br><small class="text-muted">4 magistrats</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="org-card h-100 p-4 bg-white rounded-4 shadow-sm text-center">
                    <div class="org-icon mb-3">
                        <i class="fas fa-chart-pie fa-3x text-success"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-3">Services Supports</h3>
                    <p class="small text-muted">Administration et logistique</p>
                    <div class="text-start mt-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-alt text-success me-2"></i>
                            <span>Secrétariat</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-archive text-success me-2"></i>
                            <span>Archives</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-laptop-code text-success me-2"></i>
                            <span>Informatique</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-chalkboard-user text-success me-2"></i>
                            <span>Formation</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="" class="btn-custom">
                <i class="fas fa-sitemap me-2"></i>Voir l'organigramme complet
            </a>
        </div>
    </div>
</section>

<!-- Section: Compétences améliorée -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 mb-5 mb-lg-0" data-aos="fade-left">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=600" alt="Compétences du Tribunal" class="img-fluid rounded-4 shadow-lg">
                    <div class="floating-badge">
                        <div class="bg-white p-3 rounded-4 shadow text-center">
                            <i class="fas fa-chart-line fa-2x text-success mb-1"></i>
                            <h5 class="fw-bold mb-0">OHADA</h5>
                            <small>Actes Uniformes</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <div class="section-header mb-4">
                    <span class="section-badge">Domaines d'intervention</span>
                    <h2 class="display-6 fw-bold mt-2">Les <span class="text-success">compétences</span> du Tribunal</h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-4">Le Tribunal de Commerce de Lomé est compétent pour connaître de :</p>
                
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="competence-item p-3 bg-light rounded-3">
                            <i class="fas fa-building fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Litiges entre commerçants</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="competence-item p-3 bg-light rounded-3">
                            <i class="fas fa-chart-line fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Procédures collectives</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="competence-item p-3 bg-light rounded-3">
                            <i class="fas fa-hand-holding-usd fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Recouvrement de créances</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="competence-item p-3 bg-light rounded-3">
                            <i class="fas fa-file-contract fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Actes Uniformes OHADA</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="competence-item p-3 bg-light rounded-3">
                            <i class="fas fa-gavel fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Référés commerciaux</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="competence-item p-3 bg-light rounded-3">
                            <i class="fas fa-handshake fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Médiation & Arbitrage</p>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-success mt-4 d-flex align-items-center">
                    <i class="fas fa-gavel fa-2x me-3"></i>
                    <div>
                        <strong>Compétence territoriale :</strong> Toute la République Togolaise
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Chiffres clés améliorée -->
<section class="counter-section py-5 text-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3 text-center" data-aos="zoom-in">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fas fa-user-graduate fa-2x text-warning mb-2"></i>
                    </div>
                    <h2 class="display-4 fw-bold counter" data-target="35">0</h2>
                    <p class="text-warning text-uppercase small fw-bold mb-0">Magistrats</p>
                </div>
            </div>
            <div class="col-6 col-md-3 text-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fas fa-file-alt fa-2x text-warning mb-2"></i>
                    </div>
                    <h2 class="display-4 fw-bold counter" data-target="15">0</h2>
                    <p class="text-warning text-uppercase small fw-bold mb-0">Greffiers</p>
                </div>
            </div>
            <div class="col-6 col-md-3 text-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fas fa-building fa-2x text-warning mb-2"></i>
                    </div>
                    <h2 class="display-4 fw-bold counter" data-target="4">0</h2>
                    <p class="text-warning text-uppercase small fw-bold mb-0">Chambres</p>
                </div>
            </div>
            <div class="col-6 col-md-3 text-center" data-aos="zoom-in" data-aos-delay="300">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fas fa-folder-open fa-2x text-warning mb-2"></i>
                    </div>
                    <h2 class="display-4 fw-bold counter" data-target="5000">0</h2>
                    <p class="text-warning text-uppercase small fw-bold mb-0">Dossiers/an</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Témoignages (Nouvelle section) -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Ils nous font confiance</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Témoignages</h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Ce que nos partenaires disent de nous</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left fa-2x text-success opacity-50"></i>
                    </div>
                    <p class="mt-3 text-muted">"Le Tribunal de Commerce de Lomé a su digitaliser ses procédures, rendant le suivi des dossiers beaucoup plus fluide et transparent."</p>
                    <div class="d-flex align-items-center mt-3 pt-3 border-top">
                        <i class="fas fa-user-circle fa-3x text-success me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Me Jean ADJOVI</h6>
                            <small>Avocat au Barreau de Lomé</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left fa-2x text-success opacity-50"></i>
                    </div>
                    <p class="mt-3 text-muted">"La célérité dans le traitement des dossiers et le respect des délais OHADA font la réputation de cette juridiction."</p>
                    <div class="d-flex align-items-center mt-3 pt-3 border-top">
                        <i class="fas fa-user-circle fa-3x text-success me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Mme Ama DOSSEH</h6>
                            <small>Chef d'entreprise</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="testimonial-card p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left fa-2x text-success opacity-50"></i>
                    </div>
                    <p class="mt-3 text-muted">"Une institution moderne qui accompagne efficacement le développement du secteur privé au Togo."</p>
                    <div class="d-flex align-items-center mt-3 pt-3 border-top">
                        <i class="fas fa-user-circle fa-3x text-success me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">M. Komlan AGBOKO</h6>
                            <small>Consultant juridique</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Documents officiels améliorée -->
<section class="py-5">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Ressources</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Documents <span class="text-success">Officiels</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Téléchargez les documents institutionnels du Tribunal</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <a href="#" class="text-decoration-none">
                    <div class="doc-card p-4 bg-white rounded-4 shadow-sm text-center">
                        <div class="doc-icon">
                            <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Organigramme officiel</h5>
                        <small class="text-muted">PDF - 2.5 MB</small>
                        <div class="doc-hover mt-2">
                            <span class="badge bg-success"><i class="fas fa-download me-1"></i> Télécharger</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <a href="#" class="text-decoration-none">
                    <div class="doc-card p-4 bg-white rounded-4 shadow-sm text-center">
                        <div class="doc-icon">
                            <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Règlement Intérieur</h5>
                        <small class="text-muted">PDF - 1.8 MB</small>
                        <div class="doc-hover mt-2">
                            <span class="badge bg-success"><i class="fas fa-download me-1"></i> Télécharger</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <a href="#" class="text-decoration-none">
                    <div class="doc-card p-4 bg-white rounded-4 shadow-sm text-center">
                        <div class="doc-icon">
                            <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Tarifs des Actes</h5>
                        <small class="text-muted">PDF - 1.2 MB</small>
                        <div class="doc-hover mt-2">
                            <span class="badge bg-success"><i class="fas fa-download me-1"></i> Télécharger</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Styles spécifiques améliorés -->
<style>
    /* Page Header avec vague */
    .page-header {
        min-height: 60vh;
        position: relative;
    }
    .page-header-bg {
        height: 60vh;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
    }
    .wave-shape {
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    .wave-shape svg {
        width: 100%;
        height: 80px;
    }

    /* Breadcrumb */
    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255,255,255,0.7);
        content: "›";
    }

    /* Bouton scroll */
    .btn-scroll {
        display: inline-flex;
        align-items: center;
        color: white;
        text-decoration: none;
        padding: 10px 25px;
        border: 2px solid white;
        border-radius: 50px;
        transition: all 0.3s;
    }
    .btn-scroll:hover {
        background: white;
        color: #006B3F;
        transform: translateY(-3px);
    }

    /* Section badges */
    .section-badge {
        display: inline-block;
        background: rgba(0, 107, 63, 0.1);
        color: #006B3F;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-badge-centered {
        display: inline-block;
        background: rgba(0, 107, 63, 0.1);
        color: #006B3F;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-divider {
        width: 60px;
        height: 3px;
        background: #006B3F;
        margin-top: 10px;
    }

    /* Timeline simple */
    .timeline-simple {
        position: relative;
        padding-left: 20px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 15px;
    }
    .timeline-dot {
        position: absolute;
        left: -20px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #006B3F;
    }
    .timeline-content h6 {
        font-size: 0.85rem;
    }

    /* Feature items */
    .feature-item {
        padding: 10px;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .feature-item:hover {
        background: rgba(0, 107, 63, 0.05);
        transform: translateX(5px);
    }

    /* Mission & Vision Cards */
    .card-mission, .card-vision {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    .card-mission:hover, .card-vision:hover {
        transform: translateY(-8px);
        border-left-color: #006B3F;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .mission-list li, .vision-list li {
        transition: all 0.3s;
    }
    .mission-list li:hover, .vision-list li:hover {
        transform: translateX(5px);
    }

    /* Values Cards */
    .value-card {
        background: white;
        border-radius: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
    }
    .value-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 107, 63, 0.15);
    }
    .value-icon {
        width: 80px;
        height: 80px;
        background: rgba(0, 107, 63, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    .value-card:hover .value-icon {
        background: #006B3F;
    }
    .value-card:hover .value-icon i {
        color: white !important;
    }
    .value-hover {
        position: absolute;
        bottom: -30px;
        left: 0;
        right: 0;
        transition: all 0.3s;
    }
    .value-card:hover .value-hover {
        bottom: 10px;
    }

    /* Organisation Cards */
    .org-card {
        transition: all 0.3s ease;
    }
    .org-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .org-icon {
        width: 70px;
        height: 70px;
        background: rgba(0, 107, 63, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        transition: all 0.3s;
    }
    .org-card:hover .org-icon {
        background: #006B3F;
    }
    .org-card:hover .org-icon i {
        color: white !important;
    }
    .org-person-list {
        font-size: 0.8rem;
    }

    /* Compétences Items */
    .competence-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .competence-item:hover {
        background: #006B3F !important;
        color: white;
        transform: translateX(5px);
    }
    .competence-item:hover i,
    .competence-item:hover p {
        color: white !important;
    }

    /* Floating badge */
    .floating-badge {
        position: absolute;
        bottom: -20px;
        right: -20px;
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Experience badge */
    .experience-badge {
        position: absolute;
        bottom: -20px;
        left: -20px;
        z-index: 2;
    }

    /* Counter Section */
    .counter-section {
        background: linear-gradient(135deg, #004D2E 0%, #006B3F 100%);
        position: relative;
    }
    .counter-icon {
        margin-bottom: 10px;
    }

    /* Testimonial Cards */
    .testimonial-card {
        transition: all 0.3s ease;
    }
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .testimonial-quote {
        opacity: 0.5;
    }

    /* Documents Cards */
    .doc-card {
        transition: all 0.3s ease;
    }
    .doc-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .doc-icon {
        transition: all 0.3s;
    }
    .doc-card:hover .doc-icon i {
        transform: scale(1.1);
    }
    .doc-hover {
        opacity: 0;
        transition: all 0.3s;
    }
    .doc-card:hover .doc-hover {
        opacity: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header-bg {
            height: 50vh;
        }
        .display-3 {
            font-size: 2rem;
        }
        .display-5 {
            font-size: 1.5rem;
        }
        .wave-shape svg {
            height: 40px;
        }
        .experience-badge, .floating-badge {
            display: none;
        }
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
        
        // Animation smooth scroll pour le bouton découvrir
        const scrollBtn = document.querySelector('.btn-scroll');
        if (scrollBtn) {
            scrollBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector('#presentation');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    });
</script>
@endsection