<?php
// Sécurité : vérifier que l'utilisateur est connecté
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}
$role = $_SESSION['role'] ?? 'Administrateur';
$name = $_SESSION['user_name'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin — ClinPasteur</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --navy:#0f1f38; --teal:#1a6b72; --teal-l:#2a9da6; --cream:#f5f0e8; }
        body { font-family:'DM Sans',sans-serif; background:var(--cream); min-height:100vh; }
        header { background:var(--navy); color:#fff; padding:1.2rem 2rem; display:flex; justify-content:space-between; align-items:center; }
        header h1 { font-family:'DM Serif Display',serif; font-size:1.4rem; }
        .logout { color:rgba(255,255,255,.6); text-decoration:none; font-size:.85rem; border:1px solid rgba(255,255,255,.2); padding:.4rem .9rem; border-radius:6px; }
        .logout:hover { background:rgba(255,255,255,.1); }
        main { padding:2.5rem; max-width:1100px; margin:0 auto; }
        .welcome { margin-bottom:2rem; }
        .welcome h2 { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--navy); }
        .welcome p { color:#6b7a8d; margin-top:.4rem; }
        .badge-role { display:inline-block; background:var(--teal-l); color:#fff; padding:.3rem .8rem; border-radius:999px; font-size:.8rem; margin-top:.6rem; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.2rem; }
        .card { background:#fff; border-radius:14px; padding:1.5rem; border:1px solid #dde6ef; cursor:pointer; transition:transform .2s,box-shadow .2s; }
        .card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(15,31,56,.1); }
        .card-icon { font-size:2rem; margin-bottom:.8rem; }
        .card h3 { font-size:1rem; color:var(--navy); font-weight:500; }
        .card p { font-size:.83rem; color:#8a9ab0; margin-top:.3rem; }
    </style>
</head>
<body>
<header>
    <h1>🏥 ClinPasteur</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
        <span style="font-size:.9rem;">👋 <?= htmlspecialchars($name) ?></span>
        <a href="index.php?page=logout" class="logout">Déconnexion</a>
    </div>
</header>
<main>
    <div class="welcome">
        <h2>Tableau de bord</h2>
        <p>Bienvenue, <?= htmlspecialchars($name) ?></p>
        <span class="badge-role"><?= htmlspecialchars($role) ?></span>
    </div>
    <div class="cards">
        <div class="card"><div class="card-icon">👥</div><h3>Patients</h3><p>Gérer les dossiers patients</p></div>
        <div class="card"><div class="card-icon">🔬</div><h3>Études cliniques</h3><p>Suivi des études en cours</p></div>
        <div class="card"><div class="card-icon">📅</div><h3>Consultations</h3><p>Planning des consultations</p></div>
        <div class="card"><div class="card-icon">📊</div><h3>Rapports</h3><p>Statistiques et analyses</p></div>
        <div class="card"><div class="card-icon">👤</div><h3>Personnels</h3><p>Gestion des utilisateurs</p></div>
        <div class="card"><div class="card-icon">⚙️</div><h3>Paramètres</h3><p>Configuration du système</p></div>
    </div>
</main>
</body>
</html>
