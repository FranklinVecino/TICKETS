<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basededatos = "ticketsbd";

$conexion = new mysqli($servidor, $usuario, $password, $basededatos);
$conexion->set_charset("utf8mb4");


if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket enviado | Soporte</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  
  <link rel="stylesheet" href="../css/styles.css">
  

</head>

<body class="tk-page"> 

  <main class="tk-main">

    <div class="card tk-card tk-confirm">
      <div class="card-body">

        <div class="tk-check" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12.5l4.5 4.5L19 7.5"></path>
          </svg>
        </div>

        <h1 class="tk-confirm-title">¡Tu ticket fue enviado con éxito!</h1>
        <p class="tk-confirm-sub">Recibimos tu solicitud correctamente.</p>

        <div class="tk-ticket-number">
          <span class="tk-ticket-label">Número de ticket</span>
          <span class="tk-ticket-value"><?php echo("#"); echo("$ultimo_id"); ?></span>
        </div>

        <p class="tk-confirm-text">
          El equipo de soporte ya fue avisado de tu problema y lo atenderá en breve.
          Te responderemos al correo que indicaste. Guarda tu número de ticket por si necesitas hacer seguimiento.
        </p>

        <h2 class="tk-summary-title">Resumen de tu solicitud</h2>
        <dl class="tk-summary">

          <div class="tk-summary-row">
            <dt>id</dt>
            <dd> 
                
              <?php echo("$ultimo_id"); ?>

            </dd>

          </div>


          <div class="tk-summary-row">
            <dt>Nombre</dt>
            <dd> <?php $nombre = $_POST['nombre']; echo($nombre); ?> </dd>
          </div>


          <div class="tk-summary-row">
            <dt>Apellido</dt>
            <dd> <?php $apellido = $_POST['apellido']; echo($apellido); ?> </dd>
          </div>


          <div class="tk-summary-row">
            <dt>Correo</dt>
            <dd> <?php $correo = $_POST['correo']; echo($correo); ?> </dd>
          </div>


          <div class="tk-summary-row">
            <dt>Categoría</dt>
            <dd> <?php $categoria = $_POST['categoria']; echo($categoria); ?> </dd>
          </div>


          <div class="tk-summary-row tk-summary-block">
            <dt>Descripción</dt>
            <dd> <?php $descripcion = $_POST['descripcion']; echo($descripcion); ?> </dd>
          </div>


        </dl>

        <a href="../formulario.php" class="btn-solid theme-primary tk-submit tk-again">¿Tienes otro problema? Avísanos</a>

      </div>
    </div>

  </main>

  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>