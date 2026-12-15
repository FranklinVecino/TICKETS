<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nuevo ticket | Soporte</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <link rel="stylesheet" href="css/styles.css">
</head>

<body class="tk-page">

  <main class="tk-main">

    <div class="tk-intro">
      <h1>¿Tienes un problema? Cuéntanos.</h1>
      <p>Crea tu ticket en menos de un minuto, sin registrarte.</p>
    </div>

    <div class="card tk-card">
      <div class="card-body">

        <h4 class="card-title">Nuevo ticket</h4>
        <p class="card-text">Ingresa tu información para procesar tu solicitud.</p>

        <form class="row g-3" action="php/procesar_ticket.php" method="post">

          <div class="md:col-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
          </div>

          <div class="md:col-6">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control" id="apellido" name="apellido" required>
          </div>

          <div class="col-12">
            <label for="correo" class="form-label">Correo</label>
            <input type="email" class="form-control" id="correo" name="correo" placeholder="nombre@ejemplo.com" required>
          </div>

          <div class="col-12">
            <label for="categoria" class="form-label">Categoría</label>
            <select class="form-control" id="categoria" name="categoria" required>
              <option value="" selected disabled>Selecciona una opción</option>
              <option value="incidente">Incidente</option>
              <option value="consulta">Consulta</option>
              <option value="solicitud">Solicitud</option>
            </select>
          </div>

          <div class="col-12">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="6" placeholder="Describe brevemente tu problema…" required></textarea>
          </div>

          <div class="col-12 tk-actions">
            <a href="php/confirmacion.php"><button type="submit" class="btn-solid theme-primary tk-submit">Enviar ticket</button></a>
          </div>

        </form>

      </div>
    </div>

    <p class="tk-note">¿Eres parte del equipo? <a href="login.html">Accede aquí</a></p>

  </main>

  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>