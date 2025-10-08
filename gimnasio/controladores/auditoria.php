<?php
function registrar_auditoria(PDO $bd, string $usuario, string $accion, ?int $socioId = null, string $detalle = ''): void {
  $st = $bd->prepare("INSERT INTO auditoria (usuario, accion, socio_id, detalle) VALUES (?,?,?,?)");
  $st->execute([$usuario, $accion, $socioId, $detalle]);
}
