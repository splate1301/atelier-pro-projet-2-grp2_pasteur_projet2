<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un RDV — ClinPasteur</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:Arial,sans-serif; background:#f0f2f5; min-height:100vh; }
        header { background:#0f1f38; color:white; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-size:1.2rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .8rem; border-radius:5px; }
        main { max-width:650px; margin:2rem auto; padding:0 1rem 3rem; }
        h2 { color:#0f1f38; margin-bottom:1.5rem; font-size:1.5rem; }
        .alert { padding:.8rem 1rem; border-radius:6px; margin-bottom:1.5rem; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error   { background:#fdecea; color:#c0392b; border:1px solid #f5c6c2; }
        .card { background:white; border-radius:8px; padding:2rem; border:1px solid #dde6ef; box-shadow:0 1px 4px rgba(0,0,0,.06); }
        .field { margin-bottom:1.3rem; }
        label { display:block; font-size:.85rem; font-weight:bold; color:#0f1f38; margin-bottom:.4rem; }
        select, input[type="date"] {
            width:100%; padding:.75rem; border:1.5px solid #dde6ef;
            border-radius:7px; font-size:.95rem; color:#0f1f38;
            background:white; outline:none; transition:border-color .2s;
        }
        select:focus, input:focus { border-color:#2a9da6; }
        .optional { color:#8a9ab0; font-weight:normal; font-size:.78rem; }
        .btn-submit { width:100%; padding:.9rem; background:#0f1f38; color:white; border:none; border-radius:7px; font-size:1rem; cursor:pointer; margin-top:.5rem; }
        .btn-submit:hover { background:#1a6b72; }
        .nav-links { display:flex; gap:1rem; margin-bottom:1.5rem; }
        .nav-link { color:#1a6b72; text-decoration:none; font-size:.9rem; border:1px solid #1a6b72; padding:.4rem .9rem; border-radius:6px; }
        .nav-link:hover { background:#1a6b72; color:white; }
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
    <h2>📅 Créer un rendez-vous</h2>

    <div class="nav-links">
        <a href="index.php?page=assistante_rdv" class="nav-link">+ Nouveau RDV</a>
        <a href="index.php?page=assistante_liste" class="nav-link">📋 Voir les RDV</a>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
        <div class="alert alert-success">✅ Le rendez-vous a bien été créé !</div>
    <?php endif; ?>
    <?php if (!empty($_GET['erreur'])): ?>
        <div class="alert alert-error">❌ Une erreur est survenue. Vérifiez les champs.</div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="index.php?page=assistante_rdv_save">

            <div class="field">
                <label for="idPatient">Patient</label>
                <select name="idPatient" id="idPatient" required>
                    <option value="">-- Sélectionner un patient --</option>
                    <?php foreach ($patients as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['nomPat'] . ' ' . $p['prenomPat']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="idChirurgien">Médecin / Chirurgien</label>
                <select name="idChirurgien" id="idChirurgien" required>
                    <option value="">-- Sélectionner un médecin --</option>
                    <?php foreach ($medecins as $m): ?>
                        <option value="<?= $m['id'] ?>">
                            Dr <?= htmlspecialchars($m['nomPersonnel'] . ' ' . $m['prenomPersonnel']) ?>
                            (<?= htmlspecialchars($m['libelleRole']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="idEtude">Étude concernée</label>
                <select name="idEtude" id="idEtude" required>
                    <option value="">-- Sélectionner une étude --</option>
                    <?php foreach ($etudes as $e): ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nomEtu']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="dateConsultation">Date du rendez-vous</label>
                <input type="date" name="dateConsultation" id="dateConsultation" required
                       min="<?= date('Y-m-d') ?>">
            </div>

            <div class="field">
                <label for="idQuestionnaire">
                    Questionnaire à remplir
                    <span class="optional">(optionnel)</span>
                </label>
                <select name="idQuestionnaire" id="idQuestionnaire">
                    <option value="">-- Aucun questionnaire --</option>
                    <?php foreach ($questionnaires as $q): ?>
                        <option value="<?= $q['id'] ?>"><?= htmlspecialchars($q['libelleQuest']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">✅ Créer le rendez-vous</button>
        </form>
    </div>
</main>
</body>
</html>
