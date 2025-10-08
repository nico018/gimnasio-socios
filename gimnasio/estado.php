<?php
require __DIR__.'/config/bd.php';
require __DIR__.'/controladores/autenticacion.php';
require __DIR__.'/controladores/auditoria.php';
proteger();
$id=(int)($_GET['id']??0);
if ($id){
  $stSel = $bd->prepare("SELECT estado FROM socios WHERE id=?");
  $stSel->execute([$id]);
  $fila = $stSel->fetch();
  if ($fila){
    $nuevo = ($fila['estado']==='Activo') ? 'Inactivo' : 'Activo';
    $st=$bd->prepare("UPDATE socios SET estado=? WHERE id=?");
    $st->execute([$nuevo, $id]);
    $usuario = $_SESSION['usuario'] ?? 'sistema';
    registrar_auditoria($bd, $usuario, 'ESTADO', $id, "Nuevo estado: $nuevo");
  }
}
header('Location: index.php');
