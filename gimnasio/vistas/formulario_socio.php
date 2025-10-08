<?php
$nombre      = $socio['nombre']      ?? '';
$email       = $socio['email']       ?? '';
$telefono    = $socio['telefono']    ?? '';
$plan        = $socio['plan']        ?? 'Basico';
$fecha_alta  = $socio['fecha_alta']  ?? date('Y-m-d');
$estado      = $socio['estado']      ?? 'Activo';
?>
<section aria-label="Formulario de socio" class="bg-white rounded-xl shadow p-4">
  <h2 class="text-xl font-semibold mb-3"><?php echo htmlspecialchars($accion); ?> socio</h2>
  <form method="post" class="space-y-3">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf'] ?? ''); ?>">
    <fieldset class="border border-slate-200 rounded p-3 space-y-3">
      <legend class="px-2 text-slate-700">Datos del socio</legend>

      <label class="block">Nombre
        <input name="nombre" required value="<?php echo htmlspecialchars($nombre); ?>" class="w-full border rounded p-2" />
      </label>

      <label class="block">Email
        <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>" class="w-full border rounded p-2" />
      </label>

      <label class="block">Teléfono
        <input name="telefono" value="<?php echo htmlspecialchars($telefono); ?>" class="w-full border rounded p-2" />
      </label>

      <label class="block">Plan
        <select name="plan" required class="w-full border rounded p-2">
          <?php
            $planes = ['Basico','Full','Premium'];
            foreach ($planes as $p) {
              $sel = $p === $plan ? 'selected' : '';
              echo "<option $sel>".htmlspecialchars($p)."</option>";
            }
          ?>
        </select>
      </label>

      <label class="block">Estado
        <select name="estado" required class="w-full border rounded p-2">
          <?php
            $estados = ['Activo','Inactivo'];
            foreach ($estados as $e) {
              $sel = $e === $estado ? 'selected' : '';
              echo "<option $sel>".htmlspecialchars($e)."</option>";
            }
          ?>
        </select>
      </label>

      <label class="block">Fecha de alta
        <input type="date" name="fecha_alta" required value="<?php echo htmlspecialchars($fecha_alta); ?>" class="border rounded p-2" />
      </label>

      <menu class="flex gap-2 mt-2">
        <button type="submit" class="bg-marca-600 hover:bg-marca-700 text-white px-4 py-2 rounded">Guardar</button>
        <a href="index.php" class="px-4 py-2 rounded border">Cancelar</a>
      </menu>
    </fieldset>
  </form>
</section>
