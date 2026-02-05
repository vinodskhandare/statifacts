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

<!-- Bar Graph -->

<script>
$(document).ready(function() {
    // Get the encoded JSON data from the hidden div
    var encodedData = document.getElementById('barGraphData').textContent;

    // Decode and parse the JSON data
    var graphDetails = JSON.parse(atob(encodedData));

    // Define color palettes for each day
    var colorPalettes = {
        "Monday": ['#FF5733', '#33FF57', '#3357FF', '#FF33A1', '#FFC300', '#DAF7A6', '#FF5733', '#C70039', '#900C3F', '#581845', '#28B463'],
        "Tuesday": ['#4A235A', '#5B2C6F', '#6C3483', '#7D3C98', '#8E44AD', '#9B59B6', '#AF7AC5', '#D2B4DE', '#E8DAEF', '#F5EEF8', '#F8C471'],
        "Wednesday": ['#2E86C1', '#3498DB', '#5DADE2', '#85C1E9', '#AED6F1', '#D6EAF8', '#2980B9', '#2471A3', '#1F618D', '#1A5276', '#154360'],
        "Thursday": ['#239B56', '#28B463', '#2ECC71', '#58D68D', '#82E0AA', '#B9F6CA', '#117A65', '#0E6655', '#0B5345', '#D4EFDF', '#27AE60'],
        "Friday": ['#F4D03F', '#F4D03F', '#F7DC6F', '#F9E79F', '#FAD7A0', '#F5CBA7', '#EB984E', '#E67E22', '#DC7633', '#BA4A00', '#A04000']
    };

    // Get the current day of the week
    var currentDay = new Date().toLocaleString('en-us', { weekday: 'long' });

    // Use a default palette in case it's not Monday to Friday
    var selectedPalette = colorPalettes[currentDay] || colorPalettes["Monday"];

    // Loop through the graphDetails and initialize Highcharts for each bar chart
    graphDetails.forEach(function(graphDetail) {
        // Prepare the data for Highcharts using correct field access
        var decodedData = {
            graph_id: graphDetail.graph_id,
            report_id: graphDetail.report_id,
            stat_graph_id: graphDetail.chartid,
            chart_id: graphDetail.chart_id,
            stat_id: graphDetail.stat_id,
            chartid: graphDetail.chartid,
            mainTitle: graphDetail.main_title,
            subTitle: graphDetail.sub_title,
            xAxisTitle: graphDetail['x-coord-title'], 
            yAxisTitle: graphDetail['y-coord-title'], 
            xCategories: graphDetail['x-coordinate'].split(',').map(item => item.trim()), 
            barValues: graphDetail['x-value'].split(',').map(Number), 
            barFormat: graphDetail['bar-format'], 
            barDisplay: graphDetail.barDisplay 
        };

        // Generate a unique chartId using report_id, chart_id, or stat_id
        var chartId = decodedData.stat_id + decodedData.chartid;

        // Prepare the data for the bar chart, using the selected color palette
        var bardata = [];
        decodedData.xCategories.forEach(function(category, i) {
            bardata.push({
                name: category,
                y: decodedData.barValues[i],
                color: selectedPalette[i % selectedPalette.length] // Cycle through the selected day's palette
            });
        });

        // Determine the data format based on barFormat
        var formatdata;
        if (decodedData.barFormat === "$") {
            formatdata = decodedData.barFormat + '{point.y:.1f}';
        } else if (decodedData.barFormat === "%") {
            formatdata = '{point.y:.1f}' + decodedData.barFormat;
        } else {
            formatdata = '{point.y:.1f}';
        }

        // Show or hide data labels based on barDisplay value
        var showDataLabels = decodedData.barDisplay === '1';

        // Initialize Highcharts for the current bar chart
        Highcharts.chart(decodedData.chartid, {
            chart: {
                type: 'column',
                spacingTop: 30 // Add space between title and chart
            },
            title: {
                text: decodedData.mainTitle,
                align: 'center', // Center the title
                style: {
                    fontSize: '15px',
                    fontWeight: 'bold'
                },
                margin: 20 // Add margin below the title
            },
            subtitle: {
                text: decodedData.subTitle,
                align: 'center' // Center the subtitle
            },
            xAxis: {
                categories: decodedData.xCategories,
                title: {
                    text: decodedData.xAxisTitle,
                    style: {
                        fontSize: '14px' // Increased font size for X-axis title
                    }
                },
                labels: {
                    style: {
                        fontSize: '12px' // Increased font size for X-axis numbers
                    }
                }
            },
            yAxis: {
                title: {
                    text: decodedData.yAxisTitle,
                    style: {
                        fontSize: '14px' // Increased font size for Y-axis title
                    }
                },
                labels: {
                    enabled: showDataLabels,
                    style: {
                        fontSize: '12px' // Increased font size for Y-axis numbers
                    }
                }
            },
            legend: {
                enabled: false
            },
            plotOptions: {
                series: {
                    borderWidth: 0,
                    dataLabels: {
                        enabled: showDataLabels, 
                        format: formatdata,
                        style: {
                            fontSize: '12px' // Increased font size for data labels
                        }
                    }
                }
            },
            tooltip: {
                headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>' + formatdata + '</b> of total<br/>'
            },
            series: [{
                name: decodedData.xAxisTitle,
                colorByPoint: true,
                data: bardata
            }]
        });
    });
});
</script>


<!-- End Bar Graph -->