<?php 
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();

$fields_report="id,title,view_desc,pub_date,slug,metadesc";
$condition_report="`predr_statistics`.`status`='Active'";
$orderby_report="`predr_statistics`.`pub_date` DESC";
$report_details=$obj_chart->getStatsDetails($fields_report,$condition_report,$orderby_report,'',0);

$page = "chartList";
$meta_title="Statistics - ".SITETITLE;
$meta_keyword="";
$meta_description="";
include("header.php");
?>
<div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH;?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Statistics</li>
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
                <p class="ttl-up">Chart Spotlight</p>
                <h1 class="sub-ttl space-bottom-5">Mapping Daily Insights in a Glance</h1>
            </div>
        </div>
        <div class="row">
            <?php if (isset($report_details) && !empty($report_details)) {
                foreach ($report_details as $charts) {
                    // Extract the first image URL from $charts['view_desc']
                    $first_image_url = '';
                    if (preg_match('/<img[^>]+src="([^">]+)"/i', $charts['view_desc'], $match)) {
                        $first_image_url = $match[1]; // Get the first image URL from the match
                    } else {
                        $first_image_url = SITEPATH . 'images/report1.webp'; // Fallback image if no image found in view_desc
                    }
            ?>
                <div class="col-md-4 d-flex">
                    <div class="chart-hld">
                        <a href="<?php echo SITEPATH . 'statistics/' . $charts['slug']; ?>" rel="nofollow" target="_blank"><img src="<?php echo $first_image_url; ?>" alt="" class="img-fluid"></a>
                        <div class="chart-content">
                            <h3 class=""><a href="<?php echo SITEPATH . 'statistics/' . $charts['slug']; ?>" target="_blank" rel="nofollow"><?php echo $charts['title']; ?></a></h3>
                            <p class="para"><?php echo $charts['metadesc']; ?></p>
                            <a href="<?php echo SITEPATH . 'statistics/' . $charts['slug']; ?>" class="a-link">Know More</a>
                        </div>
                    </div>
                </div>
            <?php } 
            } else { 
                echo "No Charts Available"; 
            } ?>
        </div>
    </div>
</div>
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
<!--<div class="ptb bg-light-bl">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-md-12 text-center">-->
<!--                <h2 class="ttl-h3 space-bottom-8">Contact</h2>-->
<!--                <h3 class="ttl-h4 fw-nl space-bottom-7">Get in touch with Us. We are happy to help</h3>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="row">-->
<!--            <div class="col-md-4 offset-md-1">-->
<!--                <p class="para space space-bottom-9 border-bottom">Do you still any question?</p>-->
<!--                <p class="para pt-4">-->
<!--                    Feel free to <a href="#" class="a-link">contact us</a> anytime using our contact form or visit our <a href="#" class="a-link">FAQ</a> page.-->
<!--                </p>-->
<!--            </div>-->
<!--            <div class="col-md-4 offset-md-1">-->
<!--                <p class="para space space-bottom-9 border-bottom">Your contact to the Infographics Newsroom</p>-->
<!--                <div class="author-st pt-4">-->
<!--                    <img src="<?php echo SITEPATH;?>images/author-profile.webp" alt="" class="img-fluid">-->
<!--                    <div class="ps-4">-->
<!--                        <h4 class="ttl-h4 mb-0">Alex</h4>-->
<!--                        <p class="para">Sales Manager</p>-->
<!--                        <p class="para"><a href="">alex@precedenceresearch.com</a></p>-->
<!--                        <p class="para"><a href="#" class="a-link">(+44)-284841229</a></p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!--<div class="ptb">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-md-12 text-center">-->
<!--                <h2 class="ttl-h3 space-bottom-8">Trusted by industry leaders</h2>-->
<!--                <img src="<?php echo SITEPATH;?>images/clients-logo.webp" alt="" class="img-fluid">-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<?php include("footer.php");?>