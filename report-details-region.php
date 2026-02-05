<?php 
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");
require_once("precedence/classes/cls-author.php");
require_once("precedence/classes/cls-sample.php");
require_once("precedence/classes/cls-country.php");

$obj_author = new Author();
$obj_report = new Report();
$obj_country = new Country();
$obj_sample = new Sample();
$obj_category = new Category();

if(isset($_GET['region']) && !empty($_GET['region'])){

$regionShort = $_GET['region'];

}

if(isset($_GET['slug']))
{
    $slug=$_GET['slug'].'-market';
    $fields_report="*";
    $condition_report="`predr_reports`.`slug`='".$slug."'";
    $report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
    $report_detail_specific=end($report_detail_specifics);
    
    $articleURL = SITEPATH.'outlook/'.$slug;
    
    if(empty($report_detail_specific)){
    header('Location: '.SITEPATH);
    die();
}

    $fields_category = "catId,catName,slug";
    $condition_category="`predr_category`.`catId`='".$report_detail_specific['CatId']."'";
    $category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);
    $category_detail=end($category_details);
    
    $report_id = $report_detail_specific['report_id'];
    $fields = "*"; // Update with your actual column names
    $condition = "`predr_sample_RegionalData`.`sampleId` = '$report_id'";
    $region_data = $obj_sample->getRegionalDetails($fields, $condition, '', '', 0);
    $region_data = end($region_data);
    
    if(!isset($region_data) && empty($region_data)){
        header('Location: '.SITEPATH);
        die();
    }
    $regionMetaTitle ='';
    $regionMetaDescription = '';
    if($regionShort=="north-america"){
    $regionFull = $region_data['northAmericac'];
    $regionCountry = $region_data['northAmerica'];
    $regionMetaTitle = $region_data['northAmericacMetaTitle'];
    $regionMetaDescription =$region_data['northAmericacMetaDescription'];
    $region = "NA";
    
        if(empty($region_data['northAmericac'])){
            header('Location: '.SITEPATH);
            die();
        }
    
    }else if($regionShort=="europe"){
        $regionFull = $region_data['europec'];
        $regionCountry = $region_data['europe'];
        $regionMetaTitle = $region_data['europecMetaTitle'];
        $regionMetaDescription =$region_data['europecMetaDescription'];
        $region = "EU";
        
        if(empty($region_data['europec'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else if($regionShort=="asia-pacific"){
        $regionFull = $region_data['asiaPacificc'];
        $regionCountry = $region_data['asiaPacific'];
        $regionMetaTitle = $region_data['asiaPacificcMetaTitle'];
        $regionMetaDescription =$region_data['asiaPacificcMetaDescription'];
        $region = "APAC";
        
        if(empty($region_data['asiaPacificc'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else if($regionShort=="latin-america"){
        $regionFull = $region_data['lac'];
        $regionCountry = $region_data['la'];
        $regionMetaTitle = $region_data['lacMetaTitle'];
        $regionMetaDescription =$region_data['lacMetaDescription'];
        $region = "LA";
        
        if(empty($region_data['lac'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else if($regionShort=="middle-east-africa"){
        $regionFull = $region_data['meac'];
        $regionCountry = $region_data['mea'];
        $regionMetaTitle = $region_data['meacMetaTitle'];
        $regionMetaDescription =$region_data['meacMetaDescription'];
        
        $region = "MEA";
        
        if(empty($region_data['meac'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else{

     // Country 
    
        $report_id = $report_detail_specific['report_id'];
        $fields = "*"; 
        $condition = "`predr_sample_CountryData`.`sampleId` = '$report_id'";
        $counties_data = $obj_sample->getCountryDataDetails($fields, $condition, '', '', 0);
        $counties_data = end($counties_data);
        
        $regionShort = str_replace("-"," ", $regionShort);
        
        $counties_array = $counties_data['country'];
    
        $countries_array = explode(", ", $counties_array);
    
        $regionShort = strtolower($regionShort);
        $countries_array = array_map('strtolower', $countries_array);
        
        // Check if $regionShort exists in $countries_array (case-insensitive)
        if (in_array($regionShort, $countries_array)) {
            $regionCountry = ucwords(str_replace("And", "and", ($regionShort)));
            $CountryN = $regionCountry;
            $region = "NA";
            $countryLevel = "1";
        } else {
                header('Location: '.SITEPATH);
                die();
        }
    
        $countryDescriptionData = json_decode($counties_data['countryDescription'], true);
    
        if (in_array($regionShort, $countries_array)) {
            
            $regionCountry = ucwords(str_replace("And", "and", $regionShort));
    
                if (isset($countryDescriptionData[$regionCountry])) {
                    
                    $data = $countryDescriptionData[$regionCountry];
                    $regionMetaTitle = $data['metaTitle'] ?? '';
                    $regionMetaDescription = $data['metaDescription'] ?? '';
                    $countryDescription = $data['countryDescription'] ?? '';
                    
                } 
        } else{
                header('Location: '.SITEPATH);
                die();
            }
        // End Country
        }
    
    }

$regionMetaTitle = isset($_POST['regionMetaTitle']) ? $_POST['regionMetaTitle'] : $regionMetaTitle;
$regionMetaDescription = isset($_POST['regionMetaDescription']) ? $_POST['regionMetaDescription'] : $regionMetaDescription;

if($category_detail!="Chemical and Material"){
    $meta_title= str_replace("Price", "Revenue", strip_tags($regionMetaTitle));
    
}else{
    $meta_title=strip_tags($region_data['meta_title']);
}
$meta_description= 'Price: USD '.$report_detail_specific['price'].', '.strip_tags($regionMetaDescription);
$meta_keyword=strip_tags($report_detail_specific['meta_keywords']); 
$canonical= SITEPATH.$report_detail_specific['slug'];

$page = "report-detail";
$social = 1;
?>
<?php include("header.php");?>
<link rel="stylesheet" href="<?php echo SITEPATH; ?>css/report-details.css">
<?php 
require_once("precedence/classes/cls-graph.php");

$obj_graph = new Graph();

// Fetch report details from predr_sample_sampleTitle
$report_ids = $report_detail_specific['report_id'];

$fields_report = "*";
$condition_report = "`predr_sample_sampleTitle`.`reportId` = '" . $report_ids . "'";
$report_detailgraph = $obj_sample->getSampleSingleDetails($fields_report, $condition_report, '', '', 0);
$graph_detail_specific = end($report_detailgraph);

if(isset($graph_detail_specific) && !empty($graph_detail_specific)){
// Fetch segment details from predr_sample_segmentTitle
$field_graph = "*";
$condition_graph = "`predr_sample_segmentTitle`.`sampleId` = '" . $graph_detail_specific['id'] . "'";
$graph_details = $obj_graph->getGraphStackedDetailsAdd($field_graph, $condition_graph, '', '', 0);

// Initialize an array to hold the combined data of segments and subsegments
$graph_details_with_subsegments = [];

// Loop through each segment to fetch corresponding subsegments
foreach ($graph_details as $segment) {
    // Fetch subsegment details from predr_sample_subsegmentTitle for the current segment
    $subsegment_condition = "`predr_sample_subsegmentTitle`.`segmentId` = '" . $segment['segmentId'] . "'";
    $subsegment_details = $obj_sample->getSubsegmentDetails('*', $subsegment_condition, '', '', 0);

    // Combine the subsegment details with the segment details
    $segment['subsegments'] = $subsegment_details;
    $segment['regional'] = $graph_detail_specific['regional'];
    $segment['by_region'] = $graph_detail_specific['by_region'];
    
    // Append the combined segment and subsegment details to the result array
    $graph_details_with_subsegments[] = $segment;
}

// Encode the combined segment and subsegment data in JSON format
$graph_data_json = base64_encode(json_encode($graph_details_with_subsegments));

}

// Bar Graph
$field_graph="*";
$report_ids = $report_detail_specific['report_id'];
$condition_graph = "`predr_column_graph`.`report_id` = '" . $report_ids . "'";
$graph_Columndetails = $obj_graph->getColumnGraphDetails($field_graph, $condition_graph, '', '', 0);
$columnGraph_data_json = base64_encode(json_encode($graph_Columndetails));

// Point Graph
$field_graph="*";
$report_ids = $report_detail_specific['report_id'];
$condition_graph = "`predr_point_graph`.`report_id` = '" . $report_ids . "'";
$graph_Pointdetails = $obj_graph->getPointGraphDetails($field_graph, $condition_graph, '', '', 0);
$pointGraph_data_json = base64_encode(json_encode($graph_Pointdetails));

// Pie Graph
$field_graph="*";
$report_ids = $report_detail_specific['report_id'];
$condition_graph = "`predr_pie_chart`.`report_id` = '" . $report_ids . "'";
$graph_Piedetails = $obj_graph->getPieGraphDetails($field_graph, $condition_graph, '', '', 0);
$pieGraph_data_json = base64_encode(json_encode($graph_Piedetails));

?>
<div id="stackedGraphData" style="display:none;"><?php echo $graph_data_json; ?></div>
<div id="columnGraphData" style="display:none;"><?php echo $columnGraph_data_json; ?></div>
<div id="pointGraphData" style="display:none;"><?php echo $pointGraph_data_json; ?></div>
<div id="pieGraphData" style="display:none;"><?php echo $pieGraph_data_json; ?></div>

<style>
    .highcharts-credits { display: none; }
    .access-btn {
        font-size: 14px;
        padding: 8px 16px;
        margin-bottom: 10px;
    }
    .graph_title{ font-size:1.7rem;}
    .access-button-container{position: absolute;top: 50%;left: 50%;transform: translate(-50px, -50px);}
    .button-large {font-size: 15px;
    padding: .7em 1.4em;
    background: #0f2a7b;
    border-color: #0f2a7b;
    font-weight: 600;
    }
    .w-7{ width:7%}
    .graph_chart_view .highcharts-point{opacity:.5;}
</style>
<?php
$content = $report_detail_specific['highlights'];

// Use a regular expression to extract the first image source
if (preg_match('/<img[^>]+src="([^">]+)"/', $content, $match)) {
    $first_image_url = $match[1]; // First image URL
} else {
    $first_image_url="";
}
?>
</script>
<script type="application/ld+json">
{
  "@context": "
https://schema.org"
,
  "@type": "Article",
  "headline": "<?php echo $meta_title; ?>",
  "description": "<?php echo $meta_description; ?>",
  "imageUrl": "<?php echo SITEPATH.str_replace("../","",$first_image_url); ?>"
,
  "author": {
    "@type": "Organization",
    "name": "Statifacts"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Statifacts",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.statifacts.com/images/statifacts-logo.svg"
    }
  },
  "datePublished": "<?php echo $report_detail_specific['reportDate']; ?>",
  "dateModified": "<?php echo $report_detail_specific['reportDate']; ?>"
}
</script>

<script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement":
    [
    {
    "@type": "ListItem",
    "position": 1,
    "item":
    {
    "type":"Website",
    "@id": "/",
    "name": "Home"
    }
    },
    {
    "@type": "ListItem",
    "position": 2,
    "item":
    {
    "type":"WebPage",
    "@id": "/industry/<?php echo $category_detail['slug'];?>",
    "name": "<?php echo $category_detail['catName'];?>"
    }
    },
    {
    "@type": "ListItem",
    "position": 3,
    "item":
    {
    "type":"WebPage",
    "@id": "/<?php echo $report_detail_specific['slug'] ?>",
    "name": "<?php echo $meta_title;?>"
    }
    }
    ]
    }
</script>

<style>
    .pt-11{
        padding-top: 15px !important;
    }
</style>

<div class="ptb-1">
    <div class="container plr">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Report details</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<?php $articleURL = SITEPATH.'outlook/'.$slug; ?>
<div class="sticky-social-icon">
    <ul class="list-unstyled">
        <li>
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($articleURL); ?>&text=Check%20this%20out!" target="_blank" rel="nofollow">
                <img src="<?php echo SITEPATH;?>images/twitter-logo-1.webp" alt="Twitter" class="img-fluid" width="30" height="30">
            </a>
        </li>
        <li>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($articleURL); ?>" target="_blank" rel="nofollow">
                <img src="<?php echo SITEPATH;?>images/facebook-logo.webp" alt="Facebook" class="img-fluid" width="30" height="30">
            </a>
        </li>
        <li>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo rawurlencode($articleURL); ?>" target="_blank" rel="nofollow">
                <img src="<?php echo SITEPATH;?>images/linkedin-logo.webp" alt="LinkedIn" class="img-fluid" width="30" height="30">
            </a>
        </li>
    </ul>
</div>


<div class="ptb pt-0">
    <div class="container plr">
        <div class="row bg-light-bl padding-right padding-left">
            <div class="col-md-9 space-top-bottom-2">
               
                <h1 class="ttl space-bottom-9 fw-600"><?php  $regionFull = isset($regionFull) ? $regionFull : '';  if(isset($CountryN) && !empty($CountryN)){ echo str_replace("Worldwide", $CountryN, $report_detail_specific['reportSubject']); }else{ echo str_replace("Worldwide", $regionFull, $report_detail_specific['reportSubject']); } ?></h1>
                
                <?php
                $firstTabActive = false; // Track if the first active tab is set
                ?>
             <?php if (!empty($region_data['asiaPacificcDescription']) || !empty($region_data['europecDescription']) || !empty($region_data['northAmericacDescription']) || !empty($region_data['lacDescription']) || !empty($region_data['meacDescription']) || !empty($countryDescription)): ?>    
        <div class="nav nav-tabs menu-tabs" id="nav-tab" role="tablist">
            <button class="nav-link <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab1-tab" data-bs-toggle="tab" data-bs-target="#nav-tab1" type="button" role="tab" aria-controls="nav-tab1" aria-selected="true">Highlights</button>
         <?php endif; ?>
        
        <?php if (!empty($report_detail_specific['keyPlayer'])): ?>
            <button class="nav-link <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab4-tab" data-bs-toggle="tab" data-bs-target="#nav-tab4" type="button" role="tab" aria-controls="nav-tab4" aria-selected="true">Key Players</button>
        <?php endif; ?>
        
        <a class="nav-link" id="nav-tab6-tab" data-bs-target="#nav-tab6" type="button" 
            role="tab" aria-controls="nav-tab6" aria-selected="false"> Statistics
        </a>
        <button class="nav-link" id="nav-tab7-tab" data-bs-toggle="tab" data-bs-target="#nav-tab7" type="button" role="tab" aria-controls="nav-tab7" aria-selected="false">
             Research Methodology
        </button>
    </div>
                <div class="tab-content" id="nav-tabContent">
        <?php $firstPaneActive = false; // Track the active content pane ?>
        
                    <div class="tab-pane fade <?php if (!$firstPaneActive) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab1" role="tabpanel" aria-labelledby="nav-tab1-tab">
                        <div class="tab-data">
                            <?php 
                                // Use regex to find images and wrap them with an anchor tag for popup functionality
                                if(isset($region_data['asiaPacificcDescription']) && !empty($region_data['asiaPacificcDescription']) && !empty($region_data['asiaPacificc']) && $regionShort=="asia-pacific"){
                                    $report_detail_specific['introduction'] = $region_data['asiaPacificcDescription'];
                                }elseif(isset($region_data['europecDescription']) && !empty($region_data['europecDescription']) && !empty($region_data['europec']) && $regionShort=="europe"){
                                    $report_detail_specific['introduction'] = $region_data['europecDescription'];
                                }elseif(isset($region_data['northAmericacDescription']) && !empty($region_data['northAmericacDescription']) && !empty($region_data['northAmericac']) && $regionShort=="north-america"){
                                    $report_detail_specific['introduction'] = $region_data['northAmericacDescription'];
                                }elseif(isset($region_data['lacDescription']) && !empty($region_data['lacDescription']) && !empty($region_data['lac']) && $regionShort=="latin-america"){
                                    $report_detail_specific['introduction'] = $region_data['lacDescription'];
                                }elseif(isset($region_data['meacDescription']) && !empty($region_data['meacDescription']) && !empty($region_data['meac']) && $regionShort=="middle-east-africa"){
                                    $report_detail_specific['introduction'] = $region_data['meacDescription'];
                                }elseif(isset($countryDescription) && !empty($countryDescription) && !empty($countryDescription)){
                                    $report_detail_specific['introduction'] = $countryDescription;
                                }
                                // else{
                                //     $report_detail_specific['introduction'] = $region_data['europecDescription'];
                                // }
                                
                                if(isset($report_detail_specific['introduction']) && !empty($report_detail_specific['introduction'])){
                                    $highlights_with_links = $report_detail_specific['introduction'];
                                    echo str_replace("../insightimg", "https://www.statifacts.com/insightimg/", $highlights_with_links);
                                }
                               
                               
                                    
                            ?>
                        </div>    
                    </div>
                
                <div class="tab-pane fade" id="nav-tab7" role="tabpanel" aria-labelledby="nav-tab7-tab">
                        <div class="tab-data pb-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="<?php echo SITEPATH;?>images//check-out-subscription-bg.webp" alt="" class="img-fluid">
                                </div>
                                <div class="col-md-8">
                                     <a href="#" class="btn common-btn w-50 mb-3">Download PDF</a>
                                     <a href="<?php echo SITEPATH;?>frequently-asked-questions" class="para text-decoration-underline d-block" target="_blank">
                                         FAQs
                                     </a>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <?php if (!empty($report_detail_specific['keyPlayer'])): ?>
                        <div class="tab-pane fade <?php if (!$firstPaneActive) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab4" role="tabpanel" aria-labelledby="nav-tab4-tab">
                            <div class="tab-data">
                                <?php
                                if($report_detail_specific['isBulk']==1){
                                    echo '<p class="bulk-p">'.nl2br(htmlspecialchars($report_detail_specific['keyPlayer'])).'</p>';
                                }else{
                                    // Original HTML string from dynamic source
                                    $htmlString = '<html><body>' . $report_detail_specific['keyPlayer'] . '</body></html>'; // Wrapping with basic structure
                                    
                                    // Load the HTML into DOMDocument
                                    $dom = new DOMDocument();
                                    libxml_use_internal_errors(true); // Suppress parsing errors
                                    $dom->loadHTML($htmlString);
                                    libxml_clear_errors();
                                    
                                    // Attempt to extract the title from the <h2> tag
                                    $h2Tags = $dom->getElementsByTagName('h2');
                                    $title = $h2Tags->length > 0 ? $h2Tags->item(0)->textContent : ''; // Check if <h2> exists
                                    
                                    // Attempt to extract the key players content from the <p> tag
                                    $pTags = $dom->getElementsByTagName('p');
                                    $keyPlayers = $pTags->length > 0 ? $pTags->item(0)->textContent : ''; // Check if <p> exists
                                    
                                    // Check if we have content in $keyPlayers; if not, output the original string
                                    if (!empty($keyPlayers)) {
                                        // Display the title if it exists
                                        if (!empty($title)) {
                                            echo "<h2>" . htmlspecialchars(trim($title)) . "</h2>";
                                        }
                                    
                                        // Check if the key players string contains commas and format accordingly
                                        if (strpos($keyPlayers, ',') !== false) { // Check for commas
                                            $keyPlayersArray = explode(", ", $keyPlayers); // Split by commas
                                            echo "<ul>";
                                            foreach ($keyPlayersArray as $player) {
                                                echo "<li>" . htmlspecialchars(trim($player)) . "</li>";
                                            }
                                            echo "</ul>";
                                        } else {
                                            echo "<p>" . htmlspecialchars(trim($keyPlayers)) . "</p>"; // Display as paragraph if no commas found
                                        }
                                    } else {
                                        // If <p> content is missing, display the original string as fallback
                                        echo $report_detail_specific['keyPlayer'];
                                    }
            
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="bg-bl-new p-3 mb-4">
                        <p class="para mb-0 pb-0">For any questions about this dataset or to discuss customization options, please write to us at <a href="mailto:sales@statifacts.com">sales@statifacts.com</a></p> 
                    </div>
            
    </div>
            </div>
            <div class="col-md-3 space-top-bottom-2 ps-5">
                <div class="right-btn" id="right-sidebar-info1">
                    <div class="cust-hld">
                        <h4>Get a Free Sample Now!</h4>
                        <ul>
                            <li>Product Visualization</li>
                            <li>Bespoke Research Services</li>
                            <li>Experience Product Quality</li>
                        </ul>
                        <div class="text-center">
                            <a href="<?php echo SITEPATH.'download-product/'.$report_detail_specific['report_id'].'/'.$regionShort; ?>" class="btn common-btn btn-1">Download</a>
                        </div>
                    </div>
                    <div class="cust-hld-1 bg-white shadow">
                        <div class="pb-3">
                            <table class="table buy-now-table mb-0">
                                <tr>
                                    <td class="fw-600">Stats ID:</td>
                                    <td><?php echo $report_detail_specific['report_id']; ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-600">Format:</td>
                                    <td>Databook</td>
                                </tr>
                                <tr>
                                    <td class="fw-600">Published:</td>
                                    <td><?php echo date("F Y", strtotime($report_detail_specific['reportDate'])); ?></td>
                                </tr>
                                <!--<tr>-->
                                <!--    <td class="fw-600">Source:</td>-->
                                <!--    <td>Statifacts</td>-->
                                <!--</tr>-->
                                <tr>
                                    <td class="">
                                        <strong>Price</strong>
                                    </td>
                                    <td class="">
                                        US$ <?php if(isset($regionFull) && !empty($regionFull)){ echo $region_data['price']; }else if(isset($CountryN) && !empty($CountryN)){ echo $counties_data['price']; } ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="">
                            <p class="font-14 text-center" style="color:#001eff">Immediate Delivery</p>
                         </div>
                        <div class="text-center mt-4">
                            <a href="<?php echo SITEPATH.'order-report/'.$report_detail_specific['report_id'].'/'.$regionShort; ?>" class="btn common-btn btn-2">Order Report</a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

<!-- stacked Graph  -->

<?php if(isset($graph_details) && !empty($graph_details)){ ?>
    <div class="ptb light-gr-clr pt-4" id="nav-tab6">
        <div class="container plr">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                     <h2 class="sub-ttl space-bottom-8">Market Statistics - <?php if(isset($CountryN) && !empty($CountryN)){ echo $CountryN; }else{ echo $regionFull; } ?></h2>
                    <!-- Graph Fetching -->
                    
                    <div class="col-md-9">
                          
                        <?php if(isset($graph_details) && !empty($graph_details)){ $stackNo=1; foreach($graph_details as $stack){ ?>
                     
                        <?php $stackNo++; } } ?>
                        
                    <!-- If segment title is "By Regions", add extra graphs for each region -->
                    
                            <?php if($graph_detail_specific['by_region'] == 1){ ?>
                        
                        <div class="<?php if(isset($countryLevel) && !empty($countryLevel)){ echo "d-none"; }else{ echo ""; } ?>">    
                                
                            <!-- Example: North America Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow "> 
                                    <h2 class="pt-2 pb-5 graph_title"> <?php echo $regionFull; ?> <?php echo $stack['graphTitle']; ?></h2> 
                                    <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
                                    <div class="text-center pb-16 pt-16 GraphLoading" id="GraphL_<?php echo $stack['reportCode']; ?>">    
                                        <img src="<?php echo SITEPATH; ?>images/loading.gif" class="w-7">
                                    </div>
                                <?php endif; ?>
                                    <div id="<?php echo $report_detail_specific['report_id'].$region; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        <?php echo $regionFull; ?> Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-report/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>    
                                
                            <?php if(isset($graph_details) && !empty($graph_details)){ $stackNo=1; foreach($graph_details as $stack){ ?>
                            
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> <?php echo $regionFull; ?> <?php echo str_replace("Market,", "Market, ".$stack['segmentTitle'].", ", $stack['graphTitle']); ?></h2> 
                                    <div class="text-center pb-16 pt-16 GraphLoading" id="GraphL_regional">    
                                        <img src="<?php echo SITEPATH; ?>images/loading.gif" class="w-7">
                                    </div>
                                    <div id="<?php echo $report_detail_specific['report_id'].'Region'.$region.$stack['segmentTitle']; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        Region Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-report/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                            
                            <?php $stackNo++; } } ?>
                            
                        </div>    
                        
                    <!-- Start Country Level -->    
                            
                        <?php 
                            if (isset($graph_details) && !empty($graph_details)) {
                                $countryListArray = explode(", ", $regionCountry);
                            
                                foreach ($countryListArray as $country) {
                                    $stackNo = 1; // Reset stack number for each country
                                    foreach ($graph_details as $stack) {
                            ?>
                                        <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                            <h2 class="pt-2 pb-5 graph_title">
                                                <?php echo $country; ?> 
                                                <?php echo str_replace("Market,", "Market, " . $stack['segmentTitle'] . ", ", $stack['graphTitle']); ?>
                                            </h2> 
                                            <div class="text-center pb-16 pt-16 GraphLoading" id="GraphL_regional">    
                                                <img src="<?php echo SITEPATH; ?>images/loading.gif" class="w-7">
                                            </div>
                                            <div id="<?php echo $report_detail_specific['report_id'] . $country . $stack['segmentTitle']; ?>" class="<?php if ($stack['barDisplay'] == "0") { ?>graph_chart_view<?php } ?>"> 
                                                Region Graph <?php echo $stackNo; ?> 
                                            </div> 
                                            <div class="access-button-container text-right mb-3"> 
                                                <?php if ($stack['barDisplay'] == "0") { ?> 
                                                    <a href="<?php echo SITEPATH . 'order-report/' . $report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                                <?php } ?> 
                                            </div>
                                        </div>
                            <?php 
                                        $stackNo++;
                                    }
                                }
                            } 
                        ?>

                    <!-- End Country Level -->
          
                            <?php } ?>
                    
        
                        
                    </div>
                    
                    <div class="col-md-3 ps-5">
                         <div class="right-btn" id="right-sidebar-info2">
                            <div class="cust-hld">
                                <h4>Get a Free Sample Now!</h4>
                                <ul>
                                    <li>Product Visualization</li>
                                    <li>Bespoke Research Services</li>
                                    <li>Experience Product Quality</li>
                                </ul>
                                <div class="text-center">
                                    <a href="<?php echo SITEPATH.'download-product/'.$report_detail_specific['report_id'] ?>" class="btn common-btn btn-1">Download </a>
                                </div>
                            </div>
                             <div class="cust-hld-1 bg-white shadow">
                                <div class="pb-3">
                                    <table class="table buy-now-table mb-0">
                                        <tr>
                                            <td class="fw-600">Stats ID:</td>
                                            <td><?php echo $report_detail_specific['report_id']; ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-600">Format:</td>
                                            <td>Databook</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-600">Published:</td>
                                            <td><?php echo date("F Y", strtotime($report_detail_specific['created_at'])); ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-600">
                                                Price
                                            </td>
                                            <td>
                                                US$ <?php if(isset($regionFull) && !empty($regionFull)){ echo $region_data['price']; }else if(isset($CountryN) && !empty($CountryN)){ echo $counties_data['price']; } ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="">
                                    <p class="font-14 text-center" style="color:#001eff">Immediate Delivery</p>
                            
                                 </div>
                                <div class="text-center mt-4">
                                    <a href="<?php echo SITEPATH.'order-report/'.$report_detail_specific['report_id']; ?>" class="btn common-btn btn-2">Order Report</a>
                                </div>
                            </div>
                            <div class="cust-hld-1 bg-white shadow text-center" id="subr-hld" style="display:none">
                                <h2>Strategic Insights</h2>
                                <div class="text-center">
                                    <a href="<?php echo SITEPATH;?>get-a-subscription" class="btn vb-btn" target="_blank">Actionable Solutions</a>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
<?php } ?>

<!-- End stacked Graph  -->

<?php
    $searchKey = str_replace("Market", "", $report_detail_specific['meta_title']);
    $catId = $report_detail_specific['CatId'];
    $words = explode(' ', $searchKey);
    $searchTerms = array_slice($words, 0, 4); // Take the first 4 words
    $searchConditionParts = [];

foreach ($searchTerms as $word) {
    $word = trim($word);
    if (!empty($word)) {
        $searchConditionParts[] = '`meta_title` LIKE "%$word%"';
    }
}

$searchCondition = implode(" OR ", $searchConditionParts);

$fields_report = "report_id, meta_title, CatId, reportDate, highlights, reportSubject, slug";
$condition_report = "`predr_reports`.`status`='Active' AND ($searchCondition) AND report_id!=".$report_detail_specific['report_id']."";
$orderby_report = "`predr_reports`.`report_id` DESC";
$report_details = $obj_report->getReportDetails($fields_report, $condition_report, $orderby_report, 3, 0);
    
?>
  <?php if(isset($report_details) && !empty($report_details)){ ?> 
<div class="ptb pt-4">
    <div class="container">
        <p class="text-center ttl-up space-bottom-7">Related Reports</p>
        <!--<h2 class="sub-ttl text-center space-bottom-9">Dive Into Market Data Treasures</h2>-->
        <div class="row">
            <?php $i=1; foreach($report_details as $report){ ?>
            <div class="col-md-4">
                <?php
                    // Extract the first image URL from $report['highlights']
                    $first_image_url = '';
                    if (preg_match('/<img[^>]+src="([^">]+)"/i', $report['highlights'], $match)) {
                        $first_image_url = $match[1]; // Get the first image URL from the match
                    } else {
                        $first_image_url = SITEPATH . 'images/gr-pr.png'; // Fallback image if no image found in view_desc
                    }

                    // Modify the report subject to display only until "Market" if it exists
                    $reportSubject = $report['reportSubject'];
                    if (stripos($reportSubject, 'Market') !== false) { // Check if "Market" is present in the title
                        $reportSubject = strstr($reportSubject, 'Market', true) . 'Market'; // Get the substring till "Market"
                    }
                ?>
                <div class="rlt-rp d-flex border-end">
                    <img src="<?php echo str_replace("../insightimg", "https://www.statifacts.com/insightimg/", $first_image_url); ?>" alt="<?php echo $report['reportSubject']; ?>"  width="100" height="50">
                    <h3 class="font-16 ps-3 pe-3"><a target="_blank" class="text-dark" href="<?php echo SITEPATH."outlook/".$report['slug']; ?>"><?php echo $reportSubject; ?></a></h3>
                </div>
            </div>
            <?php $i++; } ?>
        </div>
    </div>
</div>
<?php }else{ ?>

<?php
$fields_report = "report_id, meta_title, CatId, reportDate, highlights, reportSubject, slug";
$condition_report = "`predr_reports`.`status`='Active'";
$orderby_report = "RAND()";
$report_detailsRandom = $obj_report->getReportDetails($fields_report, $condition_report, $orderby_report, 3, 0);
?>

<div class="ptb pt-4">
    <div class="container">
        <p class="text-center ttl-up space-bottom-7">Related Reports</p>
        <!--<h2 class="sub-ttl text-center space-bottom-9">Dive Into Market Data Treasures</h2>-->
        <div class="row">
            <?php $i=1; foreach($report_detailsRandom as $report){ ?>
            <div class="col-md-4">
                <?php
                    // Extract the first image URL from $report['highlights']
                    $first_image_url = '';
                    if (preg_match('/<img[^>]+src="([^">]+)"/i', $report['highlights'], $match)) {
                        $first_image_url = $match[1]; // Get the first image URL from the match
                    } else {
                        $first_image_url = SITEPATH . 'images/gr-pr.png'; // Fallback image if no image found in view_desc
                    }

                    // Modify the report subject to display only until "Market" if it exists
                    $reportSubject = $report['reportSubject'];
                    if (stripos($reportSubject, 'Market') !== false) { // Check if "Market" is present in the title
                        $reportSubject = strstr($reportSubject, 'Market', true) . 'Market'; // Get the substring till "Market"
                    }
                ?>
                <div class="rlt-rp d-flex border-end">
                    <img src="<?php echo str_replace("../insightimg", "https://www.statifacts.com/insightimg/", $first_image_url); ?>" alt="<?php echo $report['reportSubject']; ?>"  width="100" height="50" class="img-fluid">
                    <h3 class="font-16 ps-3"><a target="_blank" class="text-dark" href="<?php echo SITEPATH."outlook/".$report['slug']; ?>"><?php echo $reportSubject; ?></a></h3>
                </div>
            </div>
            <?php $i++; } ?>
        </div>
    </div>
</div>
<?php } ?>

<!-- Modal -->
<div class="modal fade cust-form" id="cust-form" tabindex="-1" aria-labelledby="cust-formLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cust-formLabel">Get a Free Sample Now</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="">
            <div class="form-group">
              <input type="text" class="form-control" placeholder="Full Name*">
            </div>
             <div class="form-group">
              <input type="email" class="form-control" placeholder="Business Email*">
            </div>
             <div class="form-group">
              <input type="number" class="form-control" placeholder="Phone Number*">
            </div>
            <div class="form-group">
              <textarea class="form-control" placeholder="Kindly specify your area of interest (segment or country)..."></textarea>
            </div>
            <div class="text-center">
                <button type="submit" class="btn common-btn mt-4 mb-2 w-100" data-bs-toggle="modal" data-bs-target="#thank-form">Request Sample</button>
            </div>
            <p class="para text-center">
                Your personal details are safe with us. <a href="">Privacy Policy*</a>
            </p>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Image Popup Modal -->
<div class="modal fade img-mdl" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header justify-content-end border-0">
        <img src="<?php echo SITEPATH;?>images/download.webp" alt="" class="img-fluid me-5" width="20" height="20" id="downloadImage">
        <button type="button" class="btn-close imgpopup-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="" id="popupImage" class="img-fluid" alt="Image Preview">
      </div>
    </div>
  </div>
</div>

<!----------thank-you-popup--------->
<div class="modal fade cust-form" id="thank-form" tabindex="-1" aria-labelledby="thank-formLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title" id="thank-formLabel">
           
        </h5>
       
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center padding-right-left">
          <img src="<?php echo SITEPATH;?>images/thank-you-img.webp" alt="" class="img-fluid">
        <h2 class="ttl-h2 txt-bl space-top-bottom-2">
            Thank you
        </h2>
        <p class="para text-center pb-4">
            You will receive an email from our Business Development Manager.
            Please be sure to check your SPAM/JUNK folder too.
        </p>
      </div>
    </div>
  </div>
</div>
<div id="popup" class="popup">
    <div class="popup-content">
      <span id="close-btn" class="close-btn">&times;</span>
      <img src="<?php echo SITEPATH;?>images/subscribe-popup-img.webp" alt="" class="img-fluid" width="280" >
      <div>
          <h2>
              Get Full Access at Just <br> $ 490/Monthly <span style="font-size:12px;"> {Billing Annually} </span>
          </h2>
          <p>
              Unlock unlimited access to all exclusive market research reports, empowering your business.
          </p>
          <p>
             Get industry insights at the most affordable plan 
          </p>
          <p>
              Stay ahead of the competition with comprehensive, actionable intelligence at your fingertips!
          </p>
          <a href="<?php echo SITEPATH; ?>get-a-subscription" class="btn common-btn mb-3">Get a Annual Subscription</a>
      </div>
    </div>
</div>

<?php include("inner-footer.php");?>
<?php include("report-detail-graph2-region.php");?>
<script>
    document.getElementById('nav-tab6-tab').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent default behavior
 
    // Jump directly to the target div
    window.scrollTo(0, document.getElementById('nav-tab6').offsetTop);
});
</script>
<script>
    $(document).ready(function(){
            $('.GraphLoading').css("display","none");
    })
</script>
<?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
    <script>
        $(document).on('click', '.open-image-popup', function(e) {
        e.preventDefault();
        
        // Get the clicked image's source
        var imgSrc = $(this).find('img').attr('src');
        
        // Set the modal's image source to the clicked image's source
        $('#popupImage').attr('src', imgSrc);
    });
    </script>
    <script>
        $(document).ready(function() {
        var rightBox1 = $("#right-sidebar-info2");
        var isSticky1 = false;
    
        $(window).scroll(function() {
            var scrollTop = $(window).scrollTop();
            var windowHeight = $(window).height();
            var documentHeight = $(document).height();
    
            // Calculate the position for the sticky div to move up with the page when scrolled to the end
            var topPosition = documentHeight - windowHeight - rightBox1.outerHeight();
    
            // Toggle sticky class based on scroll position
            if (scrollTop > 530 && !isSticky1) {
                rightBox1.addClass("sticky-s");
                rightBox1.css("display","block");
                isSticky1 = true;
            } else if (scrollTop <= 530 && isSticky1) {
                rightBox1.removeClass("sticky-s");
                rightBox1.css("display","none");
                isSticky1 = false;
            } else if (scrollTop >= topPosition) {
               // rightBox1.css("top", topPosition - scrollTop);
            } else {
                rightBox1.css("top", "");
            }
        });
    }); 
    </script>
    <script>
        $('#cust-form form').on('submit', function(e) {
        e.preventDefault(); // Prevent form submission
    
          // Close the current modal
          $('#cust-form').modal('hide');
          
          // Open the thank you modal
          $('#thank-form').modal('show');
        });
    </script> 
    <script>
      // Add event listener to download image
      document.getElementById('downloadImage').addEventListener('click', function() {
        // Get the image element with id popupImage
        var image = document.getElementById('popupImage').src;
    
        // Create a temporary link element
        var link = document.createElement('a');
        link.href = image;
    
        // Set the download attribute with a default file name
        link.download = 'image-download.jpg';
    
        // Append the link to the body
        document.body.appendChild(link);
    
        // Programmatically trigger a click on the link to start the download
        link.click();
    
        // Remove the link from the DOM
        document.body.removeChild(link);
      });
    </script>
<?php endif; ?>     
<script>
    // Get elements
    const popup = document.getElementById('popup');
    const closeBtn = document.getElementById('close-btn');
    const nextPopup = document.getElementById('subr-hld');
    
    // Display the popup automatically after a delay (e.g., 4 seconds)
    window.onload = function() {
      setTimeout(function() {
        popup.style.left = '0'; // Slide the popup in from the left
      }, 1000); // 4-second delay
    };
    // Close the popup when the close button is clicked
    closeBtn.addEventListener('click', function() {
      popup.style.left = '-100%'; // Slide the popup out to the left
      // Show the next popup
      nextPopup.style.display = 'block';
    });
</script>
