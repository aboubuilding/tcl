[13:28, 16/04/2026] Wouro-Sama DBA: @extends('frontend.layout')

@section('title', 'Chambres - Tribunal de Commerce de Lomé')

@section('meta_description', 'Découvrez les différentes chambres du Tribunal de Commerce de Lomé : Chambre Ordinaire, Chambre des Référés, Chambre des Mineurs et Chambre des Procédures Collectives. Compétences et fonctionnement.')

@section('content')
<!-- Page Header -->
<section class="page-header position-relative overflow-hidden">
    <div class="page-header-bg" style="background-image: linear-gradient(135deg, rgba(0, 107, 63, 0.92), rgba(0, 77, 46, 0.96)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=1600');">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-8 tex…
[13:32, 16/04/2026] Wouro-Sama DBA: @extends('frontend.layout')

@section('title', 'Organigramme - Tribunal de Commerce de Lomé')

@section('meta_description', 'Découvrez l\'organigramme complet du Tribunal de Commerce de Lomé : Présidence, Parquet, Greffe, Chambres et Services Supports. Organisation hiérarchique détaillée.')

@section('content')
<!-- Page Header -->
<section class="page-header position-relative overflow-hidden">
    <div class="page-header-bg" style="background-image: linear-gradient(135deg, rgba(0, 107, 63, 0.92), rgba(0, 77, 46, 0.96)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=1600');">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-8 text-white" data-aos="fade-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-3">
                            <li class="breadcrumb-item"><a href="/" class="text-white"><i class="fas fa-home me-1"></i>Accueil</a></li>
                            <li class="breadcrumb-item"><a href="#" class="text-white">Notre tribunal</a></li>
                            <li class="breadcrumb-item active text-warning" aria-current="page">Organigramme</li>
                        </ol>
                    </nav>
                    <h1 class="display-3 fw-bold mb-4 animate_animated animate_fadeInUp">Organigramme du <span class="text-warning">Tribunal</span></h1>
                    <p class="lead mb-0 animate_animated animatefadeInUp animate_delay-1s">Découvrez l'organisation hiérarchique et les différentes entités du Tribunal de Commerce de Lomé</p>
                    <div class="mt-4 animate_animated animatefadeInUp animate_delay-2s">
                        <a href="#organigramme" class="btn-scroll">
                            <i class="fas fa-chevron-down me-2"></i>Voir l'organigramme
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

<!-- Section: Organigramme Visuel -->
<section id="organigramme" class="py-5">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Structure hiérarchique</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Organisation <span class="text-success">Générale</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Une structure claire et fonctionnelle au service de la justice commerciale</p>
        </div>

        <!-- Organigramme Arborescent -->
        <div class="organigramme-wrapper" data-aos="fade-up">
            
            <!-- Niveau 1: Présidence -->
            <div class="org-level level-1 text-center mb-5">
                <div class="org-node president-node">
                    <div class="org-card-top">
                        <div class="org-icon">
                            <i class="fas fa-gavel"></i>
                        </div>
                        <h3 class="org-title">Présidence</h3>
                        <p class="org-name">Président du Tribunal</p>
                        <p class="org-subtitle">Monsieur le Président Koffi AMOUSSOU</p>
                        <div class="org-contact">
                            <small><i class="fas fa-envelope me-1"></i> president@tribunal.tg</small>
                        </div>
                    </div>
                </div>
                <div class="org-line-down"></div>
            </div>

            <!-- Niveau 2: Vice-Présidences -->
            <div class="org-level level-2 text-center mb-5">
                <div class="row justify-content-center g-4">
                    <div class="col-md-4">
                        <div class="org-node vice-node">
                            <div class="org-card">
                                <div class="org-icon-sm">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h4 class="org-title-sm">1ère Vice-Présidence</h4>
                                <p class="org-name-sm">Vice-Président</p>
                                <p class="org-subtitle-sm">Chambre Ordinaire</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="org-node vice-node">
                            <div class="org-card">
                                <div class="org-icon-sm">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h4 class="org-title-sm">2ème Vice-Présidence</h4>
                                <p class="org-name-sm">Vice-Président</p>
                                <p class="org-subtitle-sm">Chambre des Référés</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="org-node vice-node">
                            <div class="org-card">
                                <div class="org-icon-sm">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h4 class="org-title-sm">3ème Vice-Présidence</h4>
                                <p class="org-name-sm">Vice-Président</p>
                                <p class="org-subtitle-sm">Chambre des Mineurs</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="org-line-down mt-4"></div>
            </div>

            <!-- Niveau 3: Parquet, Greffe, Magistrats -->
            <div class="org-level level-3 mb-5">
                <div class="row justify-content-center g-4">
                    
                    <!-- Parquet -->
                    <div class="col-lg-4 col-md-6">
                        <div class="org-node parquet-node">
                            <div class="org-card-full">
                                <div class="org-header bg-success text-white">
                                    <i class="fas fa-balance-scale me-2"></i>
                                    <h4 class="mb-0">Parquet</h4>
                                </div>
                                <div class="org-body">
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Procureur de la République</strong>
                                            <small>Chef du Parquet</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Procureur adjoint</strong>
                                            <small>Premier Substitut</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Substituts</strong>
                                            <small>3 magistrats</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Secrétariat du Parquet</strong>
                                            <small>2 agents</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Greffe -->
                    <div class="col-lg-4 col-md-6">
                        <div class="org-node greffe-node">
                            <div class="org-card-full">
                                <div class="org-header bg-info text-white">
                                    <i class="fas fa-archive me-2"></i>
                                    <h4 class="mb-0">Greffe</h4>
                                </div>
                                <div class="org-body">
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Greffier en Chef</strong>
                                            <small>Direction du Greffe</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Premier Greffier</strong>
                                            <small>Adjoint</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Greffiers</strong>
                                            <small>8 agents</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Greffiers stagiaires</strong>
                                            <small>4 agents</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Magistrats -->
                    <div class="col-lg-4 col-md-6">
                        <div class="org-node magistrat-node">
                            <div class="org-card-full">
                                <div class="org-header bg-primary text-white">
                                    <i class="fas fa-users me-2"></i>
                                    <h4 class="mb-0">Magistrats</h4>
                                </div>
                                <div class="org-body">
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Juges Consulaires</strong>
                                            <small>8 magistrats</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Juges Suppléants</strong>
                                            <small>4 magistrats</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Auditeurs de Justice</strong>
                                            <small>2 stagiaires</small>
                                        </div>
                                    </div>
                                    <div class="org-person">
                                        <i class="fas fa-user-circle"></i>
                                        <div>
                                            <strong>Conseillers</strong>
                                            <small>2 magistrats</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="org-line-down mt-4"></div>
            </div>

            <!-- Niveau 4: Chambres -->
            <div class="org-level level-4 mb-5">
                <div class="text-center mb-4">
                    <h3 class="h4 text-success fw-bold">Les Chambres du Tribunal</h3>
                    <p class="text-muted">4 chambres spécialisées pour une justice commerciale efficace</p>
                </div>
                <div class="row justify-content-center g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="chamber-card">
                            <div class="chamber-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h4>Chambre Ordinaire</h4>
                            <p>Contentieux commercial général</p>
                            <small>Présidée par: 1er Vice-Président</small>
                            <div class="chamber-stats mt-2">
                                <span class="badge bg-success">8 juges</span>
                                <span class="badge bg-secondary">100 jours</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="chamber-card">
                            <div class="chamber-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h4>Chambre des Référés</h4>
                            <p>Urgences et mesures provisoires</p>
                            <small>Présidée par: 2ème Vice-Président</small>
                            <div class="chamber-stats mt-2">
                                <span class="badge bg-warning text-dark">4 juges</span>
                                <span class="badge bg-secondary">48-72h</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="chamber-card">
                            <div class="chamber-icon">
                                <i class="fas fa-child"></i>
                            </div>
                            <h4>Chambre des Mineurs</h4>
                            <p>Affaires impliquant des mineurs</p>
                            <small>Présidée par: 3ème Vice-Président</small>
                            <div class="chamber-stats mt-2">
                                <span class="badge bg-info">3 juges</span>
                                <span class="badge bg-secondary">65 jours</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="chamber-card">
                            <div class="chamber-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Procédures Collectives</h4>
                            <p>Liquidation et redressement</p>
                            <small>Présidée par: Juge commis</small>
                            <div class="chamber-stats mt-2">
                                <span class="badge bg-danger">5 juges</span>
                                <span class="badge bg-secondary">Variable</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="org-line-down mt-4"></div>
            </div>

            <!-- Niveau 5: Services Supports -->
            <div class="org-level level-5">
                <div class="text-center mb-4">
                    <h3 class="h4 text-success fw-bold">Services Supports</h3>
                    <p class="text-muted">Des services dédiés au bon fonctionnement du Tribunal</p>
                </div>
                <div class="row justify-content-center g-4">
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-file-alt"></i>
                            <h5>Secrétariat Général</h5>
                            <small>Administration générale</small>
                            <div class="support-detail">4 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-archive"></i>
                            <h5>Archives</h5>
                            <small>Gestion documentaire</small>
                            <div class="support-detail">3 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-laptop-code"></i>
                            <h5>Informatique</h5>
                            <small>Digitalisation</small>
                            <div class="support-detail">2 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-chalkboard-user"></i>
                            <h5>Formation</h5>
                            <small>Renforcement des capacités</small>
                            <div class="support-detail">2 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-hand-holding-usd"></i>
                            <h5>Finances</h5>
                            <small>Gestion budgétaire</small>
                            <div class="support-detail">3 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-headset"></i>
                            <h5>Accueil</h5>
                            <small>Information au public</small>
                            <div class="support-detail">4 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-truck"></i>
                            <h5>Logistique</h5>
                            <small>Moyens généraux</small>
                            <div class="support-detail">5 agents</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <i class="fas fa-shield-alt"></i>
                            <h5>Sécurité</h5>
                            <small>Protection des locaux</small>
                            <div class="support-detail">6 agents</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Tableau Synoptique -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <h6 class="text-success fw-bold text-uppercase mb-3">Visualisation</h6>
                <h2 class="display-6 fw-bold mb-4">Tableau <span class="text-success">Synoptique</span></h2>
                <p class="text-muted">Téléchargez l'organigramme officiel du Tribunal de Commerce de Lomé au format PDF pour une visualisation détaillée de la structure hiérarchique.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#" class="btn-custom">
                        <i class="fas fa-download me-2"></i>Télécharger l'organigramme
                    </a>
                    <a href="#" class="btn-outline-custom">
                        <i class="fas fa-print me-2"></i>Imprimer
                    </a>
                    <a href="#" class="btn-outline-custom">
                        <i class="fas fa-share-alt me-2"></i>Partager
                    </a>
                </div>
                <div class="mt-4 p-3 bg-white rounded-3">
                    <i class="fas fa-info-circle text-success me-2"></i>
                    <small class="text-muted">Dernière mise à jour : Janvier 2026</small>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="synoptic-card bg-white p-4 rounded-4 shadow-lg">
                    <div class="synoptic-preview text-center">
                        <i class="fas fa-sitemap fa-4x text-success mb-3"></i>
                        <h5>Aperçu de l'organigramme</h5>
                        <div class="synoptic-diagram">
                            <div class="diagram-level level-1">Présidence</div>
                            <div class="diagram-arrow">↓</div>
                            <div class="diagram-level level-3">
                                <span>Parquet</span>
                                <span>Greffe</span>
                                <span>Magistrats</span>
                            </div>
                            <div class="diagram-arrow">↓</div>
                            <div class="diagram-level level-4">4 Chambres spécialisées</div>
                            <div class="diagram-arrow">↓</div>
                            <div class="diagram-level level-5">Services Supports</div>
                        </div>
                    </div>
                    <p class="text-center text-muted small mt-3 mb-0">Organigramme officiel du Tribunal de Commerce de Lomé</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Statistiques -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6" data-aos="zoom-in">
                <div class="stat-org-card text-center p-4">
                    <i class="fas fa-user-tie fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">1</h3>
                    <p class="small text-muted mb-0">Président</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-org-card text-center p-4">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">3</h3>
                    <p class="small text-muted mb-0">Vice-Présidents</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-org-card text-center p-4">
                    <i class="fas fa-gavel fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">20+</h3>
                    <p class="small text-muted mb-0">Magistrats</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-org-card text-center p-4">
                    <i class="fas fa-building fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">4</h3>
                    <p class="small text-muted mb-0">Chambres</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Composition détaillée -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Effectifs</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Composition <span class="text-success">détaillée</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Répartition des effectifs par entité</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="composition-card">
                    <div class="composition-header bg-success text-white">
                        <i class="fas fa-gavel me-2"></i> Présidence
                    </div>
                    <div class="composition-body">
                        <div class="composition-item">
                            <span>Président du Tribunal</span>
                            <span class="badge bg-success">1</span>
                        </div>
                        <div class="composition-item">
                            <span>Vice-Présidents</span>
                            <span class="badge bg-success">3</span>
                        </div>
                        <div class="composition-item">
                            <span>Conseillers</span>
                            <span class="badge bg-success">2</span>
                        </div>
                        <div class="composition-total">
                            <strong>Total : 6</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="composition-card">
                    <div class="composition-header bg-info text-white">
                        <i class="fas fa-balance-scale me-2"></i> Parquet
                    </div>
                    <div class="composition-body">
                        <div class="composition-item">
                            <span>Procureur de la République</span>
                            <span class="badge bg-info">1</span>
                        </div>
                        <div class="composition-item">
                            <span>Procureur adjoint</span>
                            <span class="badge bg-info">1</span>
                        </div>
                        <div class="composition-item">
                            <span>Substituts</span>
                            <span class="badge bg-info">3</span>
                        </div>
                        <div class="composition-item">
                            <span>Secrétariat</span>
                            <span class="badge bg-info">2</span>
                        </div>
                        <div class="composition-total">
                            <strong>Total : 7</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="composition-card">
                    <div class="composition-header bg-primary text-white">
                        <i class="fas fa-archive me-2"></i> Greffe
                    </div>
                    <div class="composition-body">
                        <div class="composition-item">
                            <span>Greffier en Chef</span>
                            <span class="badge bg-primary">1</span>
                        </div>
                        <div class="composition-item">
                            <span>Premier Greffier</span>
                            <span class="badge bg-primary">1</span>
                        </div>
                        <div class="composition-item">
                            <span>Greffiers</span>
                            <span class="badge bg-primary">8</span>
                        </div>
                        <div class="composition-item">
                            <span>Greffiers stagiaires</span>
                            <span class="badge bg-primary">4</span>
                        </div>
                        <div class="composition-total">
                            <strong>Total : 14</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Styles spécifiques -->
<style>
    /* Page Header */
    .page-header {
        min-height: 50vh;
        position: relative;
    }
    .page-header-bg {
        height: 50vh;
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
        height: 60px;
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
    .title-divider {
        width: 80px;
        height: 3px;
        background: #006B3F;
        margin: 15px auto;
        border-radius: 3px;
    }

    /* Organigramme Nodes */
    .org-node {
        position: relative;
    }
    
    .president-node .org-card-top {
        background: linear-gradient(135deg, #006B3F, #004D2E);
        color: white;
        padding: 25px;
        border-radius: 20px;
        display: inline-block;
        min-width: 280px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        transition: transform 0.3s;
    }
    .president-node .org-card-top:hover {
        transform: translateY(-5px);
    }
    
    .org-icon {
        width: 70px;
        height: 70px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 30px;
    }
    
    .org-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .org-name {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .org-subtitle {
        font-size: 0.85rem;
        opacity: 0.9;
    }
    
    .org-contact small {
        font-size: 0.75rem;
        opacity: 0.8;
    }
    
    /* Vice-présidents */
    .vice-node .org-card {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s;
        height: 100%;
    }
    
    .vice-node .org-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 107, 63, 0.15);
    }
    
    .org-icon-sm {
        width: 50px;
        height: 50px;
        background: rgba(0, 107, 63, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 24px;
        color: #006B3F;
    }
    
    .org-title-sm {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .org-name-sm {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: #555;
    }
    
    .org-subtitle-sm {
        font-size: 0.8rem;
        color: #888;
    }
    
    /* Parquet, Greffe, Magistrats */
    .org-card-full {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        height: 100%;
        transition: transform 0.3s;
    }
    .org-card-full:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 107, 63, 0.15);
    }
    
    .org-header {
        padding: 15px;
        text-align: center;
    }
    
    .org-body {
        padding: 15px;
    }
    
    .org-person {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .org-person:last-child {
        border-bottom: none;
    }
    
    .org-person i {
        font-size: 24px;
        color: #006B3F;
    }
    
    .org-person strong {
        display: block;
        font-size: 0.9rem;
    }
    
    .org-person small {
        font-size: 0.75rem;
        color: #888;
    }
    
    /* Chamber Cards */
    .chamber-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
    }
    
    .chamber-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 107, 63, 0.15);
    }
    
    .chamber-icon {
        width: 60px;
        height: 60px;
        background: rgba(0, 107, 63, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 24px;
        color: #006B3F;
    }
    
    .chamber-card h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .chamber-card p {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 8px;
    }
    
    .chamber-card small {
        font-size: 0.75rem;
        color: #006B3F;
    }
    
    .chamber-stats .badge {
        margin: 0 3px;
        font-size: 0.7rem;
    }
    
    /* Support Cards */
    .support-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        transition: all 0.3s;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        height: 100%;
    }
    
    .support-card:hover {
        transform: translateY(-5px);
        background: #006B3F;
        color: white;
    }
    
    .support-card:hover i,
    .support-card:hover h5,
    .support-card:hover small,
    .support-card:hover .support-detail {
        color: white;
    }
    
    .support-card i {
        font-size: 30px;
        color: #006B3F;
        margin-bottom: 10px;
        display: inline-block;
    }
    
    .support-card h5 {
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .support-card small {
        font-size: 0.7rem;
        color: #888;
        display: block;
    }
    
    .support-detail {
        font-size: 0.7rem;
        color: #006B3F;
        margin-top: 8px;
        font-weight: 600;
    }
    
    /* Lines */
    .org-line-down {
        width: 2px;
        height: 40px;
        background: linear-gradient(to bottom, #006B3F, transparent);
        margin: 20px auto 0;
    }
    
    /* Synoptic diagram */
    .synoptic-preview {
        padding: 20px;
    }
    .synoptic-diagram {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-top: 15px;
    }
    .diagram-level {
        text-align: center;
        padding: 10px;
        margin: 5px 0;
        border-radius: 8px;
        font-weight: 600;
    }
    .diagram-level.level-1 {
        background: #006B3F;
        color: white;
    }
    .diagram-level.level-3 {
        background: #e9ecef;
        display: flex;
        justify-content: space-around;
    }
    .diagram-level.level-3 span {
        padding: 5px 10px;
        background: white;
        border-radius: 5px;
        color: #006B3F;
    }
    .diagram-level.level-4 {
        background: #006B3F;
        color: white;
    }
    .diagram-level.level-5 {
        background: #e9ecef;
        color: #006B3F;
    }
    .diagram-arrow {
        text-align: center;
        color: #006B3F;
        font-size: 20px;
        margin: 5px 0;
    }
    
    /* Stat cards */
    .stat-org-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .stat-org-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 107, 63, 0.15);
    }
    
    /* Composition cards */
    .composition-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s;
        height: 100%;
    }
    .composition-card:hover {
        transform: translateY(-5px);
    }
    .composition-header {
        padding: 15px;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .composition-body {
        padding: 15px;
    }
    .composition-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    .composition-total {
        margin-top: 15px;
        padding-top: 10px;
        border-top: 2px solid #006B3F;
        text-align: right;
    }
    
    /* Buttons */
    .btn-custom {
        background: linear-gradient(135deg, #006B3F, #004D2E);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 107, 63, 0.3);
        color: #FFD700;
    }
    .btn-outline-custom {
        border: 2px solid #006B3F;
        background: transparent;
        color: #006B3F;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-outline-custom:hover {
        background: #006B3F;
        color: white;
        transform: translateY(-2px);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .page-header-bg {
            height: 60vh;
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
        .org-line-down {
            display: none;
        }
        .diagram-level.level-3 {
            flex-direction: column;
            gap: 5px;
        }
        .president-node .org-card-top {
            min-width: auto;
            width: 100%;
        }
    }
</style>

<script>
    // Animation smooth scroll pour le bouton découvrir
    document.addEventListener('DOMContentLoaded', function() {
        const scrollBtn = document.querySelector('.btn-scroll');
        if (scrollBtn) {
            scrollBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector('#organigramme');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    });
</script>
@endsection