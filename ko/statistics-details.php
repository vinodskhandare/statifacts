<?php 
require_once("precedence/classes/cls-chart.php");
require_once("precedence/classes/cls-graph.php");
$obj_chart = new Chart();
$obj_graph = new Graph();

if(isset($_GET['slug']))
{
    $slug=$_GET['slug'];
    $fields_report="*";
    //$condition_report="`predr_charts`.`slug`='".$slug."' AND `predr_charts`.`status`='Active'";
    $condition_report="`predr_statistics`.`slug`='".$slug."'";
    $report_detail_specifics=$obj_chart->getStatsDetails($fields_report,$condition_report,'','',0);
    $report_detail_specific=end($report_detail_specifics);
    
    if(empty($report_detail_specific)){
    header('Location: '.SITEPATH);
    die();
}
}
// Assuming 'pub_date' is in the format '2024-09-26'
$pub_date = $report_detail_specific['pub_date'];

// Create a DateTime object from the string
$date = new DateTime($pub_date);

// Format the date to 'M d, Y' (e.g., 'Sept 10, 2024')
$formatted_date = $date->format('F, Y');

// Get the protocol (http or https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Get the host (e.g., www.example.com)
$host = $_SERVER['HTTP_HOST'];

// Get the URI (e.g., /path/to/page)
$uri = $_SERVER['REQUEST_URI'];

// Combine them to get the full URL
$self_link = $protocol . $host . $uri;

// // Stacked Graph
// $field_graph="*";
// $report_ids = $report_detail_specific['id'];
// $condition_graph = "`predr_bar_graph`.`stat_id` = '" . $report_ids . "'";
// $graph_details = $obj_graph->getGraphStackedDetails($field_graph, $condition_graph, '', '', 0);
// $graph_data_json = base64_encode(json_encode($graph_details));

// Bar Graph
$field_graph="*";
$report_ids = $report_detail_specific['id'];
$condition_graph = "`predr_graph`.`stat_id` = '" . $report_ids . "'";
$graph_Bardetails = $obj_graph->getGraphDetails($field_graph, $condition_graph, '', '', 0);
$barGraph_data_json = base64_encode(json_encode($graph_Bardetails));

// // Column Graph
// $field_graph="*";
// $report_ids = $report_detail_specific['id'];
// $condition_graph = "`predr_column_graph`.`stat_id` = '" . $report_ids . "'";
// $graph_Columndetails = $obj_graph->getColumnGraphDetails($field_graph, $condition_graph, '', '', 0);
// $columnGraph_data_json = base64_encode(json_encode($graph_Columndetails));

// // Point Graph
// $field_graph="*";
// $report_ids = $report_detail_specific['id'];
// $condition_graph = "`predr_point_graph`.`stat_id` = '" . $report_ids . "'";
// $graph_Pointdetails = $obj_graph->getPointGraphDetails($field_graph, $condition_graph, '', '', 0);
// $pointGraph_data_json = base64_encode(json_encode($graph_Pointdetails));

// // Pie Graph
// $field_graph="*";
// $report_ids = $report_detail_specific['id'];
// $condition_graph = "`predr_pie_chart`.`stat_id` = '" . $report_ids . "'";
// $graph_Piedetails = $obj_graph->getPieGraphDetails($field_graph, $condition_graph, '', '', 0);
// $pieGraph_data_json = base64_encode(json_encode($graph_Piedetails));
$page = "chartList";
$meta_title=$report_detail_specific['metatitle'];
$meta_description=$report_detail_specific['metadesc'];
$meta_keyword="";
?>
<?php include("header.php");?>

    <!--<div id="stackedGraphData" style="display:none;"><?php  echo $graph_data_json; ?></div>-->
    <div id="barGraphData" style="display:none;"><?php echo $barGraph_data_json; ?></div>
    <!--<div id="columnGraphData" style="display:none;"><?php  echo $columnGraph_data_json; ?></div>-->
    <!--<div id="pointGraphData" style="display:none;"><?php  echo $pointGraph_data_json; ?></div>-->
    <!--<div id="pieGraphData" style="display:none;"><?php echo $pieGraph_data_json; ?></div>-->

<div class="ptb-1">
    <div class="container plr">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                     <li class="breadcrumb-item">
                        Statistics
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $report_detail_specific['metatitle']; ?></li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="ptb pt-0">
    <div class="container plr">
        <div class="row">
            <div class="col-md-12 bg-light-gr pt-5">     
                <h1 cla1s="ttl-h3 border-bottom"><?php echo $report_detail_specific['title']; ?></h1>
                <p class="para border-bottom space-top-bottom-1"> <?php echo $formatted_date; ?></p>
            </div>
        </div>
        <div class="row bg-light-bl padding-right padding-left pb-4">
            <div class="col-md-8">
                <div class="chart-details-info pt-4">
                   <?php echo $report_detail_specific['view_desc']; ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="author-st pt-4">
                    <img src="<?php echo SITEPATH;?>images/author-profile.jpeg" alt="" class="img-fluid rounded-circle border" width="90" height="90">
                    <div class="ps-4">
                        <h4 class="ttl-h4 mb-0 pb-2">Alex T</h4>
                        <p class="para">Sales Manager</p>
                        <p class="para"><a href="tel:+1 650 460 3308" class="a-link text-dark">+1 650 460 3308</a></p>
                        <p class="para"><a href="mailto:sales@statifacts.com" class="a-link">sales@statifacts.com</a></p>
                    </div>
                </div>
            </div>
            <div class="col-md-8 border d-none">
               <img src="<?php echo SITEPATH;?>images/sample-chart-img.jpeg" alt="" class="img-fluid">
            </div>
            <div class="col-md-4 bg-white p-4 border d-none">
                <div class="dwn-hld">
                    <h5 class="ttl-h4">DESCRIPTION</h5>
                    <p class="para">
                        There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form
                    </p>
                    <div class="text-center mt-4 border-top border-bottom pt-4 pb-4">
                        <a href="#" class="common-btn btn">Download Chart</a>
                    </div>
                </div>
                <div class="d-flex margin-top-2">
                    <a href="#" class="fb-btn social-btn w-100 me-3">
                        <img src="<?php echo SITEPATH;?>images/twitter-new-logo.webp" alt="" class="img-fluid" width="18" height="18">
                    </a>
                    <a href="#" class="ln-btn social-btn w-100 me-3">
                        <img src="<?php echo SITEPATH;?>images/twitter-new-logo.webp" alt="" class="img-fluid" width="18" height="18">
                    </a>
                    <a href="#" class="tw-btn social-btn w-100">
                        <img src="<?php echo SITEPATH;?>images/twitter-new-logo.webp" alt="" class="img-fluid" width="18" height="18">
                    </a>
                </div>
                <div class="margin-top-2 border-top pt-4">
                    <p class="h4">URL TO BE USED AS
                        <a href="" class="a-link"> REFERENCE LINK:</a>
                    </p>
                    <div class="form-floating mt-3">
                      <textarea class="form-control pt-3" rows="3"><?php echo $self_link; ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$searchKey = str_replace("Market", "", $report_detail_specific['metatitle']);
$words = explode(' ', $searchKey);
$searchTerms = array_slice($words, 0, 4); // Take the first 4 words
$searchConditionParts = [];

foreach ($searchTerms as $word) {
    $word = trim($word);
    if (!empty($word)) {
        $searchConditionParts[] = "`metatitle` LIKE '%$word%'";
    }
}

$searchCondition = implode(' OR ', $searchConditionParts);

$fields_report = "id, title, slug, view_desc";
$condition_report = "`predr_statistics`.`status`='Active' AND ($searchCondition) AND id!=" . $report_detail_specific['id'];
$orderby_report = "`predr_statistics`.`id` DESC";
$report_details = $obj_chart->getStatsDetails($fields_report, $condition_report, $orderby_report, 3, 0);

// Fallback logic: If no related charts are found, fetch 3 random charts
if (empty($report_details)) {
    $condition_random = "`predr_statistics`.`status`='Active' AND id!=" . $report_detail_specific['id'];
    $orderby_random = "RAND()";
    $report_details = $obj_chart->getStatsDetails($fields_report, $condition_random, $orderby_random, 3, 0);
}
?>
<div class="ptb pt-0">
        <div class="container">
            <div class="row">
                <?php if(isset($report_details) && !empty($report_details)){ ?> 
                    <div class="col-md-12">
                        <h2 class="text-center ttl-up space-bottom-7">Related Stats</h2>
                         <div class="row">
                        <?php $i=1; foreach($report_details as $report){
                        // Extract the first image URL from $report['view_desc']
                            $first_image_url = '';
                            if (preg_match('/<img[^>]+src="([^">]+)"/i', $report['view_desc'], $match)) {
                                $first_image_url = $match[1]; // Get the first image URL from the match
                            } else {
                                $first_image_url = SITEPATH . 'images/gr-pr.png'; // Fallback image if no image found in view_desc
                            }
                        ?>
                            <div class="col-md-4">
                                <div class="rlt-rp d-flex border-end">
                                    <img src="<?php echo $first_image_url; ?>" alt="<?php echo $report['title']; ?>" class="" width="100" height="50">
                                    <h3 class="ms-3 font-16">
                                    <a href="<?php echo SITEPATH . 'statistics/' . $report['slug']; ?>" class="text-dark"> <?php echo $report['title']; ?> </a> </h3> 
                                </div>
                            </div>
                        <?php  } ?> 
                        </div>
                    </div>
                <?php } ?>  
            </div>
        </div>
    </div>
 
<div class="ptb pt-0 d-none">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h2 class="ttl-h3 text-center space-bottom-7">Frequently asked question</h2>
                <div class="accordion accordion-flush faq-main" id="accordionFlushExample">
                  <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingOne">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                         How big is the offshore support vessel industry?
                      </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>
                              Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the first item's
                              accordion body.
                          </p>
                          </div>
                    </div>
                  </div>
                  <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingTwo">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                         How big is the offshore support vessel industry?
                      </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the second item's
                            accordion body. Let's imagine this being filled with some actual content.
                          </p>
                          </div>
                    </div>
                  </div>
                  <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingThree">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                        How big is the offshore support vessel industry?
                      </button>
                    </h2>
                    <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third 
                          item's accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at
                          first glance, a bit more representative of how this would look in a real-world application.
                          </p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ptb price-banner">
    <div class="container plr">
        <div class="row">
            <div class="col-md-12">
                <h2 class="sub-ttl space-bottom-6">Full Statistical Access Begins at Our Lowest Price*</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 d-flex">
                <div class="s-price w-100 bg-white">
                    <span class="price">
                         $0
                    </span>
                    <h2>Basic Account</h2>
                    <p class="border-bottom">For Single users</p>
                    <p>Always free</p>
                    <ul class="list-unstyled">
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                            Free Insight Hub 
                        </li>
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                           Unlock Free Analytics 
                        </li>
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                           24/7 Insight Service 
                        </li>
                    </ul>
                     <div class="text-center mt-6">
                        <a href="<?php echo SITEPATH;?>register" class="btn common-btn">Register Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex flex-direction-column">
                <div class="base-btn btn common-btn">
                    Based on your interest
                </div>
                <div class="s-price w-100 border-bl bg-white">
                    <span class="price">
                         $495
                    </span>
                    <span class="font-14">
                        (Per Month)
                    </span>
                    <h2>Single User License </h2>
                    <p class="border-bottom">For Single users</p>
                    <p>Per Month, Billed Annually </p>
                    <ul class="list-unstyled">
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                           Precision Support Ready 
                        </li>
                         <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                           Prime Data Reach 
                        </li>
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                            Seamless Stats Access 
                        </li>
                    </ul>
                    <div class="text-center mt-6">
                        <a href="<?php echo SITEPATH;?>get-a-subscription" class="btn common-btn active">Select Plan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="s-price w-100 bg-white">
                    <span class="price">
                         $695
                    </span>
                    <span class="font-14">
                        (Per Month)
                    </span>
                    <h2>Corporate Users</h2>
                    <p class="border-bottom">For Unlimited Users</p>
                    <p>Billed Annually </p>
                    <ul class="list-unstyled">
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                            Exclusive Data Vault 
                        </li>
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                           All-in-One Access 
                        </li>
                        <li>
                            <img src="<?php echo SITEPATH;?>images/price-section-tick.webp" alt="" class="img-fluid" width="16" height="16">
                            Elite Support Gateway 
                        </li>
                    </ul>
                    <div class="text-center mt-6">
                        <a href="<?php echo SITEPATH;?>get-a-subscription?" class="btn common-btn">Select Plan</a>
                    </div>
                </div>
            </div>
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
                    Feel free to <a href="<?php echo SITEPATH;?>contact-us" class="a-link">contact us</a> anytime using our contact form or visit our <a href="<?php echo SITEPATH;?>faqs" class="a-link">FAQ</a> page.
                </p>
            </div>
            <div class="col-md-4 offset-md-1">
                <p class="para space space-bottom-9 border-bottom">Your contact to the Infographics Newsroom</p>
                <div class="author-st pt-4">
                    <img src="<?php echo SITEPATH;?>images/author-profile.jpeg" alt="author" class="img-fluid rounded-circle border" width="90" height="90">
                    <div class="ps-4">
                        <h4 class="ttl-h4 mb-0">Alex</h4>
                        <p class="para">Sales Manager</p>
                        <p class="para"><a href="tel:+1 650 460 3308" class="a-link text-dark">+1 650 460 3308</a></p>
                        <p class="para"><a href="mailto:sales@statifacts.com" class="a-link">sales@statifacts.com</a></p>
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
                <img src="<?php echo SITEPATH;?>images/clients-logo.webp" alt="clients" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include("stats-detail-graph.php");?>
<?php include("footer.php");?>