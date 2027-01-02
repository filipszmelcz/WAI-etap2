<!DOCTYPE html>
<html lang="pl">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ankieta | ATP Tour</title>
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
        <h2>Ankieta – ATP Tour</h2>
        <p>Odpowiedz na kilka pytań dotyczących męskiego tenisa zawodowego.</p>
        <form action="image_upload" method="post" enctype="multipart/form-data">
          <label for="image_input">Wybierz zdjęcie:</label>
          <input type="file" id="image_input" name="image_input"> <br>
          <label for="image_title">Tytuł:</label>
          <input type="text" name="image_title" id="image_title"> <br>
          <label for="image_author">Autor:</label>
          <input type="text" name="image_author" id="image_author"> <br>
          <button type="submit">Wyślij</button>
          <button type="reset">Wyczyść</button>
          <?php
            if(isset($model['type_error'])){
              echo("<p>".$model['type_error']."</p>");
            }
            if(isset($model['size_error'])){
              echo("<p>".$model['size_error']."</p>");
            }
            if(isset($model['type_size_error'])){
              echo("<p>".$model['type_size_error']."</p>");
            }
            if(isset($model['error'])){
              echo("<p>".$model['error']."</p>");
            }
          ?>
        </form>
      </section>
      <p><a href="#top">Wróć na początek strony</a></p>
    </main>
    <footer>
      <p>ATP Tour – serwis informacyjny o tenisie zawodowym</p>
    </footer>
  </body>
</html>
