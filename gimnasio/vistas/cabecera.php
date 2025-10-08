<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Elite Fitness Gym — Mini-CRM de Socios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Mini-CRM de socios para Elite Fitness Gym.">
  <link href="publico/estilos.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { marca: {50:'#f0f9ff',100:'#e0f2fe',600:'#0284c7',700:'#0369a1',900:'#0c4a6e'} } } } }
  </script>
</head>
<?php if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); } ?>
<body class="bg-slate-50 text-slate-900">
<header class="bg-marca-900 text-white py-4">
  <h1 class="text-2xl font-bold text-center">Elite Fitness Gym</h1>
  <nav class="mt-2">
    <ul class="flex justify-center gap-4">
      <li><a class="underline-offset-4 hover:underline" href="index.php">Inicio</a></li>
      <li><a class="underline-offset-4 hover:underline" href="crear.php">Nuevo socio</a></li>
      <?php if (!empty($_SESSION['usuario'])): ?>
        <li><a class="underline-offset-4 hover:underline" href="cambiar_clave.php">Cambiar clave</a></li>
        <li><a class="underline-offset-4 hover:underline" href="logout.php">Cerrar sesión</a></li>
      <?php else: ?>
        <li><a class="underline-offset-4 hover:underline" href="login.php">Ingresar</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
<main class="max-w-6xl mx-auto p-4">
