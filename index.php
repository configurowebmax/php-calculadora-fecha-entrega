<?php
/**
 * Calculadora de Fecha de Entrega - Sumar/restar días hábiles o naturales
 */
header('Content-Type: text/html; charset=utf-8');

$fechaBase = $dias = $tipoDia = $direccion = '';
$fechaFinal = null; $diasNaturales = null; $diasHabiles = null;
$diasAlternativos = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fechaBase = $_POST['fechaBase'] ?? date('Y-m-d');
    $dias      = (int)($_POST['dias'] ?? 0);
    $tipoDia   = $_POST['tipoDia'] ?? 'naturales';
    $direccion = $_POST['direccion'] ?? 'suma';

    $ts = strtotime($fechaBase);
    if ($ts && $dias !== 0) {
        $dir = $direccion === 'resta' ? -1 : 1;
        $d = $dias * $dir;

        if ($tipoDia === 'naturales') {
            $fechaFinal = date('Y-m-d', strtotime("$d days", $ts));
            // días hábiles alternativos (info extra)
            $contador = 0; $tmp = $ts;
            $step = $d > 0 ? 1 : -1;
            $absD = abs($d);
            while ($contador < $absD) {
                $tmp = strtotime("+1 day", $tmp);
                $dow = (int)date('N', $tmp);
                if ($dow < 6) $contador++;
            }
            $diasHabiles = date('Y-m-d', $tmp);
        } else { // hábiles
            $contador = 0; $tmp = $ts;
            $step = $d > 0 ? 1 : -1;
            $absD = abs($d);
            while ($contador < $absD) {
                $tmp = strtotime("$step day", $tmp);
                $dow = (int)date('N', $tmp);
                if ($dow < 6) $contador++;
            }
            $fechaFinal = date('Y-m-d', $tmp);
            // naturales equivalentes
            $diasNaturales = (strtotime($fechaFinal) - $ts) / 86400;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculadora Fecha de Entrega Online | ConfiguroWeb</title>
<meta name="description" content="Suma o resta días hábiles o naturales a una fecha. Calcula fechas de entrega, vencimientos y plazos. Gratis en ConfiguroWeb.">
<meta name="keywords" content="calculadora fecha, fecha entrega, dias habiles, plazo, vencimiento">
<meta property="og:type" content="website">
<meta property="og:title" content="Calculadora Fecha de Entrega Online">
<meta property="og:description" content="Suma o resta días hábiles o naturales a una fecha.">
<link rel="canonical" href="https://demoscweb.com/github/php-calculadora-fecha-entrega/">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"WebApplication","name":"Calculadora Fecha de Entrega","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"author":{"@type":"Person","name":"ConfiguroWeb","url":"https://configuroweb.com"}}
</script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <h1>📅 Calculadora de Fecha de Entrega</h1>
  <p class="subtitle">Suma o resta días hábiles o naturales a una fecha</p>
</header>
<main>
  <form method="POST">
    <label for="fechaBase">Fecha base</label>
    <input type="date" name="fechaBase" id="fechaBase" value="<?php echo htmlspecialchars($fechaBase ?: date('Y-m-d')); ?>" required>

    <label for="dias">Número de días</label>
    <input type="number" name="dias" id="dias" value="<?php echo htmlspecialchars($dias); ?>" placeholder="30" required>

    <label for="direccion">Dirección</label>
    <select name="direccion" id="direccion">
      <option value="suma" <?php echo $direccion==='resta'?'':'selected'; ?>>➕ Sumar días</option>
      <option value="resta" <?php echo $direccion==='resta'?'selected':''; ?>>➖ Restar días</option>
    </select>

    <label for="tipoDia">Tipo de días</label>
    <select name="tipoDia" id="tipoDia">
      <option value="naturales" <?php echo $tipoDia==='habiles'?'':'selected'; ?>>📅 Días naturales (incluye fines de semana)</option>
      <option value="habiles" <?php echo $tipoDia==='habiles'?'selected':''; ?>>💼 Días hábiles (lunes a viernes)</option>
    </select>

    <button type="submit" class="btn-primary">📅 Calcular fecha</button>
  </form>

  <?php if ($fechaFinal !== null): ?>
  <div class="resultados">
    <h2>Resultados</h2>
    <div class="tarjeta-destacada">
      <span class="etiqueta">Fecha final</span>
      <span class="valor-grande"><?php echo date('d/m/Y', strtotime($fechaFinal)); ?></span>
    </div>
    <div class="grid-3">
      <div class="tarjeta-sm">
        <span class="etiqueta">Día de la semana</span>
        <span class="valor-sm"><?php echo date('l', strtotime($fechaFinal)); ?></span>
      </div>
      <?php if ($diasNaturales !== null): ?>
      <div class="tarjeta-sm">
        <span class="etiqueta">Días naturales transcurridos</span>
        <span class="valor-sm"><?php echo $diasNaturales; ?></span>
      </div>
      <?php endif; ?>
      <?php if ($diasHabiles !== null): ?>
      <div class="tarjeta-sm">
        <span class="etiqueta">Equivalente en días hábiles</span>
        <span class="valor-sm"><?php
          $habilesEq = 0; $tmp = $ts;
          $end = strtotime($fechaFinal);
          while ($tmp < $end) {
            $tmp = strtotime('+1 day', $tmp);
            if ((int)date('N', $tmp) < 6) $habilesEq++;
          }
          echo $habilesEq;
        ?></span>
      </div>
      <?php endif; ?>
    </div>
    <p class="interpretacion">
      📅 Desde el <strong><?php echo date('d/m/Y', strtotime($fechaBase)); ?></strong>
      <?php echo $direccion === 'resta' ? 'restando' : 'sumando'; ?>
      <strong><?php echo $dias; ?></strong> días <?php echo $tipoDia === 'habiles' ? 'hábiles' : 'naturales'; ?>
      obtienes el <strong><?php echo date('d/m/Y', strtotime($fechaFinal)); ?></strong>.
    </p>
  </div>
  <?php endif; ?>

  <section class="info">
    <h2>¿Cómo funciona?</h2>
    <p>Esta calculadora te permite sumar o restar días a una fecha de inicio. Puedes elegir entre días naturales (todos los días) o días hábiles (solo lunes a viernes, excluyendo sábados y domingos).</p>
    <p>Ideal para calcular fechas de entrega de proyectos, vencimientos de facturas, plazos legales y planificación.</p>
  </section>
</main>
<footer>
  <p>Desarrollado por <a href="https://configuroweb.com" target="_blank">ConfiguroWeb</a> ·
     <a href="https://appscweb.com/citas/" target="_blank">Sistema de Citas</a> ·
     <a href="https://appscweb.com/negocios/" target="_blank">Gestión de Negocios</a></p>
  <p>&copy; <?php echo date('Y'); ?> ConfiguroWeb</p>
</footer>
<script src="assets/script.js"></script>
</body>
</html>