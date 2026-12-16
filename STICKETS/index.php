<!-- hay que verificar que al final del desarrollo la ia se encargue de tomar todos los html y
los estilos no usados -->
<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$basededatos = "ticketsbd";

$conexion = new mysqli($servidor, $usuario, $password, $basededatos);
$conexion->set_charset("utf8mb4");
 


$sql = "SELECT * FROM ticket";
$resultado = $conexion->query($sql); 



?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soporte | Bandeja de tickets</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <link rel="stylesheet" href="css/styles.css">

</head>
<body>

  <header class="topbar">
    <div class="brand">
      <span class="brand-mark">S</span>
      <span class="brand-name">Soporte</span>
    </div>
    <form class="search" role="search">
      <input type="search" placeholder="Buscar por número, asunto o solicitante…" aria-label="Buscar tickets">
    </form>
    <div class="topbar-actions">
    </div>
  </header>

  <div class="layout">

    <aside class="sidebar">
      <nav aria-label="Carpetas">
        <ul class="folders">
          <li class="active"><a href="#"><span>Sin asignar</span><span class="count">0</span></a></li>
          <li><a href="#"><span>Mis tickets</span><span class="count">0</span></a></li>
          <li><a href="#"><span>Todos los abiertos</span><span class="count">0</span></a></li>
          <li><a href="#"><span>Destacados</span><span class="count">0</span></a></li>
          <li><a href="#"><span>Cerrados</span></a></li>
          <li><a href="#"><span>Spam</span></a></li>
        </ul>
      </nav>

      <div class="side-title">Categorías</div>
      <ul class="tags">
        <li><span class="dot dot-red"></span>Incidente</li>
        <li><span class="dot dot-blue"></span>Consulta</li>
        <li><span class="dot dot-green"></span>Solicitud</li>
      </ul>
    </aside>





    
    <main class="content">
      
      <!-- lista que muestra todos los datos almacenados en la tabla ticket de la base de datos -->
      
      <!-- INICIO TABLA WEBDEVSNIPPETS -->
      
<section class="tcs-root" data-bs-theme="light" aria-labelledby="tcs-title">



  <!-- INICIO ENCABEZADO DETALLES -->
  
  <div class="tcs-card">
    <header class="tcs-head">
      <div>
        <h2 class="tcs-title" id="tcs-title">Ordenes recientes</h2>
        <p class="tcs-sub">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium est adipisci necessitatibus dicta doloremque laborum!</p>
      </div>
      <span class="badge badge-outline theme-secondary rounded-pill"><span class="tcs-total"><?php echo ($conteo); ?></span> tickets</span>
    </header>

    <div class="tcs-bulk" role="toolbar" aria-label="Bulk actions for selected orders">
      <p class="tcs-bulk-info" aria-live="polite">
        <span class="tcs-bulk-on"><strong class="tcs-count">2</strong> selected · <span class="tcs-sum">$0.00</span></span>
        <span class="tcs-bulk-off"><i class="bi bi-info-circle" aria-hidden="true"></i> No orders selected</span>
      </p>
      <div class="tcs-bulk-actions">
        <button type="button" class="btn-solid theme-primary btn-sm" data-tcs-action="ship"><i class="bi bi-truck" aria-hidden="true"></i> Mark shipped</button>
        <button type="button" class="btn-subtle theme-primary btn-sm" data-bs-toggle="menu" aria-expanded="false" data-bs-placement="bottom-end">
          <i class="bi bi-download" aria-hidden="true"></i> Export <i class="bi bi-chevron-down tcs-caret" aria-hidden="true"></i>
        </button>
        <div class="menu">
          <h6 class="menu-header">Export selected</h6>
          <button type="button" class="menu-item" data-tcs-export="CSV"><i class="bi bi-filetype-csv menu-item-icon" aria-hidden="true"></i> CSV spreadsheet</button>
          <button type="button" class="menu-item" data-tcs-export="JSON"><i class="bi bi-filetype-json menu-item-icon" aria-hidden="true"></i> JSON file</button>
          <button type="button" class="menu-item" data-tcs-export="PDF"><i class="bi bi-filetype-pdf menu-item-icon" aria-hidden="true"></i> PDF packing slips</button>
        </div>
        <button type="button" class="btn-subtle theme-danger btn-sm" data-tcs-action="delete"><i class="bi bi-trash3" aria-hidden="true"></i> Delete</button>
        <button type="button" class="btn-text theme-secondary btn-sm" data-tcs-action="clear">Clear</button>
      </div>
    </div>
<!-- FIN ENCABEZADO DETALLES -->

<!-- INICIO TABLA WEBDEVSNIPPETS -->
    

    <div class="table-responsive tcs-scroll">
      <table class="table table-hover align-middle tcs-table table-border">
        <caption class="visually-hidden">Recent orders with selectable rows</caption>

          <thead>
          <tr>
            <th scope="col" class="tcs-col-check"><input type="checkbox" class="check tcs-all" aria-label="Select all orders"></th>
            <th scope="col"><b>ID</b></th>
            <th scope="col"><b>CLIENTE</b></th>
            <th scope="col"><b>DESCRIPCION</b></th>
            <th scope="col"><b>CATEGORIA</b></th>
            <th scope="col" class="text-end">ESTADO</th>
          </tr>
        </thead>

        <tbody class="tcs-body">
            

            <?php if ($resultado->num_rows > 0): ?>


              <?php while($fila = $resultado->fetch_assoc()): ?>
                

                      <tr> 
                        <td class="tcs-col-check"><input type="checkbox" class="check tcs-row-check" aria-label="Select order 4821" checked></td>

                        <th scope="row"><span class="tcs-id"> <?php echo("#"); echo $fila['id']; ?> </span></th>
                        <td><span class="tcs-name"> <?php echo $fila['nombre']; echo("   "); echo $fila['apellido']; ?></span><span class="tcs-meta"> <?php echo $fila['correo']; ?> </span></td>
                        <td><i class="bi bi-globe2 tcs-ch" aria-hidden="true"></i> <span class="preview">  <?php echo $fila['descripcion']; ?>  </span> </td>
                        <td><span class="badge badge-subtle theme-success tcs-status"> <b> <?php echo $fila['categoria']; ?> </b> </span></td>
                        <td class="text-end"> pendiente </td>
                      
                      </tr>
                      
              <?php endwhile; ?>
            <?php else: ?>
              <tr> <td colspan="6">No hay tickets registrados.</td> </tr>

            <?php endif; ?>
          </tbody>
      </table>
<!-- INICIO TABLA WEBDEVSNIPPETS -->




      <p class="tcs-empty" hidden>All orders were deleted. Use Undo to bring them back.</p>
    </div>
  </div>

  <div class="toast-container tcs-toasts">
    <div class="toast tcs-toast" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="6000">
      <div class="toast-body tcs-toast-body">
        <i class="bi bi-check2-circle tcs-toast-icon" aria-hidden="true"></i>
        <span class="tcs-toast-text">Done.</span>
        <button type="button" class="btn-text theme-primary btn-xs tcs-undo" hidden>Undo</button>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>
</section>
      <!-- FIN TABLA WEBDEVSNIPPETS -->
      




    </main>
  </div>

  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>