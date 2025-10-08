<?php
require __DIR__ . '/config/bd.php';
require __DIR__ . '/controladores/autenticacion.php';
proteger();
require __DIR__ . '/controladores/socios.php';
require __DIR__ . '/controladores/auditoria.php';

$id = (int)($_GET['id'] ?? 0);
$socio = $id ? obtener_socio($bd, $id) : null;
if (!$socio) { header('Location: index.php'); exit; }

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) { $errores[] = 'Token CSRF inválido.'; }
  $dato = [
    'nombre' => trim($_POST['nombre'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'telefono' => trim($_POST['telefono'] ?? ''),
    'plan' => trim($_POST['plan'] ?? 'Basico'),
    'estado' => trim($_POST['estado'] ?? 'Activo'),
    'fecha_alta' => trim($_POST['fecha_alta'] ?? date('Y-m-d'))
  ];

  if ($dato['nombre'] === '' || $dato['email'] === '') {
    $errores[] = 'Nombre y email son obligatorios.';
  } elseif (!filter_var($dato['email'], FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'Email inválido.';
  }

  if (!$errores && actualizar_socio($bd, $id, $dato)) {
    $usuario = $_SESSION['usuario'] ?? 'sistema';
    registrar_auditoria($bd, $usuario, 'ACTUALIZAR', $id, 'Edición de socio');
    header('Location: index.php');
    exit;
  } else if (!$errores) {
    $errores[] = 'No se pudo actualizar.';
  }
}

require __DIR__ . '/vistas/cabecera.php';
if ($errores) {
  echo '<aside role="alert" class="bg-red-100 text-red-800 rounded p-3 mb-3"><ul>';
  foreach ($errores as $e) { echo '<li>'.htmlspecialchars($e).'</li>'; }
  echo '</ul></aside>';
}
$accion = 'Editar';
require __DIR__ . '/vistas/formulario_socio.php';
require __DIR__ . '/vistas/pie.php';
