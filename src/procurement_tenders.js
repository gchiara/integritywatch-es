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

import Vue from 'vue';
import Loader from './components/Loader.vue';
import ChartHeader from './components/ChartHeader.vue';


// Data object - is also used by Vue

var vuedata = {
  page: 'procurement',
  loader: true,
  readMore: false,
  showInfo: true,
  showShare: true,
  showAllCharts: true,
  chartMargin: 40,
  dataYearsButtons: ["2026","2025","2024","2023","2022"],
  selectedYear: 2026,
  charts: {
    map: {
      title: 'Lugar de ejecución',
      info: 'Provincias. Haga clic en la provincia que le interese para consultar el número de licitaciones ejecutadas en el año seleccionado.'
    },
    authorities: {
      title: 'Órgano de Contratación (Top 15)',
      info: 'Distribución de licitaciones entre los 15 principales órganos de contratación. Haga clic en un órgano para consultar el número de licitaciones que tiene asociado. '
    },
    contractType: {
      title: 'Tipo de contrato',
      info: 'Distribución de licitaciones según el tipo de contrato. Haga clic en cada categoría para consultar el número de licitaciones correspondiente.'
    },
    procedure: {
      title: 'Tipo de procedimiento',
      info: 'Distribución de licitaciones según el tipo de procedimiento de contratación. Haga clic en cada categoría para consultar el número de licitaciones correspondiente'
    },
    status: {
      title: 'Estado',
      info: 'Distribución de licitaciones según el Estado en el que se encuentren. Haga clic en cada categoría para consultar el número de licitaciones correspondiente. '
    },
    eufinancing: {
      title: 'Financiación Europea',
      info: 'Porcentaje de licitaciones que cuentan con financiación europea.'
    },
    cpv: {
      title: 'CPV (Top 15)',
      info: 'Distribución de las licitaciones según los 15 principales códigos  CPV. Haga clic en cada categoría para consultar el número de licitaciones correspondiente.'
    },
    flags: {
      title: 'Indicadores de riesgo',
      info: 'Distribución de licitaciones que incumplen los indicadores de riesgo. Haga clic en cada indicador para consultar cuantas licitaciones presentan riesgos.'
    },
    flagsNum: {
      title: 'Cantidad de indicadores de riesgo ',
      info: 'Distribución de licitaciones según la cantidad de indicadores de riesgo incumplidos (categorías de 0 a 2). Haga clic en cada categoría para consultar cuántas licitaciones no incumplen ningún indicador, incumplen uno o dos.'
    },
    mainTable: {
      chart: null,
      type: 'table',
      title: 'Licitaciones',
      info: ''
    }
  },
  riskIndicators: {
    "np_ir": "Procedimiento sin publicación o conforme a normas internas",
    "m_pm": "Tipo de procedimiento ausente",
    "st": "Título corto",
    "m_pe": "Órgano de contratación ausente",
    "i_d": "Datos inconsistentes",
    "m_pub": "Fecha de publicación ausente"
  },
  redFlags: [],
  yellowFlags: ["Fecha de publicación ausente", "Datos inconsistentes", "Órgano de contratación ausente", "Título corto", "Tipo de procedimiento ausente", "Procedimiento sin publicación o conforme a normas internas"],
  selectedEl: { "P": "", "Sub": ""},
  modalShowTable: '',
  colors: {
    range: ["#3b95d0", "#4081ae", "#406a95", "#395a75" ],
    default: "#3b95d0",
    red: "#f43461",
    yellow: "#f4ba34",
    grey: "#cccccc",
    flags: {
      "0": "#3b95d0",
      "1": "#f4ba34",
      "2": "#ed861f",
      "3+": "#f43461"
    }
  },
}

//Set vue components and Vue app

Vue.component('chart-header', ChartHeader);
Vue.component('loader', Loader);

new Vue({
  el: '#app',
  data: vuedata,
  methods: {
    //Share
    share: function (platform) {
      if(platform == 'twitter'){
        var thisPage = window.location.href.split('?')[0];
        var shareText = 'Te invitamos a conocer la nueva plataforma donde podrás encontrar todos los datos declarados por los Diputados y Senadores de la Legislatura XV en una única base de datos interactiva gracias a #IntegrityWatchEspaña ' + thisPage;
        var shareURL = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(shareText);
        window.open(shareURL, '_blank');
        return;
      }
      if(platform == 'facebook'){
        var toShareUrl = 'https://integritywatch.es';
        var shareURL = 'https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(toShareUrl);
        window.open(shareURL, '_blank', 'toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250,top=300,left=300');
        return;
      }
    }
  }
});

//Initialize info popovers
$(function () {
  $('[data-toggle="popover"]').popover()
})

//Charts
var charts = {
  map: {
    chart: dc.geoChoroplethChart("#map_chart"),
    type: 'map',
    divId: 'map_chart'
  },
  authorities: {
    chart: dc.rowChart("#authorities_chart"),
    type: 'row',
    divId: 'authorities_chart'
  },
  contractType: {
    chart: dc.rowChart("#contracttype_chart"),
    type: 'row',
    divId: 'contracttype_chart'
  },
  procedure: {
    chart: dc.rowChart("#procedure_chart"),
    type: 'row',
    divId: 'procedure_chart'
  },
  status: {
    chart: dc.rowChart("#status_chart"),
    type: 'row',
    divId: 'status_chart'
  },
  eufinancing: {
    chart: dc.pieChart("#eufinancing_chart"),
    type: 'pie',
    divId: 'eufinancing_chart'
  },
  cpv: {
    chart: dc.rowChart("#cpv_chart"),
    type: 'row',
    divId: 'cpv_chart'
  },
  flags: {
    chart: dc.rowChart("#flags_chart"),
    type: 'row',
    divId: 'flags_chart'
  },
  flagsNum: {
    chart: dc.pieChart("#flagsnum_chart"),
    type: 'pie',
    divId: 'flagsnum_chart'
  },
  mainTable: {
    chart: null,
    type: 'table',
    divId: 'dc-data-table'
  }
}

//Functions for responsivness
var recalcWidth = function(divId) {
  return document.getElementById(divId).offsetWidth - vuedata.chartMargin;
};
var recalcCharsLength = function(width) {
  return parseInt(width / 8.5);
};
var calcPieSize = function(divId) {
  var newWidth = recalcWidth(divId);
  var sizes = {
    'width': newWidth,
    'height': 0,
    'radius': 0,
    'innerRadius': 0,
    'cy': 0,
    'legendY': 0
  }
  if(newWidth < 300) { 
    sizes.height = newWidth + 170;
    sizes.radius = (newWidth)/2;
    sizes.innerRadius = (newWidth)/4;
    sizes.cy = (newWidth)/2;
    sizes.legendY = (newWidth) + 30;
  } else {
    sizes.height = newWidth*0.75 + 170;
    sizes.radius = (newWidth*0.75)/2;
    sizes.innerRadius = (newWidth*0.75)/4;
    sizes.cy = (newWidth*0.75)/2;
    sizes.legendY = (newWidth*0.75) + 30;
  }
  return sizes;
};
var resizeGraphs = function() {
  for (var c in charts) {
    var sizes = calcPieSize(charts[c].divId);
    var newWidth = recalcWidth(charts[c].divId);
    var charsLength = recalcCharsLength(newWidth);
    if(charts[c].type == 'map') {
      if(window.innerWidth <= 768) {
        var newProjection = d3.geoMercator()
        .center([-3,38])
        .scale(newWidth*3)
        .translate([newWidth/2, newWidth/2]);
        //.translate([newWidth/2, 300]);
        charts[c].chart.height(480);
      } if(window.innerWidth >= 1320) {
        var newProjection = d3.geoMercator()
        .center([-3,38])
        .scale(newWidth*3)
        .translate([newWidth/2, 300]);
      } else {
        var newProjection = d3.geoMercator()
        .center([-3,38])
        .scale(newWidth*3)
        .translate([newWidth/2, newWidth/2]);
        //charts[c].chart.height(600);
      }
      charts[c].chart.width(newWidth);
      charts[c].chart.projection(newProjection);
      charts[c].chart.redraw();
    } else if(charts[c].type == 'row'){
      charts[c].chart.width(newWidth);
      charts[c].chart.label(function (d) {
        var thisKey = d.key;
        if(thisKey.indexOf('###') > -1){
          thisKey = thisKey.split('###')[0];
        }
        if(thisKey.length > charsLength){
          return thisKey.substring(0,charsLength) + '...';
        }
        return thisKey;
      })
      charts[c].chart.redraw();
    } else if(charts[c].type == 'bar') {
      charts[c].chart.width(newWidth);
      charts[c].chart.rescale();
      charts[c].chart.redraw();
    } else if(charts[c].type == 'pie') {
      var legendMaxChars = 40;
      if(sizes.width > 425) {
        legendMaxChars = 70;
      }
      charts[c].chart
        .width(sizes.width)
        .height(sizes.height)
        .cy(sizes.cy)
        .innerRadius(sizes.innerRadius)
        .radius(sizes.radius)
        .legend(dc.legend().x(0).y(sizes.legendY).gap(10).autoItemWidth(true).horizontal(true).legendWidth(sizes.width).legendText(function(d) { 
          var thisKey = d.name;
          if(thisKey == 'Others') {
            thisKey = 'Sonstige';
          }
          if(thisKey.length > legendMaxChars){
            return thisKey.substring(0,legendMaxChars) + '...';
          }
          return thisKey;
        }));
      charts[c].chart.redraw();
    } else if(charts[c].type == 'cloud') {
      charts[c].chart.redraw();
    }
  }
};

//Add commas to thousands
function addcommas(x){
  if(parseInt(x)){
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }
  return x;
}

//Custom date order for dataTables
var dmy = d3.timeParse("%d/%m/%Y");
jQuery.extend( jQuery.fn.dataTableExt.oSort, {
  "date-pre": function (date) {
    return dmy(date);
  },
  "date-asc": function ( a, b ) {
      return ((a < b) ? -1 : ((a > b) ? 1 : 0));
  },
  "date-desc": function ( a, b ) {
      return ((a < b) ? 1 : ((a > b) ? -1 : 0));
  }
});

//Custom ordering for floats with text
jQuery.extend( jQuery.fn.dataTableExt.oSort, {
  "flags-pre": function (a) {
    return (a.match(/<img/g) || []).length;;
  },
  "flags-asc": function (a, b) {
    return ((a < b) ? -1 : ((a > b) ? 1 : 0));
  },
  "flags-desc": function (a, b) {
      return ((a < b) ? 1 : ((a > b) ? -1 : 0));
  }
});

//Get URL parameters
function getUrlParameter(name, url) {
  if (!url) url = window.location.href;
  name = name.replace(/[\[\]]/g, "\\$&");
  var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
    results = regex.exec(url);
  if (!results) return null;
  if (!results[2]) return "";
  return decodeURIComponent(results[2].replace(/\+/g, " "));
}

var urlYearParam = getUrlParameter("y");
if (urlYearParam && urlYearParam.length == 4) {
  vuedata.selectedYear = urlYearParam;
}

//Generate random parameter for dynamic dataset loading (to avoid caching)
var randomPar = '';
var randomCharacters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
for ( var i = 0; i < 5; i++ ) {
  randomPar += randomCharacters.charAt(Math.floor(Math.random() * randomCharacters.length));
}

var datasetUrl = './data/procurement/2026_tenders.csv?';
//Get year dataset if year is selected
if (vuedata.selectedYear !== "" && vuedata.dataYearsButtons.indexOf(vuedata.selectedYear) > -1) {
  datasetUrl = './data/procurement/'+vuedata.selectedYear+'_tenders.csv?';
}

//Load data and generate charts
csv(datasetUrl + randomPar, (err, tenders) => {
  csv('./data/procurement/cpv_codes.csv?' + randomPar, (err, cpv) => {
    var cpvCodes = {};
    _.each(cpv, function (c) {
      cpvCodes[c.CODE.split('-')[0]] = c.ES;
    });
    vuedata.cpvCodes = cpvCodes;
    _.each(tenders, function (d) {
      d.Nuts3Code = d['Lugar de ejecución'].split('-')[0].trim();
      d.cpvArray = d['CPV'].split(';');
      d.cpvArrayStrings = [];
      _.each(d.cpvArray, function (c) {
        if(vuedata.cpvCodes[c]) {
          d.cpvArrayStrings.push(vuedata.cpvCodes[c]);
        }
      });
      d.euFinancing = d['Financiación Europea y fuente'].split(' - ')[0];
      //Risk Indicators
      d.riskIndicatorsArray = d.RiskIndicators.split(',')
      d.riskIndicatorsArrayStrings = [];
      _.each(d.riskIndicatorsArray, function (f) {
        if(vuedata.riskIndicators[f]) {
          d.riskIndicatorsArrayStrings.push(vuedata.riskIndicators[f]);
        }
      });
    });

    //Set dc main vars. The second crossfilter is used to handle the travels stacked bar chart.
    var ndx = crossfilter(tenders);
    var searchDimension = ndx.dimension(function (d) {
        var entryString = d['Número de expediente'] + ' ' + d['Objeto del Contrato'];
        return entryString.toLowerCase();
    });

    //MAP CHART
    var currentTransform = d3.zoomIdentity;
    var zoom = null;
    var createMapChart = function() {
      json('./data/NUTS_RG_10M_2024_4326_cleaned.json', (err, jsonmap) => {
        var chart = charts.map.chart;
        var width = recalcWidth(charts.map.divId);
        var height = 600;
        var mapDimension = ndx.dimension(function (d) {
          return d.Nuts3Code;
        });
        var group = mapDimension.group().reduceSum(function (d) { return 1; });
        var regions = jsonmap.features;
        var scale = width*3;
        var translate = [width/2, height/2];
        if(window.innerWidth <= 678) {
          scale = width*3;
          translate = [width/2, height/2];
        }
        var projection = d3.geoMercator()
          .center([-3,38])
          .scale(scale)
          .translate(translate);
        var centered;
        function clicked(d) {
        }
        chart
          .width(width)
          .height(height)
          .dimension(mapDimension)
          .group(group)
          .projection(projection)
          .colors(d3.scaleLinear().domain([10,50,100,200,500,1000,2000,5000,10000,30000]).range(["#BDE5F8", "#97D7F4", "#5CC1ED", "#33B2E8", "#009fe2", "#0079ca", "#005db5", "#014aa5","#013B84","#06254d"]))
          .colorCalculator(function (d) { return !d || d == 0 ? '#ccc' : chart.colors()(d);})
          .overlayGeoJson(jsonmap.features, "region", function (d) {
              return d.properties.NUTS_ID;
          })
          .title(function (d) {
            return  _.find(regions, function (m) {return m.properties.NUTS_ID==d.key}).properties.NUTS_NAME + ' (' + d.key + ')' + ': ' + d.value + ' tenders';
          });
        chart.render();
        chart.on("renderlet", function(chart) {
          var svg = chart.svg();
          var g = svg.select("g.layer0");
          g.attr("transform", currentTransform);
        });
      });
    }

    //CHART 2 - Órgano de Contratación
    var createAuthoritiesChart = function() {
      var chart = charts.authorities.chart;
      var dimension = ndx.dimension(function (d) {
        return d['Órgano de Contratación'];
      }, false);
      var group = dimension.group().reduceSum(function (d) {
        return 1;
      });
      var filteredGroup = (function(source_group) {
        return {
          all: function() {
            return source_group.top(15).filter(function(d) {
              return (d.value != 0);
            });
          }
        };
      })(group);
      var width = recalcWidth(charts.authorities.divId);
      var charsLength = recalcCharsLength(width);
      chart
        .width(width)
        .height(420)
        .margins({top: 0, left: 0, right: 0, bottom: 20})
        .group(filteredGroup)
        .dimension(dimension)
        .colorCalculator(function(d, i) {
          return vuedata.colors.default;
        })
        .label(function (d) {
            if(d.key.length > charsLength){
              return d.key.substring(0,charsLength) + '...';
            }
            return d.key;
        })
        .title(function (d) {
            return d.key + ': ' + d.value + ' tenders';
        })
        .elasticX(true)
        .xAxis().ticks(4);
      chart.render();
    }

    //CHART 3 - Tipo de contrato
    var createContractTypeChart = function() {
      var chart = charts.contractType.chart;
      var dimension = ndx.dimension(function (d) {
        return d['Tipo de contrato'];
      }, false);
      var group = dimension.group().reduceSum(function (d) {
        return 1;
      });
      var filteredGroup = (function(source_group) {
        return {
          all: function() {
            return source_group.top(15).filter(function(d) {
              return (d.value != 0);
            });
          }
        };
      })(group);
      var width = recalcWidth(charts.contractType.divId);
      var charsLength = recalcCharsLength(width);
      chart
        .width(width)
        .height(420)
        .margins({top: 0, left: 0, right: 0, bottom: 20})
        .group(filteredGroup)
        .dimension(dimension)
        .colorCalculator(function(d, i) {
          return vuedata.colors.default;
        })
        .label(function (d) {
            if(d.key.length > charsLength){
              return d.key.substring(0,charsLength) + '...';
            }
            return d.key;
        })
        .title(function (d) {
            return d.key + ': ' + d.value + ' tenders';
        })
        .elasticX(true)
        .xAxis().ticks(4);
      chart.render();
    }

    //CHART 4 - Tipo de procedimiento
    var createProcedureChart = function() {
      var chart = charts.procedure.chart;
      var dimension = ndx.dimension(function (d) {
        return d['Tipo de procedimiento'];
      }, false);
      var group = dimension.group().reduceSum(function (d) {
        return 1;
      });
      var filteredGroup = (function(source_group) {
        return {
          all: function() {
            return source_group.top(15).filter(function(d) {
              return (d.value != 0);
            });
          }
        };
      })(group);
      var width = recalcWidth(charts.procedure.divId);
      var charsLength = recalcCharsLength(width);
      chart
        .width(width)
        .height(420)
        .margins({top: 0, left: 0, right: 0, bottom: 20})
        .group(filteredGroup)
        .dimension(dimension)
        .colorCalculator(function(d, i) {
          return vuedata.colors.default;
        })
        .label(function (d) {
            if(d.key.length > charsLength){
              return d.key.substring(0,charsLength) + '...';
            }
            return d.key;
        })
        .title(function (d) {
            return d.key + ': ' + d.value + ' tenders';
        })
        .elasticX(true)
        .xAxis().ticks(4);
      chart.render();
    }

    //CHART 5 - Estado
    var createStatusChart = function() {
      var chart = charts.status.chart;
      var dimension = ndx.dimension(function (d) {
        return d['Estado'];
      }, false);
      var group = dimension.group().reduceSum(function (d) {
        return 1;
      });
      var filteredGroup = (function(source_group) {
        return {
          all: function() {
            return source_group.top(15).filter(function(d) {
              return (d.value != 0);
            });
          }
        };
      })(group);
      var width = recalcWidth(charts.status.divId);
      var charsLength = recalcCharsLength(width);
      chart
        .width(width)
        .height(320)
        .margins({top: 0, left: 0, right: 0, bottom: 20})
        .group(filteredGroup)
        .dimension(dimension)
        .colorCalculator(function(d, i) {
          return vuedata.colors.default;
        })
        .label(function (d) {
            if(d.key.length > charsLength){
              return d.key.substring(0,charsLength) + '...';
            }
            return d.key;
        })
        .title(function (d) {
            return d.key + ': ' + d.value + ' tenders';
        })
        .elasticX(true)
        .xAxis().ticks(4);
      chart.render();
    }

    //CHART 6 - Estado
    var createEUFinancingChart = function() {
      var chart = charts.eufinancing.chart;
      var dimension = ndx.dimension(function (d) {
        return d.euFinancing;
      });
      var group = dimension.group().reduceSum(function (d) { return 1; });
      var sizes = calcPieSize(charts.eufinancing.divId);
      var legendMaxChars = 40;
      if(sizes.width > 425) {
        legendMaxChars = 70;
      }
      chart
        .width(sizes.width)
        .height(sizes.height)
        .cy(sizes.cy)
        .innerRadius(sizes.innerRadius)
        .radius(sizes.radius)
        .cap(7)
        .legend(dc.legend().x(0).y(sizes.legendY).gap(10).autoItemWidth(true).horizontal(true).legendWidth(sizes.width).legendText(function(d) { 
          var thisKey = d.name;
          if(thisKey == 'Others') {
            thisKey = 'Otros';
          }
          if(thisKey.length > legendMaxChars){
            return thisKey.substring(0,legendMaxChars) + '...';
          }
          return thisKey;
        }))
        .title(function(d){
          if(d.key == 'Others') {
            return 'Otros : ' + d.value;
          }
          return d.key + ': ' + d.value;
        })
        .dimension(dimension)
        //.ordinalColors(vuedata.colors.range)
        .group(group)
        .colorCalculator(function(d, i) {
          if(d.key == 'No') { return '#ccc'; }
          return vuedata.colors.default;
        });
      chart.render();
    }

    //CHART 7 - Top CPV
    var createCpvChart = function() {
      var chart = charts.cpv.chart;
      var dimension = ndx.dimension(function (d) {
        return d.cpvArrayStrings;
      }, true);
      var group = dimension.group().reduceSum(function (d) {
        return 1;
      });
      var filteredGroup = (function(source_group) {
        return {
          all: function() {
            return source_group.top(15).filter(function(d) {
              return (d.value != 0);
            });
          }
        };
      })(group);
      var width = recalcWidth(charts.cpv.divId);
      var charsLength = recalcCharsLength(width);
      chart
        .width(width)
        .height(420)
        .margins({top: 0, left: 0, right: 0, bottom: 20})
        .group(filteredGroup)
        .dimension(dimension)
        .colorCalculator(function(d, i) {
          return vuedata.colors.default;
        })
        .label(function (d) {
            if(d.key.length > charsLength){
              return d.key.substring(0,charsLength) + '...';
            }
            return d.key;
        })
        .title(function (d) {
            return d.key + ': ' + d.value + ' tenders';
        })
        .elasticX(true)
        .xAxis().ticks(4);
      chart.render();
    }

    //CHART 8 - Risk Indicators
    var createFlagsChart = function() {
      var chart = charts.flags.chart;
      var dimension = ndx.dimension(function (d) {
        return d.riskIndicatorsArrayStrings;
      }, true);
      var group = dimension.group().reduceSum(function (d) {
        return 1;
      });
      var filteredGroup = (function(source_group) {
        return {
          all: function() {
            return source_group.top(15).filter(function(d) {
              return (d.value != 0);
            });
          }
        };
      })(group);
      var width = recalcWidth(charts.flags.divId);
      var charsLength = recalcCharsLength(width);
      chart
        .width(width)
        .height(320)
        .margins({top: 0, left: 0, right: 0, bottom: 20})
        .gap(15)
        .group(filteredGroup)
        .dimension(dimension)
        .colorCalculator(function(d, i) {
          if(vuedata.redFlags.includes(d.key)) { return vuedata.colors.red; }
          if(vuedata.yellowFlags.includes(d.key)) { return vuedata.colors.yellow; }
          return vuedata.colors.default;
        })
        .label(function (d) {
            if(d.key.length > charsLength){
              return d.key.substring(0,charsLength) + '...';
            }
            return d.key;
        })
        .title(function (d) {
            return d.key + ': ' + d.value + ' tenders';
        })
        .elasticX(true)
        .xAxis().ticks(4);
      chart.render();
    }

    //CHART 9 - Flags Number
    var createFlagsNumChart = function() {
      var chart = charts.flagsNum.chart;
      var dimension = ndx.dimension(function (d) {
        if(d.riskIndicatorsArrayStrings.length == 0) { return '0'; }
        if(d.riskIndicatorsArrayStrings.length == 1) { return '1'; }
        if(d.riskIndicatorsArrayStrings.length == 2) { return '2'; }
        if(d.riskIndicatorsArrayStrings.length >= 3) { return '3+'; }
        return d.riskIndicatorsArrayStrings.length;
      });
      var group = dimension.group().reduceSum(function (d) { return 1; });
      var sizes = calcPieSize(charts.flagsNum.divId);
      var legendMaxChars = 40;
      if(sizes.width > 425) {
        legendMaxChars = 70;
      }
      var order = ['0','1','2','3+'];
      chart
        .width(sizes.width)
        .height(sizes.height)
        .cy(sizes.cy)
        .innerRadius(sizes.innerRadius)
        .radius(sizes.radius)
        .cap(8)
        .ordering(function(d) {return order.indexOf(d.key)})
        .legend(dc.legend().x(0).y(sizes.legendY).gap(10).autoItemWidth(true).horizontal(true).legendWidth(sizes.width).legendText(function(d) { 
          var thisKey = d.name;
          if(thisKey == 'Others') {
            thisKey = 'Otros';
          }
          if(thisKey.length > legendMaxChars){
            return thisKey.substring(0,legendMaxChars) + '...';
          }
          return thisKey;
        }))
        .title(function(d){
          if(d.key == 'Others') {
            return 'Otros : ' + d.value;
          }
          return d.key + ': ' + d.value;
        })
        .dimension(dimension)
        //.ordinalColors(vuedata.colors.range)
        .colorCalculator(function(d, i) {
          return vuedata.colors.flags[d.key];
        })
        .group(group);
      chart.render();
    }
    
    //TABLE
    var createTable = function() {
      var count=0;
      charts.mainTable.chart = $("#dc-data-table").dataTable({
        "language": {
          "info": "Mostrando _START_ a _END_ de _TOTAL_ elementos",
          "lengthMenu": "Mostrar _MENU_ elementos",
          "paginate": {
            "first":      "First",
            "last":       "Last",
            "next":       "Siguiente",
            "previous":   "Anterior"
          },
          "infoEmpty": "No entries to show"
        },
        "columnDefs": [
          {
            "searchable": false,
            "orderable": false,
            "targets": 0,   
            data: function ( row, type, val, meta ) {
              return count;
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 1,
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Número de expediente'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 2,
            "type":"date",
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Primera publicación'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 3,
            "type":"date",
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Fecha actualización'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 4,
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Objeto del Contrato'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 5,
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Valor estimado del contrato'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 6,
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Órgano de Contratación'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 7,
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Tipo de contrato'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 8,
            "defaultContent":"N/D",
            "data": function(d) {
              return d['Tipo de procedimiento'];
            }
          },
          {
            "searchable": false,
            "orderable": true,
            "targets": 9,
            "type": "flags",
            "class": "center",
            "defaultContent":"N/D",
            "data": function(d) {
              if(!d.riskIndicatorsArrayStrings || d.riskIndicatorsArrayStrings.length == 0) {
                return '/';
              }
              var flagsOutput = "";
              _.each(d.riskIndicatorsArrayStrings, function (flag) {
                if(vuedata.redFlags.includes(flag)) {
                  flagsOutput += "<img src='./images/redflag.png' class='redflag-img' />";
                } else {
                  flagsOutput += "<img src='./images/yellowflag.png' class='redflag-img' />";
                }
              });
              return flagsOutput;
            }
          }
        ],
        "iDisplayLength" : 25,
        "bPaginate": true,
        "bLengthChange": true,
        "bFilter": false,
        "order": [[ 2, "asc" ]],
        "bSort": true,
        "bInfo": true,
        "bAutoWidth": false,
        "bDeferRender": true,
        "aaData": searchDimension.top(Infinity),
        "bDestroy": true,
      });
      var datatable = charts.mainTable.chart;
      datatable.on( 'draw.dt', function () {
        var PageInfo = $('#dc-data-table').DataTable().page.info();
          datatable.DataTable().column(0, { page: 'current' }).nodes().each( function (cell, i) {
              cell.innerHTML = i + 1 + PageInfo.start;
          });
        });
        datatable.DataTable().draw();

      $('#dc-data-table tbody').on('click', 'tr', function () {
        var data = datatable.DataTable().row( this ).data();
        $('#detailsModal').modal({keyboard: true});
        json('./data/procurement/tenders_single_jsons/'+data['Identificador']+'.json?'+randomPar, (err, tenderDetails) => {
          data.tenderDetails = tenderDetails;
          vuedata.selectedEl = data;
          //console.log(vuedata.selectedEl);
          $('#detailsModal').modal();
        });
      });
    }
    //REFRESH TABLE
    function RefreshTable() {
      dc.events.trigger(function () {
        var alldata = searchDimension.top(Infinity);
        charts.mainTable.chart.fnClearTable();
        charts.mainTable.chart.fnAddData(alldata);
        charts.mainTable.chart.fnDraw();
      });
    }

    //SEARCH INPUT FUNCTIONALITY
    var typingTimer;
    var doneTypingInterval = 1000;
    var $input = $("#search-input");
    $input.on('keyup', function () {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(doneTyping, doneTypingInterval);
    });
    $input.on('keydown', function () {
      clearTimeout(typingTimer);
    });
    function doneTyping () {
      var s = $input.val().toLowerCase();
      searchDimension.filter(function(d) { 
        return d.indexOf(s) !== -1;
      });
      throttle();
      var throttleTimer;
      function throttle() {
        window.clearTimeout(throttleTimer);
        throttleTimer = window.setTimeout(function() {
            dc.redrawAll();
            RefreshTable();
        }, 250);
      }
    }


    //Reset charts
    var resetGraphs = function() {
      for (var c in charts) {
        if(charts[c].type !== 'table' && charts[c].chart.hasFilter()){
          charts[c].chart.filterAll();
        }
      }
      searchDimension.filter(null);
      $('#search-input').val('');
      dc.redrawAll();
      RefreshTable();
      $('#canaries').removeClass('active');
    }
    $('.reset-btn').click(function(){
      resetGraphs();
    })
    
    //Render charts
    createMapChart();
    createAuthoritiesChart();
    createContractTypeChart();
    createProcedureChart();
    createStatusChart();
    createEUFinancingChart();
    createCpvChart();
    createFlagsChart();
    createFlagsNumChart();
    createTable();

    $('.dataTables_wrapper').append($('.dataTables_length'));

    //Hide loader
    vuedata.loader = false;

    //Toggle last charts functionality and fix for responsiveness
    vuedata.showAllCharts = false;
    $('#charts-toggle-btn').click(function(){
      if(vuedata.showAllCharts){
        resizeGraphs();
      }
    })

    //COUNTERS
    //Main counter
    var all = ndx.groupAll();
    var counter = dc.dataCount('.dc-data-count')
      .dimension(ndx)
      .group(all);
    counter.render();
    //Update datatables
    counter.on("renderlet.resetall", function(c) {
      RefreshTable();
    });
    
    //Show disclaimer modal
    //$('#disclaimerModal').modal();

    //Window resize function
    window.onresize = function(event) {
      resizeGraphs();
    };
  })
})
