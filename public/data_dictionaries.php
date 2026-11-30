<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Integrity Watch Spain | Glosario de datos</title>
    <link rel='shortcut icon' type='image/x-icon' href='/favicon.ico' />
    <meta property="og:url" content="https://www.integritywatch.es" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Integrity Watch Spain | Glosario de datos" />
    <meta property="og:description" content="Esta plataforma permite visualizar todos los datos declarados por Diputados y Senadores de la Legislatura XIV en sus declaraciones de bienes y rentas en una única base de datos interactiva." />
    <meta property="og:image" content="https://www.integritywatch.es/images/thumbnail.png" />
    <link rel='shortcut icon' type='image/x-icon' href='/favicon.ico' />
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Quicksand:500" rel="stylesheet">
    <link rel="stylesheet" href="static/data_dictionaries.css?v=5">
</head>
<body>
    <div id="app">   
      <?php include 'header.php' ?>    
      <div class="container">
        <div class="panel-group" id="accordion">
          <!-- BLOCK 1 -->
          <div class="panel panel-default">
            <div class="panel-heading">
              <h1 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">Data dictionary / Glosario de datos</a>
              </h1>
            </div>
            <div id="collapse1" class="panel-collapse collapse in show">
              <div class="panel-body">
                <div class="row">
                  <div class="col-md-6 data-dictionary-intro">
                    <p>The data repository is intended to enhance the transparency, comparability, accessibility, and usability of the datasets made available through the platform. It provides users with detailed methodological information, including descriptions, data sources, definitions, and interpretations of the indicators employed by the platform. In addition, the repository provides downloadable datasets for each year in both JSON and CSV formats.</p>
                  </div>
                  <div class="col-md-6 data-dictionary-intro">
                    <p>El repositorio de datos tiene como objetivo mejorar la transparencia, comparabilidad, accesibilidad y usabilidad de los conjuntos de datos disponibles a través de la plataforma. Asimismo, proporciona a los usuarios información metodológica detallada, que incluye descripciones, fuentes de datos, definiciones e interpretaciones de los indicadores utilizados por la plataforma. Además, el repositorio permite descargar los conjuntos de datos correspondientes a cada año en formatos JSON y CSV.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- DATASET BLOCK -->
          <div class="panel panel-default" v-for="(dataset, index) in datasetsData">
            <div class="panel-heading">
              <h2 class="panel-title dataset-panel-title">
                <a data-toggle="collapse" data-parent="#accordion" :href="'#' + dataset.dataset_id + '_' + index">{{ dataset.dataset_title }} <i>({{ dataset.dataset_file_name }})</i></a>
              </h2>
            </div>
            <div :id="dataset.dataset_id + '_' + index" class="panel-collapse collapse in">
              <div class="panel-body">
                <!-- Dataset main info -->
                <table class="data-dictionary-dataset-table">
                  <tbody>
                    <tr>
                      <td class="td-title">Dataset:</td>
                      <td class="td-left">{{ dataset.dataset_title }}</td>
                    </tr>
                    <tr>
                      <td class="td-title">Source:</td>
                      <td class="td-left" v-html="addLinks(dataset.source)"></td>
                    </tr>
                    <tr>
                      <td class="td-title">Description:</td>
                      <td class="td-left" v-html="addLinks(dataset.description)"></td>
                    </tr>
                    <tr>
                      <td class="td-title">Related legislation:</td>
                      <td class="td-left" v-html="addLinks(dataset.related_legislation)"></td>
                    </tr>
                    <tr>
                      <td class="td-title">Period covered:</td>
                      <td class="td-left">{{ dataset.period_covered }}</td>
                    </tr>
                    <tr>
                      <td class="td-title">Geographical scope:</td>
                      <td class="td-left">{{ dataset.geographical_scope }}</td>
                    </tr>
                    <tr>
                      <td class="td-title">Notes/Limitations:</td>
                      <td class="td-left" v-html="dataset.notes_limitations"></td>
                    </tr>
                    <tr>
                      <td class="td-title">Update frequency:</td>
                      <td class="td-left">{{ dataset.update_frequency }}</td>
                    </tr>
                    <tr>
                      <td class="td-title">Download link:</td>
                      <td class="td-left"><a :href="dataset.download_link" target="_blank">{{ dataset.download_link }}</a></td>
                    </tr>
                  </tbody>
                </table>
                <!-- Dataset parameters table -->
                <div class="parameters-table-title" v-if="dataset.parameters && dataset.parameters.length > 0">Dataset parameters 
                    <a class="parameters-metadata-download-btn" :href="dataset.parameters_metadata_csv_link" target="_blank">download metadata (csv)</a>
                </div>
                <table class="data-dictionary-parameters-table" v-if="dataset.parameters && dataset.parameters.length > 0">
                  <thead>
                    <tr>
                      <th>Parameter</th>
                      <th>Type</th>
                      <th>Description</th>
                      <th>Notes and limitations</th>
                      <th>Source</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="p in dataset.parameters">
                      <td v-if="p.parameter_path">{{ p.parameter_path }}</td><td v-else>{{ p.parameter_name }}</td>
                      <td>{{ p.parameter_type }}</td>
                      <td>{{ p.description }}</td>
                      <td v-html="p.notes_and_limitations"></td>
                      <td v-html="addLinks(p.source)"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    <?php require 'consent_notice.php' ?>
    <script src="static/data_dictionaries.js?v=5"></script>
</body>
</html>