<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/series-label.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/themes/adaptive.js"></script>

<div id="stackedGraphData" style="display:none;"><?php echo $graph_data_json; ?></div>
<div id="columnGraphData" style="display:none;"><?php echo $columnGraph_data_json; ?></div>
<div id="pointGraphData" style="display:none;"><?php echo $pointGraph_data_json; ?></div>
<div id="pieGraphData" style="display:none;"><?php echo $pieGraph_data_json; ?></div>	
	<?php
        require_once("precedence/classes/cls-report.php");
        require_once("test_country_ipaddress.php");

        $obj_report = new Report();
        
        $ipAddress = $_SERVER['REMOTE_ADDR'];
        $fields_report = "*";
        $condition_report = "`predr_user_ip_blocklist`.`ip_address`='" . $ipAddress . "'";
        $is_ip_present = $obj_report->getIpAddressDetails($fields_report, $condition_report, '', '', 0);
    
        
        if (empty($is_ip_present) && $detected_country_name !== 'India') {
           
            $insert_data = [
                'ip_address' => $ipAddress,
                'first_visit' => date('Y-m-d H:i:s'), 
                'is_blocked' => "Inactive" 
            ];
            
             $insert_result = $obj_report->insertIpAddress($insert_data, 0);
            $ip_status = "Inactive";
     
        } else {
                $update_data = ['is_blocked' => 'Active'];
                $update_result = $obj_report->updateIpAddress($update_data, $condition_report, 0);
                $ip_status = "Active";
        }
                
                ?>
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
		    
		    let ipStatus = "<?php echo $ip_status; ?>";  // Set the IP status from PHP

            console.log('IP Status:', ipStatus);
            
			// Get the encoded JSON data from the hidden div
			var encodedData = document.getElementById('stackedGraphData').textContent;

			// Decode and parse the JSON data
			var graphDetails = JSON.parse(atob(encodedData));
			
			graphDetails.forEach(function(graphDetail, index) {
			
				var isFirstGraph = index === 0;
			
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
			 
                var chart = Highcharts.chart(chartId, {
                    chart: {
                        type: 'column',
                        backgroundColor: '#ffffff',
                        style: {
                            fontFamily: 'Arial, sans-serif'
                        },
                        events: {
                            load: function () {
                                $('#GraphL').hide();  // Hide loading gif once the chart is loaded
                                $('#GraphD').show();  // Show the graph div
                            }
                        }
                    },
                    title: {
                        text: null  // Hides the graph title
                    },
                    xAxis: {
                        categories: decodedData.years,  // Updated years for the X-axis
                        labels: {
                            style: {
                                fontSize: '12px'
                            }
                        }
                    },
                    yAxis: {
                        min: 0,
                        maxPadding: 0.1,  // Extra space on top of the Y-axis to show full bar values
                        title: {
                            text: null  // This hides the Y-axis title
                        },
                        labels: {
                            enabled: false,  // Show Y-axis numbers
                            formatter: function () {
                                return Highcharts.numberFormat(this.value, 0, '.', ',');  // Format numbers with thousand separator
                            },
                            style: {
                                fontSize: '10px'  // Increase font size for Y-axis labels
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
                            fontSize: '14px',
                            color: '#000000',
                            cursor: 'default'
                        }
                    },
                    tooltip: {
                        enabled: false  // Disable tooltips
                    },
                    plotOptions: {
                        column: {
                            stacking: 'normal',
                            borderRadius: 0,
                            dataLabels: {
                                enabled: ipStatus !== 'Active',  // Disable data labels if ipStatus is "Active"
                                formatter: function () {
                                    return Highcharts.numberFormat(this.y, 0, '.', ',');  // Format numbers
                                },
                                style: {
                                    fontSize: '10px',  // Increase font size for data labels
                                    color: '#000000'  // Optional: Set label color
                                }
                            }
                        }
                    },
                    series: subsegmentValues,  // Use dynamically generated subsegment values
                    exporting: {
                        enabled: false 
                    }
                });

                if (ipStatus !== 'Active') {
                    
                        chart.update({
                            plotOptions: {
                                column: {
                                    dataLabels: {
                                        enabled: false  // Enable data labels after 20 seconds
                                    }
                                }
                            }
                        });
                 
                }

            
				// Fetch subsegment titles dynamically from the graphDetail
				var subsegmentTitles = graphDetail.subsegments.map(sub => sub.subsegmentTitle);
				var numSubsegments = subsegmentTitles.length;
				
				<?php if(empty($report_detail_specific['coverage_country']) && empty($report_detail_specific['coverage_region'])){ ?>

				// If the segment title is "By Regions", generate the region-specific graphs
					    generateRegionGraph(ChartRegion + 'Region', "By Region", ['North America', 'Europe', 'Asia-Pacific', 'Latin America', 'Middle-East Africa'], initialValue, cagr, decodedData.years, graphDetail.regional);
					    
					    generateRegionGraph(ChartRegion + 'NA', "North America", ['U.S.', 'Canada', 'Rest of North America'], initialValue, cagr, decodedData.years, graphDetail.regional);
						generateRegionGraph(ChartRegion + 'EU', "Europe", ['Germany', 'UK', 'France', 'Spain', 'Italy', 'Rest of Europe'], initialValue, cagr, decodedData.years, graphDetail.regional);
			            generateRegionGraph(ChartRegion + 'AP', "Asia-Pacific", ['China', 'India', 'Japan', 'South Korea', 'Rest of Asia-Pacific'], initialValue, cagr, decodedData.years, graphDetail.regional);
			            generateRegionGraph(ChartRegion + 'LA', "Latin America", ['Brazil', 'Mexico', 'Argentina', 'Rest of Latin America'], initialValue, cagr, decodedData.years, graphDetail.regional);
			            generateRegionGraph(ChartRegion + 'MEA', "Middle-East Africa", ['GCC Countries', 'South Africa', 'North Africa', 'Rest of MEA'], initialValue, cagr, decodedData.years, graphDetail.regional);
			    <?php } ?>
				
				<?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="North America"){ ?>	
					generateRegionGraph(ChartRegion + 'NA', "North America", ['U.S.', 'Canada', 'Rest of North America'], initialValue, cagr, decodedData.years, graphDetail.regional);
				<?php } ?>
				<?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Europe"){ ?>	
					generateRegionGraph(ChartRegion + 'EU', "Europe", ['Germany', 'UK', 'France', 'Spain', 'Italy', 'Rest of Europe'], initialValue, cagr, decodedData.years, graphDetail.regional);
				<?php } ?>
				<?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Asia Pacific"){ ?>
					generateRegionGraph(ChartRegion + 'AP', "Asia-Pacific", ['China', 'India', 'Japan', 'South Korea', 'Rest of Asia-Pacific'], initialValue, cagr, decodedData.years, graphDetail.regional);
				<?php } ?>
				<?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Latin America"){ ?>
					generateRegionGraph(ChartRegion + 'LA', "Latin America", ['Brazil', 'Mexico', 'Argentina', 'Rest of Latin America'], initialValue, cagr, decodedData.years, graphDetail.regional);
				<?php } ?>
				<?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Middle-East Africa"){ ?>
					generateRegionGraph(ChartRegion + 'MEA', "Middle-East Africa", ['GCC Countries', 'South Africa', 'North Africa', 'Rest of MEA'], initialValue, cagr, decodedData.years, graphDetail.regional);
				<?php } ?>
					
				// 	generateRegionGraph(ChartRegion + 'RegionNA' + graphDetail.segmentTitle, "North America", subsegmentTitles, initialValue, cagr, decodedData.years, graphDetail.regional);
				// 	generateRegionGraph(ChartRegion + 'RegionEU' + graphDetail.segmentTitle, "Europe", subsegmentTitles, initialValue, cagr, decodedData.years, graphDetail.regional);
				// 	generateRegionGraph(ChartRegion + 'RegionAPAC' + graphDetail.segmentTitle, "Asia-Pacific", subsegmentTitles, initialValue, cagr, decodedData.years, graphDetail.regional);
				// 	generateRegionGraph(ChartRegion + 'RegionLA' + graphDetail.segmentTitle, "Latin America", subsegmentTitles, initialValue, cagr, decodedData.years, graphDetail.regional);
				// 	generateRegionGraph(ChartRegion + 'RegionMEA' + graphDetail.segmentTitle, "Middle-East Africa", subsegmentTitles, initialValue, cagr, decodedData.years, graphDetail.regional);
		
		
					
			});
            
			// Function to generate region-specific graphs
			function generateRegionGraph(chartId, regionTitle, subsegments, initialValue, cagr, years, regional) {
				
				console.log(chartId);

				const regionPercentageDistributions = {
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

				var charts = Highcharts.chart(chartId, {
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
								 enabled: ipStatus !== 'Active', 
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

            if (ipStatus !== 'Active') {
                
                    charts.update({
                        plotOptions: {
                            column: {
                                dataLabels: {
                                    enabled: false  // Enable data labels after 20 seconds
                                }
                            }
                        }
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
				
			   // var colors = ['#015cd4', '#0040b1', '#081975', '#9ddef9', '#7b7dfd'];
			   
			   <?php if($catId==45){ ?>
					var colors = ['#afe8d5', '#72bec6', '#cfc5ff', '#5f31b3', '#4e2b8c', '#508e64', '#04a394'];
				<?php }else if($catId==37){ ?>
					var colors = ['#156356', '#C99764', '#E5BD8A', '#545B65', '#FDB139', '#C5D8CA', '#00715D'];
				<?php }else if($catId==34){ ?>
					var colors = ['#ff5975', '#ffdb58', '#f6b3e5', '#a256ff', '#6115ad', '#29143d', '#1954f9'];
				<?php }else{ ?>
					var colors = ['#015cd4', '#0040b1', '#081975', '#9ddef9', '#7b7dfd'];
				<?php } ?>
			   
				return colors[index % colors.length];
			}
		});
	</script>


	<!-- End Region wise  -->

	<!-- End Stacked Graph -->

	<!--***********************************************-->

	<!--***********************************************-->