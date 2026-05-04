<?php
require_once __DIR__ . '/config/database.php';

try {
    $pdo = Database::getInstance();
    
    // Test réel : envoie une requête simple
    $stmt = $pdo->query("SELECT 1");
    
    echo "✅ Connexion réussie à la base de données !";
    
} catch (PDOException $e) {
    echo "❌ Échec : " . $e->getMessage();
} 