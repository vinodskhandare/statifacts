$(document).ready(function() {

    // Bar graph generation code    
    $("#generate_bar_graph").click(function() {
        $("#bar-chart-graph").show();
        // Use PHP within JavaScript correctly
        var chartId = 'bar<?php echo base64_decode($_GET["report_id"]) . $chartgraphcnt; ?>';
        $("#barscript").val('<div class="d-none">Bar Chart <?php echo $chartgraphcnt; ?></div><div id="' + chartId + '" class="graph_chart_view"></div>');
        // // Enable the submit button
        // $('#btn_submit').prop('disabled', false);
        
        var hmaintitle = $("#headerbartitle").val();
        // Convert input values to arrays of numbers for each region
        var northAmerica = $("#northAmerica").val().split(', ').map(Number);
        var latinAmerica = $("#latinAmerica").val().split(', ').map(Number);
        var europe = $("#europe").val().split(', ').map(Number);
        var asiaPacific = $("#asiaPacific").val().split(', ').map(Number);
        var middleEastA = $("#middleEastA").val().split(', ').map(Number);
        var bcol = $("#bcol").val();
        
        $("#bar-chart-graph").css("display","block");
 
        Highcharts.chart('bar_graphG', {
            chart: {
                type: 'column'
            },
            title: {
                text: hmaintitle,
                align: 'left',
                style: {
                    fontSize: '15px',
                    fontWeight: 'bold'
                }
            },
            xAxis: {
                categories: ['2021', '2022', '2023', '2024', '2025', '2026', '2027', '2028', '2029', '2030', '2031', '2032', '2033'],
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Kilo Tons',
                    style: {
                        fontSize: '14px'
                    }
                },
                stackLabels: {
                    enabled: false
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
                headerFormat: '<b>{point.x}</b><br/>',
                pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}',
                style: {
                    fontSize: '12px'
                }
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
                name: 'North America',
                data: northAmerica,
                color: '#FF5733' // Custom color for North America
            }, {
                name: 'Latin America',
                data: latinAmerica,
                color: '#33FF57' // Custom color for Latin America
            }, {
                name: 'Europe',
                data: europe,
                color: '#3357FF' // Custom color for Europe
            }, {
                name: 'Asia Pacific',
                data: asiaPacific,
                color: '#FF33A1' // Custom color for Asia Pacific
            }, {
                name: 'Middle East & Africa',
                data: middleEastA,
                color: '#FFBD33' // Custom color for Middle East & Africa
            }]
        });
    });
    // End Bar graph generation code  
});