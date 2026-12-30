<!DOCTYPE html>
<html lang="pl">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strona główna | ATP Tour</title>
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
      <section class="hero">
        <div>
          <h2>Witamy w świecie ATP</h2>
          <p>ATP Tour to cykl męskich turniejów tenisowych, w którym rywalizują najlepsi zawodnicy z całego świata. Sezon obejmuje wiele imprez rozgrywanych na różnych nawierzchniach i w wielu krajach.</p>
          <p>Znajdziesz tu ranking, sylwetki tenisistów oraz informacje o najważniejszych turniejach.</p>
          <a class="button-link" href="ranking.html">Zobacz ranking ATP</a>
        </div>
        <figure class="hero-photo">
          <img src="zdjecia/carlos_alcaraz_serve.jpg" alt="Carlos Alcaraz">
          <figcaption>Tenis zawodowy to rywalizacja na najwyższym poziomie.</figcaption>
        </figure>
      </section>
      <section>
        <h2>ATP w skrócie</h2>
        <div class="card-list">
          <article class="card">
            <h3>Najlepsi zawodnicy</h3>
            <p>Tenisiści zdobywają punkty podczas turniejów, a ich suma decyduje o miejscu w rankingu.</p>
          </article>
          <article class="card">
            <h3>Międzynarodowe turnieje</h3>
            <p>Rozgrywki odbywają się na kortach twardych, ziemnych i trawiastych.</p>
          </article>
          <article class="card">
            <h3>Sezon przez cały rok</h3>
            <p>Kalendarz ATP obejmuje zawody rozgrywane na różnych kontynentach.</p>
          </article>
        </div>
      </section>
      <section class="court-section">
        <h2>Budowa kortu tenisowego</h2>
        <p>Kort do gry pojedynczej i podwójnej ma różne linie boczne. Siatka dzieli boisko na dwie połowy, a linie serwisowe wyznaczają pola, w które należy skierować serwis.</p>
        <div class="court-layout">
          <figure class="court-figure">
            <span class="court-ball"></span>
            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="1500" height="3000" viewBox="0 0 1500 3000" enable-background="new 0 0 1500 3000" xml:space="preserve">
              <g id="background">
                <rect id="background_square" fill="#CE925D" width="1500" height="3000"/>
              </g>
              <g id="ground">
                <g id="baseline_1_">
                  <rect x="206" y="317" fill="#62A35D" width="1087" height="2367"/>
                  <path fill="#FFFFFF" d="M1288,322v2357H211V322H1288 M1298,312H201v2377h1097V312L1298,312z"/>
                </g>
                <line id="net_line_1_" fill="none" stroke="#FFFFFF" stroke-width="10" stroke-dasharray="18" x1="201" y1="1500" x2="1298" y2="1500"/>
                <g id="service_line_1_">
                  <path fill="#FFFFFF" d="M1161,870v1260H338V870H1161 M1171,860H328v1280h843V860L1171,860z"/>
                </g>
                <line id="center_line" fill="none" stroke="#FFFFFF" stroke-width="10" x1="750" y1="2137" x2="750" y2="863"/>
                <g id="left_double_line">
                  <path fill="#FFFFFF" d="M328,322v2357H211V322H328 M338,312H201v2377h137V312L338,312z"/>
                </g>
                <g id="right_double_line">
                  <path fill="#FFFFFF" d="M1288,322v2357h-117V322H1288 M1298,312h-137v2377h137V312L1298,312z"/>
                </g>
              </g>
            </svg>
            <figcaption>Schemat kortu tenisowego – linie wyznaczają pola gry pojedynczej, podwójnej i pola serwisowe.</figcaption>
          </figure>
          <ul class="court-legend">
            <li><strong>Linie boczne</strong>– wyznaczają szerokość kortu.</li>
            <li><strong>Linie końcowe</strong>– zamykają kort z obu stron.</li>
            <li><strong>Linie serwisowe</strong>– wyznaczają pola serwisowe.</li>
            <li><strong>Siatka</strong>– dzieli kort na dwie połowy.</li>
          </ul>
        </div>
        <p><a href="#top">Wróć na początek strony</a></p>
      </section>
    </main>
    <footer>
      <p>ATP Tour – serwis informacyjny o tenisie zawodowym</p>
    </footer>
  </body>
</html>
