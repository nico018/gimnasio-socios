<?php
function verificar_credenciales(PDO $bd, string $usuario, string $clave): bool {
  $sql = "SELECT clave_hash, rol FROM usuarios WHERE nombre_usuario = ?";
  $st = $bd->prepare($sql); $st->execute([$usuario]); $fila = $st->fetch();
  if (!$fila) return false;
  $ok = password_verify($clave, $fila['clave_hash']);
  if ($ok) { if (session_status()===PHP_SESSION_NONE) session_start(); $_SESSION['rol'] = $fila['rol']; }
  return $ok;
}
function proteger(): void {
  if (session_status() === PHP_SESSION_NONE) { session_start(); }
  if (empty($_SESSION['usuario'])) { header('Location: login.php'); exit; }
}
