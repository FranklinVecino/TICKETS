<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soporte | Bandeja de tickets</title>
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
      <a href="#nuevo" class="btn btn-primary">+ Nuevo ticket</a>
      <a href="#login" class="btn btn-ghost">Acceso personal</a>
    </div>
  </header>

  <div class="layout">

    <aside class="sidebar">
      <a href="#nuevo" class="btn btn-primary btn-block">+ Nuevo ticket</a>
      <nav aria-label="Carpetas">
        <ul class="folders">
          <li class="active"><a href="#"><span>Sin asignar</span><span class="count">8</span></a></li>
          <li><a href="#"><span>Mis tickets</span><span class="count">3</span></a></li>
          <li><a href="#"><span>Todos los abiertos</span><span class="count">21</span></a></li>
          <li><a href="#"><span>Destacados</span><span class="count">2</span></a></li>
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

      <section class="banner">
        <div>
          <h2>¿Tienes un problema? Cuéntanos.</h2>
          <p>Crea un ticket en menos de un minuto, sin registrarte.</p>
        </div>
        <a href="formulario.php" class="btn btn-light">Crear ticket</a>
      </section>

      <div class="toolbar">
        <label class="check"><input type="checkbox" aria-label="Seleccionar todos"></label>
        <h1>Sin asignar</h1>
        <div class="toolbar-tools">
          <button class="btn btn-small">Asignar</button>
          <button class="btn btn-small">Cerrar</button>
          <select aria-label="Ordenar">
            <option>Más recientes</option>
            <option>Más antiguos</option>
            <option>Prioridad</option>
          </select>
        </div>
      </div>

      <ul class="tickets">
        <li class="ticket unread">
          <label class="check"><input type="checkbox"></label>
          <button class="star on" aria-label="Destacar">★</button>
          <div class="who">Laura Méndez</div>
          <div class="summary">
            <span class="subject">No puedo acceder al correo institucional</span>
            <span class="preview"> — Desde esta mañana me aparece un error al iniciar sesión…</span>
          </div>
          <span class="badge badge-high">Alta</span>
          <span class="num">#1042</span>
          <span class="wait">15 min</span>
        </li>

        <li class="ticket unread">
          <label class="check"><input type="checkbox"></label>
          <button class="star" aria-label="Destacar">★</button>
          <div class="who">Carlos Rivas</div>
          <div class="summary">
            <span class="subject">Solicitud de instalación de software</span>
            <span class="preview"> — Necesito instalar el programa de diseño en el equipo 14…</span>
          </div>
          <span class="badge badge-mid">Media</span>
          <span class="num">#1041</span>
          <span class="wait">1 h</span>
        </li>

        <li class="ticket">
          <label class="check"><input type="checkbox"></label>
          <button class="star" aria-label="Destacar">★</button>
          <div class="who">Ana Pérez</div>
          <div class="summary">
            <span class="subject">Consulta sobre horario de atención</span>
            <span class="preview"> — Quisiera saber hasta qué hora atienden los viernes…</span>
          </div>
          <span class="badge badge-low">Baja</span>
          <span class="num">#1039</span>
          <span class="wait">3 h</span>
        </li>

        <li class="ticket">
          <label class="check"><input type="checkbox"></label>
          <button class="star" aria-label="Destacar">★</button>
          <div class="who">Miguel Torres</div>
          <div class="summary">
            <span class="subject">La impresora del segundo piso no responde</span>
            <span class="preview"> — Se queda en cola y no imprime ningún documento…</span>
          </div>
          <span class="badge badge-mid">Media</span>
          <span class="num">#1037</span>
          <span class="wait">1 d</span>
        </li>
      </ul>

      <footer class="pager">
        <span>1–4 de 8 tickets</span>
        <div>
          <button class="btn btn-small" disabled>Anterior</button>
          <button class="btn btn-small">Siguiente</button>
        </div>
      </footer>

    </main>
  </div>

</body>
</html>