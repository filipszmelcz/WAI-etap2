<!DOCTYPE html>
<html lang="pl">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ankieta | ATP Tour</title>
    <link href="css/style.css" rel="stylesheet">
  </head>
  <body id="top">
    <header>
      <h1>ATP TOUR</h1>
      <p>Świat męskiego tenisa zawodowego</p>
    </header>
    <nav>
      <ul class="menu">
        <li><a href="index.html">Strona główna</a></li>
        <li><a href="ranking.html">Ranking ATP</a></li>
        <li><a href="zawodnicy.html">Zawodnicy</a></li>
        <li>
          <a href="turnieje.html">Turnieje</a>
          <ul class="submenu">
            <li><a href="turnieje-szlem.html">Wielki Szlem</a></li>
            <li><a href="turnieje-masters.html">ATP Masters 1000</a></li>
            <li><a href="turnieje-500.html">ATP 500</a></li>
            <li><a href="turnieje-250.html">ATP 250</a></li>
          </ul>
        </li>
        <li><a href="historia.html">Historia ATP</a></li>
        <li><a href="galeria.html">Galeria</a></li>
        <li><a href="ankieta.html">Ankieta</a></li>
      </ul>
    </nav>
    <main>
      <section>
        <h2>Ankieta – ATP Tour</h2>
        <p>Odpowiedz na kilka pytań dotyczących męskiego tenisa zawodowego.</p>
        <form action="ankieta.html" method="get">
          <div class="form-row">
            <label for="imie">Imię:</label>
            <input id="imie" name="imie" required="" type="text">
          </div>
          <div class="form-row">
            <label for="email">Adres e-mail:</label>
            <input id="email" name="email" required="" type="email">
          </div>
          <div class="form-row">
            <label for="wiek">Wiek:</label>
            <input id="wiek" max="120" min="1" name="wiek" type="number">
          </div>
          <div class="form-row">
            <label for="zawodnik">Ulubiony zawodnik:</label>
            <select id="zawodnik" name="zawodnik">
              <option>Carlos Alcaraz</option>
              <option>Jannik Sinner</option>
              <option>Novak Djokovic</option>
              <option>Alexander Zverev</option>
              <option>Inny</option>
            </select>
          </div>
          <fieldset>
            <legend>Jak często oglądasz mecze ATP?</legend>
            <label class="radio-option"><input name="czestotliwosc" required="" type="radio" value="regularnie">Regularnie</label>
            <label class="radio-option"><input name="czestotliwosc" type="radio" value="czasami">Czasami</label>
            <label class="radio-option"><input name="czestotliwosc" type="radio" value="rzadko">Rzadko</label>
          </fieldset>
          <div class="form-row">
            <label for="turniej">Ulubiony turniej:</label>
            <select id="turniej" name="turniej">
              <option>Wimbledon</option>
              <option>Roland-Garros</option>
              <option>Australian Open</option>
              <option>US Open</option>
              <option>ATP Masters 1000</option>
            </select>
          </div>
          <div class="form-row">
            <label for="data">Od kiedy interesujesz się tenisem?</label>
            <input id="data" name="data" type="date">
          </div>
          <div class="form-row">
            <label for="uwagi">Co najbardziej lubisz w tenisie?</label>
            <textarea id="uwagi" name="uwagi" rows="4"></textarea>
          </div>
          <div class="form-row">
            <label class="radio-option"><input name="zgoda" type="checkbox" value="tak">Zgadzam się na wykorzystanie odpowiedzi do celów projektu.</label>
          </div>
          <button type="submit">Wyślij</button>
          <button type="reset">Wyczyść</button>
        </form>
      </section>
      <p><a href="#top">Wróć na początek strony</a></p>
    </main>
    <footer>
      <p>ATP Tour – serwis informacyjny o tenisie zawodowym</p>
    </footer>
  </body>
</html>
