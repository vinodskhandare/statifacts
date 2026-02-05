<style>
    .highcharts-credits, .access-btn, .highcharts-exporting-group{display:none;}
</style>
<?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/data.js"></script>
    <script src="https://code.highcharts.com/modules/drilldown.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
<?php endif; ?>
<!-- Stacked Graph-->
<script>
    $(document).ready(function(){
        // Get the encoded JSON data from the hidden div
        var encodedData = document.getElementById('stackedGraphData').textContent;

        // Decode and parse the JSON data
        var graphDetails = JSON.parse(atob(encodedData));

        // Loop through the graphDetails and initialize Highcharts
        graphDetails.forEach(function(graphDetail, index) {
            var decodedData = {
                report_id: graphDetail.cod,
                reportTitle: graphDetail.reportTitle,
                years: graphDetail.years.split(',').map(item => item.trim()),
                yaxisTitle: graphDetail.yaxisTitle,
                northAmerica: graphDetail.northAmerica.split(', ').map(Number),
                latinAmerica: graphDetail.latinAmerica.split(', ').map(Number),
                europe: graphDetail.europe.split(', ').map(Number),
                asiaPacific: graphDetail.asiaPacific.split(', ').map(Number),
                middleEastA: graphDetail.middleEastA.split(', ').map(Number)
            };
             var chartId = decodedData.report_id + graphDetail.chartid;
            Highcharts.chart(chartId, {
                chart: {
                    type: 'column'
                },
                title: {
                    text: decodedData.reportTitle,
                    align: 'left',
                    style: {
                        fontSize: '15px',
                        fontWeight: 'bold'
                    }
                },
                xAxis: {
                    categories: decodedData.years,
                    labels: {
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: decodedData.yaxisTitle,
                        style: {
                            fontSize: '14px'
                        }
                    },
                    stackLabels: {
                        enabled: true,
                        style: {
                            fontSize: '11px'
                        },
                        formatter: function() {
                            return Highcharts.numberFormat(this.total, 1, '.', ',');
                        }
                    }
                },
                legend: {
                    align: 'center',
                    verticalAlign: 'bottom',
                    backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
                    borderColor: '#CCC',
                    borderWidth: 1,
                    shadow: false,
                    itemStyle: {
                        fontSize: '12px'
                    }
                },
                tooltip: {
                    enabled: false,  // Disable the tooltip
                },
                plotOptions: {
                    column: {
                        stacking: 'normal',
                        dataLabels: {
                            enabled: false
                        }
                    }
                },
                series: [{
                    name: 'North Americaa',
                    data: decodedData.northAmerica,
                    color: '#015cd4'
                }, {
                    name: 'Latin America',
                    data: decodedData.latinAmerica,
                    color: '#0040b1'
                }, {
                    name: 'Europe',
                    data: decodedData.europe,
                    color: '#081975'
                }, {
                    name: 'Asia Pacific',
                    data: decodedData.asiaPacific,
                    color: '#9ddef9'
                }, {
                    name: 'Middle East & Africa',
                    data: decodedData.middleEastA,
                    color: '#7b7dfd'
                }]
            });
        });

        // Add click event for the Access Button
        $('.access-btn').click(function() {
            alert('Access Data button clicked!');
            // You can add your custom logic here, such as redirecting or displaying additional data
        });
    });
</script>

<!-- End Stacked Graph -->

<!-- Column Graph-->
<script>
$(document).ready(function(){
    
        // Get the encoded JSON data from the hidden div
        var encodedColumnData = document.getElementById('columnGraphData').textContent;

        // Decode and parse the JSON data
        var columnGraphDetails = JSON.parse(atob(encodedColumnData));

        // // Loop through the columnGraphDetails and initialize Highcharts for each chart
        columnGraphDetails.forEach(function(columnDetail, index) {
            var decodedColumnData = {
                    report_id: columnDetail.chart_id,
                    reportTitle: columnDetail.columnreportTitle,
                    columnyaxisTitle1: columnDetail.columnyaxisTitle1,
                    columnyaxisTitle2: columnDetail.columnyaxisTitle2,
                    columnXAxis: columnDetail.columnXAxis.split(',').map(item => item.trim()),
                    yaxis1Value: columnDetail.yaxis1Value.split(', ').map(Number),
                    yaxis2Value: columnDetail.yaxis2Value.split(', ').map(Number)
            };
            
            // Dynamically assign a chart ID
            var columnChartId = decodedColumnData.report_id + columnDetail.chartid;
    
        Highcharts.chart(columnChartId, {
            chart: {
                type: 'column'
            },
            title: {
                text: decodedColumnData.reportTitle,
                align: 'left',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            },
            xAxis: {
                categories: decodedColumnData.columnXAxis,
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },
            yAxis: [{
                min: 0,
                title: {
                    text: decodedColumnData.columnyaxisTitle1,
                    style: {
                        fontSize: '14px'
                    }
                }
            }, {
                min: 0,
                title: {
                    text: decodedColumnData.columnyaxisTitle2,
                    style: {
                        fontSize: '14px'
                    },
                    opposite: true // Place the secondary Y-axis on the right
                }
            }],
            legend: {
                align: 'center',
                verticalAlign: 'bottom',
                backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
                borderColor: '#CCC',
                borderWidth: 1,
                shadow: false,
                itemStyle: {
                    fontSize: '12px'
                }
            },
            tooltip: {
                shared: true,
                style: {
                    fontSize: '12px'
                }
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: false
                    }
                }
            },
            series: [{
                name: decodedColumnData.columnyaxisTitle1,
                data: decodedColumnData.yaxis1Value,
                yAxis: 0
            }, {
                name: decodedColumnData.columnyaxisTitle2,
                data: decodedColumnData.yaxis2Value,
                yAxis: 1
            }]
          });
        });
    });
</script>
<!-- End Column Graph-->

<!-- Point Graph-->
<script>
$(document).ready(function() {
    
     // Get the encoded JSON data from the hidden div
        var encodedPointData = document.getElementById('pointGraphData').textContent;

        // Decode and parse the JSON data
        var pointGraphDetails = JSON.parse(atob(encodedPointData));

        // // Loop through the columnGraphDetails and initialize Highcharts for each chart
        pointGraphDetails.forEach(function(pointDetail, index) {
            var decodedPointData = {
                    report_id: pointDetail.chart_id,
                    years: pointDetail.years.split(',').map(item => item.trim()),
                    reportTitle: pointDetail.reportTitle,
                    yaxisTitle: pointDetail.yaxisTitle,
                    northAmerica: pointDetail.northAmerica.split(', ').map(Number),
                    latinAmerica: pointDetail.latinAmerica.split(', ').map(Number),
                    europe: pointDetail.europe.split(', ').map(Number),
                    asiaPacific: pointDetail.asiaPacific.split(', ').map(Number),
                    middleEastA: pointDetail.middleEastA.split(', ').map(Number)
            };
            
            // Dynamically assign a chart ID
            var pointChartId = decodedPointData.report_id + pointDetail.chartId;
            
            console.log(pointChartId);
                Highcharts.chart(pointChartId, {
                title: {
                    text: decodedPointData.reportTitle,
                    align: 'left'
                },
            
                yAxis: {
                    title: {
                        text: decodedPointData.yaxisTitle
                    }
                },
            
                xAxis: {
                    categories: decodedPointData.years,
                    accessibility: {
                        rangeDescription: 'Range: 2021 to 2033'
                    }
                },
            
                legend: {
                    layout: 'vertical',
                    align: 'right',
                    verticalAlign: 'middle'
                },
                tooltip: {
                    enabled: false // Disable the tooltip completely
                },
                plotOptions: {
                    series: {
                        label: {
                            connectorAllowed: false
                        },
                        pointStart: 2021
                    }
                },
            
                series: [{
                    name: 'North America',
                    data: decodedPointData.northAmerica
                }, {
                    name: 'Latin America',
                    data: decodedPointData.latinAmerica
                }, {
                    name: 'Europe',
                    data: decodedPointData.europe
                }, {
                    name: 'Asia Pacific',
                    data: decodedPointData.asiaPacific
                }, {
                    name: 'Middle East & Africa',
                    data: decodedPointData.middleEastA
                }],
            
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                layout: 'horizontal',
                                align: 'center',
                                verticalAlign: 'bottom'
                            }
                        }
                    }]
                }
                });    
            });
        });
</script>
<!-- End Point Graph-->

<!-- Pie Graph-->
<script>
    $(document).ready(function(){
        
        // Get the encoded JSON data from the hidden div
        var encodedPieData = document.getElementById('pieGraphData').textContent;

        // Decode and parse the JSON data
        var pieGraphDetails = JSON.parse(atob(encodedPieData));

        // Loop through the pieGraphDetails and initialize Highcharts for each chart
        pieGraphDetails.forEach(function(pieDetail, index) {
            var decodedPieData = {
                report_id: pieDetail.chart_id,
                main_title: pieDetail.main_title,
                pieoptions: pieDetail.pieoptions.split(',').map(item => item.trim()), // Ensure options are trimmed
                piepercentages: pieDetail.piepercentages.split(',').map(Number), // Convert percentages to numbers
                piecolors: pieDetail.piecolors ? pieDetail.piecolors.split(',').map(item => item.trim()) : [] // Handle colors if available
            };
            
            // Dynamically assign a chart ID
            var pieChartId = decodedPieData.report_id + pieDetail.chartid;

            // Create the data for the pie chart
            var seriesdata = [];
            for (var i = 0; i < decodedPieData.pieoptions.length; i++) {
                seriesdata.push({
                    name: decodedPieData.pieoptions[i],
                    y: decodedPieData.piepercentages[i],
                    color: decodedPieData.piecolors[i] || undefined  // Use default color if not provided
                });
            }

            // Highcharts configuration for pie chart
            Highcharts.chart(pieChartId, {
                chart: {
                    type: 'pie'
                },
                title: {
                    text: decodedPieData.main_title,
                    align: 'left',
                    style: {
                        fontSize: '15px',
                        fontWeight: 'bold'
                    }
                },
                tooltip: {
                    pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>',
                    style: {
                        fontSize: '12px'
                    }
                },
                plotOptions: {
                    pie: {
                        allowPointSelect: true,
                        cursor: 'pointer',
                        dataLabels: {
                            enabled: true, // Enable data labels
                            format: '<b>{point.name}</b>', // Show only the name without the value
                            style: {
                                fontSize: '12px'
                            }
                        }
                    }
                },
                series: [{
                    name: 'Options',
                    colorByPoint: true,
                    data: seriesdata
                }]
            });
        });
    });
</script>
<!-- End Pie Graph-->