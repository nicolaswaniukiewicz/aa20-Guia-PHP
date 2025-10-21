<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Guía PHP – AA20</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <header class="topbar">
    <h1>Guía PHP – AA20</h1>
  </header>

  <main class="wrap">
    <section class="card">
<?php
  // Router simple por query ?r=
  $route = $_GET['r'] ?? 'home';
  $valid = ['home','ej4','ej5','ej6','ej7','ej8'];
  if (!in_array($route, $valid)) { $route = 'home'; }

  // Render de la vista
  if ($route === 'home') {
    include __DIR__.'/views/home.php';
  } else {
    include __DIR__."/views/{$route}.php";
  }
?>
  </main>

  <footer class="foot">
    <small>AA20 • PHP</small>
  </footer>
</body>
</html>
