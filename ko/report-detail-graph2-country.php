<style>
    .highcharts-credits{display:none;}
    .highcharts-legend-item{pointer-events: none !important;}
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
    $(document).ready(function() {

        // Get the encoded JSON data from the hidden div
        var encodedData = document.getElementById('stackedGraphData').textContent;

        // Decode and parse the JSON data
        var graphDetails = JSON.parse(atob(encodedData));
        
        graphDetails.forEach(function(graphDetail, index) {
        
            // Extracting the rest of the data
            var decodedData = {
                report_id: graphDetail.report_id,
                reportCode: graphDetail.reportCode,
                years: graphDetail.years ? graphDetail.years.split(', ').map(item => item.trim()) : [],  // Split years into array, add check
            };    

            // Retrieve the initial value (passed from PHP)
            var initialValue = parseFloat(<?php echo json_encode($graph_detail_specific['initialValue']); ?>);
            // Retrieve the CAGR value (passed from PHP, for example 2.5%)
            var cagr = parseFloat(<?php echo json_encode($graph_detail_specific['cagr']); ?>) / 100;  // Convert percentage to decimal

            // Fetch subsegment titles dynamically from the graphDetail
            var subsegmentTitles = graphDetail.subsegments.map(sub => sub.subsegmentTitle);
            var numSubsegments = subsegmentTitles.length;

            // Function to get subsegment percentages for each year based on the number of subsegments
            function getSubsegmentPercentagesForYear(yearIndex, numSubsegments) {
                var percentageDistributions = {
                    2: [
                        [22.3, 77.7],  // 2023
                        [22.2, 77.8],  // 2024
                        [22.1, 77.9],  // 2025
                        [22.1, 77.9],  // 2026
                        [22.0, 78.0],  // 2027
                        [21.9, 78.1],  // 2028
                        [21.8, 78.2],  // 2029
                        [21.7, 78.3],  // 2030
                        [21.6, 78.4],  // 2031
                        [21.5, 78.5],  // 2032
                        [21.4, 78.6],  // 2033
                        [21.3, 78.7],  // 2034
                    ],
                    3: [
                        [67.1, 17.7, 15.2],  // 2023
                        [66.9, 17.8, 15.3],  // 2024
                        [66.7, 17.9, 15.4],  // 2025
                        [66.6, 18.0, 15.5],  // 2026
                        [66.4, 18.1, 15.6],  // 2027
                        [66.2, 18.1, 15.6],  // 2028
                        [66.0, 18.2, 15.7],  // 2029
                        [65.8, 18.3, 15.8],  // 2030
                        [65.7, 18.4, 15.9],  // 2031
                        [65.5, 18.5, 16.0],  // 2032
                        [65.3, 18.6, 16.1],  // 2033
                        [65.1, 18.7, 16.2],  // 2034
                    ],
                    4: [
                        [54.7, 17.7, 15.2, 12.4],  // 2023
                        [54.6, 17.8, 15.3, 12.3],  // 2024
                        [54.5, 17.9, 15.4, 12.2],  // 2025
                        [54.4, 18.0, 15.5, 12.1],  // 2026
                        [54.4, 18.1, 15.6, 12.0],  // 2027
                        [54.3, 18.1, 15.6, 11.9],  // 2028
                        [54.2, 18.2, 15.7, 11.8],  // 2029
                        [54.1, 18.3, 15.8, 11.8],  // 2030
                        [54.0, 18.4, 15.9, 11.7],  // 2031
                        [53.9, 18.5, 16.0, 11.6],  // 2032
                        [53.8, 18.6, 16.1, 11.5],  // 2033
                        [53.7, 18.7, 16.2, 11.4],  // 2034
                    ],
                    5: [
                        [44.5, 17.7, 15.2, 12.4, 10.2],  // 2023
                        [44.5, 17.8, 15.3, 12.3, 10.1],  // 2024
                        [44.5, 17.9, 15.4, 12.2, 10.0],  // 2025
                        [44.5, 18.0, 15.5, 12.1, 9.9],   // 2026
                        [44.5, 18.1, 15.6, 12.0, 9.8],   // 2027
                        [44.5, 18.1, 15.6, 11.9, 9.7],   // 2028
                        [44.5, 18.2, 15.7, 11.8, 9.7],   // 2029
                        [44.5, 18.3, 15.8, 11.8, 9.6],   // 2030
                        [44.5, 18.4, 15.9, 11.7, 9.5],   // 2031
                        [44.5, 18.5, 16.0, 11.6, 9.4],   // 2032
                        [44.5, 18.6, 16.1, 11.5, 9.3],   // 2033
                        [44.5, 18.7, 16.2, 11.4, 9.2],   // 2034
                    ],
                    6: [
                        [36.7, 17.7, 15.2, 12.4, 10.2, 7.8],  // 2023
                        [36.8, 17.8, 15.3, 12.3, 10.1, 7.7],  // 2024
                        [36.9, 17.9, 15.4, 12.2, 10.0, 7.6],  // 2025
                        [37.0, 18.0, 15.5, 12.1, 9.9, 7.5],   // 2026
                        [37.1, 18.1, 15.6, 12.0, 9.8, 7.4],   // 2027
                        [37.2, 18.1, 15.6, 11.9, 9.7, 7.3],   // 2028
                        [37.3, 18.2, 15.7, 11.8, 9.7, 7.2],   // 2029
                        [37.4, 18.3, 15.8, 11.8, 9.6, 7.1],   // 2030
                        [37.5, 18.4, 15.9, 11.7, 9.5, 7.1],   // 2031
                        [37.5, 18.5, 16.0, 11.6, 9.4, 7.0],   // 2032
                        [37.6, 18.6, 16.1, 11.5, 9.3, 6.9],   // 2033
                        [37.7, 18.7, 16.2, 11.4, 9.2, 6.8],   // 2034
                    ],
                    7: [
                        [30.7, 17.7, 15.2, 12.4, 10.2, 7.8, 6.0],   // 2023
                        [30.7, 17.8, 15.3, 12.3, 10.1, 7.7, 6.1],  // 2024
                        [30.7, 17.9, 15.4, 12.2, 10.0, 7.6, 6.2],   // 2025
                        [30.8, 18.0, 15.5, 12.1, 9.9, 7.5, 6.2],    // 2026
                        [30.8, 18.1, 15.6, 12.0, 9.8, 7.4, 6.3],    // 2027
                        [30.8, 18.1, 15.6, 11.9, 9.7, 7.3, 6.4],    // 2028
                        [30.8, 18.2, 15.7, 11.8, 9.7, 7.2, 6.5],    // 2029
                        [30.8, 18.3, 15.8, 11.8, 9.6, 7.1, 6.6],    // 2030
                        [30.8, 18.4, 15.9, 11.7, 9.5, 7.1, 6.6],    // 2031
                        [30.8, 18.5, 16.0, 11.6, 9.4, 7.0, 6.7],    // 2032
                        [30.8, 18.6, 16.1, 11.5, 9.3, 6.9, 6.8],    // 2033
                        [30.8, 18.7, 16.2, 11.4, 9.2, 6.8, 6.9],    // 2034
                    ],
                    8: [
                            [26.4, 17.7, 15.2, 12.4, 10.2, 7.8, 6.0, 4.3],   // 2023
                            [26.5, 17.8, 15.3, 12.3, 10.1, 7.7, 6.1, 4.2],   // 2024
                            [26.6, 17.9, 15.4, 12.2, 10.0, 7.6, 6.2, 4.1],   // 2025
                            [26.8, 18.0, 15.5, 12.1, 9.9, 7.5, 6.2, 4.0],    // 2026
                            [26.9, 18.1, 15.6, 12.0, 9.8, 7.4, 6.3, 3.9],    // 2027
                            [27.0, 18.1, 15.6, 11.9, 9.7, 7.3, 6.4, 3.8],    // 2028
                            [27.1, 18.2, 15.7, 11.8, 9.7, 7.2, 6.5, 3.7],    // 2029
                            [27.2, 18.3, 15.8, 11.8, 9.6, 7.1, 6.6, 3.6],    // 2030
                            [27.3, 18.4, 15.9, 11.7, 9.5, 7.1, 6.6, 3.5],    // 2031
                            [27.4, 18.5, 16.0, 11.6, 9.4, 7.0, 6.7, 3.5],    // 2032
                            [27.4, 18.6, 16.1, 11.5, 9.3, 6.9, 6.8, 3.4],    // 2033
                            [27.5, 18.7, 16.2, 11.4, 9.2, 6.8, 6.9, 3.3],    // 2034
                    ],
                    9: [
                            [24.1, 17.7, 15.2, 12.4, 10.2, 7.8, 6.0, 4.3, 2.3],   // 2023
                            [24.1, 17.8, 15.3, 12.3, 10.1, 7.7, 6.1, 4.2, 2.4],   // 2024
                            [24.1, 17.9, 15.4, 12.2, 10.0, 7.6, 6.2, 4.1, 2.5],   // 2025
                            [24.1, 18.0, 15.5, 12.1, 9.9, 7.5, 6.2, 4.0, 2.7],    // 2026
                            [24.1, 18.1, 15.6, 12.0, 9.8, 7.4, 6.3, 3.9, 2.8],    // 2027
                            [24.1, 18.1, 15.6, 11.9, 9.7, 7.3, 6.4, 3.8, 2.9],    // 2028
                            [24.0, 18.2, 15.7, 11.8, 9.7, 7.2, 6.5, 3.7, 3.1],    // 2029
                            [24.0, 18.3, 15.8, 11.8, 9.6, 7.1, 6.6, 3.6, 3.2],    // 2030
                            [23.9, 18.4, 15.9, 11.7, 9.5, 7.1, 6.6, 3.5, 3.4],    // 2031
                            [23.8, 18.5, 16.0, 11.6, 9.4, 7.0, 6.7, 3.5, 3.5],    // 2032
                            [23.7, 18.6, 16.1, 11.5, 9.3, 6.9, 6.8, 3.4, 3.7],    // 2033
                            [23.6, 18.7, 16.2, 11.4, 9.2, 6.8, 6.9, 3.3, 3.9],    // 2034
                        ],
                    10: [
                            [22.3, 17.7, 15.2, 12.4, 10.2, 7.8, 6.0, 4.3, 2.3, 1.8],   // 2023
                            [22.2, 17.8, 15.3, 12.3, 10.1, 7.7, 6.1, 4.2, 2.4, 1.9],   // 2024
                            [22.1, 17.9, 15.4, 12.2, 10.0, 7.6, 6.2, 4.1, 2.5, 2.0],   // 2025
                            [22.0, 18.0, 15.5, 12.1, 9.9, 7.5, 6.2, 4.0, 2.7, 2.1],    // 2026
                            [21.9, 18.1, 15.6, 12.0, 9.8, 7.4, 6.3, 3.9, 2.8, 2.2],    // 2027
                            [21.8, 18.1, 15.6, 11.9, 9.7, 7.3, 6.4, 3.8, 2.9, 2.2],    // 2028
                            [21.7, 18.2, 15.7, 11.8, 9.7, 7.2, 6.5, 3.7, 3.1, 2.3],    // 2029
                            [21.7, 18.3, 15.8, 11.8, 9.6, 7.1, 6.6, 3.6, 3.2, 2.3],    // 2030
                            [21.6, 18.4, 15.9, 11.7, 9.5, 7.1, 6.6, 3.5, 3.4, 2.3],    // 2031
                            [21.5, 18.5, 16.0, 11.6, 9.4, 7.0, 6.7, 3.5, 3.5, 2.3],    // 2032
                            [21.4, 18.6, 16.1, 11.5, 9.3, 6.9, 6.8, 3.4, 3.7, 2.3],    // 2033
                            [21.3, 18.7, 16.2, 11.4, 9.2, 6.8, 6.9, 3.3, 3.9, 2.3],    // 2034
                        ]    
                };

                if (!percentageDistributions[numSubsegments] || yearIndex >= percentageDistributions[numSubsegments].length) {
                    return Array(numSubsegments).fill(100 / numSubsegments);  // Return equal distribution if data is not available
                }

                return percentageDistributions[numSubsegments][yearIndex];
            }

            // Calculate subsegment values based on year-specific percentages and number of subsegments
            var subsegmentValues = subsegmentTitles.map((title, idx) => {
                return {
                    name: title,
                    data: decodedData.years.map((year, yearIndex) => {
                        var subsegmentPercentage = getSubsegmentPercentagesForYear(yearIndex, numSubsegments)[idx];
                        var subsegmentValue = initialValue * (subsegmentPercentage / 100);
                        return calculateCAGRValues(subsegmentValue, cagr, decodedData.years.length)[yearIndex];
                    }),
                    color: getColorForSubsegment(idx)  // Dynamically assign color
                };
            });

            var chartId = decodedData.report_id + graphDetail.reportCode;
            
            var ChartRegion = decodedData.report_id;
            
             // Show loading GIF
            $('#GraphL_'+graphDetail.reportCode).hide();
            $('#GraphD_'+graphDetail.reportCode).show();
        
            $('#acc_'+graphDetail.reportCode).css("display","block");

            // If the segment title is "By Regions", generate the region-specific graphs
            <?php
            // Convert comma-separated string into a JavaScript array
            $regionCountryList = explode(", ", $regionCountry);
            
            if ($region == "NA") {
                echo "generateRegionGraph(ChartRegion + 'RegionNA' + graphDetail.segmentTitle, 'North America', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                echo "generateRegionGraph(ChartRegion + 'NA', 'North America', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
            
                foreach ($countryListArray as $cs) {
                    echo "generateRegionGraphSingle(ChartRegion + '$cs' + 'NA' + graphDetail.segmentTitle, 'North America', " . json_encode($countryListArray) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                }

            } elseif ($region == "EU") {
                echo "generateRegionGraph(ChartRegion + 'RegionEU' + graphDetail.segmentTitle, 'Europe', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                echo "generateRegionGraph(ChartRegion + 'EU', 'Europe', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
            
                foreach ($countryListArray as $cs) {
                    echo "generateRegionGraphSingle(ChartRegion + '$cs' + 'EU' + graphDetail.segmentTitle, 'Europe', " . json_encode($countryListArray) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                }
                
            } elseif ($region == "APAC") {
                echo "generateRegionGraph(ChartRegion + 'RegionAPAC' + graphDetail.segmentTitle, 'Asia-Pacific', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                echo "generateRegionGraph(ChartRegion + 'APAC', 'Asia-Pacific', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
            
                foreach ($countryListArray as $cs) {
                    echo "generateRegionGraphSingle(ChartRegion + '$cs' + 'APAC' + graphDetail.segmentTitle, 'Asia-Pacific', " . json_encode($countryListArray) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                }
                
            } elseif ($region == "LA") {
                echo "generateRegionGraph(ChartRegion + 'RegionLA' + graphDetail.segmentTitle, 'Latin America', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                echo "generateRegionGraph(ChartRegion + 'LA', 'Latin America', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
            
                foreach ($countryListArray as $cs) {
                    echo "generateRegionGraphSingle(ChartRegion + '$cs' + 'LA' + graphDetail.segmentTitle, 'Latin America', " . json_encode($countryListArray) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                }
                
            } elseif ($region == "MEA") {
                echo "generateRegionGraph(ChartRegion + 'RegionMEA' + graphDetail.segmentTitle, 'Middle-East Africa', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                echo "generateRegionGraph(ChartRegion + 'MEA', 'Middle-East Africa', " . json_encode($regionCountryList) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
            
                foreach ($countryListArray as $cs) {
                    echo "generateRegionGraphSingle(ChartRegion + '$cs' + 'MEA' + graphDetail.segmentTitle, 'Middle-East Africa', " . json_encode($countryListArray) . ", initialValue, cagr, decodedData.years, graphDetail.regional);";
                }
                
            }
            ?>
    
            
        });
        
        
        
        // Function to generate region-specific graphs
        function generateRegionGraph(chartId, regionTitle, subsegments, initialValue, cagr, years, regional) {
            
            const regionPercentageDistributions = {
                        "By Region": (regional === "Chemical & Materials") ? [
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2023 for Chemical & Materials
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2024
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2025
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2026
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2027
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2028
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2029
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2030
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2031
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2032
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2033
                        [19.2, 14.2, 55.0, 7.3, 4.3]    // 2034
                    ] : (regional === "Healthcare") ? [
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2023 for Healthcare
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2024
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2025
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2026
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2027
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2028
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2029
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2030
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2031
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2032
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2033
                        [55.0, 19.2, 14.2, 7.3, 4.3]    // 2034
                    ] : [
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2023 for Chemical & Materials
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2024
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2025
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2026
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2027
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2028
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2029
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2030
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2031
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2032
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2033
                        [19.2, 14.2, 55.0, 7.3, 4.3]    // 2034
                    ],
                    
                    "By Global": (regional === "Chemical & Materials") ? [
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2023 for Chemical & Materials
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2024
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2025
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2026
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2027
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2028
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2029
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2030
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2031
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2032
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2033
                        [19.2, 14.2, 55.0, 7.3, 4.3]    // 2034
                    ] : (regional === "Healthcare") ? [
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2023 for Healthcare
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2024
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2025
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2026
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2027
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2028
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2029
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2030
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2031
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2032
                        [55.0, 19.2, 14.2, 7.3, 4.3],   // 2033
                        [55.0, 19.2, 14.2, 7.3, 4.3]    // 2034
                    ] : [
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2023 for Chemical & Materials
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2024
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2025
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2026
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2027
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2028
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2029
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2030
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2031
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2032
                        [19.2, 14.2, 55.0, 7.3, 4.3],   // 2033
                        [19.2, 14.2, 55.0, 7.3, 4.3]    // 2034
                    ],
                    
                    "North America": [
                        [67.1, 17.7, 15.2],  // 2023
                        [66.9, 17.8, 15.3],  // 2024
                        [66.7, 17.9, 15.4],  // 2025
                        [66.6, 18.0, 15.5],  // 2026
                        [66.4, 18.1, 15.6],  // 2027
                        [66.2, 18.1, 15.6],  // 2028
                        [66.0, 18.2, 15.7],  // 2029
                        [65.8, 18.3, 15.8],  // 2030
                        [65.7, 18.4, 15.9],  // 2031
                        [65.5, 18.5, 16.0],  // 2032
                        [65.3, 18.6, 16.1],  // 2033
                        [65.1, 18.7, 16.2],  // 2034
                    ],
                "Europe": [
                        [36.7, 17.7, 15.2, 12.4, 10.2, 7.8],  // 2023
                        [36.8, 17.8, 15.3, 12.3, 10.1, 7.7],  // 2024
                        [36.9, 17.9, 15.4, 12.2, 10.0, 7.6],  // 2025
                        [37.0, 18.0, 15.5, 12.1, 9.9, 7.5],   // 2026
                        [37.1, 18.1, 15.6, 12.0, 9.8, 7.4],   // 2027
                        [37.2, 18.1, 15.6, 11.9, 9.7, 7.3],   // 2028
                        [37.3, 18.2, 15.7, 11.8, 9.7, 7.2],   // 2029
                        [37.4, 18.3, 15.8, 11.8, 9.6, 7.1],   // 2030
                        [37.5, 18.4, 15.9, 11.7, 9.5, 7.1],   // 2031
                        [37.5, 18.5, 16.0, 11.6, 9.4, 7.0],   // 2032
                        [37.6, 18.6, 16.1, 11.5, 9.3, 6.9],   // 2033
                        [37.7, 18.7, 16.2, 11.4, 9.2, 6.8],   // 2034
                ],
                "Latin America": [
                        [40.0, 30.0, 20.0, 10.0],  // 2023 - Latin America percentage distribution
                        [39.8, 30.1, 20.0, 10.1],  // 2024
                        [39.6, 30.2, 20.1, 10.1],  // 2025
                        [39.4, 30.3, 20.2, 10.1],  // 2026
                        [39.2, 30.4, 20.2, 10.2],  // 2027
                        [39.0, 30.5, 20.3, 10.2],  // 2028
                        [38.8, 30.6, 20.4, 10.3],  // 2029
                        [38.6, 30.7, 20.4, 10.3],  // 2030
                        [38.4, 30.8, 20.5, 10.4],  // 2031
                        [38.2, 30.9, 20.5, 10.5],  // 2032
                        [38.0, 31.0, 20.6, 10.5],  // 2033
                        [37.8, 31.1, 20.6, 10.6],  // 2034
                ],
                "Middle-East Africa": [
                    [50.0, 25.0, 15.0, 10.0],  // 2023 - Middle-East Africa percentage distribution
                    [49.8, 25.1, 15.0, 10.1],  // 2024
                    [49.6, 25.2, 15.1, 10.1],  // 2025
                    [49.4, 25.3, 15.1, 10.2],  // 2026
                    [49.2, 25.4, 15.2, 10.2],  // 2027
                    [49.0, 25.5, 15.3, 10.2],  // 2028
                    [48.8, 25.6, 15.3, 10.3],  // 2029
                    [48.6, 25.7, 15.4, 10.3],  // 2030
                    [48.4, 25.8, 15.4, 10.4],  // 2031
                    [48.2, 25.9, 15.5, 10.4],  // 2032
                    [48.0, 26.0, 15.5, 10.5],  // 2033
                    [47.8, 26.1, 15.6, 10.5],  // 2034
                ],
                "Asia-Pacific": [
                    [50.0, 20.0, 13.0, 10.0, 7.2],  // 2023 - APAC percentage distribution
                    [49.8, 25.1, 15.0, 10.1, 7.2],  // 2024
                    [49.6, 25.2, 15.1, 10.1, 7.2],  // 2025
                    [49.4, 25.3, 15.1, 10.2, 7.2],  // 2026
                    [49.2, 25.4, 15.2, 10.2, 7.2],  // 2027
                    [49.0, 25.5, 15.3, 10.2, 7.2],  // 2028
                    [48.8, 25.6, 15.3, 10.3, 7.2],  // 2029
                    [48.6, 25.7, 15.4, 10.3, 7.2],  // 2030
                    [48.4, 25.8, 15.4, 10.4, 7.2],  // 2031
                    [48.2, 25.9, 15.5, 10.4, 7.2],  // 2032
                    [48.0, 26.0, 15.5, 10.5, 7.2],  // 2033
                    [47.8, 26.1, 15.6, 10.5, 7.2],  // 2034
                ]
            };

            function getRegionSubsegmentPercentages(region, yearIndex, numSubsegments) {
                if (!regionPercentageDistributions[region] || yearIndex >= regionPercentageDistributions[region].length) {
                    return Array(numSubsegments).fill(100 / numSubsegments);  // Default to equal distribution if no data
                }
                return regionPercentageDistributions[region][yearIndex];
            }
            
            var subsegmentValues = subsegments.map((title, idx) => {
                return {
                    name: title,
                    data: years.map((year, yearIndex) => {
                        var subsegmentPercentage = getRegionSubsegmentPercentages(regionTitle, yearIndex, subsegments.length)[idx];
                        var subsegmentValue = initialValue * (subsegmentPercentage / 100);
                        return calculateCAGRValues(subsegmentValue, cagr, years.length)[yearIndex];
                    }),
                    color: getColorForSubsegment(idx)
                };
            });

            Highcharts.chart(chartId, {
                chart: {
                    type: 'column',
                    backgroundColor: '#ffffff',
                    style: {
                        fontFamily: 'Arial, sans-serif'
                    }
                },
                title: { text: null },
                xAxis: {
                    categories: years,
                    labels: { style: { fontSize: '12px' } }
                },
                yAxis: {
                    min: 0,
                    maxPadding: 0.1,
                    title: { text: null },
                    labels: {
                        enabled: false,
                        formatter: function() {
                            return Highcharts.numberFormat(this.value, 0, '.', ',');
                        },
                        style: { fontSize: '10px' }
                    },
                    stackLabels: { enabled: false }
                },
                legend: {
                    align: 'center',
                    verticalAlign: 'bottom',
                    backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
                    borderColor: '#CCC',
                    borderWidth: 1,
                    shadow: false,
                    itemStyle: { fontSize: '14px', color: '#000000', cursor: 'none' }
                },
                tooltip: { enabled: false },
                plotOptions: {
                    column: {
                        stacking: 'normal',
                        borderRadius: 0,
                        dataLabels: {
                            enabled: false,
                            formatter: function() {
                                return '$' + Highcharts.numberFormat(this.y, 0, '.', ',');
                            },
                            style: { fontSize: '10px' }
                        }
                    }
                },
                series: subsegmentValues,
                exporting: { enabled: false }
            });
        }
        
        
        // Data retrieved from https://gs.statcounter.com/browser-market-share#monthly-202201-202201-bar

        function generateRegionGraphSingle(chartId, regionTitle, subsegments, initialValue, cagr, years, regional) {
    // Define the color palette for the bars
    var colors = [
        '#7FD3FF', '#74C0F7', '#69AEEF', '#5D9BE7', '#5289DF', 
        '#4776D7', '#3C63CF', '#3151C7', '#253EBF', '#1A2CB7', '#0F19AF'
    ];

    // Calculate data for each year based on initial value and CAGR
    var data = years.map(function(year, index) {
        return {
            name: year.toString(), // Use year as the name
            y: initialValue * Math.pow(1 + cagr, index), // Calculate value using CAGR
            color: colors[index % colors.length] // Assign color from the palette
        };
    });

    // Create the Highcharts bar chart
    Highcharts.chart(chartId, {
        chart: {
            type: 'column', // Single bar per year
            backgroundColor: '#ffffff',
            style: {
                fontFamily: 'Arial, sans-serif'
            }
        },
        title: { text: null },
        xAxis: {
            categories: years,
            labels: { style: { fontSize: '12px' } }
        },
        yAxis: {
            min: 0,
            maxPadding: 0.1,
            title: { text: null },
            labels: {
                enabled: false,
                formatter: function() {
                    return Highcharts.numberFormat(this.value, 0, '.', ',');
                },
                style: { fontSize: '10px' }
            },
            stackLabels: { enabled: false }
        },
        legend: {
            align: 'center',
            verticalAlign: 'bottom',
            backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
            borderColor: '#CCC',
            borderWidth: 1,
            shadow: false,
            itemStyle: { fontSize: '14px', color: '#000000', cursor: 'none' }
        },
        tooltip: {
            enabled: false // Disable tooltips completely
        },
        plotOptions: {
            column: {
                borderRadius: 0,
                dataLabels: {
                    enabled: false,
                    formatter: function() {
                        return '$' + Highcharts.numberFormat(this.y, 0, '.', ',');
                    },
                    style: { fontSize: '10px' }
                },
                states: {
                    hover: {
                        enabled: false // Disable hover effects
                    }
                }
            }
        },
        series: [{
            name: regionTitle,
            colorByPoint: false, // Use individual colors from data
            data: data
        }],
        exporting: { enabled: false }
    });
}



        function calculateCAGRValues(initialSubsegmentValue, baseCagr, numYears) {
            var values = [];
            for (var i = 0; i < numYears; i++) {
                var yearValue = initialSubsegmentValue * Math.pow((1 + baseCagr), i);
                var increment = 0.2 * (i + 1);
                yearValue += increment;
                values.push(Math.round(yearValue));
            }
            return values;
        }

        function getColorForSubsegment(index) {
            var colors = ['#015cd4', '#0040b1', '#081975', '#9ddef9', '#7b7dfd'];
            return colors[index % colors.length];
        }
        
    });
</script>


<!-- End Region wise  -->

<!-- End Stacked Graph -->



<!--***********************************************-->

<!--***********************************************-->

<!--***********************************************-->

<!--***********************************************-->

<!--***********************************************-->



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
                    report_id: columnDetail.report_id,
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
                    report_id: pointDetail.report_id,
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
                report_id: pieDetail.report_id,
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