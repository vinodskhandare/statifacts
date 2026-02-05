<?php 

require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");
require_once("precedence/classes/cls-author.php");
require_once("precedence/classes/cls-sample.php");
require_once("test_country_ipaddress.php");

$obj_author = new Author();
$obj_report = new Report();
$obj_sample = new Sample();
$obj_category = new Category();

//echo "Country Name: " . $detected_country_name . "<br>"; 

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
    $catName = $category_detail['catId'];
}

if($category_detail['catName']!="Chemical and Material"){
    $meta_title= str_replace("Price", "Revenue", strip_tags($report_detail_specific['meta_title']));
}else{
    $meta_title=  strip_tags($report_detail_specific['meta_title']);
}

$meta_description= 'Price: USD '.$report_detail_specific['price'].', '.strip_tags($report_detail_specific['meta_description']);

$meta_keyword=strip_tags($report_detail_specific['meta_keywords']); 
$canonical= SITEPATH.$report_detail_specific['slug'];
$author_id =$report_detail_specific['author_id'];

$page = "report-detail";
$social = 1;

$content = $report_detail_specific['marketDefination'] ?? ''; 

if (!empty($content)) {
    // Use DOMDocument to parse the HTML content
    $dom = new DOMDocument();
    libxml_use_internal_errors(true); // Suppress warnings due to malformed HTML

    // Load the HTML string
    $dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));
    libxml_clear_errors();

    // Find the first <img> tag
    $images = $dom->getElementsByTagName('img');

    if ($images->length > 0) {
        // Get the 'src' attribute of the first image
        $firstImageSrc = $images->item(0)->getAttribute('src');
    } else {
      //  echo "No image found";
    }
} else {
   // echo "Content is empty";
}


//author Details
 $fields_author = "*";
    $condition_author="`predr_author`.`author_id`='".$author_id."'";
    $author_details=$obj_author->getAuthorDetails($fields_author, $condition_author, '', '', 0);
    $author_details=end($author_details);
    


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


$report_id = $report_detail_specific['report_id'];
$fields = "*"; // Update with your actual column names
$condition = "`predr_sample_RegionalData`.`sampleId` = '$report_id'";
$region_data = $obj_sample->getRegionalDetails($fields, $condition, '', '', 0);
$region_data = end($region_data);
//print_r($region_data);

$report_id = $report_detail_specific['report_id'];
$fields = "*"; // Update with your actual column names
$condition = "`predr_sample_CountryData`.`sampleId` = '$report_id'";
$counties_data = $obj_sample->getCountryDataDetails($fields, $condition, '', '', 0);
$counties_data = end($counties_data);

$region_keys = ['europec', 'asiaPacificc', 'lac', 'meac', 'northAmericac'];
$regionFull = '';

foreach ($region_keys as $key) {
    if (!empty($region_data[$key])) {
   
  // echo $region_data[$key];
          $regionFull .= $region_data[$key] . ', ';
    }
}

// Trim the trailing comma and space
$regionFull = rtrim($regionFull, ', ');

// Trim the trailing comma and space
$regionFull = rtrim($regionFull, ', ');


// FAQ's    
$fields_faq = "*";
$condition_faq="`predr_faq`.`report_id` = '" . $report_ids . "'";
$faq_details=$obj_report->getReportFAQNewDetails($fields_faq, $condition_faq, '', '', 0);

// print_r($faq_details);
?>
<div id="stackedGraphData" style="display:none;"><?php echo $graph_data_json; ?></div>
<div id="columnGraphData" style="display:none;"><?php echo $columnGraph_data_json; ?></div>
<div id="pointGraphData" style="display:none;"><?php echo $pointGraph_data_json; ?></div>
<div id="pieGraphData" style="display:none;"><?php echo $pieGraph_data_json; ?></div>

<style>
    .highcharts-credits { display: none; }
    .access-btn {font-size: 14px;padding: 8px 16px;margin-bottom: 10px;}
    .graph_title{ font-size:1.7rem;}
    .access-button-container{position: absolute;top: 50%;left: 50%;transform: translate(-50px, -50px);}
    .button-large {font-size: 15px;padding: .7em 1.4em;background: #0f2a7b;border-color: #0f2a7b;font-weight: 600;}
    .w-7{ width:7%}
    .graph_chart_view .highcharts-point{opacity:.5;}
    .bg-bl-new .para{font-size:1.5rem; font-weight:400;}
    .tab-data-s {
    max-height: 500px;
    overflow: hidden;
    position: relative;
}
    
    .read-more-btn {
    display: inline-block;
    margin-top: 1.8rem;
    margin-bottom: 2rem;
    color: #0c72f9;
    background: none;
    border: none;
    padding: 8px 15px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.read-more-btn:hover {
    color: #0c72f9;
}

.detail-sticky{
    position: fixed;
    z-index: 10000;
    box-shadow: 0 .2rem 1rem rgba(0, 0, 0, .15) !important;
    background: #ffff;
    margin-top: -22rem;
    width: 92.6rem;
    padding: 5px;
     margin-top: -19rem; 
    margin-left: -2.2rem;
}
 .text-end {
    text-align: right !important;
    padding-bottom: 20px;
    margin-top: -5rem;
    
}
.tooltip-inner {
    background-color: white !important; /* Override default tooltip bg */
    color: black !important; /* Override default tooltip text color */
    border: 1px solid #ddd; /* Optional: Add border to match */
    border-radius: 8px; /* Optional: Rounded corners */
    max-width:30rem;
}





</style>
 <style>
     .accordion-button {
    background-color: #f8f9fa;
    border: none;
    width: 100%;
    text-align: left;
    font-size: 18px;
    padding: 1rem;
    cursor: pointer;
    outline: none;
    transition: background 0.3s;
}

/* Icons */
.accordion-button::after {
    content: "";
}

.accordion-button.collapsed::after {
    content: "+";
    font-size: 1.5rem;
    font-weight: bold;
    color: #007bff;
    margin-left: auto;
}

.accordion-button:not(.collapsed)::after {
    content: "-";
    font-size: 1.5rem;
    font-weight: bold;
    color: #007bff;
    margin-left: auto;
}

.accordion-body {
    padding: 1rem;
    display: none;
    border-top: 1px solid #ddd;
    background-color: #fff;
}

.accordion-collapse.show .accordion-body {
    display: block;
}

.accordion-item {
    border: 1px solid #ddd;
    margin-bottom: 10px;
    border-radius: 5px;
    overflow: hidden;
}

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
    "@id": "/<?php echo $report_detail_specific['slug']; ?>",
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
    h2.accordion-header {
    margin-bottom: 0px;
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
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo rawurlencode($articleURL); ?>" target="_blank" rel="nofollow">
                <img src="<?php echo SITEPATH;?>images/linkedin-logo.webp" alt="LinkedIn" class="img-fluid" width="30" height="30">
            </a>
        </li>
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
        
    </ul>
</div>


<div class="">
    <div class="container ">
        <div class="row bg-light-bl padding-right padding-left">
            <div class="col-md-9 space-top-bottom-2">
                <!--<p class="font-14 mb-0 pb-2">Published: <?php echo date("F Y", strtotime($report_detail_specific['reportDate'])); ?></p>-->
                <h1 class="ttl space-bottom-9 fw-600"><?php echo $report_detail_specific['reportSubject']; ?></h1>
              
                <?php
                $firstTabActive = false; // Track if the first active tab is set
                ?>
    <div class="nav nav-tabs menu-tabs" id="nav-tab" role="tablist">
        <?php if (!empty($report_detail_specific['highlights'])): ?>
            <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab1-tab" data-bs-toggle="tab" 
                data-bs-target="#nav-tab1" type="button" role="tab" aria-controls="nav-tab1" aria-selected="true">Highlights</button>
        <?php endif; ?>
        
        <?php if (!empty($report_detail_specific['marketDefination'])): ?>
            <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab2-tab" data-bs-toggle="tab" 
                data-bs-target="#nav-tab2" type="button" role="tab" aria-controls="nav-tab2" aria-selected="false">Market Definition</button>
        <?php endif; ?>
        
        <?php if (!empty($report_detail_specific['inScopeOutScope'])): ?>
            <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab3-tab" data-bs-toggle="tab" 
            data-bs-target="#nav-tab3" type="button" role="tab" aria-controls="nav-tab3" aria-selected="false">In Scope</button>
        <?php endif; ?>
        
        <?php if (!empty($report_detail_specific['keyPlayer'])): ?>
            <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab4-tab" data-bs-toggle="tab"
            data-bs-target="#nav-tab4" type="button" role="tab" aria-controls="nav-tab4" aria-selected="true">Key Players</button>
        <?php endif; ?>
        
        <?php if (!empty($report_detail_specific['relatedReports'])): ?>
            <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" id="nav-tab5-tab" data-bs-toggle="tab" 
                data-bs-target="#nav-tab5" type="button" role="tab" aria-controls="nav-tab5" aria-selected="false">Related Reports</button>
        <?php endif; ?>
        <a class="nav-link" id="nav-tab6-tab" data-bs-target="#nav-tab6" type="button" 
            role="tab" aria-controls="nav-tab6" aria-selected="false"> Statistics
        </a>
       <button class="nav-link nav-link_ea <?php if(isset($report_detail_specific['highlights']) && !empty($report_detail_specific['highlights'])){ echo 're_metho'; }else{ echo ''; } ?>" 
        id="nav-tab7-tab" data-bs-toggle="tab" data-bs-target="#nav-tab7" 
                type="button" role="tab" aria-controls="nav-tab7" aria-selected="false">
            Research Methodology
        </button>
            <?php if (isset($faq_details) && !empty($faq_details)) { ?>
         <button class="nav-link nav-link_ea <?php if(isset($report_detail_specific['highlights']) && !empty($report_detail_specific['highlights'])){ echo 're_metho'; }else{ echo ''; } ?>" 
        id="nav-tab8-tab" data-bs-toggle="tab" data-bs-target="#nav-tab8" 
                type="button" role="tab" aria-controls="nav-tab8" aria-selected="false">
            FAQ`s
        </button>
        <?php } ?>
    </div>
            <div class="tab-content" id="nav-tabContent">
                <?php $firstPaneActive = false; // Track the active content pane ?>
                    <?php if (!empty($report_detail_specific['highlights'])): ?>
                        <div class="tab-pane fade <?php if (!$firstPaneActive) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab1" role="tabpanel" aria-labelledby="nav-tab1-tab">
                            <div class="tab-data">
                                <?php 
                                    // Use regex to find images and wrap them with an anchor tag for popup functionality
                                    $highlights_with_links = preg_replace(
                                        '/<img(.*?)src="(.*?)"(.*?)>/',
                                        '<a href="#" class="open-image-popup" data-bs-toggle="modal" data-bs-target="#imageModal"><img$1src="$2"$3></a>',
                                        $report_detail_specific['highlights']
                                    );
                                    if($report_detail_specific['isBulk']==1){
                                        echo '<p class="bulk-p">'.nl2br(htmlspecialchars($highlights_with_links)).'</p>';
                                    }else{
                                        echo $highlights_with_links;
                                    }
                                ?>
                            </div>    
                        </div>
                      <?php endif; ?>
                 <?php if (!empty($report_detail_specific['marketDefination'])): ?>
                    <div class="tab-pane fade <?php if (!$firstPaneActive) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab2" role="tabpanel" aria-labelledby="nav-tab2-tab">
                        <div class="tab-data tab-data-s mb-3">
                            <?php
                                
                                $marketDefination_with_links = preg_replace(
                                        '/<img(.*?)src="(.*?)"(.*?)>/',
                                        '<a href="#" class="open-image-popup" data-bs-toggle="modal" data-bs-target="#imageModal"><img$1src="$2"$3></a>',
                                        $report_detail_specific['marketDefination']
                                    );
                                
                                if($report_detail_specific['isBulk']==1){
                                        echo '<p class="bulk-p">'.nl2br(htmlspecialchars($marketDefination_with_links)).'</p>';
                                    }else{
                                        echo $marketDefination_with_links;
                                    }
                                 ?>
                            
                           
                            
                        </div>
                     
                        
                        
                        
    <!-- Button -->
    <button class="read-more-btn pb-2" onclick="toggleReadMore(this)">
    <span>Read More</span> 
    <img src="<?php echo SITEPATH; ?>images/down-arrow.webp" width="15" class="arrow-icon">
</button>
    <!-- Published info -->
  <?php if (isset($author_id) && !empty($author_id)) { ?>
            <div class="text-end mb-4">
                <p class="text-muted" style="font-size: 1.4rem; color:black; font-weight: 500;">
                    Published by 
                    <a href="<?php echo SITEPATH ?>author/<?php echo $author_id ?>" 
                    data-bs-toggle="tooltip" target="_blank"
                       data-bs-html="true" 
                       title='
                            <div class="row d-flex align-items-center p-4">
                                <!-- Image column -->
                                <div class="col-md-4">
                                   <div class="rounded-circle overflow-hidden" style="width: 75px; height: 75px; margin-right: 15px;">
                                    <img src="<?php echo SITEPATH ?>author-img/<?php echo  $author_details['author_pic']; ?>" alt="<?php  echo  $author_details['author_name']; ?>" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;" />
                                </div>
            
                                </div>
                                <!-- Text column -->
                                <div class="col-md-8">
                                   <h5 class="fs-4" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: black;"><?php   echo  $author_details['author_name']; ?></h5>
                                   <p class="fs-5" style="max-height: 4.5em; overflow: hidden; text-overflow: ellipsis; color: black;"><?php   echo  substr(strip_tags(trim($author_details['author_description'])), 0, 60); ?>...</p>
                                </div>
                            </div>
                       ' >
                 <?php   echo  $author_details['author_name']; ?>
                </a>
                </p>
            </div>
<?php } ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($report_detail_specific['inScopeOutScope'])): ?>
                    <div class="tab-pane fade <?php if (!$firstPaneActive) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab3" role="tabpanel" aria-labelledby="nav-tab3-tab">
                        <div class="tab-data">
                            <?php 
                            if ($report_detail_specific['isBulk'] == 1) {
                                echo '<p class="bulk-p">' . nl2br(htmlspecialchars($report_detail_specific['inScopeOutScope'])) . '</p>';
                            } else {
                                echo $report_detail_specific['inScopeOutScope'];
                            }
                            ?>
                            
                        </div>
                        
                        
                    </div>
                <?php endif; ?>
                
                

                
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
                                $keyPlayersHTML = $pTags->length > 0 ? $dom->saveHTML($pTags->item(0)) : ''; // Retain the HTML content of <p>
                                
                                // Check if we have content in $keyPlayersHTML; if not, output the original string
                                if (!empty($keyPlayersHTML)) {
                                    // Display the title if it exists
                                    if (!empty($title)) {
                                        echo "<h2>" . htmlspecialchars(trim($title)) . "</h2>";
                                    }
                                
                                    // Check if the key players string contains commas and format accordingly
                                    $plainTextKeyPlayers = strip_tags($keyPlayersHTML, '<a>'); // Extract plain text for processing
                                    if (strpos($plainTextKeyPlayers, ',') !== false) { // Check for commas
                                        $keyPlayersArray = preg_split('/,\s*/', $plainTextKeyPlayers); // Split by commas
                                        echo "<ul>";
                                            foreach ($keyPlayersArray as $player) {
                                                echo "<li>" . trim($player) . "</li>"; // Retain any links and display as list items
                                            }
                                            echo "</ul>";
                                    } else {
                                        // Display the original HTML content directly to preserve links
                                        echo $keyPlayersHTML;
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
                    
                    <div class="tab-pane fade" id="nav-tab7" role="tabpanel" aria-labelledby="nav-tab7-tab">
                        <div class="tab-data pb-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="<?php echo SITEPATH;?>images//check-out-subscription-bg.webp" alt="" class="img-fluid">
                                </div>
                                <div class="col-md-8">
                                     <a href="<?php echo SITEPATH;?>RM_Statifacts.pdf" class="btn common-btn w-50 mb-3" target="_blank">Download PDF</a>
                                     <a href="<?php echo SITEPATH;?>faqs" class="para text-decoration-underline d-block" target="_blank">
                                         Help Center
                                     </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- <div class="tab-pane fade" id="nav-tab8" role="tabpanel" aria-labelledby="nav-tab8-tab">-->
                    <!--    <div class="tab-data pb-5">-->
                    <!--        <div class="row">-->
                    <!--             <h2><strong>Frequently Asked Questions</strong></h2>-->
                    <!--        <div class="faq-holder">-->
                    <!--              <div class="accordion accordion-flush" id="accordionStaticExample">-->
                                
                                    <!-- FAQ 1 -->
                    <!--                <div class="accordion-item">-->
                    <!--                  <h2 class="accordion-header" id="static-heading1">-->
                    <!--                    <button class="accordion-button collapsed fs-4 fw-medium" type="button" data-target="static-collapse1">-->
                    <!--                      What is the delivery timeline?-->
                    <!--                    </button>-->
                    <!--                  </h2>-->
                    <!--                  <div id="static-collapse1" class="accordion-body">-->
                    <!--                    <p>We usually deliver reports within 24 to 72 hours depending on customization.</p>-->
                    <!--                  </div>-->
                    <!--                </div>-->
                                
                                    <!-- FAQ 2 -->
                    <!--                <div class="accordion-item">-->
                    <!--                  <h2 class="accordion-header" id="static-heading2">-->
                    <!--                    <button class="accordion-button collapsed fs-4 fw-medium" type="button" data-target="static-collapse2">-->
                    <!--                      Can I request a sample report?-->
                    <!--                    </button>-->
                    <!--                  </h2>-->
                    <!--                  <div id="static-collapse2" class="accordion-body">-->
                    <!--                    <p>Yes, sample reports are available upon request for most research titles.</p>-->
                    <!--                  </div>-->
                    <!--                </div>-->
                                
                                    <!-- FAQ 3 -->
                    <!--                <div class="accordion-item">-->
                    <!--                  <h2 class="accordion-header" id="static-heading3">-->
                    <!--                    <button class="accordion-button collapsed fs-4 fw-medium" type="button" data-target="static-collapse3">-->
                    <!--                      Can I request a sample report?-->
                    <!--                    </button>-->
                    <!--                  </h2>-->
                    <!--                  <div id="static-collapse3" class="accordion-body">-->
                    <!--                    <p>Yes, sample reports are available upon request for most research titles.</p>-->
                    <!--                  </div>-->
                    <!--                </div>-->
                                
                    <!--              </div>-->
                    <!--            </div>-->

                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    
                    <?php if (isset($faq_details) && !empty($faq_details)) { ?>
                       <div class="tab-pane fade" id="nav-tab8" role="tabpanel" aria-labelledby="nav-tab8-tab">
  <div class="tab-data pb-5">
    <div class="row">
      <h2><strong>Frequently Asked Questions</strong></h2>
      <div class="faq-holder">
        <div class="accordion accordion-flush" id="accordionStaticExample">
          
          <?php foreach ($faq_details as $index => $faq): 
              $faq_id = $faq['faq_id'];
              $question = htmlspecialchars($faq['question']);
              $answer = htmlspecialchars($faq['answer']);
              $collapse_id = "static-collapse" . $faq_id;
              $heading_id = "static-heading" . $faq_id;
          ?>
            <div class="accordion-item">
              <h2 class="accordion-header" id="<?= $heading_id ?>">
                <button class="accordion-button collapsed fs-4 fw-medium" type="button"
                        data-target="<?= $collapse_id ?>" aria-controls="<?= $collapse_id ?>">
                  <?= $question ?>
                </button>
              </h2>
              <div id="<?= $collapse_id ?>" class="accordion-collapse collapse" aria-labelledby="<?= $heading_id ?>">
                <div class="accordion-body">
                  <p><?= nl2br($answer) ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </div>
  </div>
</div>



                    <?php } ?>

                    
                    <div class="bg-bl-new p-3 mb-4">
                        <p class="para mb-0 pb-0">For any questions about this dataset or to discuss customization options, please write to us at <a href="mailto:sales@statifacts.com">sales@statifacts.com</a></p> 
                    </div>
            </div>
            </div>
            <div class="col-md-3 space-top-bottom-2 ps-5">
                <div class="right-btn" id="right-sidebar-info1">
                    <div class="cust-hld">
                        <h4>Insightful Research, Impactful Results</h4>
                        <ul>
                            <li>Product Visualization</li>
                            <li>Bespoke Research Services</li>
                            <li>Experience Product Quality</li>
                        </ul>
                     
                        <div class="text-center">
                            <a href="<?php echo SITEPATH.'stats/databook-download/'.$report_detail_specific['report_id'] ?>" class="btn common-btn btn-1"> <img src="<?php echo SITEPATH; ?>images/download.webp" class="schedule-meeting mb-1"> Download</a>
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
                               
                                 <tr>
                                    <td class="fw-600">Delivery:</td>
                                    <td style="color:#3B864B;font-weight:bold;">Immediate</td>
                                </tr>
                                <!--<tr>-->
                                <!--    <td class="">-->
                                <!--        <strong>Price</strong>-->
                                <!--    </td>-->
                                <!--    <td class="">-->
                                <!--        <strong>US$ <?php echo $report_detail_specific['price']; ?></strong>-->
                                <!--    </td>-->
                                <!--</tr>-->
                            </table>
                        </div>
                       
                       
                    </div>
                    
                      <div class="cust-hld-1 bg-white shadow">
                        <div class="pb-3">
                            <table class="table buy-now-table mb-0  border-0">
                                 <h4 class="mb-2">Proceed to Buy</h4>
                            <form action="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" method="POST">
                                <tr class="border-0">
                                    <td>
                                        <input type="radio" name="reportOption" value="<?php echo $report_detail_specific['price']; ?>" checked>
                                    </td>
                                    <td class="fw-600">Data Book:</td>
                                    <td>$ <?php echo $report_detail_specific['price']; ?></td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="radio" name="reportOption" value="1950">
                                    </td>
                                    <td class="fw-600">Deep Dive Analysis:</td>
                                    <td>$ 1950</td>
                                </tr>
    
                        </table>

                        </div>
                       
                        <div class="text-center mt-4">
                             <button type="submit" class="btn common-btn btn-2">  Order Databook</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

<!-- stacked Graph  -->
<?php 

if (!empty($regionFull) || !empty($counties_data['country'])) {
    // Split $regionFull into an array of regions
    $regions = explode(', ', $regionFull);
    //print_r($regions);
    // Convert $counties_data['country'] into an array (if multiple countries are comma-separated)
if (isset($counties_data['country']) && !empty($counties_data['country'])) {
    $countries = explode(', ', $counties_data['country']);
}
?>
<div class="">
    <div class="container">
        <div class="row padding-right padding-left ">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="pt-5 pb-5">Covered Regions:
                        <span>
                            <?php
                            // Generate links for each region
                            $regionTitle = '';
                            foreach ($regions as $region) {
                                if (!empty($region)) {
                                    $regionTitle .= '<a href="' . SITEPATH . 'outlook/' . $report_detail_specific['slug'] . '/' . str_replace(" ", "-", strtolower(($region))) . '" target="_blank">' . htmlspecialchars($region) . '</a>, ';
                                }
                            }
                            if (empty($countries)) {
                                echo rtrim($regionTitle, ", ");
                            }else{
                                echo $regionTitle;
                            }
                            
                            // Generate links for each country
                            if (!empty($countries)) {
                                $countryTitle = '';
                                foreach ($countries as $country) {
                                    if (!empty($countries)) {
                                       $countryTitle .= '<a href="' . SITEPATH . 'outlook/' . $report_detail_specific['slug'] . '/' . str_replace(" ", "-", strtolower(($country))) . '" target="_blank">' . htmlspecialchars($country) . '</a>, ';
                                    }
                                }
                                    echo $countryTitle = rtrim($countryTitle, ", "); 
                            }
                            ?>
                        </span>    
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<!--<div class="container pt-4 plr">-->
<!--    <h2 class="sub-ttl mb-3">Author</h2>-->
<!-- <div class="row" >-->
    <!-- Firsy Accordion Item -->
<!--     <div class="col-md-4 mt-3 mb-3" >-->
<!--  <div class="accordion" id="accordion3">-->
<!--    <div class="accordion-item" style="border-radius: 10px; border: none; box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1); ">-->
<!--      <h2 class="accordion-header" id="headingThree">-->
<!--        <button class="accordion-button collapsed" type="button" aria-expanded="false" aria-controls="collapseThree" id="accordionBtn3" style=" background-color: #dfeafd;">-->
<!--          <div class="d-flex align-items-center">-->
<!--           <img src="https://www.towardshealthcare.com/author-img/rohan-author.webp" width="50" height="50" alt="Rohan Patil" class="img-fluid rounded-circle ms-2">-->
<!--            <span class="ps-4">-->
<!--             <h3 class="font-16 position-relative text-dark pb-1">Rohan Patil</h3>-->
<!--                            <p class="mb-0 font-14 fw-400 text-dark">Principal Consultant</p>-->
<!--            </span>-->
<!--          </div>-->
<!--        </button>-->
<!--      </h2>-->
<!--      <div id="collapseThree" class="accordion-collapse">-->
<!--        <div class="accordion-body">-->
<!--          <p class="para font-14 pb-3 fw-600">-->
<!--                        Rohan Patil is a market research expert with 5+ years of experience in healthcare, specializing in market dynamics, emerging trends, and technology-driven innovations to guide data-driven decisions for healthcare organizations.-->
<!--                    </p>-->
<!--          <a href="https://www.towardshealthcare.com/aditi-shivarkar" class="a-link text-decoration-underline" target="_blank">Learn more about <span>Aditi Shivarkar</span></a>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
  <!-- Second Accordion Item -->
<!--<div class="col-md-4 mb-3 mt-3" >-->
<!--      <div class="accordion" id="accordion2">-->
<!--        <div class="accordion-item"style="border-radius: 10px; border: none; box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);  ">-->
<!--          <h2 class="accordion-header" id="headingTwo">-->
<!--            <button class="accordion-button collapsed" type="button" aria-expanded="false" aria-controls="collapseTwo" id="accordionBtn" style=" background-color: #dfeafd;">-->
<!--              <div class="d-flex align-items-center">-->
<!--                <img src="https://www.towardshealthcare.com/author-img/aditi-author.webp" width="50" height="50" alt="" class="img-fluid rounded-circle ms-2">-->
<!--                <span class="ps-4">-->
<!--                  <h3 class="font-16 position-relative text-dark pb-1">Aditi Shivarkar</h3>-->
<!--                  <p class="mb-0 font-14 fw-400 text-dark">Reviewed By</p>-->
<!--                </span>-->
<!--              </div>-->
<!--            </button>-->
<!--          </h2>-->
<!--          <div id="collapseTwo" class="accordion-collapse">-->
<!--            <div class="accordion-body">-->
<!--              <p class="para font-14 pb-3 fw-600">-->
<!--                Aditi Shivarkar, with 14+ years of healthcare market research experience, ensures the accuracy, clarity, and relevance of reports. Her expertise helps businesses make informed decisions and stay competitive in healthcare sectors.-->
<!--              </p>-->
<!--              <a href="https://www.towardshealthcare.com/aditi-shivarkar" class="a-link text-decoration-underline" target="_blank">Learn more about <span>Aditi Shivarkar</span></a>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
   
    
<!--</div>-->
<!--</div>-->

<?php if(isset($graph_details) && !empty($graph_details)){ ?>
    <div class="ptb light-gr-clr pt-4 mt-4" id="nav-tab6">
        <div class="container plr">
        <div class="row">
            <div class="col-md-12">
                <h2 class="sub-ttl space-bottom-8">
                <?php 
                    if(isset($report_detail_specific['coverage_country']) && !empty($report_detail_specific['coverage_country']))
                    {
                        echo $report_detail_specific['coverage_country']; 
                    }
                    elseif(isset($report_detail_specific['coverage_region']) && !empty($report_detail_specific['coverage_region']))
                    {
                        echo $report_detail_specific['coverage_region']; 
                    }
                    else{ echo "Global"; } 
                ?> 
                 Market Statistics</h2> 
                <div class="row">
                    <!-- Graph Fetching -->
                    <div class="col-md-9"> 
                        <?php if(isset($graph_details) && !empty($graph_details)){ $stackNo=1; foreach($graph_details as $stack){
                            if($stackNo==1){
                                $showw = 1;
                            }
                        ?>
                        <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow" id="GraphD_<?php echo $stack['reportCode']; ?>"> 
                            <h2 class="pt-2 mb-0 pb-3 graph_title">
                               <?php 
                               if(isset($report_detail_specific['coverage_country']) && !empty($report_detail_specific['coverage_country']))
                               { 
                                    echo ""; 
                                }
                                elseif(isset($report_detail_specific['coverage_region']) && !empty($report_detail_specific['coverage_region']))
                                {
                                    echo ""; 
                                }
                                else{ echo "Global"; } 
                                ?> 
                                <?php echo str_replace("Market,", "Market, ".$stack['segmentTitle'].", ", $stack['graphTitle']); ?>
                            </h2> 
                            <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
                                <div class="text-center pb-16 pt-16 GraphLoading" id="GraphL_<?php echo $stack['reportCode']; ?>">    
                                    <img src="<?php echo SITEPATH; ?>images/loading.gif" class="w-7">
                                </div>
                            <?php endif; ?>
                            <p class="font-14 pb-4"><?php echo $stack['segmentDescription']; ?></p> 
                            <div id="<?php echo $report_detail_specific['report_id'].$stack['reportCode'] ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                Graph <?php echo $stackNo; ?> 
                            </div> 
                            <?php //if($stackNo != 1): // Only show this div if it's not the first graph ?>
                                <div class="access-button-container text-right mb-3 d-none" id="acc_<?php echo $stack['reportCode']; ?>"> 
                                    <?php if($stack['barDisplay']=="0"){ ?> 
                                        <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                    <?php } ?> 
                                </div>
                            <?php //endif; ?>
                        <?php if($stackNo==1){ ?>
                        <em class="para fw-400 font-12 d-none" style="font-size: 12px;"><strong>Note : This figure depicts dummy data.</strong></em>
                        <?php } ?>    
                        </div> 

                        <?php $stackNo++; } } ?>

        
                    <!-- If segment title is "By Regions", add extra graphs for each region -->
                    
                            <?php

                            if($graph_detail_specific['by_region'] == 1){
                            ?>
                            
                            <?php if(empty($report_detail_specific['coverage_country']) && empty($report_detail_specific['coverage_region'])){ ?>    
                                
                                <!-- Example: By Region Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Global <?php echo str_replace("Market,", "Market, By Region, ", $stack['graphTitle']); ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'Region'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        Region Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                                
                                 <!-- Example: North America Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> North America <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'NA'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        North America Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>  
                                
                                <!-- Example: Europe Graph -->
                            <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                <h2 class="pt-2 pb-5 graph_title"> Europe <?php echo $stack['graphTitle']; ?></h2> 
                                <div id="<?php echo $report_detail_specific['report_id'].'EU'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                    Europe Graph <?php echo $stackNo; ?> 
                                </div> 
                                <div class="access-button-container text-right mb-3 d-none"> 
                                    <?php if($stack['barDisplay']=="0"){ ?> 
                                        <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                    <?php } ?> 
                                </div>
                            </div>
                            
                             <!-- Example: Asia-Pacific Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Asia-Pacific <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'AP'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        Asia-Pacific Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                                
                                <!-- Example: Latin America Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Latin America <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'LA'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        Latin America Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                                
                                <!-- Example: Middle-East Africa Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Middle-East Africa <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'MEA'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                    
                                        Middle-East Africa Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                                
                            <?php } ?>    
                            
                            <?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="North America"){ ?>
                                
                            <!-- Example: North America Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> North America <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'NA'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        North America Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>    
                                
                           <?php } ?>
                            
                            <?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Europe"){ ?>
                            <!-- Example: Europe Graph -->
                            <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                <h2 class="pt-2 pb-5 graph_title"> Europe <?php echo $stack['graphTitle']; ?></h2> 
                                <div id="<?php echo $report_detail_specific['report_id'].'EU'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                    Europe Graph <?php echo $stackNo; ?> 
                                </div> 
                                <div class="access-button-container text-right mb-3 d-none"> 
                                    <?php if($stack['barDisplay']=="0"){ ?> 
                                        <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                    <?php } ?> 
                                </div>
                            </div>
                            <?php } ?>
                         
                            <?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Asia Pacific"){ ?>
                                <!-- Example: Asia-Pacific Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Asia-Pacific <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'AP'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        Asia-Pacific Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                            <?php } ?>
                         
                            <?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Latin America"){ ?>
                            <!-- Example: Latin America Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Latin America <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'LA'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                        Latin America Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                            <?php } ?>
                            
                            <?php if(empty($report_detail_specific['coverage_country']) && $report_detail_specific['coverage_region']=="Middle-East Africa"){ ?>
                                <!-- Example: Middle-East Africa Graph -->
                                <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <h2 class="pt-2 pb-5 graph_title"> Middle-East Africa <?php echo $stack['graphTitle']; ?></h2> 
                                    <div id="<?php echo $report_detail_specific['report_id'].'MEA'; ?>" class="<?php if($stack['barDisplay']=="0"){ ?>graph_chart_view<?php } ?>"> 
                                    
                                        Middle-East Africa Graph <?php echo $stackNo; ?> 
                                    </div> 
                                    <div class="access-button-container text-right mb-3 d-none"> 
                                        <?php if($stack['barDisplay']=="0"){ ?> 
                                            <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn btn-success access-btn button-large"> Access Data </a> 
                                        <?php } ?> 
                                    </div>
                                </div>
                            <?php } ?>
                          
                            <?php 
                                }
                            ?>
                          
                                <?php if(isset($report_detail_specific['experts_opinion']) && !empty($report_detail_specific['experts_opinion'])){ ?>
                                  <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <div class="tab-data">
                                    <h2 id="experts_opinion"><strong>Experts Opinion</strong></h2>
                                   
                                    <?php echo str_replace("<p ", "<p class='para'", $report_detail_specific['experts_opinion']); ?>
                                    </div>
                                    </div>
                                    <?php  } ?>
                                    
                                    <?php if (isset($report_detail_specific['references']) && !empty($report_detail_specific['references'])) { ?>
                                      <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow"> 
                                    <div class="tab-data pt-4">
                                        <h2 id="references"><strong>References</strong></h2>
                                        <?php 
                                            echo str_replace("<p ", "<p class='para'", str_replace("<a ", "<a rel='nofollow'", $report_detail_specific['references']));
                                        ?>
                                    </div>
                                    </div>
                                <?php } ?>
                        
                    
                            
                    </div>
                    <div class="col-md-3 ps-5">
                         <div class="right-btn" id="right-sidebar-info2">
                            <div class="cust-hld">
                                <h4>Insightful Research, Impactful Results</h4>
                                <ul>
                                    <li>Product Visualization</li>
                                    <li>Bespoke Research Services</li>
                                    <li>Experience Product Quality</li>
                                </ul>
                                <!--<div class="text-center">-->
                                <!--    <a href="<?php echo SITEPATH; ?>schedule-meeting" class="btn common-btn sc-m btn-1"> <img src="<?php echo SITEPATH; ?>images/schedule-a-meeting-icon.webp" class="schedule-meeting"> Schedule a Meeting </a>-->
                                <!--</div>-->
                                 <div class="text-center">
                                    <a href="<?php echo SITEPATH.'stats/databook-download/'.$report_detail_specific['report_id'] ?>" class="btn common-btn btn-1"> <img src="<?php echo SITEPATH; ?>images/download.webp" class="schedule-meeting mb-1"> Download</a>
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
                                            <td class="fw-600">Delivery:</td>
                                            <td style="color:#3B864B;font-weight:bold;">Immediate</td>
                                        </tr>
                                       
                                    </table>
                                </div>
                                <!--<div class="text-center mt-4">-->
                                <!--    <a href="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" class="btn common-btn btn-2"> <img src="<?php echo SITEPATH; ?>images/order-report-icon.webp" class="schedule-meeting"> Order Report</a>-->
                                <!--</div>-->
                            </div>
                             <div class="cust-hld-1 bg-white shadow">
                        <div class="pb-3">
                            <table class="table buy-now-table mb-0  border-0">
                                 <h4 class="mb-2">Proceed to Buy</h4>
                                 <form action="<?php echo SITEPATH.'order-databook/'.$report_detail_specific['report_id']; ?>" method="POST">
                                    <tr class="border-0">
                                        <td>
                                            <input type="radio" name="reportOption" value="<?php echo $report_detail_specific['price']; ?>" checked>
                                        </td>
                                        <td class="fw-600">Data Book:</td>
                                        <td>$ <?php echo $report_detail_specific['price']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="radio" name="reportOption" value="1950">
                                        </td>
                                        <td class="fw-600">Deep Dive Analysis:</td>
                                        <td>$ 1950</td>
                                    </tr>
                                </table>

                        </div>
                       
                       <div class="text-center mt-4">
                             <button type="submit" class="btn common-btn btn-2">  Order Databook</button>
                        </div>
                    </form>
                    </div>
                            <div class="cust-hld-1 bg-white shadow text-center" id="subr-hld" style="display:none">
                                <h2>Strategic Insights</h2>
                                <div class="text-center">
                                    <a href="<?php echo SITEPATH;?>get-a-subscription" class="btn vb-btn sc-mm" target="_blank"> <img src="<?php echo SITEPATH; ?>images/actionable-solution-icon.webp" class="schedule-meeting"> Actionable Solutions</a>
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
                    <img src="<?php echo $first_image_url; ?>" alt="<?php echo $report['reportSubject']; ?>"  width="100" height="50">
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
                    <img src="<?php echo $first_image_url; ?>" alt="<?php echo $report['reportSubject']; ?>"  width="100" height="50" class="img-fluid">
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
        <h5 class="modal-title" id="cust-formLabel">Get a Expert Insights</h5>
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
        <img src="<?php echo SITEPATH;?>images/download-img.webp" alt="" class="img-fluid me-5" width="20" height="20" id="downloadImage">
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
              Get Full Access at Just <br> $ 950/Monthly <span style="font-size:12px;"> {Billing Annually} </span>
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
          <a href="<?php echo SITEPATH; ?>get-a-subscription" class="btn common-btn mb-3">Learn More</a>
      </div>
    </div>
</div>
<?php include("inner-footer.php");?>
<?php include("report-detail-graph2.php");?>
<?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        window.addEventListener("scroll", myFunction);

        function myFunction() {
            var header = document.getElementById("nav-tab");
            if (!header) return; // Prevents errors if the element is not found

            if (window.pageYOffset > 980) {
                header.classList.add("detail-sticky");

                // Check if jQuery is available before using it
                if (typeof $ !== "undefined") {
                    $(".menu-tabs button").css("padding", "1rem 3.3rem");
                    $(".menu-tabs button").css("color","#000");
                    $(".re_metho").hide();
                }
            } else {
                header.classList.remove("detail-sticky");

                // Ensure padding resets when scrolling back up
                if (typeof $ !== "undefined") {
                    $(".menu-tabs button").css("padding", "1rem 1.3rem");
                    $(".menu-tabs button").css("color","#000");
                    $(".re_metho").show();
                }
            }
        }
  // Scroll to top when clicking any button inside .menu-tabs
        document.querySelectorAll(".nav-link_ea").forEach(button => {
            button.addEventListener("click", function () {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth" // Smooth scrolling effect
                });
            });
        });
    });
</script>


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
document.getElementById('nav-tab6-tab').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent default anchor behavior

    // Get the target element
    let targetElement = document.getElementById('nav-tab6');

    if (targetElement) {
        window.scrollTo({
            top: targetElement.offsetTop, // Get exact top position of the div
            behavior: 'smooth' // Smooth scrolling animation
        });
    }
});

</script>
<script>
    // const popup = document.getElementById('popup');
    // const closeBtn = document.getElementById('close-btn');
    // window.onload = function() {
    //   setTimeout(function() {
    //     popup.style.display = 'block'; // Slide the popup in from the left
    //   }, 2000); // 2-second delay
    // };
    // closeBtn.addEventListener('click', function() {
    //   popup.style.display = 'none'; // Slide the popup out to the left
    // });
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
   
    var isBlocked = "<?php echo $ip_status; ?>";
    console.log(isBlocked);

    if (isBlocked === "Inactive") {
       
     
            var buttonContainers = document.querySelectorAll(".access-button-container");
            if (buttonContainers.length > 0) {
                buttonContainers.forEach(buttonContainer => {
                    buttonContainer.classList.remove("d-none");
                });
                location.reload(); 
            } else {
                console.error(".access-button-container elements not found.");
            }
      
    } else if (isBlocked === "Active") {
       
        var buttonContainers = document.querySelectorAll(".access-button-container");
        if (buttonContainers.length > 0) {
            buttonContainers.forEach(buttonContainer => {
                buttonContainer.classList.remove("d-none");
            });
        } 
    } else {
        console.warn("Unexpected value for isBlocked: " + isBlocked);
    }
});
</script>
<script>
function toggleReadMore(button) {
    var tabData = button.previousElementSibling;
    var arrowIcon = button.querySelector(".arrow-icon");
    var textSpan = button.querySelector("span");

    if (tabData.style.maxHeight) {
        tabData.style.maxHeight = null;
        textSpan.innerText = "Read More";
        arrowIcon.src = "<?php echo SITEPATH; ?>images/down-arrow.webp";
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    } else {
        tabData.style.maxHeight = "none";
        textSpan.innerText = "Hide Text";
        arrowIcon.src = "<?php echo SITEPATH; ?>images/up-arrow.webp"; // Set to up arrow
    }
}
</script>
<script>
    // Initialize the tooltip
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>
<!-- JavaScript -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.accordion-button').forEach(button => {
      button.addEventListener('click', () => {
        const collapseId = button.getAttribute('data-target');
        const targetBody = document.getElementById(collapseId);

        const isOpen = targetBody.classList.contains('show');

        // Close all
        document.querySelectorAll('.accordion-collapse').forEach(body => body.classList.remove('show'));
        document.querySelectorAll('.accordion-button').forEach(btn => btn.classList.add('collapsed'));

        // Toggle this one if it was not open
        if (!isOpen) {
          targetBody.classList.add('show');
          button.classList.remove('collapsed');
        }
      });
    });
  });
</script>