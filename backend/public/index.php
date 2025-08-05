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

  $request = $_SERVER['REQUEST_URI'];
  $method = $_SERVER['REQUEST_METHOD'];

  $base_path = '/backend/public';
  $request = str_replace($base_path, '', $request);

  switch (true) {
    case $method === 'GET' && preg_match('#^/games$#', $request):
        require __DIR__.'/../api/games.php';
        break;
        
    case $method === 'GET' && preg_match('#^/game/([a-zA-Z0-9_-]+)$#', $request, $matches):
        $_GET['slug'] = $matches[1];
        require __DIR__.'/../api/game.php';
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint not found']);
      break;
  }

?>