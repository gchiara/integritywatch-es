<nav class="navbar navbar-expand-lg navbar-light" id="iw-nav">
  <a class="navbar-brand" href="https://transparencia.org.es/" target="_blank"><img src="./images/ti_es_logo.png" alt="" /> </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <!--
      <li class="nav-item">
        <a href="./" class="nav-link" :class="{active: page == 'tabA'}">Congreso de los Diputados</a>
      </li>
      -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" :class="{active: page == 'tabA'}" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Congreso de los Diputados
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="./">Declaraciones de bienes y rentas</a>
          <a class="dropdown-item" href="./congreso_declarations.php">Declaraciones de intereses económicos</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" :class="{active: page == 'tabB'}" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Senado
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="./senadores.php">Declaraciones de bienes y rentas</a>
          <a class="dropdown-item" href="./senadores_financial_interests.php">Declaraciones de intereses económicos</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" :class="{active: page == 'procurement'}" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
         Contratación
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="./procurement-tenders.php">Licitaciones</a>
          <a class="dropdown-item" href="./procurement-results.php">Adjudicaciones/Resultados</a>
        </div>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Otras versiones
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
			<a class="dropdown-item" href="https://www.integritywatch.eu/" target="_blank">Unión Europea</a>
			<a class="dropdown-item" href="https://integritywatch.ba/" target="_blank">Bosnia y Herzegovina</a>
			<a class="dropdown-item" href="https://integritywatch.cz/" target="_blank">Chequia</a>
			<a class="dropdown-item" href="https://ausriik.ee/" target="_blank">Estonia</a>
			<a class="dropdown-item" href="https://www.integritywatch.fr/" target="_blank">Francia</a>
			<a class="dropdown-item" href="https://integritywatch.transparency.de/" target="_blank">Alemania</a>
			<a class="dropdown-item" href="https://www.integritywatch.gr/" target="_blank">Grecia</a>
			<a class="dropdown-item" href="https://tenderbajnok.transparency.hu/" target="_blank">Hungría</a>
			<a class="dropdown-item" href="http://www.soldiepolitica.it/" target="_blank">Italia</a>
			<a class="dropdown-item" href="https://integritywatchkosova.org/" target="_blank">Kosovo</a>
			<a class="dropdown-item" href="https://deputatiuzdelnas.lv/" target="_blank">Letonia</a>
			<a class="dropdown-item" href="https://manoseimas.lt/" target="_blank">Lituania</a>
			<a class="dropdown-item" href="https://iw.daphne.foundation/" target="_blank">Malta</a>
			<a class="dropdown-item" href="https://www.integritywatch.nl/" target="_blank">Países Bajos</a>
			<a class="dropdown-item" href="https://www.integritywatch.mk/" target="_blank">Macedonia del Norte</a>
			<a class="dropdown-item" href="https://integritywatch.transparencia.pt/deputados.php" target="_blank">Portugal</a>
			<a class="dropdown-item" href="https://integritywatch.ro/" target="_blank">Rumanía</a>
			<a class="dropdown-item" href="https://integritywatchserbia.org.rs/" target="_blank">Serbia</a>
			<a class="dropdown-item" href="https://integritywatch.sk/" target="_blank">Eslovaquia</a>
			<a class="dropdown-item" href="http://varuhintegritete.transparency.si/" target="_blank">Eslovenia</a>
			<a class="dropdown-item" href="https://integritywatch.es/" target="_blank">España</a>
			<a class="dropdown-item" href="https://integritywatchturkiye.com/" target="_blank">Turquía</a>
			<a class="dropdown-item" href="https://openaccess.transparency.org.uk/" target="_blank">Reino Unido</a>
        </div>
      </li>
      <li class="nav-item">
        <a href="./about.php" class="nav-link">Sobre Integrity Watch</a>
      </li>
      <li class="nav-item">
        <a href="./data_dictionaries.php" class="nav-link">Glosario de datos</a>
      </li>
      <li class="nav-item">
        <a href="./contacts.php" class="nav-link">Contáctenos</a>
      </li>
      <li class="nav-item">
        <i class="material-icons nav-link icon-btn info-btn" @click="showInfo = !showInfo">info</i>
      </li>
    </ul>
  </div>
</nav>