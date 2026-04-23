@extends('frontend.layout')

@section('title', 'Rôle d\'Audience - Tribunal de Commerce de Lomé')

@section('meta_description', 'Consultez le rôle d\'audience du Tribunal de Commerce de Lomé. Retrouvez le calendrier des audiences, les affaires inscrites, les dates et les salles d\'audience.')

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
                            <li class="breadcrumb-item"><a href="#" class="text-white">Publications</a></li>
                            <li class="breadcrumb-item active text-warning" aria-current="page">Rôle d'Audience</li>
                        </ol>
                    </nav>
                    <h1 class="display-3 fw-bold mb-4 animate_animated animate_fadeInUp">Rôle <span class="text-warning">d'Audience</span></h1>
                    <p class="lead mb-0 animate_animated animatefadeInUp animate_delay-1s">Consultez le calendrier des audiences et suivez l'évolution des affaires inscrites</p>
                    <div class="mt-4 animate_animated animatefadeInUp animate_delay-2s">
                        <a href="#calendrier" class="btn-scroll">
                            <i class="fas fa-chevron-down me-2"></i>Voir le calendrier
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

<!-- Section: Calendrier des Audiences -->
<section id="calendrier" class="py-5">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="section-badge-centered">Audiences à venir</span>
            <h2 class="display-5 fw-bold mt-2 mb-3">Calendrier des <span class="text-success">Audiences</span></h2>
            <div class="title-divider mx-auto"></div>
            <p class="text-muted mt-3">Retrouvez l'ensemble des audiences programmées par le Tribunal de Commerce de Lomé</p>
        </div>

        <!-- Filtres de recherche -->
        <div class="filters-card bg-white p-4 rounded-4 shadow-sm mb-5" data-aos="fade-up">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Date d'audience</label>
                    <input type="date" class="form-control" id="dateFilter" placeholder="Sélectionner une date">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Chambre</label>
                    <select class="form-select" id="chamberFilter">
                        <option value="">Toutes les chambres</option>
                        <option value="ordinaire">Chambre Ordinaire</option>
                        <option value="refere">Chambre des Référés</option>
                        <option value="mineurs">Chambre des Mineurs</option>
                        <option value="collectives">Procédures Collectives</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Salle d'audience</label>
                    <select class="form-select" id="roomFilter">
                        <option value="">Toutes les salles</option>
                        <option value="salle-1">Salle d'audience n°1</option>
                        <option value="salle-2">Salle d'audience n°2</option>
                        <option value="salle-3">Salle d'audience n°3</option>
                        <option value="salle-4">Salle d'audience n°4</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn-custom w-100" id="searchBtn">
                        <i class="fas fa-search me-2"></i>Rechercher
                    </button>
                </div>
            </div>
        </div>

        <!-- Légende des statuts -->
        <div class="legend-card d-flex flex-wrap justify-content-center gap-3 mb-4" data-aos="fade-up">
            <span class="legend-item"><span class="badge bg-primary"></span> En attente</span>
            <span class="legend-item"><span class="badge bg-warning"></span> En cours</span>
            <span class="legend-item"><span class="badge bg-success"></span> Terminée</span>
            <span class="legend-item"><span class="badge bg-danger"></span> Reportée</span>
            <span class="legend-item"><span class="badge bg-info"></span> Jugement rendu</span>
        </div>

        <!-- Liste des audiences -->
        <div class="audience-list" data-aos="fade-up">
            
            <!-- Audience 1 -->
            <div class="audience-card bg-white rounded-4 shadow-sm mb-4">
                <div class="audience-header p-3 border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-calendar-alt fa-2x text-success"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Lundi 20 Avril 2026</h5>
                                    <small class="text-muted">09:00 - 12:00</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-primary px-3 py-2">En attente</span>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <span class="badge bg-success px-3 py-2">Salle d'audience n°1</span>
                        </div>
                    </div>
                </div>
                <div class="audience-body p-3">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="audience-info mb-3">
                                <h6 class="text-success fw-bold mb-2"><i class="fas fa-gavel me-2"></i>Affaires inscrites</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>N° Dossier</th>
                                                <th>Demandeur</th>
                                                <th>Défendeur</th>
                                                <th>Objet</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>TCL-2026-001</strong></td>
                                                <td>STE COMMERCIALE SARL</td>
                                                <td>STE LOGISTIQUE SA</td>
                                                <td>Recouvrement de créance</td>
                                                <td><span class="badge bg-secondary">Programmé</span></td>
                                            </tr>
                                            <tr>
                                                <td><strong>TCL-2026-002</strong></td>
                                                <td>M. Koffi A.</td>
                                                <td>STE IMPORT-EXPORT</td>
                                                <td>Litige commercial</td>
                                                <td><span class="badge bg-secondary">Programmé</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="audience-meta bg-light p-3 rounded-3">
                                <p class="mb-2"><i class="fas fa-user-tie text-success me-2"></i><strong>Juge :</strong> M. le Président Koffi AMOUSSOU</p>
                                <p class="mb-2"><i class="fas fa-gavel text-success me-2"></i><strong>Greffier :</strong> M. Jean ADJOVI</p>
                                <p class="mb-0"><i class="fas fa-folder-open text-success me-2"></i><strong>Nombre d'affaires :</strong> 2</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="audience-footer p-3 bg-light rounded-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="fas fa-clock me-1"></i> Dernière mise à jour : 15 Avril 2026</small>
                        <a href="#" class="btn-sm btn-outline-custom">Voir le détail <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Audience 2 -->
            <div class="audience-card bg-white rounded-4 shadow-sm mb-4">
                <div class="audience-header p-3 border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Mardi 21 Avril 2026</h5>
                                    <small class="text-muted">14:00 - 17:00</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-warning px-3 py-2">En cours</span>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <span class="badge bg-info px-3 py-2">Salle d'audience n°2</span>
                        </div>
                    </div>
                </div>
                <div class="audience-body p-3">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="audience-info mb-3">
                                <h6 class="text-warning fw-bold mb-2"><i class="fas fa-gavel me-2"></i>Affaires inscrites</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>N° Dossier</th>
                                                <th>Demandeur</th>
                                                <th>Défendeur</th>
                                                <th>Objet</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>TCL-2026-003</strong></td>
                                                <td>STE BTP SARL</td>
                                                <td>Mme Ama D.</td>
                                                <td>Résiliation de contrat</td>
                                                <td><span class="badge bg-warning text-dark">En cours</span></td>
                                            </tr>
                                            <tr>
                                                <td><strong>TCL-2026-004</strong></td>
                                                <td>M. Komlan T.</td>
                                                <td>STE DISTRIBUTION SA</td>
                                                <td>Dommages et intérêts</td>
                                                <td><span class="badge bg-secondary">Programmé</span></td>
                                            </tr>
                                            <tr>
                                                <td><strong>TCL-2026-005</strong></td>
                                                <td>STE AGRO-INDUSTRIE</td>
                                                <td>STE TRANSPORT SARL</td>
                                                <td>Marchandises endommagées</td>
                                                <td><span class="badge bg-secondary">Programmé</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="audience-meta bg-light p-3 rounded-3">
                                <p class="mb-2"><i class="fas fa-user-tie text-warning me-2"></i><strong>Juge :</strong> 1er Vice-Président</p>
                                <p class="mb-2"><i class="fas fa-gavel text-warning me-2"></i><strong>Greffier :</strong> Mme Ama DOSSEH</p>
                                <p class="mb-0"><i class="fas fa-folder-open text-warning me-2"></i><strong>Nombre d'affaires :</strong> 3</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="audience-footer p-3 bg-light rounded-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="fas fa-clock me-1"></i> Dernière mise à jour : 15 Avril 2026</small>
                        <a href="#" class="btn-sm btn-outline-custom">Voir le détail <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Audience 3 -->
            <div class="audience-card bg-white rounded-4 shadow-sm mb-4">
                <div class="audience-header p-3 border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-calendar-alt fa-2x text-danger"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Mercredi 22 Avril 2026</h5>
                                    <small class="text-muted">09:00 - 13:00</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-danger px-3 py-2">Reportée</span>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <span class="badge bg-warning text-dark px-3 py-2">Salle d'audience n°3</span>
                        </div>
                    </div>
                </div>
                <div class="audience-body p-3">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="audience-info mb-3">
                                <h6 class="text-danger fw-bold mb-2"><i class="fas fa-gavel me-2"></i>Affaires inscrites</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>N° Dossier</th>
                                                <th>Demandeur</th>
                                                <th>Défendeur</th>
                                                <th>Objet</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>TCL-2026-006</strong></td>
                                                <td>STE FINANCE SA</td>
                                                <td>M. Kodjo L.</td>
                                                <td>Recouvrement de créance</td>
                                                <td><span class="badge bg-danger">Reporté</span></td>
                                            </tr>
                                            <tr>
                                                <td><strong>TCL-2026-007</strong></td>
                                                <td>Mme Awa S.</td>
                                                <td>STE IMMOBILIÈRE</td>
                                                <td>Litige bail commercial</td>
                                                <td><span class="badge bg-danger">Reporté</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="audience-meta bg-light p-3 rounded-3">
                                <p class="mb-2"><i class="fas fa-user-tie text-danger me-2"></i><strong>Juge :</strong> 2ème Vice-Président</p>
                                <p class="mb-2"><i class="fas fa-gavel text-danger me-2"></i><strong>Greffier :</strong> M. Komlan ADJETE</p>
                                <p class="mb-0"><i class="fas fa-folder-open text-danger me-2"></i><strong>Nombre d'affaires :</strong> 2</p>
                                <p class="mt-2 mb-0 small text-danger"><i class="fas fa-info-circle me-1"></i> Reportée au 05 Mai 2026</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="audience-footer p-3 bg-light rounded-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="fas fa-clock me-1"></i> Dernière mise à jour : 14 Avril 2026</small>
                        <a href="#" class="btn-sm btn-outline-custom">Voir le détail <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Audience 4 - Chambre des Mineurs -->
            <div class="audience-card bg-white rounded-4 shadow-sm mb-4">
                <div class="audience-header p-3 border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-calendar-alt fa-2x text-info"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Jeudi 23 Avril 2026</h5>
                                    <small class="text-muted">14:30 - 16:30</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-primary px-3 py-2">En attente</span>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <span class="badge bg-info px-3 py-2">Salle d'audience n°4</span>
                        </div>
                    </div>
                </div>
                <div class="audience-body p-3">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="audience-info mb-3">
                                <h6 class="text-info fw-bold mb-2"><i class="fas fa-child me-2"></i>Chambre des Mineurs - Affaires inscrites</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>N° Dossier</th>
                                                <th>Demandeur</th>
                                                <th>Défendeur</th>
                                                <th>Objet</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>TCL-M-2026-001</strong></td>
                                                <td>Tuteur de K. Mensah</td>
                                                <td>STE COMMERCE</td>
                                                <td>Acte commercial - mineur</td>
                                                <td><span class="badge bg-secondary">Programmé</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="audience-meta bg-light p-3 rounded-3">
                                <p class="mb-2"><i class="fas fa-user-tie text-info me-2"></i><strong>Juge :</strong> 3ème Vice-Président</p>
                                <p class="mb-2"><i class="fas fa-gavel text-info me-2"></i><strong>Greffier :</strong> Mme Ama DOSSEH</p>
                                <p class="mb-0"><i class="fas fa-folder-open text-info me-2"></i><strong>Nombre d'affaires :</strong> 1</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="audience-footer p-3 bg-light rounded-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="fas fa-clock me-1"></i> Dernière mise à jour : 16 Avril 2026</small>
                        <a href="#" class="btn-sm btn-outline-custom">Voir le détail <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper mt-5" data-aos="fade-up">
            <nav aria-label="Pagination des audiences">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                    </li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</section>

<!-- Section: Informations pratiques -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="info-practice-card text-center p-4 h-100">
                    <i class="fas fa-clock fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Horaires des audiences</h5>
                    <p class="small text-muted mb-0">
                        Lundi - Jeudi : 09h00 - 17h00<br>
                        Vendredi : 09h00 - 13h00
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="info-practice-card text-center p-4 h-100">
                    <i class="fas fa-map-marker-alt fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Salles d'audience</h5>
                    <p class="small text-muted mb-0">
                        4 salles d'audience disponibles<br>
                        Accessibles au public
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="info-practice-card text-center p-4 h-100">
                    <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Documents nécessaires</h5>
                    <p class="small text-muted mb-0">
                        Pièce d'identité<br>
                        Convocation (pour les parties)
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Notification -->
<section class="py-4 bg-success text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-bell fa-2x"></i>
                    <div>
                        <h5 class="fw-bold mb-0">Notification des audiences</h5>
                        <p class="mb-0 small">Recevez les rappels d'audience par SMS ou email</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 text-md-end mt-3 mt-md-0">
                <a href="#" class="btn btn-light text-success fw-bold">
                    <i class="fas fa-bell me-2"></i>S'abonner
                </a>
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

    /* Filters card */
    .filters-card {
        border: 1px solid rgba(0,0,0,0.05);
    }

    /* Legend */
    .legend-item .badge {
        width: 15px;
        height: 15px;
        padding: 0;
        margin-right: 5px;
    }

    /* Audience Cards */
    .audience-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .audience-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 107, 63, 0.1) !important;
    }

    .audience-header {
        background: linear-gradient(to right, #f8f9fa, white);
    }

    .audience-table {
        font-size: 0.85rem;
    }

    .audience-table th {
        background: #f8f9fa;
        font-weight: 600;
    }

    .audience-meta p {
        font-size: 0.8rem;
    }

    /* Info practice cards */
    .info-practice-card {
        background: white;
        border-radius: 15px;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .info-practice-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 107, 63, 0.15);
    }

    /* Buttons */
    .btn-custom {
        background: linear-gradient(135deg, #006B3F, #004D2E);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 107, 63, 0.3);
        color: #FFD700;
    }
    .btn-outline-custom {
        border: 2px solid #006B3F;
        background: transparent;
        color: #006B3F;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .btn-outline-custom:hover {
        background: #006B3F;
        color: white;
    }

    /* Pagination */
    .pagination .page-link {
        color: #006B3F;
        border-radius: 8px;
        margin: 0 3px;
    }
    .pagination .page-item.active .page-link {
        background: #006B3F;
        border-color: #006B3F;
        color: white;
    }
    .pagination .page-link:hover {
        background: rgba(0, 107, 63, 0.1);
        color: #006B3F;
    }

    /* Form controls */
    .form-control:focus, .form-select:focus {
        border-color: #006B3F;
        box-shadow: 0 0 0 0.2rem rgba(0, 107, 63, 0.25);
    }

    /* Badges */
    .badge {
        font-weight: 500;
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
        .audience-header .row {
            text-align: center;
            gap: 10px;
        }
        .audience-header .col-md-3, 
        .audience-header .col-md-6 {
            text-align: center !important;
        }
        .audience-header .d-flex {
            justify-content: center;
        }
        .table {
            font-size: 0.7rem;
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
                const target = document.querySelector('#calendrier');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }

        // Filtres de recherche
        const searchBtn = document.getElementById('searchBtn');
        const dateFilter = document.getElementById('dateFilter');
        const chamberFilter = document.getElementById('chamberFilter');
        const roomFilter = document.getElementById('roomFilter');

        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                const date = dateFilter ? dateFilter.value : '';
                const chamber = chamberFilter ? chamberFilter.value : '';
                const room = roomFilter ? roomFilter.value : '';
                
                console.log('Recherche avec les filtres:', { date, chamber, room });
                // Ici, vous pouvez implémenter la logique de filtrage AJAX
                
                // Simulation de notification
                alert('Fonctionnalité de recherche en développement. Les résultats seront affichés prochainement.');
            });
        }

        // Afficher la date du jour par défaut dans le filtre
        if (dateFilter) {
            const today = new Date().toISOString().split('T')[0];
            dateFilter.value = today;
        }
    });
</script>
@endsection