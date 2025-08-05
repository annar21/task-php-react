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

  $stmt = $pdo->query('SELECT id, slug, name, poster, rating FROM games');
  $games = $stmt->fetchAll(PDO::FETCH_ASSOC);

  header('Content-Type: application/json');
  echo json_encode($games);
?>