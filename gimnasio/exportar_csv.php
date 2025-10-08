<?php
require __DIR__.'/config/bd.php';
require __DIR__.'/controladores/autenticacion.php';
proteger();

$busqueda=trim($_GET['q']??'');
$plan=trim($_GET['plan']??'');
$estado=trim($_GET['estado']??'');

$w=[]; $p=[];
if ($busqueda!==''){ $w[]="(nombre LIKE ? OR email LIKE ?)"; $like="%$busqueda%"; $p[]=$like; $p[]=$like; }
if ($plan!==''){ $w[]="plan=?"; $p[]=$plan; }
if ($estado!==''){ $w[]="estado=?"; $p[]=$estado; }
$where=$w?("WHERE ".implode(" AND ",$w)):"";

$sql="SELECT id,nombre,email,telefono,plan,estado,fecha_alta,creado_en FROM socios $where ORDER BY id DESC";
$st=$bd->prepare($sql); $st->execute($p);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="socios.csv"');
$salida = fopen('php://output', 'w');
fputcsv($salida, ['id','nombre','email','telefono','plan','estado','fecha_alta','creado_en']);
while($fila=$st->fetch(PDO::FETCH_NUM)){ fputcsv($salida, $fila); }
fclose($salida);
