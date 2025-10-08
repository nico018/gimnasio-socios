<?php
require __DIR__ . '/config/bd.php';
require __DIR__ . '/controladores/autenticacion.php';
proteger();
require __DIR__ . '/controladores/socios.php';
require __DIR__ . '/vistas/cabecera.php';

$por_pagina = 10;
$pagina = max(1, (int)($_GET['pag'] ?? 1));
$busqueda = trim($_GET['q'] ?? '');
$plan = trim($_GET['plan'] ?? '');
$estado = trim($_GET['estado'] ?? '');
$total = contar_socios($bd, $busqueda, $plan, $estado);
$offset = ($pagina - 1) * $por_pagina;
$filas = listar_socios($bd, $por_pagina, $offset, $busqueda, $plan, $estado);
$paginas = max(1, (int)ceil($total / $por_pagina));

// Resumen
$totales = $bd->query("SELECT plan, COUNT(*) c FROM socios GROUP BY plan")->fetchAll();
$activos = (int)$bd->query("SELECT COUNT(*) FROM socios WHERE estado='Activo'")->fetchColumn();
$inactivos = (int)$bd->query("SELECT COUNT(*) FROM socios WHERE estado='Inactivo'")->fetchColumn();
?>
<section class="space-y-4">
  <h2 class="text-xl font-semibold">Socios</h2>

  <!-- Resumen de métricas (estilo atractivo, sin <div>) -->
  <section aria-label="Resumen de métricas" class="grid gap-4 md:grid-cols-3">
    <article class="bg-gradient-to-br from-marca-700 to-marca-900 text-white rounded-2xl shadow p-4">
      <header class="flex items-center gap-2">
        <svg width="24" height="24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="10" /></svg>
        <h3 class="font-semibold">Socios activos</h3>
      </header>
      <p class="text-4xl font-bold mt-2"><?php echo $activos; ?></p>
      <footer class="text-sm opacity-90 mt-1">Con plan vigente</footer>
    </article>

    <article class="bg-white rounded-2xl shadow p-4 border">
      <header class="flex items-center gap-2 text-slate-800">
        <svg width="24" height="24" fill="currentColor" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3" /></svg>
        <h3 class="font-semibold">Socios inactivos</h3>
      </header>
      <p class="text-4xl font-bold mt-2 text-slate-900"><?php echo $inactivos; ?></p>
      <footer class="text-sm text-slate-600 mt-1">En pausa o baja</footer>
    </article>

    <article class="bg-white rounded-2xl shadow p-4 border">
      <header class="flex items-center gap-2 text-slate-800">
        <svg width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M4 10h6v10H4zM14 4h6v16h-6z"/></svg>
        <h3 class="font-semibold">Totales por plan</h3>
      </header>
      <ul class="mt-2 space-y-1">
        <?php foreach($totales as $t): ?>
          <li class="flex justify-between"><span><?php echo htmlspecialchars($t['plan']); ?></span><strong><?php echo (int)$t['c']; ?></strong></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </section>

  <form method="get" role="search" class="bg-white rounded-xl shadow p-3">
    <fieldset class="space-y-2">
      <legend class="text-slate-700">Buscar y filtrar</legend>
      <label class="block">Término
        <input name="q" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Nombre o email" class="w-full border rounded p-2" />
      </label>

      <label>Plan
        <select name="plan" class="border rounded p-2">
          <?php
            $planes = ['','Basico','Full','Premium'];
            foreach ($planes as $p) {
              $sel = ($p === $plan) ? 'selected' : '';
              echo "<option $sel>".htmlspecialchars($p)."</option>";
            }
          ?>
        </select>
      </label>

      <label>Estado
        <select name="estado" class="border rounded p-2">
          <?php
            $estados = ['','Activo','Inactivo'];
            foreach ($estados as $e) {
              $sel = ($e === $estado) ? 'selected' : '';
              echo "<option $sel>".htmlspecialchars($e)."</option>";
            }
          ?>
        </select>
      </label>

      <menu class="flex gap-2 pt-1">
        <button class="bg-marca-600 hover:bg-marca-700 text-white px-4 py-2 rounded" type="submit">Buscar</button>
        <a class="px-4 py-2 rounded border" href="index.php">Limpiar</a>
        <?php $q = http_build_query(['q'=>$busqueda, 'plan'=>$plan, 'estado'=>$estado]); ?>
        <a class="px-4 py-2 rounded border" href="exportar_csv.php?<?php echo $q; ?>">Exportar CSV</a>
      </menu>
    </fieldset>
  </form>

  <article class="bg-white rounded-xl shadow p-3">
  <h3 class="font-medium">Listado (<?php echo $total; ?>)</h3>

  <!-- Contenedor responsivo para scroll horizontal en móvil -->
  <section class="overflow-x-auto -mx-3 md:mx-0">
    <table class="min-w-[720px] md:min-w-0 md:w-full border-collapse mt-2">
      <thead>
        <tr class="text-sm md:text-base">
          <th class="border p-2 text-left">#</th>
          <th class="border p-2 text-left">Nombre</th>
          <th class="border p-2 text-left">Email</th>
          <th class="border p-2 text-left">Teléfono</th>
          <th class="border p-2 text-left">Plan</th>
          <th class="border p-2 text-left">Estado</th>
          <th class="border p-2 text-left">Alta</th>
          <th class="border p-2 text-left">Acciones</th>
        </tr>
      </thead>
      <tbody class="text-sm md:text-base">
        <?php foreach ($filas as $s): ?>
        <tr>
          <td class="border p-2"><?php echo (int)$s['id']; ?></td>
          <td class="border p-2"><?php echo htmlspecialchars($s['nombre']); ?></td>

          <!-- Email con corte de línea para que no empuje el ancho -->
          <td class="border p-2 break-all md:break-normal md:max-w-none">
            <?php echo htmlspecialchars($s['email']); ?>
          </td>

          <!-- Teléfono acotado en móvil -->
          <td class="border p-2 whitespace-nowrap md:whitespace-normal">
            <?php echo htmlspecialchars($s['telefono']); ?>
          </td>

          <td class="border p-2"><?php echo htmlspecialchars($s['plan']); ?></td>
          <td class="border p-2">
            <a class="text-amber-700 hover:underline" href="estado.php?id=<?php echo (int)$s['id']; ?>">
              <?php echo htmlspecialchars($s['estado']); ?>
            </a>
          </td>
          <td class="border p-2"><?php echo htmlspecialchars($s['fecha_alta']); ?></td>
          <td class="border p-2">
            <a class="text-marca-700 hover:underline" href="editar.php?id=<?php echo (int)$s['id']; ?>">Editar</a> |
            <a class="text-red-700 hover:underline" href="eliminar.php?id=<?php echo (int)$s['id']; ?>" onclick="return confirm('¿Eliminar socio?');">Eliminar</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$filas): ?>
        <tr><td class="border p-2" colspan="8">No hay resultados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
</article>


  <nav aria-label="Paginación" class="flex gap-2 justify-center">
    <ul class="flex gap-2">
      <?php for ($i=1; $i<=$paginas; $i++): ?>
        <?php
          $params = http_build_query(['q'=>$busqueda, 'plan'=>$plan, 'estado'=>$estado, 'pag'=>$i]);
          $actual = $i === $pagina ? 'aria-current="page"' : '';
          $clase = $i === $pagina ? 'bg-marca-600 text-white' : 'bg-white';
        ?>
        <li>
          <a <?php echo $actual; ?> class="px-3 py-1 rounded border <?php echo $clase; ?>" href="index.php?<?php echo $params; ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</section>
<?php require __DIR__ . '/vistas/pie.php'; ?>
