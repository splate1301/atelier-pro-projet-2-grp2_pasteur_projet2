<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — ClinPasteur</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 320px;
        }

        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: .4rem;
            font-size: .9rem;
            color: #555;
        }

        input {
            width: 100%;
            padding: .7rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: .95rem;
        }

        button {
            width: 100%;
            padding: .8rem;
            background: #0f1f38;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
        }

        button:hover { background: #1a6b72; }

        .error {
            background: #fdecea;
            color: #c0392b;
            padding: .6rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            font-size: .85rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🏥 ClinPasteur</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <label>Email</label>
        <input type="email" name="email" placeholder="votre@email.fr" required autofocus>

        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="••••••••" required>

        <button type="submit">Se connecter</button>
    </form>
</div>

</body>
</html>