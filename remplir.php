<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$name = $_SESSION['user_name'] ?? 'Assistante';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Assistante — ClinPasteur</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'DM Sans',sans-serif; background:#f5f0e8; min-height:100vh; }
        header { background:#2c5f6e; color:#fff; padding:1.2rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-family:'DM Serif Display',serif; font-size:1.4rem; }
        .logout { color:rgba(255,255,255,.7); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.3); padding:.4rem .9rem; border-radius:6px; }
        main { padding:2.5rem; max-width:900px; margin:0 auto; }
        h2 { font-family:'DM Serif Display',serif; font-size:2rem; color:#0f1f38; margin-bottom:.4rem; }
        .badge-role { display:inline-block; background:#2c5f6e; color:#fff; padding:.3rem .8rem; border-radius:999px; font-size:.8rem; margin-bottom:2rem; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.2rem; }
        .card { background:#fff; border-radius:14px; padding:1.5rem; border:1px solid #dde6ef; transition:transform .2s; text-decoration:none; display:block; color:inherit; }
        .card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(15,31,56,.1); }
        .card-icon { font-size:2rem; margin-bottom:.8rem; }
        .card h3 { font-size:1rem; color:#0f1f38; }
        .card p { font-size:.83rem; color:#8a9ab0; margin-top:.3rem; }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <span style="font-size:.9rem;">👤 <?= htmlspecialchars($name) ?></span>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <h2>Espace Assistante</h2>
    <span class="badge-role">👤 <?= htmlspecialchars($_SESSION['role'] ?? 'Personnel') ?></span>
    <div class="cards">
        <a href="index.php?page=consultation_creer" class="card">
            <div class="card-icon">📅</div>
            <h3>Créer un RDV</h3>
            <p>Planifier une consultation patient</p>
        </a>
        <a href="#" class="card">
            <div class="card-icon">👥</div>
            <h3>Patients</h3>
            <p>Gérer les dossiers patients</p>
        </a>
        <a href="#" class="card">
            <div class="card-icon">📋</div>
            <h3>Agenda</h3>
            <p>Voir tous les rendez-vous</p>
        </a>
    </div>
</main>
</body>
</html>
