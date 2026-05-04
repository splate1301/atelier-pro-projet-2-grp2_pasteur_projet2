<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Questionnaires patient — ClinPasteur</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:Arial,sans-serif; background:#f0f2f5; min-height:100vh; }
        header { background:#1a6b72; color:white; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-size:1.2rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .8rem; border-radius:5px; }
        main { max-width:800px; margin:2rem auto; padding:0 1rem; }
        .patient-info { background:white; border-radius:8px; padding:1.2rem 1.5rem; margin-bottom:1.5rem; border:1px solid #dde6ef; display:flex; align-items:center; gap:1rem; }
        .patient-avatar { width:48px; height:48px; background:#0f1f38; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.3rem; }
        .patient-info h3 { color:#0f1f38; font-size:1.1rem; }
        .patient-info p  { color:#6b7a8d; font-size:.85rem; margin-top:.2rem; }
        h2 { color:#0f1f38; margin-bottom:1.2rem; font-size:1.3rem; }
        .card { background:white; border-radius:8px; padding:1.2rem 1.5rem; margin-bottom:.8rem; border:1px solid #dde6ef; display:flex; justify-content:space-between; align-items:center; }
        .card h3 { color:#0f1f38; font-size:1rem; }
        .card p  { color:#6b7a8d; font-size:.83rem; margin-top:.2rem; }
        .btn-detail { background:#0f1f38; color:white; text-decoration:none; padding:.5rem 1rem; border-radius:6px; font-size:.85rem; }
        .btn-detail:hover { background:#1a6b72; }
        .empty { text-align:center; color:#6b7a8d; padding:3rem; background:white; border-radius:8px; }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <a href="index.php?page=mes_rdv" style="color:rgba(255,255,255,.7);text-decoration:none;font-size:.85rem;">← Mes RDV</a>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <div class="patient-info">
        <div class="patient-avatar">👤</div>
        <div>
            <h3><?= htmlspecialchars($patient['nomPat'] . ' ' . $patient['prenomPat']) ?></h3>
            <p>Dossier : <?= htmlspecialchars($patient['numDossierClinique'] ?? 'N/A') ?></p>
        </div>
    </div>

    <h2>📋 Questionnaires remplis</h2>

    <?php if (empty($reponses)): ?>
        <div class="empty">Ce patient n'a pas encore rempli de questionnaire.</div>
    <?php else: ?>
        <?php foreach ($reponses as $r): ?>
            <div class="card">
                <div>
                    <h3><?= htmlspecialchars($r['libelleQuest']) ?></h3>
                    <p>Rempli le <?= htmlspecialchars($r['dateRep']) ?> &nbsp;|&nbsp; Étude : <?= htmlspecialchars($r['nomEtu']) ?></p>
                </div>
                <a href="index.php?page=voir_detail&idPatient=<?= $patient['id'] ?>&idEtude=<?= $r['idEtude'] ?>&numRep=<?= $r['numRep'] ?>" class="btn-detail">
                    Voir les réponses →
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
</body>
</html>
