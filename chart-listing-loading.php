<?php 
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();

$page = "chartList";
$meta_title="Statifacts";
$meta_keyword="";
$meta_description="";

include("header.php");
?>
<style>
    .loading-img {
        width: 50px;
        height: 50px;
    }
</style>
<div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Chart</li>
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
                <h2 class="sub-ttl text-center space-bottom-7">Chart Of the Day</h2>
            </div>
        </div>
        <div class="row" id="chart-container">
            <!-- Charts will be dynamically loaded here -->
        </div>
    </div>
</div>

<!-- Loader -->
<div class="loader text-center" style="display:none;">
    <img src="<?php echo SITEPATH; ?>images/loading.gif" alt="Loading..." class="loading-img">
</div>

<!-- Sentinel Element (acts as the scroll trigger) -->
<div id="sentinel" style="height: 1px;"></div>

<div class="container d-none">
    <div class="row shadow p-4 align-items-center">
        <div class="col-md-7">
            <div class="">
                <p class="para">Reports</p>
                <h2 class="ttl-h3">Explore Power Bi pricing</h2>
                <p class="para space-bottom-7">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                <a href="#" class="btn common-btn mb-3"> Free download Sample</a>
            </div>
        </div>
        <div class="col-md-5">
            <img src="<?php echo SITEPATH;?>images/free-download-img.webp" alt="" class="img-fluid">
        </div>
    </div>
</div>
<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="ttl-h3 space-bottom-8">Contact</h2>
                <h3 class="ttl-h4 fw-nl space-bottom-7">Get in touch with Us. We are happy to help</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 offset-md-1">
                <p class="para space space-bottom-9 border-bottom">Do you still any question?</p>
                <p class="para pt-4">
                    Feel free to <a href="#" class="a-link">contact us</a> anytime using our contact form or visit our <a href="#" class="a-link">FAQ</a> page.
                </p>
            </div>
            <div class="col-md-4 offset-md-1">
                <p class="para space space-bottom-9 border-bottom">Your contact to the Infographics Newsroom</p>
                <div class="author-st pt-4">
                    <img src="<?php echo SITEPATH;?>images/author-profile.webp" alt="" class="img-fluid">
                    <div class="ps-4">
                        <h4 class="ttl-h4 mb-0">Alex</h4>
                        <p class="para">Sales Manager</p>
                        <p class="para"><a href="">alex@precedenceresearch.com</a></p>
                        <p class="para"><a href="#" class="a-link">(+44)-284841229</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="ttl-h3 space-bottom-8">Trusted by industry leaders</h2>
                <img src="<?php echo SITEPATH;?>images/clients.webp" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include("footer.php");?>

<!-- Infinite Scroll with Intersection Observer -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('.loader').show();
    var start = 0;
    var limit = 12; // Load 12 charts at a time
    var action = 'inactive'; // Prevent multiple AJAX requests at once
    var observer; // Declare the observer variable globally

    // Function to load charts
    function loadCharts(start) {
        $('.loader').show(); // Show loading spinner
        $.ajax({
            url: "<?php echo SITEPATH; ?>fetch-charts.php", // Separate file to handle AJAX requests
            method: "POST",
            data: {
                start: start,
                limit: limit
            },
            cache: false,
            success: function(data) {
                var charts = JSON.parse(data);
                if (charts.length > 0) {
                    $.each(charts, function(index, chart) {
                        var chartHtml = `
                            <div class="col-md-4 d-flex">
                                <div class="chart-hld">
                                    <img src="${chart.image_url}" alt="" class="img-fluid">
                                    <div class="chart-content">
                                        <h3 class=""><a href="<?php echo SITEPATH; ?>chart-detail/${chart.slug}">${chart.title}</a></h3>
                                        <p class="para">${chart.metadesc}</p>
                                        <a href="<?php echo SITEPATH; ?>chart-detail/${chart.slug}" class="a-link">Know More</a>
                                    </div>
                                </div>
                            </div>`;
                        $('#chart-container').append(chartHtml);
                    });

                    // Re-position the sentinel to be at the bottom of the newly loaded content
                    var sentinel = document.querySelector("#sentinel");
                    $('#chart-container').after(sentinel); // Move sentinel to the end of the page (not inside the container)
                    $('.loader').hide(); // Hide loading spinner
                    action = "inactive"; // Allow triggering next batch
                } else {
                    // No more charts to load, hide the loader and stop observing the sentinel
                    $('.loader').hide();
                    action = "end"; // No more charts to load
                    observer.disconnect(); // Stop observing the sentinel
                }
            },
            error: function() {
                // Handle errors like network issues or server errors
                $('.loader').hide(); // Hide loader on error
                action = "inactive"; // Reset action to allow retry on scroll
            }
        });
    }

    // Initial load of the first 12 charts
    loadCharts(start);

    // Intersection Observer to trigger loading of more charts
    observer = new IntersectionObserver(function(entries) {
        if (entries[0].isIntersecting && action == 'inactive') {
            action = 'active'; // Prevent multiple triggers
            start += limit; // Increment start by the limit for the next set of charts
            loadCharts(start);
        }
    });

    // Observe the sentinel element
    observer.observe(document.querySelector("#sentinel"));
});
</script>