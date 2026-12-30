<!DOCTYPE html>
<html lang="pl">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <title>Galeria | ATP Tour</title>
    <link href="static/css/style.css" rel="stylesheet">
  </head>
  <body id="top">
    <header>
      <h1>ATP TOUR</h1>
      <p>Świat męskiego tenisa zawodowego</p>
    </header>
    <nav>
      <ul class="menu">
        <li><a href="index">Strona główna</a></li>
        <li><a href="ranking">Ranking ATP</a></li>
        <li><a href="gallery">Galeria</a></li>
        <li><a href="image_upload">Dodaj zdjęcie</a></li>
      </ul>
    </nav>
    <main>
      <section>
        <h2>Galeria</h2>
        <p>Kliknij zdjęcie, aby wyświetlić je w powiększeniu.</p>
        <div class="gallery">
          <figure>
            <a href="#foto1"><img src="zdjecia/carlos_aclaraz_slide.webp" alt="Carlos Alcaraz podczas meczu" ></a>
            <figcaption>Carlos Alcaraz</figcaption>
          </figure>
          <figure>
            <a href="#foto2"><img src="zdjecia/carlos_alcaraz.jpg" alt="Carlos Alcaraz na korcie"></a>
            <figcaption>Carlos Alcaraz</figcaption>
          </figure>
          <figure>
            <a href="#foto3"><img src="zdjecia/djokovic.jpg" alt="Novak Djokovic na korcie"></a>
            <figcaption>Novak Djokovic</figcaption>
          </figure>
          <figure>
            <a href="#foto4"><img src="zdjecia/hubert_hurkacz.jpg" alt="Hubert Hurkacz na korcie"></a>
            <figcaption>Hubert Hurkacz</figcaption>
          </figure>
          <figure>
            <a href="#foto5"><img src="zdjecia/jannik_sinner.jpg" alt="Jannik Sinner na korcie"></a>
            <figcaption>Jannik Sinner</figcaption>
          </figure>
          <figure>
            <a href="#foto6"><img src="zdjecia/roger_federer_serve.jpeg" alt="Roger Federer na korcie"></a>
            <figcaption>Roger Federer</figcaption>
          </figure>
        </div>
      </section>
      <div class="lightbox" id="foto1">
        <a class="lightbox-close" href="galeria.html">×</a>
        <img src="zdjecia/carlos_aclaraz_slide.webp" alt="Carlos Alcaraz podczas meczu">
      </div>
      <div class="lightbox" id="foto2">
        <a class="lightbox-close" href="galeria.html">×</a>
        <img src="zdjecia/carlos_alcaraz.jpg" alt="Carlos Alcaraz na korcie">
      </div>
      <div class="lightbox" id="foto3">
        <a class="lightbox-close" href="galeria.html">×</a>
        <img src="zdjecia/djokovic.jpg" alt="Novak Djokovic na korcie">
      </div>
      <div class="lightbox" id="foto4">
        <a class="lightbox-close" href="galeria.html">×</a>
        <img src="zdjecia/hubert_hurkacz.jpg" alt="Hubert Hurkacz na korcie">
      </div>
      <div class="lightbox" id="foto5">
        <a class="lightbox-close" href="galeria.html">×</a>
        <img src="zdjecia/jannik_sinner.jpg" alt="Jannik Sinner na korcie">
      </div>
      <div class="lightbox" id="foto6">
        <a class="lightbox-close" href="galeria.html">×</a>
        <img src="zdjecia/roger_federer_serve.jpeg" alt="Roger Federer na korcie" >
      </div>
    </main>
    <footer>
      <p>ATP Tour – serwis informacyjny o tenisie zawodowym</p>
    </footer>
  </body>
</html>
