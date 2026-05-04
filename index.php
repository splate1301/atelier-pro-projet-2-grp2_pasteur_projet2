<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: index.php?page=login'); exit; }
$name = $_SESSION['user_name'] ?? 'Chirurgien';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Chirurgien — ClinPasteur</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root { --navy:#0f1f38; --teal:#1a6b72; --teal-l:#2a9da6; --cream:#f5f0e8; }
        body { font-family:'DM Sans',sans-serif; background:var(--cream); min-height:100vh; }
        header { background:var(--teal); color:#fff; padding:1.2rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-family:'DM Serif Display',serif; font-size:1.4rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .9rem; border-radius:6px; }
        main { padding:2.5rem; max-width:1000px; margin:0 auto; }
        h2 { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--navy); margin-bottom:.4rem; }
        .badge-role { display:inline-block; background:var(--teal); color:#fff; padding:.3rem .8rem; border-radius:999px; font-size:.8rem; margin-bottom:2rem; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.2rem; }
        .card { background:#fff; border-radius:14px; padding:1.5rem; border:1px solid #dde6ef; transition:transform .2s,box-shadow .2s; }
        .card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(15,31,56,.1); }
        .card-icon { font-size:2rem; margin-bottom:.8rem; }
        .card h3 { font-size:1rem; color:var(--navy); }
        .card p { font-size:.83rem; color:#8a9ab0; margin-top:.3rem; }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <span style="font-size:.9rem;">🩺 Dr <?= htmlspecialchars($name) ?></span>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <h2>Espace Chirurgien</h2>
    <span class="badge-role">🩺 Chirurgien</span>
    <div class="cards">
        <div class="card"><div class="card-icon">👥</div><h3>Mes patients</h3><p>Dossiers des patients suivis</p></div>
        <div class="card"><div class="card-icon">📅</div><h3>Mes consultations</h3><p>Planning et historique</p></div>
        <div class="card"><div class="card-icon">🔬</div><h3>Mes études</h3><p>Études cliniques assignées</p></div>
        <div class="card"><div class="card-icon">📋</div><h3>Questionnaires</h3><p>Réponses et suivis</p></div>
    </div>
</main>
</body>
</html>
