@extends('frontend.layout')

@section('title', 'Chambres - Tribunal de Commerce de Lomé')

@section('meta_description', 'Découvrez les différentes chambres du Tribunal de Commerce de Lomé : Chambre Ordinaire, Chambre des Référés, Chambre des Mineurs et Chambre des Procédures Collectives. Compétences et fonctionnement.')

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
                            <li class="breadcrumb-item active text-warning" aria-current="page">Chambres</li>
                        </ol>
                    </nav>
                    <h1 class="display-3 fw-bold mb-4 animate_animated animate_fadeInUp">Les <span class="text-warning">Chambres</span></h1>
                    <p class="lead mb-0 animate_animated animatefadeInUp animate_delay-1s">Découvrez l'organisation et les compétences des différentes chambres du Tribunal de Commerce de Lomé</p>
                    <div class="mt-4 animate_animated animatefadeInUp animate_delay-2s">
                        <a href="#chambres" class="btn-scroll">
                            <i class="fas fa-chevron-down me-2"></i>Explorer les chambres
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

<!-- Section: Introduction des Chambres -->
<section id="chambres" class="py-5">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Organisation judiciaire</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Les <span class="text-success">Chambres</span> du Tribunal</h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Une organisation spécialisée pour une justice commerciale efficace et rapide</p>
        </div>

        <div class="row g-4">
            <!-- Carte récapitulative -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="chamber-summary-card bg-success text-white p-4 rounded-4 h-100">
                    <i class="fas fa-building fa-3x mb-3 opacity-75"></i>
                    <h3 class="h4 fw-bold mb-3">4 Chambres</h3>
                    <p>Le Tribunal de Commerce de Lomé est composé de 4 chambres spécialisées, chacune ayant des compétences spécifiques en matière de justice commerciale.</p>
                    <hr class="bg-white opacity-25">
                    <div class="row text-center mt-3">
                        <div class="col-4">
                            <h4 class="fw-bold mb-0">100j</h4>
                            <small>Délai OHADA</small>
                        </div>
                        <div class="col-4">
                            <h4 class="fw-bold mb-0">3</h4>
                            <small>Ajournements max</small>
                        </div>
                        <div class="col-4">
                            <h4 class="fw-bold mb-0">24/7</h4>
                            <small>Suivi en ligne</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation rapide -->
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                <div class="chamber-nav p-4 bg-light rounded-4 h-100">
                    <h5 class="fw-bold mb-3"><i class="fas fa-compass text-success me-2"></i>Navigation rapide</h5>
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <a href="#chambre-ordinaire" class="nav-chamber-link">
                                <i class="fas fa-gavel fa-2x text-success mb-2"></i>
                                <span>Ordinaire</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="#chambre-refere" class="nav-chamber-link">
                                <i class="fas fa-bolt fa-2x text-success mb-2"></i>
                                <span>Référés</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="#chambre-mineurs" class="nav-chamber-link">
                                <i class="fas fa-child fa-2x text-success mb-2"></i>
                                <span>Mineurs</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="#chambre-collective" class="nav-chamber-link">
                                <i class="fas fa-chart-line fa-2x text-success mb-2"></i>
                                <span>Collectives</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Chambre Ordinaire -->
<section id="chambre-ordinaire" class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0" data-aos="fade-left">
                <div class="chamber-illustration position-relative">
                    <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600" alt="Chambre Ordinaire" class="img-fluid rounded-4 shadow-lg">
                    <div class="chamber-badge">
                        <span class="badge bg-success px-3 py-2"><i class="fas fa-star me-1"></i>Chambre principale</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <div class="section-header mb-4">
                    <span class="section-badge">Chambre n°1</span>
                    <h2 class="display-6 fw-bold mt-2">Chambre <span class="text-success">Ordinaire</span></h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-4">La Chambre Ordinaire est la juridiction de droit commun du Tribunal de Commerce de Lomé. Elle traite l'ensemble des litiges commerciaux qui ne relèvent pas de la compétence exclusive des autres chambres.</p>
                
                <div class="competence-box mb-4">
                    <h6 class="fw-bold text-success mb-3"><i class="fas fa-check-circle me-2"></i>Compétences :</h6>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="competence-tag">
                                <i class="fas fa-building me-2"></i> Litiges entre commerçants
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag">
                                <i class="fas fa-file-contract me-2"></i> Contrats commerciaux
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag">
                                <i class="fas fa-handshake me-2"></i> Sociétés et groupements
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag">
                                <i class="fas fa-truck me-2"></i> Actes de commerce
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-card bg-white p-3 rounded-3">
                    <div class="row">
                        <div class="col-4 text-center">
                            <i class="fas fa-user-tie fa-2x text-success mb-2"></i>
                            <p class="small mb-0"><strong>Président</strong><br>M. le Président</p>
                        </div>
                        <div class="col-4 text-center">
                            <i class="fas fa-users fa-2x text-success mb-2"></i>
                            <p class="small mb-0"><strong>Magistrats</strong><br>8 juges</p>
                        </div>
                        <div class="col-4 text-center">
                            <i class="fas fa-clock fa-2x text-success mb-2"></i>
                            <p class="small mb-0"><strong>Délai OHADA</strong><br>100 jours</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Chambre des Référés -->
<section id="chambre-refere" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="chamber-illustration position-relative">
                    <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=600" alt="Chambre des Référés" class="img-fluid rounded-4 shadow-lg">
                    <div class="chamber-badge-left">
                        <span class="badge bg-warning text-dark px-3 py-2"><i class="fas fa-bolt me-1"></i>Urgence</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="section-header mb-4">
                    <span class="section-badge">Chambre n°2</span>
                    <h2 class="display-6 fw-bold mt-2">Chambre des <span class="text-warning">Référés</span></h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-4">La Chambre des Référés intervient pour les situations d'urgence nécessitant une décision rapide. Elle statue sur les requêtes présentées en référé pour des mesures provisoires ou conservatoires.</p>
                
                <div class="competence-box mb-4">
                    <h6 class="fw-bold text-warning mb-3"><i class="fas fa-bolt me-2"></i>Compétences :</h6>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="competence-tag-warning">
                                <i class="fas fa-shield-alt me-2"></i> Mesures conservatoires
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-warning">
                                <i class="fas fa-hand-holding-usd me-2"></i> Saisies conservatoires
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-warning">
                                <i class="fas fa-gavel me-2"></i> Provision ad litem
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-warning">
                                <i class="fas fa-chart-line me-2"></i> Expertises urgentes
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-card bg-warning bg-opacity-10 p-3 rounded-3 border-start border-4 border-warning">
                    <div class="row">
                        <div class="col-6 text-center">
                            <i class="fas fa-user-tie fa-2x text-warning mb-2"></i>
                            <p class="small mb-0"><strong>Président</strong><br>2ème Vice-Président</p>
                        </div>
                        <div class="col-6 text-center">
                            <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                            <p class="small mb-0"><strong>Délai</strong><br>48 à 72 heures</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Chambre des Mineurs -->
<section id="chambre-mineurs" class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0" data-aos="fade-left">
                <div class="chamber-illustration position-relative">
                    <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?w=600" alt="Chambre des Mineurs" class="img-fluid rounded-4 shadow-lg">
                    <div class="chamber-badge">
                        <span class="badge bg-info px-3 py-2"><i class="fas fa-child me-1"></i>Protection</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <div class="section-header mb-4">
                    <span class="section-badge">Chambre n°3</span>
                    <h2 class="display-6 fw-bold mt-2">Chambre des <span class="text-info">Mineurs</span></h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-4">La Chambre des Mineurs est spécialement dédiée aux affaires commerciales impliquant des mineurs, avec des procédures adaptées et des délais raccourcis pour protéger les intérêts des jeunes.</p>
                
                <div class="competence-box mb-4">
                    <h6 class="fw-bold text-info mb-3"><i class="fas fa-child me-2"></i>Compétences :</h6>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="competence-tag-info">
                                <i class="fas fa-store me-2"></i> Commerçants mineurs
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-info">
                                <i class="fas fa-file-signature me-2"></i> Actes sous tutelle
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-info">
                                <i class="fas fa-hand-holding-heart me-2"></i> Protection patrimoniale
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-info">
                                <i class="fas fa-gavel me-2"></i> Assistance éducative
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-card bg-info bg-opacity-10 p-3 rounded-3 border-start border-4 border-info">
                    <div class="row">
                        <div class="col-6 text-center">
                            <i class="fas fa-user-tie fa-2x text-info mb-2"></i>
                            <p class="small mb-0"><strong>Président</strong><br>3ème Vice-Président</p>
                        </div>
                        <div class="col-6 text-center">
                            <i class="fas fa-clock fa-2x text-info mb-2"></i>
                            <p class="small mb-0"><strong>Délai</strong><br>65 jours max</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Chambre des Procédures Collectives -->
<section id="chambre-collective" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="chamber-illustration position-relative">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600" alt="Procédures Collectives" class="img-fluid rounded-4 shadow-lg">
                    <div class="chamber-badge-left">
                        <span class="badge bg-danger px-3 py-2"><i class="fas fa-chart-line me-1"></i>OHADA</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="section-header mb-4">
                    <span class="section-badge">Chambre n°4</span>
                    <h2 class="display-6 fw-bold mt-2">Chambre des <span class="text-danger">Procédures Collectives</span></h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-4">La Chambre des Procédures Collectives traite les situations d'entreprises en difficulté conformément à l'Acte Uniforme OHADA sur les procédures collectives d'apurement du passif.</p>
                
                <div class="competence-box mb-4">
                    <h6 class="fw-bold text-danger mb-3"><i class="fas fa-chart-line me-2"></i>Compétences :</h6>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="competence-tag-danger">
                                <i class="fas fa-chart-line me-2"></i> Redressement judiciaire
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-danger">
                                <i class="fas fa-skull-crossbones me-2"></i> Liquidation des biens
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-danger">
                                <i class="fas fa-handshake me-2"></i> Conciliation
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="competence-tag-danger">
                                <i class="fas fa-chart-simple me-2"></i> Sauvegarde
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-card bg-danger bg-opacity-10 p-3 rounded-3 border-start border-4 border-danger">
                    <div class="row">
                        <div class="col-4 text-center">
                            <i class="fas fa-user-tie fa-2x text-danger mb-2"></i>
                            <p class="small mb-0"><strong>Président</strong><br>Juge commis</p>
                        </div>
                        <div class="col-4 text-center">
                            <i class="fas fa-chart-line fa-2x text-danger mb-2"></i>
                            <p class="small mb-0"><strong>OHADA</strong><br>Acte Uniforme</p>
                        </div>
                        <div class="col-4 text-center">
                            <i class="fas fa-users fa-2x text-danger mb-2"></i>
                            <p class="small mb-0"><strong>Mandataires</strong><br>Judiciaires</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Tableau comparatif -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Aperçu général</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Comparatif des <span class="text-success">Chambres</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Synthèse des compétences et spécificités de chaque chambre</p>
        </div>

        <div class="table-responsive" data-aos="fade-up">
            <table class="table table-hover chamber-table">
                <thead>
                    <tr class="bg-success text-white">
                        <th>Chambre</th>
                        <th>Compétences principales</th>
                        <th>Délai maximum</th>
                        <th>Ajournements max</th>
                        <th>Présidence</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold text-success">Ordinaire</td>
                        <td>Litiges commerciaux généraux</td>
                        <td><span class="badge bg-success">100 jours</span></td>
                        <td>3</td>
                        <td>Président du Tribunal</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-warning">Référés</td>
                        <td>Urgences, mesures provisoires</td>
                        <td><span class="badge bg-warning text-dark">48-72h</span></td>
                        <td>1</td>
                        <td>2ème Vice-Président</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-info">Mineurs</td>
                        <td>Affaires impliquant des mineurs</td>
                        <td><span class="badge bg-info">65 jours</span></td>
                        <td>2</td>
                        <td>3ème Vice-Président</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-danger">Procédures Collectives</td>
                        <td>Entreprises en difficulté (OHADA)</td>
                        <td><span class="badge bg-danger">Variable</span></td>
                        <td>3</td>
                        <td>Juge commis</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Section: Statistiques -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6" data-aos="zoom-in">
                <div class="stat-chamber-card text-center p-4">
                    <i class="fas fa-gavel fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">4</h3>
                    <p class="small text-muted mb-0">Chambres spécialisées</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-chamber-card text-center p-4">
                    <i class="fas fa-user-graduate fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">15+</h3>
                    <p class="small text-muted mb-0">Magistrats en fonction</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-chamber-card text-center p-4">
                    <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">5000+</h3>
                    <p class="small text-muted mb-0">Dossiers/an</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-chamber-card text-center p-4">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold mb-0">98%</h3>
                    <p class="small text-muted mb-0">Taux de résolution</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: FAQ Chambres -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Questions fréquentes</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">FAQ sur les <span class="text-success">Chambres</span></h2>
            <div class="title-divider mx-auto"></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="faq-chamber-item p-3 bg-white rounded-3 mb-3">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-question-circle me-2"></i>Comment savoir quelle chambre est compétente ?</h6>
                    <p class="small text-muted mb-0">La compétence est déterminée par la nature du litige et les parties impliquées. Le Greffe du Tribunal peut vous orienter vers la chambre appropriée.</p>
                </div>
                <div class="faq-chamber-item p-3 bg-white rounded-3 mb-3">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-question-circle me-2"></i>Quels sont les frais pour saisir une chambre ?</h6>
                    <p class="small text-muted mb-0">Les frais varient selon la chambre et la nature de l'affaire. Pour l'ordinaire : 20 000 FCFA, pour la chambre des mineurs : 9 000 FCFA.</p>
                </div>
                <div class="faq-chamber-item p-3 bg-white rounded-3">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-question-circle me-2"></i>Peut-on faire appel d'une décision ?</h6>
                    <p class="small text-muted mb-0">Oui, les décisions des chambres peuvent faire l'objet d'un appel devant la Cour d'Appel de Lomé dans les délais prévus par la loi.</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="faq-chamber-item p-3 bg-white rounded-3 mb-3">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-question-circle me-2"></i>Quelle est la durée moyenne d'une procédure ?</h6>
                    <p class="small text-muted mb-0">Le délai moyen est de 45 jours pour les affaires ordinaires, conformément aux objectifs de performance du Tribunal.</p>
                </div>
                <div class="faq-chamber-item p-3 bg-white rounded-3 mb-3">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-question-circle me-2"></i>Comment suivre l'avancement de mon dossier ?</h6>
                    <p class="small text-muted mb-0">Vous pouvez suivre votre dossier en ligne via votre espace personnel sur la plateforme du Tribunal, 24h/24 et 7j/7.</p>
                </div>
                <div class="faq-chamber-item p-3 bg-white rounded-3">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-question-circle me-2"></i>Les audiences sont-elles publiques ?</h6>
                    <p class="small text-muted mb-0">Les audiences des chambres sont publiques, sauf exceptions prévues par la loi (huis clos pour les mineurs par exemple).</p>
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
    .title-divider {
        width: 80px;
        height: 3px;
        background: #006B3F;
        margin: 15px auto;
        border-radius: 3px;
    }

    /* Chamber summary card */
    .chamber-summary-card {
        background: linear-gradient(135deg, #006B3F, #004D2E);
        transition: transform 0.3s;
    }
    .chamber-summary-card:hover {
        transform: translateY(-5px);
    }

    /* Navigation chamber links */
    .nav-chamber-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        padding: 15px;
        background: white;
        border-radius: 12px;
        transition: all 0.3s;
    }
    .nav-chamber-link span {
        color: #333;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .nav-chamber-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 107, 63, 0.2);
    }

    /* Chamber illustration */
    .chamber-illustration {
        position: relative;
    }
    .chamber-badge {
        position: absolute;
        top: -15px;
        right: -15px;
        z-index: 2;
    }
    .chamber-badge-left {
        position: absolute;
        top: -15px;
        left: -15px;
        z-index: 2;
    }

    /* Competence tags */
    .competence-tag {
        background: rgba(0, 107, 63, 0.1);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        color: #006B3F;
        transition: all 0.3s;
    }
    .competence-tag:hover {
        background: #006B3F;
        color: white;
        transform: translateX(3px);
    }
    .competence-tag-warning {
        background: rgba(255, 193, 7, 0.1);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        color: #d4a000;
        transition: all 0.3s;
    }
    .competence-tag-warning:hover {
        background: #ffc107;
        color: #333;
        transform: translateX(3px);
    }
    .competence-tag-info {
        background: rgba(13, 202, 240, 0.1);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        color: #0dcaf0;
        transition: all 0.3s;
    }
    .competence-tag-info:hover {
        background: #0dcaf0;
        color: #333;
        transform: translateX(3px);
    }
    .competence-tag-danger {
        background: rgba(220, 53, 69, 0.1);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        color: #dc3545;
        transition: all 0.3s;
    }
    .competence-tag-danger:hover {
        background: #dc3545;
        color: white;
        transform: translateX(3px);
    }

    /* Chamber table */
    .chamber-table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
    }
    .chamber-table thead tr {
        background: linear-gradient(135deg, #006B3F, #004D2E);
    }
    .chamber-table th, .chamber-table td {
        padding: 15px;
        vertical-align: middle;
    }
    .chamber-table tbody tr:hover {
        background: rgba(0, 107, 63, 0.05);
    }

    /* Stat cards */
    .stat-chamber-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .stat-chamber-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 107, 63, 0.15);
    }

    /* FAQ items */
    .faq-chamber-item {
        transition: all 0.3s;
    }
    .faq-chamber-item:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    /* Info cards */
    .info-card {
        transition: all 0.3s;
    }
    .info-card:hover {
        transform: translateY(-3px);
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
        .chamber-badge, .chamber-badge-left {
            display: none;
        }
        .chamber-table {
            font-size: 0.8rem;
        }
        .chamber-table th, .chamber-table td {
            padding: 8px;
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
                const target = document.querySelector('#chambres');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    });
</script>
@endsection