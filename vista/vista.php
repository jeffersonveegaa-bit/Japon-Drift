<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $sitio['titulo']; ?></title>

  
  <link rel="stylesheet" href="vista/estilos.css">
</head>
<body>

  <header class="header">
    <div class="header-inner">
    <div class="logo">
        <span class="logo-icon">🎌</span>
        <span class="logo-text"><?php echo $sitio['titulo']; ?></span>
    </div>

      <nav class="nav">
      <ul class="nav-list">
      <?php foreach ($menu as $item): ?>
      <li><a href="#<?php echo $item['id']; ?>"><?php echo $item['label']; ?></a></li>
      <?php endforeach; ?>
      </ul>
      </nav>

    </div>
  </header>

  <section class="hero" id="inicio">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="hero-title">JAPON DRIFT<br/><em>JDM</em></h1>
      <p class="hero-sub"><?php echo $sitio['subtitulo']; ?></p>
      <a href="#galeria" class="hero-btn">Explorar</a>
    </div>
  </section>

  <section id="galeria" class="seccion galeria-seccion">

    <h2 class="seccion-titulo">Galería</h2>
    <div class="galeria-grid">
    <?php foreach ($imagenes as $img): ?>
    <div class="galeria-card">
    <img src="<?php echo $img['url']; ?>" 
        alt="<?php echo $img['alt']; ?>" 
        loading="lazy" />
    <div class="galeria-overlay">
    <p class="galeria-titulo"><?php echo $img['titulo']; ?></p>
    </div>
    </div>
    <?php endforeach; ?>
    </div>

  </section>

  <section id="videos" class="seccion videos-seccion">

    <h2 class="seccion-titulo claro">Videos</h2>
    <div class="videos-grid">
    <?php foreach ($videos as $video): ?>
    <div class="video-card">
    <div class="video-wrapper">
    <iframe
      src="https://www.youtube.com/embed/<?php echo $video['youtubeId']; ?>"
      title="<?php echo $video['titulo']; ?>"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen
      loading="lazy">
    </iframe>
    </div>
    <p class="video-titulo"><?php echo $video['titulo']; ?></p>
    </div>
    <?php endforeach; ?>
    </div>
    
  </section>

  <section id="contacto" class="seccion contacto-seccion">
    <div class="form-wrapper">
      <h2 class="seccion-titulo">Contacto</h2>

      <form class="contacto-form" onsubmit="this.reset(); return false;">
  
  <input
    type="text"
    name="nombre"
    placeholder="Nombre"
    class="campo-texto"
  />

  <textarea
    name="comentario"
    placeholder="Comentario"
    class="campo-area"
    rows="5"
  ></textarea>

  <button type="submit" class="btn-enviar">Enviar</button>

</form>
    </div>
  </section>

</body>
</html>