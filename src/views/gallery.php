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
        <div class="gallery">
          <?php
            foreach ($images as $image) {

                echo '<figure>';
                echo '<img src="images_min/' . htmlspecialchars($image['thumbnail'] ?? '') . '" alt="' . htmlspecialchars($image['title'] ?? '') . '">';
                echo '<figcaption>';
                echo '<h3>' . htmlspecialchars($image['title'] ?? '') . '</h3>';
                echo '<p>Autor: ' . htmlspecialchars($image['author'] ?? '') . '</p>';
                echo '</figcaption>';
                echo '</figure>';
            }
          ?>
          
        </div>
        <div class="pagination">
          <?php
            for ($i = 1; $i <= $totalPages; $i++) {
              echo '<a href="gallery&page=' . $i . '">' . $i . '</a>';
              }
          ?>
        </div>
    </main>
    <footer>
      <p>ATP Tour – serwis informacyjny o tenisie zawodowym</p>
    </footer>
  </body>
</html>
