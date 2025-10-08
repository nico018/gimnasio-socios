<?php
require __DIR__.'/config/bd.php';
require __DIR__.'/controladores/autenticacion.php';
proteger();

$mensaje='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
    $mensaje='Token CSRF inválido.';
  } else {
    $actual=trim($_POST['actual']??'');
    $nueva=trim($_POST['nueva']??'');
    $repite=trim($_POST['repite']??'');

    if ($nueva==='' || $nueva!==$repite){ $mensaje='La nueva contraseña no coincide.'; }
    else {
      $st=$bd->prepare("SELECT clave_hash FROM usuarios WHERE nombre_usuario=?");
      $st->execute([$_SESSION['usuario']]);
      $fila=$st->fetch();
      if($fila && password_verify($actual,$fila['clave_hash'])){
        $hash=password_hash($nueva,PASSWORD_DEFAULT);
        $up=$bd->prepare("UPDATE usuarios SET clave_hash=? WHERE nombre_usuario=?");
        $up->execute([$hash,$_SESSION['usuario']]);
        $mensaje='Contraseña actualizada.';
      } else { $mensaje='Contraseña actual incorrecta.'; }
    }
  }
}
require __DIR__.'/vistas/cabecera.php';
?>
<section class="max-w-md mx-auto bg-white rounded-xl shadow p-4 mt-6">
  <h2 class="text-xl font-semibold">Cambiar contraseña</h2>
  <?php if($mensaje): ?><aside role="alert" class="bg-amber-100 text-amber-900 rounded p-3 my-3"><?php echo htmlspecialchars($mensaje); ?></aside><?php endif; ?>
  <form method="post" class="space-y-3">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf'] ?? ''); ?>">
    <fieldset class="space-y-2">
      <legend class="text-slate-700">Seguridad</legend>
      <label class="block">Actual <input type="password" name="actual" required class="w-full border rounded p-2"></label>
      <label class="block">Nueva <input type="password" name="nueva" required class="w-full border rounded p-2"></label>
      <label class="block">Repetir <input type="password" name="repite" required class="w-full border rounded p-2"></label>
      <button type="submit" class="w-full bg-marca-600 hover:bg-marca-700 text-white px-4 py-2 rounded">Actualizar</button>
    </fieldset>
  </form>
</section>
<?php require __DIR__.'/vistas/pie.php'; ?>
