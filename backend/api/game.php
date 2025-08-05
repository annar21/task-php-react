<?php
  header('Access-Control-Allow-Origin: *');
  header('Access-Control-Allow-Headers: Authorization, Content-Type');
  header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
  if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
  }

  require_once __DIR__.'/../inc/auth.php';
  require_once __DIR__.'/../inc/db.php';

  authenticate();

  if (!isset($_GET['slug'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing game slug']);
    exit;
  }

  $slug = $_GET['slug'];
  $stmt = $pdo->prepare('SELECT id, slug, name, description, released, poster, rating FROM games WHERE slug = ?');
  $stmt->execute([$slug]);
  $game = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$game) {
    http_response_code(404);
    echo json_encode(['error' => 'Game not found']);
    exit;
  }

  header('Content-Type: application/json');
  echo json_encode($game);
?>