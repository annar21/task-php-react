<?php
  function authenticate() {
    $valid_token = 'secret_token';
    
    if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
      header('HTTP/1.1 401 Unauthorized');
      echo json_encode(['error' => 'Authorization header missing']);
      exit;
    }
    
    $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
    $token = str_replace('Basic ', '', $auth_header);
    
    if ($token !== $valid_token) {
      header('HTTP/1.1 401 Unauthorized');
      echo json_encode(['error' => 'Invalid token']);
      exit;
    }
  }
?>