<?php
require __DIR__ . '/config/bd.php';
require __DIR__ . '/vistas/cabecera.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
    $mensaje = 'Token CSRF inválido.';
  } else {
    require __DIR__ . '/controladores/autenticacion.php';
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = trim($_POST['clave'] ?? '');
    if ($usuario !== '' && $clave !== '' && verificar_credenciales($bd, $usuario, $clave)) {
      $_SESSION['usuario'] = $usuario;
      header('Location: index.php'); exit;
    } else { $mensaje = 'Usuario o contraseña incorrectos.'; }
  }
}
?>
<section class="max-w-md mx-auto bg-white rounded-xl shadow p-4 mt-6">
  <h2 class="text-xl font-semibold text-center">Ingresar</h2>
  <?php if (!empty($mensaje)): ?>
    <aside role="alert" class="bg-red-100 text-red-800 rounded p-3 my-3"><?php echo htmlspecialchars($mensaje); ?></aside>
  <?php endif; ?>
  <form method="post" class="space-y-3">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf'] ?? ''); ?>">
    <fieldset class="space-y-2">
      <legend class="text-slate-700">Datos de acceso</legend>
      <label class="block">Usuario
        <input name="usuario" required class="w-full border rounded p-2" />
      </label>
      <label class="block">Contraseña
        <input name="clave" type="password" required class="w-full border rounded p-2" />
      </label>
      <button type="submit" class="w-full bg-marca-600 hover:bg-marca-700 text-white px-4 py-2 rounded">Entrar</button>
    </fieldset>
  </form>
  <aside class="text-xs text-slate-500 mt-3">
    Usuario: <strong>admin</strong> — Contraseña: <strong>nico123</strong> (ejecutá <code>instalar_admin.php</code> la primera vez)
  </aside>
</section>
<?php require __DIR__ . '/vistas/pie.php'; ?>
