<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des RDV — ClinPasteur</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:Arial,sans-serif; background:#f0f2f5; min-height:100vh; }
        header { background:#0f1f38; color:white; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-size:1.2rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .8rem; border-radius:5px; }
        main { max-width:900px; margin:2rem auto; padding:0 1rem; }
        h2 { color:#0f1f38; margin-bottom:1.5rem; font-size:1.5rem; }
        .nav-links { display:flex; gap:1rem; margin-bottom:1.5rem; }
        .nav-link { color:#1a6b72; text-decoration:none; font-size:.9rem; border:1px solid #1a6b72; padding:.4rem .9rem; border-radius:6px; }
        .nav-link:hover { background:#1a6b72; color:white; }
        .filter { background:white; border-radius:8px; padding:1rem 1.5rem; margin-bottom:1.5rem; border:1px solid #dde6ef; display:flex; align-items:center; gap:1rem; }
        .filter label { font-size:.88rem; font-weight:bold; color:#0f1f38; white-space:nowrap; }
        .filter select { padding:.6rem; border:1.5px solid #dde6ef; border-radius:6px; font-size:.9rem; flex:1; }
        .filter button { background:#0f1f38; color:white; border:none; padding:.6rem 1.2rem; border-radius:6px; cursor:pointer; font-size:.9rem; }
        table { width:100%; border-collapse:collapse; background:white; border-radius:8px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.06); }
        th { background:#0f1f38; color:white; padding:.85rem 1rem; text-align:left; font-size:.85rem; }
        td { padding:.85rem 1rem; border-bottom:1px solid #f0f2f5; font-size:.88rem; color:#333; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#f8fbff; }
        .badge { display:inline-block; padding:.25rem .65rem; border-radius:999px; font-size:.75rem; }
        .badge-quest { background:#eef7f8; color:#1a6b72; border:1px solid #a8d5d8; }
        .badge-noquest { background:#f5f5f5; color:#999; }
        .empty { text-align:center; color:#6b7a8d; padding:3rem; }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <span style="font-size:.9rem;">👤 <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <h2>📋 Liste des rendez-vous</h2>

    <div class="nav-links">
        <a href="index.php?page=assistante_rdv" class="nav-link">+ Nouveau RDV</a>
        <a href="index.php?page=assistante_liste" class="nav-link">📋 Voir les RDV</a>
    </div>

    <form method="GET" action="index.php" class="filter">
        <input type="hidden" name="page" value="assistante_liste">
        <label for="idMedecin">Filtrer par médecin :</label>
        <select name="idMedecin" id="idMedecin">
            <option value="">-- Tous les médecins --</option>
            <?php foreach ($medecins as $m): ?>
                <option value="<?= $m['id'] ?>" <?= isset($_GET['idMedecin']) && $_GET['idMedecin'] == $m['id'] ? 'selected' : '' ?>>
                    Dr <?= htmlspecialchars($m['nomPersonnel'] . ' ' . $m['prenomPersonnel']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrer</button>
    </form>

    <?php if (empty($rdvs)): ?>
        <div class="empty">
            <?= isset($_GET['idMedecin']) ? 'Aucun RDV trouvé pour ce médecin.' : 'Sélectionnez un médecin pour voir ses RDV.' ?>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Visite N°</th>
                    <th>Questionnaire assigné</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rdvs as $rdv): ?>
                <tr>
                    <td><?= htmlspecialchars($rdv['prenomPat'] . ' ' . $rdv['nomPat']) ?></td>
                    <td><?= htmlspecialchars($rdv['dateConsultation']) ?></td>
                    <td><?= $rdv['numVisite'] ?></td>
                    <td>
                        <?php if ($rdv['libelleQuest']): ?>
                            <span class="badge badge-quest">📋 <?= htmlspecialchars($rdv['libelleQuest']) ?></span>
                        <?php else: ?>
                            <span class="badge badge-noquest">Aucun</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
