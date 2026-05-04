<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Consultations à venir — ClinPasteur</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:Arial,sans-serif; background:#f0f2f5; min-height:100vh; }
        header { background:#1a6b72; color:white; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-size:1.2rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .8rem; border-radius:5px; }
        main { max-width:1000px; margin:2rem auto; padding:0 1rem 3rem; }
        h2 { color:#0f1f38; margin-bottom:.4rem; font-size:1.5rem; }
        .sous-titre { color:#6b7a8d; font-size:.9rem; margin-bottom:1.5rem; }

        .rdv-card {
            background:white; border-radius:10px; margin-bottom:1rem;
            border:1px solid #dde6ef; overflow:hidden;
            box-shadow:0 1px 4px rgba(0,0,0,.05);
        }
        .rdv-header {
            display:flex; justify-content:space-between; align-items:center;
            padding:1rem 1.5rem; cursor:pointer;
            transition:background .15s;
        }
        .rdv-header:hover { background:#f8fafb; }

        .rdv-info { display:flex; align-items:center; gap:1.2rem; }
        .rdv-date {
            background:#0f1f38; color:white;
            border-radius:8px; padding:.5rem .8rem;
            text-align:center; min-width:60px;
        }
        .rdv-date .jour  { font-size:1.4rem; font-weight:bold; line-height:1; }
        .rdv-date .mois  { font-size:.7rem; text-transform:uppercase; opacity:.8; }
        .rdv-patient h3  { color:#0f1f38; font-size:1rem; }
        .rdv-patient p   { color:#6b7a8d; font-size:.83rem; margin-top:.2rem; }

        .rdv-actions { display:flex; align-items:center; gap:.8rem; }

        /* Badge questionnaire */
        .badge-rempli    { background:#d4edda; color:#155724; border:1px solid #a8d5b5; padding:.3rem .8rem; border-radius:999px; font-size:.78rem; }
        .badge-non-rempli { background:#fdecea; color:#c0392b; border:1px solid #f5c6c2; padding:.3rem .8rem; border-radius:999px; font-size:.78rem; }
        .badge-sans      { background:#f0f2f5; color:#6b7a8d; border:1px solid #dde6ef; padding:.3rem .8rem; border-radius:999px; font-size:.78rem; }

        .btn-voir {
            background:#1a6b72; color:white; text-decoration:none;
            padding:.5rem 1rem; border-radius:6px; font-size:.85rem;
            white-space:nowrap;
        }
        .btn-voir:hover { background:#0f1f38; }

        /* Panneau questionnaire dépliable */
        .rdv-body { display:none; border-top:1px solid #f0f2f5; }
        .rdv-body.open { display:block; }

        .quest-header { background:#f8fafb; padding:.8rem 1.5rem; font-size:.9rem; font-weight:bold; color:#0f1f38; border-bottom:1px solid #f0f2f5; }
        .quest-non-rempli { padding:1.5rem; text-align:center; color:#c0392b; font-size:.9rem; }

        .theme { margin:0; }
        .theme-header { background:#0f1f38; color:white; padding:.7rem 1.5rem; font-size:.88rem; font-weight:bold; }
        .question { padding:.8rem 1.5rem; border-bottom:1px solid #f0f2f5; display:flex; justify-content:space-between; align-items:center; gap:1rem; }
        .question:last-child { border-bottom:none; }
        .question-text { color:#333; font-size:.85rem; flex:1; line-height:1.5; }
        .echelle-bar { display:flex; gap:.25rem; }
        .echelle-bar span {
            width:30px; height:30px; border-radius:5px;
            display:flex; align-items:center; justify-content:center;
            font-size:.82rem; font-weight:bold;
            border:2px solid #dde6ef; color:#aaa;
        }
        .echelle-bar span.active { background:#0f1f38; border-color:#0f1f38; color:white; }
        .echelle-bar span.empty  { background:#f8fafb; color:#ccc; }
        .labels { display:flex; justify-content:space-between; font-size:.68rem; color:#9aa3b0; padding:.3rem 1.5rem .8rem; }

        .empty { text-align:center; color:#6b7a8d; padding:3rem; background:white; border-radius:10px; }
        .toggle-icon { font-size:1rem; color:#6b7a8d; transition:transform .2s; }
        .toggle-icon.open { transform:rotate(180deg); }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <a href="index.php?page=dashboard_medecin" style="color:rgba(255,255,255,.7);text-decoration:none;font-size:.85rem;">← Dashboard</a>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <h2>📅 Consultations à venir</h2>
    <p class="sous-titre">Cette semaine et au-delà — cliquez sur un RDV pour voir le questionnaire du patient</p>

    <?php if (empty($rdvs)): ?>
        <div class="empty">Aucune consultation à venir pour le moment.</div>
    <?php else: ?>
        <?php foreach ($rdvs as $index => $rdv):
            $date     = new DateTime($rdv['dateConsultation']);
            $jour     = $date->format('d');
            $mois     = $date->format('M');
            $aQuest   = !empty($rdv['idQuestionnaire']);
            $rempli   = $rdv['questionnaireRempli'];

            // Récupère le détail si rempli
            $detail = [];
            $themes = [];
            if ($aQuest && $rempli) {
                // Récupère via le model (passé en variable depuis le controller)
                $detail = $rdv['detail'] ?? [];
                foreach ($detail as $row) {
                    $themes[$row['libelleTheme']][] = $row;
                }
            }
            // Questions vides si non rempli
            $questionsVides = [];
            if ($aQuest && !$rempli) {
                $questionsVides = $rdv['questionsVides'] ?? [];
                foreach ($questionsVides as $row) {
                    $themesVides[$row['libelleTheme']][] = $row;
                }
            }
        ?>
        <div class="rdv-card">
            <div class="rdv-header" onclick="toggleRdv(<?= $index ?>)">
                <div class="rdv-info">
                    <div class="rdv-date">
                        <div class="jour"><?= $jour ?></div>
                        <div class="mois"><?= $mois ?></div>
                    </div>
                    <div class="rdv-patient">
                        <h3>👤 <?= htmlspecialchars($rdv['nomPat'] . ' ' . $rdv['prenomPat']) ?></h3>
                        <p>Dossier : <?= htmlspecialchars($rdv['numDossierClinique'] ?? 'N/A') ?> &nbsp;|&nbsp; <?= htmlspecialchars($rdv['nomEtu']) ?></p>
                    </div>
                </div>
                <div class="rdv-actions">
                    <?php if (!$aQuest): ?>
                        <span class="badge-sans">Sans questionnaire</span>
                    <?php elseif ($rempli): ?>
                        <span class="badge-rempli">✅ <?= htmlspecialchars($rdv['libelleQuest']) ?> rempli</span>
                    <?php else: ?>
                        <span class="badge-non-rempli">⏳ <?= htmlspecialchars($rdv['libelleQuest']) ?> non rempli</span>
                    <?php endif; ?>
                    <span class="toggle-icon" id="icon-<?= $index ?>">▼</span>
                </div>
            </div>

            <div class="rdv-body" id="body-<?= $index ?>">
                <?php if (!$aQuest): ?>
                    <div class="quest-non-rempli">Aucun questionnaire assigné à ce RDV.</div>

                <?php elseif (!$rempli): ?>
                    <div class="quest-header">📋 <?= htmlspecialchars($rdv['libelleQuest']) ?> — Non rempli par le patient</div>
                    <?php if (!empty($themesVides)): ?>
                        <?php foreach ($themesVides as $libelleTheme => $questions): ?>
                            <div class="theme">
                                <div class="theme-header"><?= htmlspecialchars($libelleTheme) ?></div>
                                <?php foreach ($questions as $q): ?>
                                    <div class="question">
                                        <span class="question-text"><?= htmlspecialchars($q['libelleQuestion']) ?></span>
                                        <div class="echelle-bar">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="empty"><?= $i ?></span>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <div class="labels"><span>Pas du tout</span><span>Extrêmement</span></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="quest-header">📋 <?= htmlspecialchars($rdv['libelleQuest']) ?> — Rempli le <?= $rdv['dateReponse'] ?? '' ?></div>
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
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
<script>
function toggleRdv(index) {
    const body = document.getElementById('body-' + index);
    const icon = document.getElementById('icon-' + index);
    body.classList.toggle('open');
    icon.classList.toggle('open');
}
</script>
</body>
</html>