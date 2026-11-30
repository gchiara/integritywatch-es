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
    <link rel="stylesheet" href="static/procurement_results.css?v=9">
    <script>
      if (typeof Object.assign !== 'function') {
        // Must be writable: true, enumerable: false, configurable: true
        Object.defineProperty(Object, "assign", {
          value: function assign(target, varArgs) { // .length of function is 2
            'use strict';
            if (target === null || target === undefined) {
              throw new TypeError('Cannot convert undefined or null to object');
            }

            var to = Object(target);

            for (var index = 1; index < arguments.length; index++) {
              var nextSource = arguments[index];

              if (nextSource !== null && nextSource !== undefined) { 
                for (var nextKey in nextSource) {
                  // Avoid bugs when hasOwnProperty is shadowed
                  if (Object.prototype.hasOwnProperty.call(nextSource, nextKey)) {
                    to[nextKey] = nextSource[nextKey];
                  }
                }
              }
            }
            return to;
          },
          writable: true,
          configurable: true
        });
      }
    </script>
</head>
<body>
    <div id="app" class="procurement">   
      <?php include 'header.php' ?>
      <div class="container-fluid dashboard-container-outer">
        <div class="row dashboard-container">
          <!-- ROW FOR INFO AND SHARE -->
          <div class="col-md-12">
            <div class="row">
              <!-- INFO -->
              <div class="col-md-10 chart-col" v-if="showInfo">
                <div class="boxed-container description-container">
                  <h1><span class="iw-main-title">INTEGRITY WATCH SPAIN</span><br />CONTRATACIÓN - ADJUDICACIONES/RESULTADOS</h1>
                  <p>Esta plataforma contiene una <strong>base de datos interactiva de uso fácil</strong> que ofrece la información contenida en las licitaciones públicas correspondientes al período 2022 - 2026.Esta subsección recoge información sobre la adjudicación y la resolución de los procedimientos de contratación pública, incluyendo las entidades adjudicatarias, los importes de adjudicación y otros datos relevantes sobre los resultados del procedimiento.</p>
                  <p>Todas las personas que consulten la plataforma pueden clasificar, ordenar y filtrar las licitaciones publicadas en la Plataforma de Contratación del Sector Público y en datos abiertos oficiales procedentes de la iniciativa de Gobierno abierto,  a través de los gráficos y la tabla general.</p>
                  <p>Todos los datos reflejados en la plataforma fueron extraídos del software OpenPLACSP y de los datos abiertos oficiales del Ministerio de Hacienda . Respecto a las licitaciones públicas , cabe aclarar que el equipo de investigación de Integrity Watch España trasladó por conjunto de datos toda la información contenida en esta plataforma, por lo que puede contener algún error fruto de los procesos de extracción, transcripción o carga de los datos.</p>
                  <p>Para más información haga click <a href="./about.php">aquí</a>.</p>
                  <i class="material-icons close-btn" @click="showInfo = false">close</i>
                </div>
              </div>
            </div>
          </div>
          <!-- SECTIONS SELECTOR -->
          <div class="col-md-12 chart-col section-select-container">
            <a :href="'./procurement-tenders.php?y='+selectedYear" class="link-button" class="active">Licitaciones</a>
            <a :href="'./procurement-results.php?y='+selectedYear" class="link-button active">Resultados</a>
          </div>
          <!-- DATA YEARS SELECTOR -->
          <div class="col-md-12 chart-col years-select-container">
            <a v-for="year in dataYearsButtons" :href="'./procurement-results.php?y='+year" class="link-button" :class="{active: selectedYear == year}">{{year}}</a>
          </div>
          <!-- CHARTS FIRST ROW -->
          <div class="col-md-6 chart-col">
            <div class="boxed-container chart-container procurement_1">
              <chart-header :title="charts.map.title" :info="charts.map.info" ></chart-header>
              <div class="chart-inner" id="map_chart"></div>
            </div>
          </div>
          <div class="col-md-6 chart-col">
            <div class="boxed-container chart-container procurement_1">
              <chart-header :title="charts.contractors.title" :info="charts.contractors.info" ></chart-header>
              <div class="chart-inner" id="contractors_chart"></div>
            </div>
          </div>
          <!-- CHARTS SECOND ROW -->
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container procurement_2">
              <chart-header :title="charts.flags.title" :info="charts.flags.info" ></chart-header>
              <div class="chart-inner" id="flags_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container procurement_2">
              <chart-header :title="charts.flagsNum.title" :info="charts.flagsNum.info" ></chart-header>
              <div class="chart-inner" id="flagsnum_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container procurement_2">
              <chart-header :title="charts.status.title" :info="charts.status.info" ></chart-header>
              <div class="chart-inner" id="status_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container procurement_2">
              <chart-header :title="charts.pyme.title" :info="charts.pyme.info" ></chart-header>
              <div class="chart-inner" id="pyme_chart"></div>
            </div>
          </div>
          <!-- CHARTS THIRD ROW -->
          <div class="col-md-6 chart-col">
            <div class="boxed-container chart-container procurement_3">
              <chart-header :title="charts.cpv.title" :info="charts.cpv.info" ></chart-header>
              <div class="chart-inner" id="cpv_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container procurement_3">
              <chart-header :title="charts.bids.title" :info="charts.bids.info" ></chart-header>
              <div class="chart-inner" id="bids_chart"></div>
            </div>
          </div>
          <div class="col-md-3 chart-col">
            <div class="boxed-container chart-container procurement_3">
              <chart-header :title="charts.valueRange.title" :info="charts.valueRange.info" ></chart-header>
              <div class="chart-inner" id="valuerange_chart"></div>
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
                      <th class="header">Número de expediente</th>
                      <th class="header">Lote</th>
                      <th class="header">Fecha actualización</th>
                      <th class="header">Objeto licitación/lote</th>
                      <th class="header">Resultado licitación/lote</th>
                      <th class="header">Fecha formalización del contrato licitación/lote</th>
                      <th class="header">Adjudicatario licitación/lote</th>
                      <th class="header">Número de ofertas recibidas por licitación/lote</th>
                      <th class="header">Importe adjudicación sin impuestos licitación/lote</th>
                      <th class="header">Importe adjudicación con impuestos licitación/lote</th>
                      <th class="header">Indicadores de riesgo</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
          </div>

          <div class="last-update">Última actualización: 09/2026</div>

        </div>
      </div>
      <!-- DETAILS MODAL -->
      <div class="modal" id="detailsModal" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
              <div class="modal-title">
                <div class="modal-title-id">{{ selectedEl['Número de expediente'] }}</div>
                <div class="modal-title-subject">{{ selectedEl['Objeto licitación/lote'] }}</div>
              </div>
              <button type="button" class="close" data-dismiss="modal"><i class="material-icons">close</i></button>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
              <div class="container">
                <div class="row">
                  <div class="col-md-12" v-if="selectedEl">
                    <div class="details-line" v-if="selectedEl['Lote']"><span class="details-line-title">Lote:</span> {{selectedEl['Lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Link licitación']"><span class="details-line-title"><a :href="'https://contrataciondelestado.es/wps/poc?uri=deeplink:detalle_licitacion&idEvl='+selectedEl['Link licitación']" target="_blank">Link licitación</a></span></div>
                    <div class="details-line" v-if="selectedEl['Número de expediente']"><span class="details-line-title">Número de expediente:</span> {{selectedEl['Número de expediente']}}</div>
                    <div class="details-line" v-if="selectedEl['Objeto licitación/lote']"><span class="details-line-title">Objeto licitación/lote:</span> {{selectedEl['Objeto licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Fecha del acuerdo licitación/lote']"><span class="details-line-title">Fecha del acuerdo licitación/lote:</span> {{selectedEl['Fecha del acuerdo licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Fecha actualización']"><span class="details-line-title">Fecha actualización:</span> {{selectedEl['Fecha actualización']}}</div>
                    <div class="details-line" v-if="selectedEl['Valor estimado licitación/lote']"><span class="details-line-title">Valor estimado licitación/lote:</span> {{selectedEl['Valor estimado licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Presupuesto base sin impuestos licitación/lote']"><span class="details-line-title">Presupuesto base sin impuestos licitación/lote:</span> {{selectedEl['Presupuesto base sin impuestos licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Presupuesto base con impuestos licitación/lote']"><span class="details-line-title">Presupuesto base con impuestos licitación/lote:</span> {{selectedEl['Presupuesto base con impuestos licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['CPV licitación/lote']"><span class="details-line-title">CPV licitación/lote:</span> {{selectedEl['CPV licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Lugar ejecución licitación/lote']"><span class="details-line-title">Lugar ejecución licitación/lote:</span> {{selectedEl['Lugar ejecución licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Resultado licitación/lote']"><span class="details-line-title">Resultado licitación/lote:</span> {{selectedEl['Resultado licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Número de ofertas recibidas por licitación/lote']"><span class="details-line-title">Número de ofertas recibidas por licitación/lote:</span> {{selectedEl['Número de ofertas recibidas por licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Precio de la oferta más baja por licitación/lote']"><span class="details-line-title">Precio de la oferta más baja por licitación/lote:</span> {{selectedEl['Precio de la oferta más baja por licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Precio de la oferta más alta por licitación/lote']"><span class="details-line-title">Precio de la oferta más alta por licitación/lote:</span> {{selectedEl['Precio de la oferta más alta por licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Se han excluído ofertas por ser anormalmente bajas por licitación/lote']"><span class="details-line-title">Se han excluído ofertas por ser anormalmente bajas por licitación/lote:</span> {{selectedEl['Se han excluído ofertas por ser anormalmente bajas por licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Número del contrato licitación/lote']"><span class="details-line-title">Número del contrato licitación/lote:</span> {{selectedEl['Número del contrato licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Fecha formalización del contrato licitación/lote']"><span class="details-line-title">Fecha formalización del contrato licitación/lote:</span> {{selectedEl['Fecha formalización del contrato licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Fecha entrada en vigor del contrato de licitación/lote']"><span class="details-line-title">Fecha entrada en vigor del contrato de licitación/lote:</span> {{selectedEl['Fecha entrada en vigor del contrato de licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Adjudicatario licitación/lote']"><span class="details-line-title">Adjudicatario licitación/lote:</span> {{selectedEl['Adjudicatario licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Tipo de identificador de adjudicatario por licitación/lote']"><span class="details-line-title">Tipo de identificador de adjudicatario por licitación/lote:</span> {{selectedEl['Tipo de identificador de adjudicatario por licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Identificador Adjudicatario de la licitación/lote']"><span class="details-line-title">Identificador Adjudicatario de la licitación/lote:</span> {{selectedEl['Identificador Adjudicatario de la licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['El adjudicatario es o no PYME de la licitación/lote']"><span class="details-line-title">El adjudicatario es o no PYME de la licitación/lote:</span> {{selectedEl['El adjudicatario es o no PYME de la licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Importe adjudicación sin impuestos licitación/lote']"><span class="details-line-title">Importe adjudicación sin impuestos licitación/lote:</span> {{selectedEl['Importe adjudicación sin impuestos licitación/lote']}}</div>
                    <div class="details-line" v-if="selectedEl['Importe adjudicación con impuestos licitación/lote']"><span class="details-line-title">Importe adjudicación con impuestos licitación/lote:</span> {{selectedEl['Importe adjudicación con impuestos licitación/lote']}}</div>
                    <div v-if="selectedEl.riskIndicatorsArrayStrings && selectedEl.riskIndicatorsArrayStrings.length > 0" class="details-flags-container">
                      <div class="details-flags-title">Indicadores de riesgo</div>
                      <div v-for="flag in selectedEl.riskIndicatorsArrayStrings" class="details-flags-tag" :class="{'red': redFlags.includes(flag), 'yellow': yellowFlags.includes(flag) }">{{flag}}</div>
                    </div>
                    
                    <div v-if="selectedEl.tenderDetails">
                      <hr />
                      <div class="tender-section-title">RELATED TENDER DETAILS</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.Link"><span class="details-line-title"><a :href="selectedEl.tenderDetails.Link" target="_blank">Link licitación</a></span></div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.TenderId"><span class="details-line-title">Número de expediente:</span> {{selectedEl.tenderDetails.TenderId}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.Title"><span class="details-line-title">Objeto del Contrato:</span> {{selectedEl.tenderDetails.Title}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.FirstPubdate"><span class="details-line-title">Primera publicación:</span> {{selectedEl.tenderDetails.FirstPubdate}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.UpdateDate"><span class="details-line-title">Fecha actualización:</span> {{selectedEl.tenderDetails.UpdateDate}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.VigenteAnuladaArchivada"><span class="details-line-title">Vigente/Anulada/Archivada:</span> {{selectedEl.tenderDetails.VigenteAnuladaArchivada}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.Status"><span class="details-line-title">Estado:</span> {{selectedEl.tenderDetails.Status}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.EstimatedContractValue"><span class="details-line-title">Valor estimado del contrato:</span> {{selectedEl.tenderDetails.EstimatedContractValue}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.BaseBudgetWithoutTax"><span class="details-line-title">Presupuesto base sin impuestos:</span> {{selectedEl.tenderDetails.BaseBudgetWithoutTax}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.BaseBudgetWithTax"><span class="details-line-title">Presupuesto base sin impuestos:</span> {{selectedEl.tenderDetails.BaseBudgetWithTax}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.CPV"><span class="details-line-title">CPV:</span> {{selectedEl.tenderDetails.CPV}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.Type"><span class="details-line-title">Tipo de contrato:</span> {{selectedEl.tenderDetails.Type}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.MixedContract"><span class="details-line-title">Contrato mixto:</span> {{selectedEl.tenderDetails.MixedContract}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.Location"><span class="details-line-title">Lugar de ejecución:</span> {{selectedEl.tenderDetails.Location}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.PostalCode"><span class="details-line-title">Código Postal:</span> {{selectedEl.tenderDetails.PostalCode}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.ContractingAuthority"><span class="details-line-title">Órgano de Contratación:</span> {{selectedEl.tenderDetails.ContractingAuthority}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.ContractingAuthorityProfileLink"><span class="details-line-title"><a :href="selectedEl.tenderDetails.ContractingAuthorityProfileLink" target="_blank">Enlace al Perfil de Contratante del OC</a>:</span></div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.AdministrationType"><span class="details-line-title">Tipo de Administración:</span> {{selectedEl.tenderDetails.AdministrationType}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.ProcedureType"><span class="details-line-title">Tipo de procedimiento:</span> {{selectedEl.tenderDetails.ProcedureType}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.ContractingSystem"><span class="details-line-title">Tramitación:</span> {{selectedEl.tenderDetails.ContractingSystem}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.BidPresentationType"><span class="details-line-title">Forma de presentación de la oferta:</span> {{selectedEl.tenderDetails.BidPresentationType}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.BidsSubmissionDate"><span class="details-line-title">Fecha de presentación de ofertas:</span> {{selectedEl.tenderDetails.BidsSubmissionDate}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.ApplicationsToParticipateSubmissionDate"><span class="details-line-title">Fecha de presentación de solicitudes de participacion:</span> {{selectedEl.tenderDetails.ApplicationsToParticipateSubmissionDate}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.Directive"><span class="details-line-title">Directiva de aplicación:</span> {{selectedEl.tenderDetails.Directive}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.SARAUmbral"><span class="details-line-title">Contrato SARA/Umbral:</span> {{selectedEl.tenderDetails.SARAUmbral}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.EUFinancing"><span class="details-line-title">Financiación Europea y fuente:</span> {{selectedEl.tenderDetails.EUFinancing}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.EUFinancingDescription"><span class="details-line-title">Descripción de la financiación europea:</span> {{selectedEl.tenderDetails.EUFinancingDescription}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.ElectronicAuction"><span class="details-line-title">Primera publicación:</span> {{selectedEl.tenderDetails.ElectronicAuction}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.SubcontractingAllowed"><span class="details-line-title">Subcontratación permitida:</span> {{selectedEl.tenderDetails.SubcontractingAllowed}}</div>
                      <div class="details-line" v-if="selectedEl.tenderDetails.SubcontractingAllowedPercent"><span class="details-line-title">Subcontratación permitida porcentaje:</span> {{selectedEl.tenderDetails.SubcontractingAllowedPercent}}</div>
                    </div>
                  </div>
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
              <div class="filter-count">0</div>desde <strong class="total-count">0</strong> Tenders
            </div>
            <div class="footer-input">
              <input type="text" id="search-input" placeholder="BUSCAR">
              <i class="material-icons">search</i>
            </div>
          </div>
        </div>
        <button class="reset-btn"><i class="material-icons">settings_backup_restore</i><span class="reset-btn-text">Reset</span></button>
        <div class="footer-buttons-right">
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
    <script src="static/procurement_results.js?v=9"></script>

 
</body>
</html>