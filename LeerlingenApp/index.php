<?php
// Statisch voorbeeld - later vervangen door echte database queries
$leerlingen = [
    ['id' => 1, 'naam' => 'Jan de Vries',     'email' => 'jan.devries@school.nl',    'telefoon' => '06-12345678', 'klas' => '3A', 'actief' => true],
    ['id' => 2, 'naam' => 'Maria Jansen',     'email' => 'maria.jansen@school.nl',   'telefoon' => '06-23456789', 'klas' => '2B', 'actief' => true],
    ['id' => 3, 'naam' => 'Peter Bakker',     'email' => 'peter.bakker@school.nl',   'telefoon' => '06-34567890', 'klas' => '1C', 'actief' => false],
    ['id' => 4, 'naam' => 'Sophie Smit',      'email' => 'sophie.smit@school.nl',    'telefoon' => '06-45678901', 'klas' => '3A', 'actief' => true],
    ['id' => 5, 'naam' => 'Thomas Visser',    'email' => 'thomas.visser@school.nl',  'telefoon' => '06-56789012', 'klas' => '2B', 'actief' => true],
    ['id' => 6, 'naam' => 'Emma van den Berg','email' => 'emma.vdberg@school.nl',    'telefoon' => '06-67890123', 'klas' => '1C', 'actief' => false],
];

$totaal       = count($leerlingen);
$actief_count = count(array_filter($leerlingen, fn($l) => $l['actief']));
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LeerlingenApp - Overzicht</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }

        .navbar-brand { font-weight: 700; letter-spacing: .5px; }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        .stat-card .card-body { padding: 1.4rem 1.6rem; }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        .table-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            overflow: hidden;
        }
        .table thead th {
            background-color: #f1f3f5;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #6c757d;
            border-bottom: none;
            padding: .9rem 1rem;
        }
        .table tbody td { vertical-align: middle; padding: .85rem 1rem; }
        .table tbody tr:hover { background-color: #f8f9ff; }

        .badge-actief    { background-color: #d1fae5; color: #065f46; }
        .badge-inactief  { background-color: #fee2e2; color: #991b1b; }

        .btn-actie { border-radius: 8px; padding: .3rem .65rem; font-size: .82rem; }

        .modal-header { border-bottom: none; padding-bottom: 0; }
        .modal-footer { border-top: none; }
        .form-label   { font-weight: 500; font-size: .9rem; }

        .nota {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            border-radius: 0 8px 8px 0;
            padding: .7rem 1rem;
            font-size: .85rem;
            color: #856404;
        }
    </style>
</head>
<body>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-people-fill me-2"></i>LeerlingenApp
        </a>
        <span class="navbar-text text-white-50 small">
            <i class="bi bi-circle-fill text-warning me-1" style="font-size:.5rem"></i>
            Statisch voorbeeld
        </span>
    </div>
</nav>

<div class="container py-4">

    <!-- ===================== NOTIFICATIE ===================== -->
    <div class="nota mb-4">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Dit is een statisch voorbeeld.</strong>
        Alle data is hard-coded in PHP. In de dynamische versie worden gegevens opgehaald uit de MySQL-database.
        Knoppen zijn nog niet functioneel.
    </div>

    <!-- ===================== STATISTIEKEN ===================== -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold"><?= $totaal ?></div>
                        <div class="text-muted small">Totaal leerlingen</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold"><?= $actief_count ?></div>
                        <div class="text-muted small">Actief</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-person-x"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold"><?= $totaal - $actief_count ?></div>
                        <div class="text-muted small">Inactief</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">
                            <?= count(array_unique(array_column($leerlingen, 'klas'))) ?>
                        </div>
                        <div class="text-muted small">Klassen</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== TABEL ===================== -->
    <div class="card table-card">
        <div class="card-body p-0">

            <!-- Toolbar -->
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-table me-2 text-primary"></i>Leerlingen
                </h5>
                <div class="d-flex gap-2">
                    <!-- Zoekbalk (decoratief) -->
                    <div class="input-group input-group-sm" style="width:220px">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0"
                               placeholder="Zoeken..." disabled title="Beschikbaar in dynamische versie">
                    </div>
                    <!-- Nieuwe leerling -->
                    <button class="btn btn-primary btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalNieuw">
                        <i class="bi bi-plus-lg me-1"></i>Nieuwe leerling
                    </button>
                </div>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Naam</th>
                            <th>E-mail</th>
                            <th>Telefoon</th>
                            <th>Klas</th>
                            <th>Status</th>
                            <th class="text-end">Acties</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leerlingen as $leerling): ?>
                        <tr>
                            <td class="text-muted small"><?= $leerling['id'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($leerling['naam']) ?></td>
                            <td><?= htmlspecialchars($leerling['email']) ?></td>
                            <td><?= htmlspecialchars($leerling['telefoon']) ?></td>
                            <td><?= htmlspecialchars($leerling['klas']) ?></td>
                            <td>
                                <?php if ($leerling['actief']): ?>
                                    <span class="badge badge-actief rounded-pill px-2 py-1">
                                        <i class="bi bi-check-circle me-1"></i>Actief
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-inactief rounded-pill px-2 py-1">
                                        <i class="bi bi-x-circle me-1"></i>Inactief
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- Bekijken -->
                                    <button class="btn btn-outline-secondary btn-actie"
                                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                                            title="Bekijken">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <!-- Bewerken -->
                                    <button class="btn btn-outline-primary btn-actie"
                                            data-bs-toggle="modal" data-bs-target="#modalBewerk"
                                            title="Bewerken">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <!-- Verwijderen -->
                                    <button class="btn btn-outline-danger btn-actie"
                                            data-bs-toggle="modal" data-bs-target="#modalVerwijder"
                                            title="Verwijderen">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginering (decoratief) -->
            <div class="d-flex align-items-center justify-content-between p-3 border-top">
                <span class="text-muted small"><?= $totaal ?> leerlingen gevonden</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item disabled"><a class="page-link" href="#">2</a></li>
                        <li class="page-item disabled"><a class="page-link" href="#">3</a></li>
                        <li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>
                    </ul>
                </nav>
            </div>

        </div>
    </div>
</div><!-- /container -->


<!-- ==================== MODAL: NIEUWE LEERLING ==================== -->
<div class="modal fade" id="modalNieuw" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header pb-0">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus text-primary me-2"></i>Nieuwe leerling toevoegen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="nota mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Formulier werkt nog niet — in de dynamische versie wordt dit opgeslagen in de database.
                </div>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Naam</label>
                            <input type="text" class="form-control" placeholder="Volledige naam" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-mail</label>
                            <input type="email" class="form-control" placeholder="naam@school.nl" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telefoon</label>
                            <input type="tel" class="form-control" placeholder="06-00000000" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Klas</label>
                            <input type="text" class="form-control" placeholder="bijv. 3A" disabled>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status"
                                           id="statusActief" checked disabled>
                                    <label class="form-check-label" for="statusActief">Actief</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status"
                                           id="statusInactief" disabled>
                                    <label class="form-check-label" for="statusInactief">Inactief</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                <button type="button" class="btn btn-primary" disabled>
                    <i class="bi bi-save me-1"></i>Opslaan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL: DETAIL ==================== -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pb-0">
                <h5 class="modal-title">
                    <i class="bi bi-person-lines-fill text-secondary me-2"></i>Leerlingdetails
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">ID</dt>
                    <dd class="col-sm-8">1</dd>
                    <dt class="col-sm-4 text-muted fw-normal">Naam</dt>
                    <dd class="col-sm-8 fw-semibold">Jan de Vries</dd>
                    <dt class="col-sm-4 text-muted fw-normal">E-mail</dt>
                    <dd class="col-sm-8">jan.devries@school.nl</dd>
                    <dt class="col-sm-4 text-muted fw-normal">Telefoon</dt>
                    <dd class="col-sm-8">06-12345678</dd>
                    <dt class="col-sm-4 text-muted fw-normal">Klas</dt>
                    <dd class="col-sm-8">3A</dd>
                    <dt class="col-sm-4 text-muted fw-normal">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge badge-actief rounded-pill px-2 py-1">
                            <i class="bi bi-check-circle me-1"></i>Actief
                        </span>
                    </dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Sluiten</button>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL: BEWERKEN ==================== -->
<div class="modal fade" id="modalBewerk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header pb-0">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Leerling bewerken
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="nota mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Formulier werkt nog niet — in de dynamische versie worden velden gevuld met de gekozen leerling.
                </div>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Naam</label>
                            <input type="text" class="form-control" value="Jan de Vries" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-mail</label>
                            <input type="email" class="form-control" value="jan.devries@school.nl" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telefoon</label>
                            <input type="tel" class="form-control" value="06-12345678" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Klas</label>
                            <input type="text" class="form-control" value="3A" disabled>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status2"
                                           id="bewerkActief" checked disabled>
                                    <label class="form-check-label" for="bewerkActief">Actief</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status2"
                                           id="bewerkInactief" disabled>
                                    <label class="form-check-label" for="bewerkInactief">Inactief</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuleren</button>
                <button type="button" class="btn btn-primary" disabled>
                    <i class="bi bi-save me-1"></i>Wijzigingen opslaan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL: VERWIJDEREN ==================== -->
<div class="modal fade" id="modalVerwijder" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header pb-0 border-0">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Leerling verwijderen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="mb-0">
                    Weet je zeker dat je <strong>Jan de Vries</strong> wilt verwijderen?
                    Dit kan niet ongedaan gemaakt worden.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuleren</button>
                <button type="button" class="btn btn-danger btn-sm" disabled>
                    <i class="bi bi-trash me-1"></i>Verwijderen
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
