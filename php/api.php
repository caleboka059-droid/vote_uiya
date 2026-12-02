<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $db = new PDO('sqlite:' . __DIR__ . '/votes.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("CREATE TABLE IF NOT EXISTS votes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        matricule TEXT UNIQUE NOT NULL,
        candidat TEXT NOT NULL,
        date_vote DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BDD']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $db->query("SELECT candidat, COUNT(*) as total FROM votes GROUP BY candidat ORDER BY total DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $candidat = trim($_POST['candidat'] ?? '');
    if (!$nom || !$matricule || !$candidat) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires.']);
        exit;
    }
    $stmt = $db->prepare("SELECT id FROM votes WHERE matricule = ?");
    $stmt->execute([$matricule]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Ce matricule a déjà voté.']);
        exit;
    }
    try {
        $stmt = $db->prepare("INSERT INTO votes (nom, matricule, candidat) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $matricule, $candidat]);
        echo json_encode(['success' => true, 'message' => 'Vote enregistré']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du vote.']);
    }
    exit;
}
?>