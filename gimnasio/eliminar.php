<?php
require __DIR__ . '/config/bd.php';
require __DIR__ . '/controladores/autenticacion.php';
proteger();
require __DIR__ . '/controladores/socios.php';
require __DIR__ . '/controladores/auditoria.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
  eliminar_socio($bd, $id);
  $usuario = $_SESSION['usuario'] ?? 'sistema';
  registrar_auditoria($bd, $usuario, 'ELIMINAR', $id, 'Borrado de socio');
}
header('Location: index.php');
