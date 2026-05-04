<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail réponses — ClinPasteur</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:Arial,sans-serif; background:#f0f2f5; min-height:100vh; }
        header { background:#1a6b72; color:white; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-size:1.2rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .8rem; border-radius:5px; }
        main { max-width:800px; margin:2rem auto; padding:0 1rem 3rem; }
        h2 { color:#0f1f38; margin-bottom:1.5rem; font-size:1.4rem; }
        .theme { background:white; border-radius:8px; margin-bottom:1.2rem; border:1px solid #dde6ef; overflow:hidden; }
        .theme-header { background:#0f1f38; color:white; padding:.8rem 1.2rem; font-weight:bold; font-size:.95rem; }
        .question { padding:.9rem 1.2rem; border-bottom:1px solid #f0f2f5; display:flex; justify-content:space-between; align-items:center; gap:1rem; }
        .question:last-child { border-bottom:none; }
        .question-text { color:#333; font-size:.88rem; flex:1; line-height:1.5; }
        .echelle-bar { display:flex; gap:.3rem; }
        .echelle-bar span { width:32px; height:32px; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:.85rem; font-weight:bold; border:2px solid #dde6ef; color:#aaa; }
        .echelle-bar span.active { background:#0f1f38; border-color:#0f1f38; color:white; }
        .labels { display:flex; justify-content:space-between; font-size:.7rem; color:#9aa3b0; padding:0 1.2rem .5rem; }
        .empty { text-align:center; color:#6b7a8d; padding:3rem; background:white; border-radius:8px; }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <a href="index.php?page=voir_questionnaires&idPatient=<?= (int)($_GET['idPatient'] ?? 0) ?>" style="color:rgba(255,255,255,.7);text-decoration:none;font-size:.85rem;">← Retour</a>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <h2>📋 Réponses de <?= htmlspecialchars($patient['nomPat'] . ' ' . $patient['prenomPat']) ?></h2>

    <?php if (empty($detail)): ?>
        <div class="empty">Aucune réponse trouvée.</div>
    <?php else:
        $themes = [];
        foreach ($detail as $row) { $themes[$row['libelleTheme']][] = $row; }
    ?>
        <?php foreach ($themes as $libelleTheme => $questions): ?>
            <div class="theme">
                <div class="theme-header"><?= htmlspecialchars($libelleTheme) ?></div>
                <?php foreach ($questions as $q): ?>
                    <div class="question">
                        <span class="question-text"><?= htmlspecialchars($q['libelleQuestion']) ?></span>
                        <div class="echelle-bar">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?= $q['valRep'] == $i ? 'active' : '' ?>"><?= $i ?></span>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="labels"><span>Pas du tout</span><span>Extrêmement</span></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
</body>
</html>
