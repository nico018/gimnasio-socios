<?php
function contar_socios(PDO $bd, string $busqueda = '', string $plan = '', string $estado = ''): int {
  $w=[]; $p=[];
  if ($busqueda !== '') { $w[]="(nombre LIKE ? OR email LIKE ?)"; $like="%$busqueda%"; $p[]=$like; $p[]=$like; }
  if ($plan !== '')     { $w[]="plan = ?";      $p[]=$plan; }
  if ($estado !== '')   { $w[]="estado = ?";    $p[]=$estado; }
  $where = $w ? ("WHERE ".implode(" AND ", $w)) : "";
  $sql="SELECT COUNT(*) FROM socios $where";
  $st=$bd->prepare($sql); $st->execute($p);
  return (int)$st->fetchColumn();
}

function listar_socios(PDO $bd, int $limite, int $offset, string $busqueda = '', string $plan = '', string $estado = ''): array {
  $w=[]; $p=[];
  if ($busqueda !== '') { $w[]="(nombre LIKE ? OR email LIKE ?)"; $like="%$busqueda%"; $p[]=$like; $p[]=$like; }
  if ($plan !== '')     { $w[]="plan = ?";      $p[]=$plan; }
  if ($estado !== '')   { $w[]="estado = ?";    $p[]=$estado; }
  $where = $w ? ("WHERE ".implode(" AND ", $w)) : "";
  $sql = "SELECT * FROM socios $where ORDER BY id DESC LIMIT ? OFFSET ?";
  $st = $bd->prepare($sql);
  $i=1; foreach ($p as $v) { $st->bindValue($i++, $v, PDO::PARAM_STR); }
  $st->bindValue($i++, $limite, PDO::PARAM_INT);
  $st->bindValue($i++, $offset, PDO::PARAM_INT);
  $st->execute();
  return $st->fetchAll();
}

function obtener_socio(PDO $bd, int $id): ?array {
  $st = $bd->prepare("SELECT * FROM socios WHERE id = ?");
  $st->execute([$id]);
  $fila = $st->fetch();
  return $fila ?: null;
}

function crear_socio(PDO $bd, array $dato): bool {
  $sql = "INSERT INTO socios (nombre,email,telefono,plan,estado,fecha_alta) VALUES (?,?,?,?,?,?)";
  $st = $bd->prepare($sql);
  return $st->execute([
    $dato['nombre'], $dato['email'], $dato['telefono'], $dato['plan'], $dato['estado'], $dato['fecha_alta']
  ]);
}

function actualizar_socio(PDO $bd, int $id, array $dato): bool {
  $sql = "UPDATE socios SET nombre=?, email=?, telefono=?, plan=?, estado=?, fecha_alta=? WHERE id=?";
  $st = $bd->prepare($sql);
  return $st->execute([
    $dato['nombre'], $dato['email'], $dato['telefono'], $dato['plan'], $dato['estado'], $dato['fecha_alta'], $id
  ]);
}

function eliminar_socio(PDO $bd, int $id): bool {
  $st = $bd->prepare("DELETE FROM socios WHERE id=?");
  return $st->execute([$id]);
}
