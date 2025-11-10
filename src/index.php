<?php
$host = getenv('DB_HOST') ?: 'mysql';
$user = getenv('DB_USER') ?: 'userapp';
$pass = getenv('DB_PASSWORD') ?: 'userpass';
$db   = getenv('DB_NAME') ?: 'practica7db';

$mysqli = @new mysqli($host, $user, $pass, $db);
$ok = !$mysqli->connect_error;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Hola Mundo - Docker + PHP + MySQL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top, #111827, #020817);
      color: #e5e7eb;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .card {
      background: rgba(9, 9, 15, 0.98);
      border-radius: 26px;
      padding: 26px 26px 20px;
      max-width: 720px;
      width: 100%;
      box-shadow: 0 24px 70px rgba(15,23,42,0.9);
      border: 1px solid rgba(148,163,253,0.18);
    }
    h1 {
      font-size: 26px;
      margin: 0 0 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    h1 span {
      font-size: 26px;
    }
    p {
      margin: 4px 0;
      font-size: 14px;
      color: #9ca3af;
    }
    .status {
      margin-top: 16px;
      padding: 10px 12px;
      border-radius: 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      font-size: 12px;
    }
    .ok {
      background: rgba(22,163,74,0.1);
      border: 1px solid rgba(22,163,74,0.8);
      color: #bbf7d0;
    }
    .fail {
      background: rgba(220,38,38,0.08);
      border: 1px solid rgba(248,113,113,0.9);
      color: #fecaca;
    }
    .mono {
      font-family: Consolas, "Fira Code", monospace;
      font-size: 11px;
      color: #9ca3af;
    }
    .badge {
      padding: 4px 9px;
      border-radius: 999px;
      border: 1px solid rgba(148,163,253,0.4);
      font-size: 10px;
      color: #a5b4fc;
      display: inline-block;
      margin-bottom: 8px;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="badge">Práctica 7 - Web App con Dockerfile & Docker Compose</div>
    <h1>Hola Mundo desde Docker <span>🐳</span></h1>
    <p>Aplicación PHP corriendo en contenedor.</p>
    <p>Probando conexión con base de datos MySQL via docker-compose.</p>

    <?php if ($ok): ?>
      <div class="status ok">
        <div><strong>Estado BD:</strong> Conexión exitosa ✅</div>
        <div class="mono">
          Host: <?= htmlspecialchars($host) ?> |
          Usuario: <?= htmlspecialchars($user) ?> |
          BD: <?= htmlspecialchars($db) ?>
        </div>
      </div>
    <?php else: ?>
      <div class="status fail">
        <div><strong>Estado BD:</strong> Error al conectar ❌</div>
        <div class="mono">
          <?= htmlspecialchars($mysqli->connect_error) ?>
        </div>
      </div>
    <?php endif; ?>

    <p style="margin-top:16px;font-size:11px;color:#6b7280;">
      Estudiante: <strong>Ismaelcabsilv</strong> · PHP + MySQL + Docker.
    </p>
  </div>
</body>
</html>
