import jquery from 'jquery';
window.jQuery = jquery;
window.$ = jquery;
require( 'datatables.net' )( window, $ )
require( 'datatables.net-dt' )( window, $ )

import underscore from 'underscore';
window.underscore = underscore;
window._ = underscore;

import '../public/vendor/js/popper.min.js'
import '../public/vendor/js/bootstrap.min.js'
import { csv } from 'd3-request'
import { json } from 'd3-request'

import '../public/vendor/css/bootstrap.min.css'
import '../public/vendor/css/dc.css'
import '/scss/main.scss';
import '/scss/about.scss';

import Vue from 'vue';
import Loader from './components/Loader.vue';
import ChartHeader from './components/ChartHeader.vue';


Vue.component('chart-header', ChartHeader);

var vuedata = {
  page: 'dataDictionary',
  datasetsData: [],
  datasets: null,
  redFlags: null
};

new Vue({
  el: '#app',
  data: vuedata,
  methods: {
    getUrlParameter(sParam) {
      var sPageURL = decodeURIComponent(window.location.search.substring(1)),
          sURLVariables = sPageURL.split('&'),
          sParameterName,
          i
      for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=')
        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : sParameterName[1]
        }
      }
    },
    addLinks(text) {
      var urlRegex = /((https?:\/\/|www\.)[^\s<]+)/gi;
      return text.replace(urlRegex, (url) => {
        var href = url;
        // Add protocol if missing (e.g. www.example.com)
        if (!href.match(/^https?:\/\//i)) {
          href = "http://" + href;
        }
        return `<a href="${href}" target="_blank" rel="noopener noreferrer">${url}</a>`;
      });
    }
  },
  mounted () {
  }
});

var randomPar = '';
var randomCharacters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
for ( var i = 0; i < 5; i++ ) {
  randomPar += randomCharacters.charAt(Math.floor(Math.random() * randomCharacters.length));
}

csv('./data/data_dictionaries/datasets.csv?' + randomPar, (err, datasetsData) => {
  csv('./data/data_dictionaries/diputados_bienes_y_rentas_YEAR_csv.csv?' + randomPar, (err, diputados_bienes_y_rentas_YEAR_csv) => {
  csv('./data/data_dictionaries/diputados_list_YEAR_csv.csv?' + randomPar, (err, diputados_list_YEAR_csv) => {
  csv('./data/data_dictionaries/DiputadosActivos_YEAR_json.csv?' + randomPar, (err, DiputadosActivos_YEAR_json) => {
  csv('./data/data_dictionaries/docacteco_YEAR_json.csv?' + randomPar, (err, docacteco_YEAR_json) => {
  csv('./data/data_dictionaries/senators_bienes_y_rentas_YEAR_json.csv?' + randomPar, (err, senators_bienes_y_rentas_YEAR_json) => {
  csv('./data/data_dictionaries/senators_intereses_economicos_YEAR_json.csv?' + randomPar, (err, senators_intereses_economicos_YEAR_json) => {
  csv('./data/data_dictionaries/senators_list_YEAR_csv.csv?' + randomPar, (err, senators_list_YEAR_csv) => {
  csv('./data/data_dictionaries/senators_list_2020_csv.csv?' + randomPar, (err, senators_list_2020_csv) => {

    var datasets = datasetsData;
    //vuedata.redFlags = redFlags;
    var parametersDatasets = {
      'diputados_bienes_y_rentas_YEAR_csv': diputados_bienes_y_rentas_YEAR_csv,
      'diputados_list_YEAR_csv': diputados_list_YEAR_csv,
      'DiputadosActivos_YEAR_json': DiputadosActivos_YEAR_json,
      'docacteco_YEAR_json': docacteco_YEAR_json,
      'senators_bienes_y_rentas_YEAR_json': senators_bienes_y_rentas_YEAR_json,
      'senators_intereses_economicos_YEAR_json': senators_intereses_economicos_YEAR_json,
      'senators_list_YEAR_csv': senators_list_YEAR_csv,
      'senators_list_2020_csv': senators_list_2020_csv
    }
    _.each(datasets, function (d) {
      var datasetEntry = {
        'dataset_file_name': d.dataset_file_name,
        'dataset_title': d.dataset_title,
        'source': d.source,
        'description': d.description,
        'related_legislation': d.related_legislation,
        'geographical_scope': d.geographical_scope,
        'period_covered': d.period_covered,
        'update_frequency': d.update_frequency,
        'notes_limitations': d.notes_limitations,
        'download_link': d.download_link,
        'dataset_id': d.dataset_id
      };
      if(parametersDatasets[d.dataset_id]) {
        datasetEntry['parameters'] = parametersDatasets[d.dataset_id];
        datasetEntry['parameters_metadata_csv_link'] = './data/data_dictionaries/' + d.dataset_id + '.csv';
      }
      vuedata.datasetsData.push(datasetEntry);
    });

    vuedata.datasets = datasets;

  });
});
});
});
});
});
});
});
});