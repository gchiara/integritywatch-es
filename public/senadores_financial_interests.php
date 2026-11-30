<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IW ES</title>
    <!-- Add twitter and og meta here -->
    <meta property="og:url" content="https://www.integritywatch.es" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Integrity Watch Spain" />
    <meta property="og:description" content="Esta plataforma permite visualizar todos los datos declarados por Diputados y Senadores de la Legislatura XIV en sus declaraciones de bienes y rentas en una única base de datos interactiva." />
    <meta property="og:image" content="https://www.integritywatch.es/images/thumbnail.png" />
    <link rel='shortcut icon' type='image/x-icon' href='/favicon.ico' />
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Quicksand:500" rel="stylesheet">
    <link rel="stylesheet" href="static/tab_b2.css?v=7">
</head>
<body>
    <div id="app" class="tabB">   
      <?php include 'header.php' ?>
      <div class="container-fluid dashboard-container-outer">
        <div class="row dashboard-container">
          <!-- ROW FOR INFO AND SHARE -->
          <div class="col-md-12">
            <div class="row">
              <!-- INFO -->
              <div class="col-md-10 chart-col" v-if="showInfo">
                <div class="boxed-container description-container">
                  <h1><span class="iw-main-title">INTEGRITY WATCH SPAIN</span><br />SENADO - DECLARACIONES DE INTERESES ECONÓMICOS</h1>
                  <p>Esta plataforma contiene una base de datos interactiva de uso fácil que ofrece la información contenida en las declaraciones de intereses económicos de los senadores y senadoras de la XV Legislatura, actualizada a 1 de junio de 2026.</p>
                  <p>La plataforma permite a cualquier persona consultar, clasificar, ordenar y filtrar la información de las y los parlamentarios del Senado mediante gráficos interactivos y una tabla general.</p>
                  <p>Todos los datos reflejados en la plataforma fueron extraídos de los sitios web del Congreso de los Diputados y del Senado y fuentes oficiales. Respecto a las declaraciones de bienes y rentas del Senado la información se sustrajo a través de softwares extractivos y analizadores sintácticos (parsers), al encontrarse publicados en formatos PDF electrónico y no en formato abierto. Cualquier inexactitud o error en la información podría deberse a la información contenida en estas fuentes oficiales, como también, a alguna dificultad en el proceso de volcado de los datos.</p>
                  <p>Para más información haga click <a href="./about.php">aquí</a>.</p>
                  <i class="material-icons close-btn" @click="showInfo = false">close</i>
                </div>
              </div>
            </div>
          </div>
          <!-- CHARTS FIRST ROW -->
          <div class="col-md-6 chart-col">
            <div class="boxed-container chart-container tab_a_1">
              <chart-header :title="charts.map.title" :info="charts.map.info" ></chart-header>
              <div class="map-buttons">
                <button id="canaries">Islas Canarias</button>
                <button id="ceuta">Ceuta</button>
                <button id="melilla">Melilla</button>
              </div>
              <div class="chart-inner" id="map_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container tab_a_2">
              <chart-header :title="charts.groups.title" :info="charts.groups.info" ></chart-header>
              <div class="chart-inner" id="groups_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container tab_a_8">
              <chart-header :title="charts.gender.title" :info="charts.gender.info" ></chart-header>
              <div class="chart-inner" id="gender_chart"></div>
            </div>
          </div>
          <!-- CHARTS SECOND ROW -->
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container tab_a_3">
              <chart-header :title="charts.actividades.title" :info="charts.actividades.info" ></chart-header>
              <div class="chart-inner" id="actividades_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container tab_a_4">
              <chart-header :title="charts.contribuciones.title" :info="charts.contribuciones.info" ></chart-header>
              <div class="chart-inner" id="contribuciones_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container tab_a_5">
              <chart-header :title="charts.donaciones.title" :info="charts.donaciones.info" ></chart-header>
              <div class="chart-inner" id="donaciones_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container tab_a_6">
              <chart-header :title="charts.otros.title" :info="charts.otros.info" ></chart-header>
              <div class="chart-inner" id="otros_chart"></div>
            </div>
          </div>
          
          <!-- TABLE -->
          <div class="col-12 chart-col">
            <div class="boxed-container chart-container chart-container-table">
              <chart-header :title="charts.mainTable.title" :info="charts.mainTable.info" ></chart-header>
              <div class="chart-inner chart-table">
                <table class="table table-hover dc-data-table" id="dc-data-table">
                  <thead>
                    <tr class="header">
                      <th class="header">Nr</th> 
                      <th class="header">Nombre y apellidos</th>
                      <th class="header">Grupo parlamentario</th>
                      <th class="header">Actividades</th>
                      <th class="header">Contribuciones</th>
                      <th class="header">Donaciones</th>
                      <th class="header">Otros</th>
                      <th class="header">Declaración disponible</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
          </div>

          <div class="last-update">Última actualización: 01/06/2026</div>

        </div>
      </div>
      <!-- DETAILS MODAL -->
      <div class="modal" id="detailsModal" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
              <div class="modal-title">
                <div>{{ selectedElement.Name }}</div>
                <div>{{ selectedElement.Group }}</div>
              </div>
              <button type="button" class="close" data-dismiss="modal"><i class="material-icons">close</i></button>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
              <div class="container">
                <div class="row">
                  <div class="col-md-8">
                    <div class="details-line" v-if="selectedElement.declaration && selectedElement.declaration.datosParlamentarios && selectedElement.declaration.datosParlamentarios.circunscripcionElectoral"><span class="details-line-title">Circunscripción:</span> {{ selectedElement.declaration.datosParlamentarios.circunscripcionElectoral }}</div>
                    <div class="details-line" v-if="selectedElement.declaration && selectedElement.declaration.datosParlamentarios && selectedElement.declaration.datosParlamentarios.parlamentoAutonomico"><span class="details-line-title">Circunscripción:</span> {{ selectedElement.declaration.datosParlamentarios.parlamentoAutonomico }}</div>
                    <div class="details-line"><a :href="selectedElement.Link" target="_blank"><span class="details-line-title">Biografía</span></a></div>
                  </div>
                  <div class="col-md-4">
                    <img v-if="selectedElement.photoInfo && selectedElement.photoInfo.photoUrl" :src="selectedElement.photoInfo.photoUrl" class="photo-small">
                  </div>
                  <div class="col-md-12">
                    <!-- Divider -->
                    <div class="modal-divider"></div>
                    <!-- Sub-Table 1 -->
                    <div>
                      <div class="modal-table-title">ACTIVIDADES</div>
                      <table class="modal-table" v-if="selectedElement.declaration && selectedElement.declaration.actividades && selectedElement.declaration.actividades.length > 0">
                        <thead><tr><th>DESCRIPCION</th><th>EMPLEADOR</th><th>PERIODO</th><th>SECTOR</th></tr></thead>
                        <tbody>
                          <tr v-for="el in selectedElement.declaration.actividades">
                            <td>{{ el.descripcion }}</td>
                            <td>{{ el.empleador }}</td>
                            <td>{{ el.periodo }}</td>
                            <td>{{ el.sector }}</td>
                          </tr>
                        </tbody>
                      </table>
                      <div class="modal-table-else" v-else>/</div>
                    </div>
                    <!-- Sub-Table 2 -->
                    <div>
                      <div class="modal-table-title">CONTRIBUCIONES</div>
                      <table class="modal-table" v-if="selectedElement.declaration && selectedElement.declaration.contribuciones && selectedElement.declaration.contribuciones.length > 0">
                        <thead><tr><th>DESCRIPCION</th><th>DESTINATARIO</th></tr></thead>
                        <tbody>
                          <tr v-for="el in selectedElement.declaration.contribuciones">
                            <td>{{ el.descripcion }}</td>
                            <td>{{ el.destinatario }}</td>
                          </tr>
                        </tbody>
                      </table>
                      <div class="modal-table-else" v-else>/</div>
                    </div>
                    <!-- Sub-Table 3 -->
                    <div>
                      <div class="modal-table-title">DONACIONES</div>
                      <table class="modal-table" v-if="selectedElement.declaration && selectedElement.declaration.donaciones && selectedElement.declaration.donaciones.length > 0">
                        <thead><tr><th>DESCRIPCION</th><th>BENEFACTOR</th></tr></thead>
                        <tbody>
                          <tr v-for="el in selectedElement.declaration.donaciones">
                            <td><span v-if="el.descripcion">{{ el.descripcion }}</span><span v-else>/</span></td>
                            <td>{{ el.benefactor }}</td>
                          </tr>
                        </tbody>
                      </table>
                      <div class="modal-table-else" v-else>/</div>
                    </div>
                    <!-- Sub-Table 4 -->
                    <div>
                      <div class="modal-table-title">OTROS</div>
                      <table class="modal-table" v-if="selectedElement.declaration && selectedElement.declaration.otros && selectedElement.declaration.otros.descripcion">
                        <tr>
                          <td v-if="Array.isArray(selectedElement.declaration.otros.descripcion)" v-html="selectedElement.declaration.otros.descripcion.join('<br />')"></td>
                          <td v-else v-html="selectedElement.declaration.otros.descripcion"></td>
                        </tr>
                      </table>
                      <div class="modal-table-else" v-else>/</div>
                    </div>

                  </div>
                  <div class="modal-footnote">*La falta de información en alguna ventana se debe a que el parlamentario no declaró datos respecto de determinado ítem</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Bottom bar -->
      <div class="container-fluid footer-bar">
        <div class="row">
          <div class="footer-col col-12 col-sm-12 footer-counts">
            <div class="dc-data-count count-box count-box-main">
              <div class="filter-count">0</div>desde <strong class="total-count">0</strong> Senadores
            </div>
            <div class="footer-input">
              <input type="text" id="search-input" placeholder="BUSCAR">
              <i class="material-icons">search</i>
            </div>
          </div>
        </div>
        <!-- Reset filters -->
        <button class="reset-btn"><i class="material-icons">settings_backup_restore</i><span class="reset-btn-text">Reset</span></button>
        <div class="footer-buttons-right">
          <button @click="downloadDataset"><i class="material-icons">cloud_download</i></button>
          <button class="btn-twitter" @click="share('twitter')"><img src="./images/twitter.png" /></button>
          <button class="btn-fb" @click="share('facebook')"><img src="./images/facebook.png" /></button>
        </div>
      </div>
      <!-- Loader -->
      <loader v-if="loader" :text="'Loading ...'" />
    </div>

    <?php require 'consent_notice.php' ?>

    <script type="text/javascript" src="vendor/js/d3.v5.min.js"></script>
    <script type="text/javascript" src="vendor/js/d3.layout.cloud.js"></script>
    <script type="text/javascript" src="vendor/js/crossfilter.min.js"></script>
    <script type="text/javascript" src="vendor/js/dc.js"></script>
    <script type="text/javascript" src="vendor/js/dc.cloud.js"></script>
    <script type="text/javascript" src="vendor/js/topojson.v1.min.js"></script>
    <script src="static/tab_b2.js?v=7"></script>

 
</body>
</html>