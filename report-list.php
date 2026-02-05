<?php 
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();

$fields_featured_report="*";
$condition_featured_report="`predr_reports`.`status`='Active' and `predr_reports`.`featured`='1'";
$orderby_featured_report="rand()";
$report_featured_detail_all=$obj_report->getReportDetails($fields_featured_report,$condition_featured_report,$orderby_featured_report,4,0);

$fields_category = "catId,catName,slug";
$condition_category="`predr_category`.`status`='Active'";
$category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);

$meta_title="Latest Industry Statistics and Trends | Statifacts";
$meta_description="Discover the most up-to-date statistics and insightful data trends across various industries with Statifacts";
$meta_keyword="";

$page= "report-list"; 
?>
<style>
    .pagedots{
        font-size: 1.2rem;
        color: #000;
        padding: 0.7rem 1.2rem;
        border-radius: 0.5rem;
    }
    .loader {
        text-align: center;
        padding: 20px;
    }
    .loading-img {
        width: 50px;
        height: 50px;
    }
</style>
<?php include("header.php");?>
 <div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                      <li class="breadcrumb-item"><a href="<?php echo SITEPATH;?>">
                          Home
                      </a></li>
                      <?php if(isset($_GET['shortcode'])){?>
                      <li class="breadcrumb-item" aria-current="page"><a href="<?php echo SITEPATH;?>reports-store" class="text-white">Outlook</a></li>
                      
                      <li class="breadcrumb-item active" aria-current="page"><?php echo ucfirst($category_wise['catName']);?></li>
                      <?php } else {?>
                      <li class="breadcrumb-item active" aria-current="page">Outlook</li>
                      <?php }?>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <p class="text-center ttl-up">Insights</p>
                    <h1 class="sub-ttl text-center space-bottom-7">Key Insights for Your Analysis</h1>
                
                <ul class="taglist m-0">
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'ai'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/ai-icon.webp" class="img-fluid" alt="ai" width="40" height="40"></span>AI</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'iot'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/lot-icon.webp" class="img-fluid" alt="iot" width="40" height="40"></span> IoT</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'generative-ai'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/generative-icon.webp" class="img-fluid" alt="generative" width="40" height="40"></span> Generative AI</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'sensor'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/sensor-icon.webp" class="img-fluid" alt="Sensor" width="40" height="40"></span> Sensor</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'healthcare-it'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/healthcare-icon.webp" class="img-fluid" alt="Healthcare IT" width="40" height="40"></span> Healthcare IT</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'dental'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/dental-icon.webp" class="img-fluid" alt="" width="40" height="40"></span> Dental</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'biotechnology'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/biotechnology-icon.webp" class="img-fluid" alt="biotechnology" width="40" height="40"></span> Biotechnology</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'solar'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/solar-icon.webp" class="img-fluid" alt="Solar" width="40" height="40"></span> Solar</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'electric-vehicle'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/electric-vehicle-icon.webp" class="img-fluid" alt="electric-vehicle" width="40" height="40"></span> Electric Vehicle</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'packaging'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/packaging-icon.webp" class="img-fluid" alt="Packaging" width="40" height="40"></span> Packaging</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'hydrogen'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/hydrogen-icon.webp" class="img-fluid" alt="Hydrogen" width="40" height="40"></span> Hydrogen</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'semiconductor'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/semiconductor-icon.webp" class="img-fluid" alt="Semiconductor" width="40" height="40"></span> Semiconductor</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Report List Container -->
<div class="ptb">
    <div class="container">
        <div id="report-container">
            <!-- Reports will be loaded here dynamically -->
        </div>
        <div class="loader">
            <img src="<?php echo SITEPATH; ?>images/loading.gif" alt="Loading..." class="loading-img" style="display:none;">
        </div>
        <!-- Sentinel Element -->
        <div id="sentinel" style="height: 1px;"></div> <!-- This is the observer trigger -->
    </div>
</div>

<div class="">
    <button class="back-to-top" type="button"></button>
</div>

<?php include("footer.php");?>
<!-- Infinite Scroll with Intersection Observer -->
<script>
$(document).ready(function() {
    $('.loading-img').show();
    var start = 0;
    var limit = 10;
    var shortcode = '<?php echo isset($_GET['shortcode']) ? $_GET['shortcode'] : ''; ?>';
    var action = 'inactive';

    function loadReports(start) {
        if(action == "end") return; // Stop if no more reports

        $('.loading-img').show();
        $.ajax({
            url: "<?php echo SITEPATH; ?>fetch-reports.php",
            method: "POST",
            data: { start: start, limit: limit, shortcode: shortcode },
            cache: false,
            success: function(data) {
                var reports = JSON.parse(data);
                if (reports.length > 0) {
                    $.each(reports, function(index, report) {
                        var reportHtml = `
                            <div class="row space-top-bottom-2">
                                <div class="col-md-10 offset-md-1 border-bottom">
                                    <div class="report-lst-main">
                                        <h2 class="ttl-h3">
                                            <a href="<?php echo SITEPATH;?>outlook/${report.slug}" target="_blank">${report.reportSubject}</a>
                                        </h2>
                                        <p class="para">${report.meta_description}</p>
                                        <p class="ttl-h3 pt-3 pb-2 rprice">$ ${report.price}</p>
                                        <p class="date">${new Date(report.reportDate).toDateString()}</p>
                                    </div>
                                </div>
                            </div>`;
                        $('#report-container').append(reportHtml);
                    });
                    $('.loading-img').hide();
                    action = "inactive";

                    // After loading, check if sentinel is still visible
                    checkSentinel();
                } else {
                    $('.loading-img').hide();
                    action = "end"; // No more reports
                }
            }
        });
    }

    // Intersection Observer
    var observer = new IntersectionObserver(function(entries) {
        if(entries[0].isIntersecting && action == "inactive") {
            action = "active";
            start += limit;
            loadReports(start);
        }
    }, { threshold: 0.1 }); // trigger when 10% of sentinel is visible

    var sentinel = document.querySelector("#sentinel");
    observer.observe(sentinel);

    // Check if sentinel is in viewport, and load if needed
    function isInViewport(element) {
        var rect = element.getBoundingClientRect();
        return (rect.top < window.innerHeight && rect.bottom >= 0);
    }

    function checkSentinel() {
        if(isInViewport(sentinel) && action == "inactive") {
            action = "active";
            start += limit;
            loadReports(start);
        }
    }

    // Initial load and check if sentinel is visible
    loadReports(start);
});

</script>

<script>
    // Back to top
        $(window).scroll(function() {
          $('button.back-to-top').toggleClass('show', $(this).scrollTop() > 700);
        });
        
        $('button.back-to-top').click(function() {
          $('html, body').animate({ scrollTop: 0 }, 200);
          return false;
        });
</script>