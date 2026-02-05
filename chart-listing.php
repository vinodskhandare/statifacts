<?php 
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();

$offset = 0; 
$limit = 9; 

$fields_report = "id, title, view_desc, pub_date, slug, metadesc";
$condition_report = "`predr_charts`.`status`='Active'";
$orderby_report = "`predr_charts`.`pub_date` DESC";

$charts = $obj_chart->getChartDetails($fields_report, $condition_report, $orderby_report, $limit, $offset);

$page = "chartList";
$meta_title = "Chart Spotlights - " . SITETITLE;
$meta_keyword = "";
$meta_description = "";
include("header.php");
?>

<div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo SITEPATH; ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Chart Library</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="ptb pt-0">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <p class="ttl-up"> Chart Library</p>
                <h1 class="sub-ttl space-bottom-5">Mapping Daily Insights in a Glance</h1>
            </div>
        </div>
        <div class="row" id="chart-container">
            <?php if (!empty($charts)) {
                foreach ($charts as $chart) {
                    // Extract the first image URL from view_desc
                    $first_image_url = '';
                    if (preg_match('/<img[^>]+src="([^">]+)"/i', $chart['view_desc'], $match)) {
                        $first_image_url = $match[1];
                    } else {
                        $first_image_url = SITEPATH . 'images/report1.webp';
                    }
            ?>
                <div class="col-md-4 d-flex chart-item">
                    <div class="chart-hld">
                        <a href="<?php echo SITEPATH . 'chart-detail/' . $chart['slug']; ?>" rel="nofollow" target="_blank">
                            <img src="<?php echo $first_image_url; ?>" alt="" class="img-fluid">
                        </a>
                        <div class="chart-content">
                            <h3><a href="<?php echo SITEPATH . 'chart-detail/' . $chart['slug']; ?>" target="_blank" rel="nofollow"><?php echo $chart['title']; ?></a></h3>
                            <p class="para"><?php echo $chart['metadesc']; ?></p>
                            <a href="<?php echo SITEPATH . 'chart-detail/' . $chart['slug']; ?>" class="a-link">Know More</a>
                        </div>
                    </div>
                </div>
            <?php } 
            } else { 
                echo "<p class='text-center'>No Charts Available</p>"; 
            } ?>
        </div>
        
    </div>
</div>

<?php include("footer.php"); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    var offset = 9; 
    var limit = 9;
    var loading = false;
    var allDataLoaded = false;
    $("body").append('<div id="loading-indicator" style="display:none; text-align:center; padding:10px; font-weight:bold;">Loading more charts...</div>');
    function loadMoreCharts() {
        if (loading || allDataLoaded) return;
        loading = true;
         $("#loading-indicator").show(); // Show loading message

        $.ajax({
            url: "charts-loading.php",
            type: "POST",
            data: { offset: offset, limit: limit }, 
            dataType: "json",
            success: function (response) {
                if (response.length > 0) {
                    response.forEach(function (chart) {
                        var chartHtml = `
                            <div class="col-md-4 d-flex chart-item">
                                <div class="chart-hld">
                                    <a href="<?php echo SITEPATH; ?>chart-detail/${chart.slug}" rel="nofollow" target="_blank">
                                        <img src="${chart.image}" alt="" class="img-fluid">
                                    </a>
                                    <div class="chart-content">
                                        <h3><a href="<?php echo SITEPATH; ?>chart-detail/${chart.slug}" target="_blank" rel="nofollow">${chart.title}</a></h3>
                                        <p class="para">${chart.metadesc}</p>
                                        <a href="<?php echo SITEPATH; ?>chart-detail/${chart.slug}" class="a-link">Know More</a>
                                    </div>
                                </div>
                            </div>
                        `;
                        $("#chart-container").append(chartHtml);
                    });

                    offset += limit; 
                    observeLastChart(); 
                } else {
                    allDataLoaded = true; 
                    console.log("No more charts to load");
                }
                loading = false;
                $("#loading-indicator").hide(); 
            },
            error: function () {
                console.error("Failed to load charts");
                loading = false;
            }
        });
    }

    function observeLastChart() {
        var charts = document.querySelectorAll(".chart-item");
        if (charts.length === 0) return;

        var lastChart = charts[charts.length - 1];
        var observer = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
                observer.unobserve(lastChart);
                loadMoreCharts();
            }
        }, { threshold: 1 });

        observer.observe(lastChart);
    }

    observeLastChart();
});


</script>
