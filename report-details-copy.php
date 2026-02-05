<?php 
   require_once("precedence/classes/cls-report.php");
   require_once("precedence/classes/cls-category.php");
   require_once("precedence/classes/cls-author.php");
   require_once("precedence/classes/cls-sample.php");
   
   $obj_author = new Author();
   $obj_report = new Report();
   $obj_sample = new Sample();
   $obj_category = new Category();
   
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
    
       $dom = new DOMDocument();
       libxml_use_internal_errors(true);
 
       $dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));
       libxml_clear_errors();
   
       $images = $dom->getElementsByTagName('img');
   
       if ($images->length > 0) {
           $firstImageSrc = $images->item(0)->getAttribute('src');
       } else {
       }
   } else {
   }
   


// Get existing recently viewed reports from cookie
$recentReports = isset($_COOKIE['recent_reports']) ? json_decode($_COOKIE['recent_reports'], true) : [];
if (!is_array($recentReports)) { $recentReports = []; }

$currentId = (int)($report_detail_specific['report_id'] ?? 0);

// Normalize to ints
$recentReports = array_map('intval', $recentReports);

// Remove current ID if it already exists (so we can put it at the front)
$recentReports = array_values(array_filter($recentReports, fn($id) => $id !== $currentId));

// Add current report at the beginning (newest first)
if ($currentId) {
    array_unshift($recentReports, $currentId);
}

// (Optional) cap the cookie length to avoid 4KB cookie limit issues
$recentReports = array_slice($recentReports, 0, 50);

// Save back to cookie (30 days expiry). Consider HttpOnly/SameSite as needed.
setcookie('recent_reports', json_encode($recentReports), time() + (86400 * 30), "/", "", false, true);

  
$fields_author = "*";
$condition_author="`predr_author`.`author_id`='".$author_id."'";
$author_details=$obj_author->getAuthorDetails($fields_author, $condition_author, '', '', 0);
$author_details=end($author_details);
       
$page = "report-detail";
include("header.php");
require_once("precedence/classes/cls-graph.php");
$obj_graph = new Graph();
   
   $report_ids = $report_detail_specific['report_id'];
   
   $fields_revenue = "*";
   $condition_revenue = "`predr_revenue_desc`.`report_id` = '" . $report_ids . "'";
   $titless = $obj_sample->getRevenueDesc($fields_revenue, $condition_revenue, '', '', 0);
   $titlessa = end($titless);
   
   $fields_revenue = "*";
   $condition_company = "`predr_companies`.`report_id` = '" . $report_ids . "'";
   $companies_details = $obj_sample->getCompanyDetails($fields_revenue, $condition_company, '', '', 0);
   
   $companies_end = end($companies_details);
   
   $fields_report = "*";
   $condition_report = "`predr_sample_sampleTitle`.`reportId` = '" . $report_ids . "'";
   $report_detailgraph = $obj_sample->getSampleSingleDetails($fields_report, $condition_report, '', '', 0);
   $graph_detail_specific = end($report_detailgraph);
  
   
   if(isset($report_ids) && !empty($report_ids)){
 
   $field_graph = "*";
   $condition_graph = "`predr_sample_segmentTitle`.`report_id` = '" . $report_ids . "'";
   $graph_details = $obj_graph->getGraphStackedDetailsAdd($field_graph, $condition_graph, '', '', 0);
   
   $graph_details_with_subsegments = [];
   
   foreach ($graph_details as $segment) {
       $subsegment_condition = "`predr_sample_subsegmentTitle`.`segmentId` = '" . $segment['segmentId'] . "'";
       $subsegment_details = $obj_sample->getSubsegmentDetails('*', $subsegment_condition, '', '', 0);
  // print_r($subsegment_details);exit;
       $segment['subsegments'] = $subsegment_details;
    //   $segment['regional'] = $graph_detail_specific['regional'];
    //   $segment['by_region'] = $graph_detail_specific['by_region'];
     $segment['radio_value'] =$subsegment_details[0]['radio_value'];
       
       $graph_details_with_subsegments[] = $segment;
   }
   
      $graph_data_json = $graph_details_with_subsegments;
   
   }
   
   $report_id = $report_detail_specific['report_id'];
   $fields = "*"; 
   $condition = "`predr_sample_RegionalData`.`sampleId` = '$report_id'";
   $region_data = $obj_sample->getRegionalDetails($fields, $condition, '', '', 0);
   $region_data = end($region_data);
   
   $report_id = $report_detail_specific['report_id'];
   $fields = "*"; 
   $condition = "`predr_sample_CountryData`.`sampleId` = '$report_id'";
   $counties_data = $obj_sample->getCountryDataDetails($fields, $condition, '', '', 0);
   $counties_data = end($counties_data);
   
   $region_keys = ['europec', 'asiaPacificc', 'lac', 'meac', 'northAmericac'];
   $regionFull = '';
   
   foreach ($region_keys as $key) {
       if (!empty($region_data[$key])) {
             $regionFull .= $region_data[$key] . ', ';
       }
   }
 
   $regionFull = rtrim($regionFull, ', ');
 
   $regionFull = rtrim($regionFull, ', ');
 
   $fields_faq = "*";
   $condition_faq="`predr_faq`.`report_id` = '" . $report_ids . "'";
   $faq_details=$obj_report->getReportFAQNewDetails($fields_faq, $condition_faq, '', '', 0);

   $price = $report_detail_specific['price'];
    $deep_dive_price = $report_detail_specific['deep_dive_price'];
    $report_id = $report_detail_specific['report_id'];

   ?>
<?php
   $content = $report_detail_specific['highlights'];
   
   if (preg_match('/<img[^>]+src="([^">]+)"/', $content, $match)) {
       $first_image_url = $match[1]; // First image URL
   } else {
       $first_image_url="";
   }
   ?>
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
.dowdatabook {
    background-color: #0f297a;
    color: #fff;
    padding: 9px 10px;
    border: 2px solid #10297a;
    font-size: 1.3rem;
    font-weight: 500;
    margin-bottom:-1px;
}
.dowdatabook:hover {
    background-color: #0f297a;
    color: #fff;
   
}
    .custom-tag {
    border: 1px solid #0f297a;
    color: #0f297a;
    background-color: transparent;
    transition: all 0.3s ease;
    font-size: 14px;
}

.custom-tag:hover {
    background-color: #0f297a;
    color: #ffffff; /* white text on hover */
}
</style>
<style>
      .blink {
  animation: blinker .7s linear infinite;
}

@keyframes blinker {
  50% {
    opacity: 0;
  }
}
</style>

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
      <div class="row bg-light-bl padding-right padding-left" style="margin-top: 10px;">
         <div style=" margin-left: -8px;" class="mt-4">
            <nav aria-label="breadcrumb mb-0">
               <ol class="breadcrumb mb-0">
                  <li class="breadcrumb-item">
                     <a href="<?php echo SITEPATH; ?>">Home</a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">Report details</li>
               </ol>
            </nav>
      </div>
      
         <div class="col-md-9 space-top-bottom-2">
             
          <div class="scroll-strip" id="scrollStrip">
              
                <div class="nav nav-tabs menu-tabs navtabs" id="nav-tab" role="tablist" style="z-index: 1020;">
  
              <?php if (!empty($report_detail_specific['marketDefination'])): ?>
              <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" 
                id="nav-tab2-tab" data-bs-toggle="tab" data-bs-target="#nav-tab2" type="button" role="tab" 
                aria-controls="nav-tab2" aria-selected="false">Summary</button>
              <?php endif; ?>
  
<?php
// Get Country by ip address
function get_client_country() {
     $client_ip = $_SERVER['REMOTE_ADDR'];
    
    // Using ip-api.com to get location based on IP
    $url = "http://ip-api.com/json/{$client_ip}?fields=status,country";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $location_data = json_decode($response, true);
    
    // Check if the request was successful and return the country name
    if ($location_data['status'] === 'success' && !empty($location_data['country'])) {
        return $location_data['country']; // Full country name
    }
     
    return null; // Return null if no country is detected
}
$detected_country_name = get_client_country(); // Get the detected full country name
$client_ip = $_SERVER['REMOTE_ADDR'];
$whitelisted_ips = ["182.70.17.36", "103.133.158.31", "182.156.141.150", "171.61.81.130", "223.228.44.122", "122.173.132.47"];

?>
  <?php if(isset($graph_data_json) && !empty($graph_data_json)){ ?>
  <?php if ($detected_country_name === "India" && !in_array($client_ip, $whitelisted_ips, true)) { ?>
       <a href="<?php echo SITEPATH; ?>get-a-subscription"> <button class="nav-link nav-link_ea" 
        id="nav-tab3-tab" type="button" role="tab" aria-controls="nav-tab3" aria-selected="false">Tables and Figures</button> </a>
  <?php }else{ ?>
  <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" 
    id="nav-tab3-tab" data-bs-toggle="tab" data-bs-target="#nav-tab3" type="button" role="tab" 
    aria-controls="nav-tab3" aria-selected="false">Tables and Figures <sup class="blink" style="color: #ff0000;font-weight: 600;font-size: 14px;">Free</sup></button>
  <?php } } ?>      
 
  <?php if (isset($faq_details) && !empty($faq_details)) { ?>
  <button class="nav-link nav-link_ea <?php if(isset($report_detail_specific['highlights']) && !empty($report_detail_specific['highlights'])){ echo 're_metho'; } ?>" 
    id="nav-tab8-tab" data-bs-toggle="tab" data-bs-target="#nav-tab8" type="button" role="tab" 
    aria-controls="nav-tab8" aria-selected="fmalse">FAQs</button>
  <?php } ?>

  <button class="nav-link nav-link_ea <?php if(isset($report_detail_specific['highlights']) && !empty($report_detail_specific['highlights'])){ echo 're_metho'; } ?>" 
    id="nav-tab7-tab" data-bs-toggle="tab" data-bs-target="#nav-tab7" type="button" role="tab" 
    aria-controls="nav-tab7" aria-selected="false">Research Methodology</button>
    
  
     <a href="<?php echo SITEPATH; ?>stats/databook-download/<?php echo $report_detail_specific['report_id']; ?>" 
       class="btn btn-primary dowdatabook">
       Download Databook
    </a>

</div>
</div>

            <!--<p class="font-14 mb-0 pb-2">Published: <?php echo date("F Y", strtotime($report_detail_specific['reportDate'])); ?></p>-->
            <h1 class="ttl space-bottom-9 fw-600"><?php echo $report_detail_specific['reportSubject']; ?></h1>
        <?php if(isset($report_detail_specific['shortDescription']) && !empty($report_detail_specific['shortDescription'])){ ?>
       <div class="tab-data mb-4">
           <p class="para pb-3"> <?php echo $report_detail_specific['shortDescription']; ?> </p>
        </div>
         <?php } ?>
  <div class="my-3 mb-5" style="font-size: 13px;">
    <span class="fw-700"><b>Stats ID:</b></span> <?php echo $report_detail_specific['report_id']; ?> 
    <span style="color: #ccc;"> &nbsp; | &nbsp;  </span>
    
    <span class="fw-700"><b>Delivery Format:</b></span> Databook 
    <span style="color: #ccc;"> &nbsp; | &nbsp; </span>
    
     <span class="fw-700"><b>Tables and Figures:</b></span> <?php if(isset($report_detail_specific['No_Pages']) && !empty($report_detail_specific['No_Pages'])){ if($report_detail_specific['No_Pages']=="20+"){echo "40+";}else{ echo $report_detail_specific['No_Pages']; } }else{ echo "40+"; } ?>
    <span style="color: #ccc;"> &nbsp; | &nbsp; </span>

    <span class="fw-700"><b>Last Updated:</b></span> <?php echo date("F Y", strtotime($report_detail_specific['reportDate'])); ?> 
    <span style="color: #ccc;"> &nbsp; | &nbsp;  </span>

    <span class="fw-700"><b>Delivery:</b></span> <span style="color:red; font-weight:bold;">Immediate</span>
  </div><?php
               $firstTabActive = false; 
               ?>
           <div class="nav nav-tabs menu-tabs navtabs" id="nav-tab" role="tablist" style="z-index: 1020;">
  
  <?php if (!empty($report_detail_specific['marketDefination'])): ?>
  <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" 
    id="nav-tab2-tab" data-bs-toggle="tab" data-bs-target="#nav-tab2" type="button" role="tab" 
    aria-controls="nav-tab2" aria-selected="false">Summary</button>
  <?php endif; ?>
  
  <style>
      .blink {
  animation: blinker .7s linear infinite;
}

@keyframes blinker {
  50% {
    opacity: 0;
  }
}
  </style>

  <?php if(isset($graph_data_json) && !empty($graph_data_json)){ ?>
  <?php if ($detected_country_name === "India" && !in_array($client_ip, $whitelisted_ips, true)) { ?>
       <a href="<?php echo SITEPATH; ?>get-a-subscription"> <button class="nav-link nav-link_ea" 
        id="nav-tab3-tab" type="button" role="tab" aria-controls="nav-tab3" aria-selected="false">Tables and Figures</button> </a>
  <?php }else{ ?>
  <button class="nav-link nav-link_ea <?php if (!$firstTabActive) { echo 'active'; $firstTabActive = true; } ?>" 
    id="nav-tab3-tab" data-bs-toggle="tab" data-bs-target="#nav-tab3" type="button" role="tab" 
    aria-controls="nav-tab3" aria-selected="false">Tables and Figures <sup class="blink" style="color: #ff0000;font-weight: 600;font-size: 14px;">Free</sup></button>
  <?php } } ?>       

  <?php if (isset($faq_details) && !empty($faq_details)) { ?>
  <button class="nav-link nav-link_ea <?php if(isset($report_detail_specific['highlights']) && !empty($report_detail_specific['highlights'])){ echo 're_metho'; } ?>" 
    id="nav-tab8-tab" data-bs-toggle="tab" data-bs-target="#nav-tab8" type="button" role="tab" 
    aria-controls="nav-tab8" aria-selected="false">FAQs</button>
  <?php } ?>

  <button class="nav-link nav-link_ea <?php if(isset($report_detail_specific['highlights']) && !empty($report_detail_specific['highlights'])){ echo 're_metho'; } ?>" 
    id="nav-tab7-tab" data-bs-toggle="tab" data-bs-target="#nav-tab7" type="button" role="tab" 
    aria-controls="nav-tab7" aria-selected="false">Research Methodology</button>
    
  
     <a href="<?php echo SITEPATH; ?>stats/databook-download/<?php echo $report_detail_specific['report_id']; ?>" 
       class="btn btn-primary dowdatabook">
       Download Databook
    </a>

</div>
 
            <div class="tab-content" id="nav-tabContent">
              <?php $firstPaneActive = false; // Track the active content pane ?>
               <?php if (!empty($report_detail_specific['highlights'])): ?>
               <div class="tab-pane fade <?php if (!$firstPaneActive) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab1" role="tabpanel" aria-labelledby="nav-tab1-tab">
                 
               </div>
               <?php endif; ?>
                <div class="tab-pane fade <?php if (!empty($report_detail_specific['marketDefination'])) { echo 'show active'; $firstPaneActive = true; } ?>" id="nav-tab2" role="tabpanel" aria-labelledby="nav-tab2-tab">
                         
                          <div class="tab-data">
                     <?php  
                        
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
                         
                        <!-- Market Definition -->
                   <?php if (!empty($report_detail_specific['marketDefination'])): ?>
                <div class="tab-data mb-4">
                    <?php
                        // First, handle image replacement
                        $marketDefination_with_links = preg_replace(
                            '/<img(.*?)src="(.*?)"(.*?)>/',
                            '<a href="#" class="open-image-popup" data-bs-toggle="modal" data-bs-target="#imageModal"><img$1src="$2"$3></a>',
                            $report_detail_specific['marketDefination']
                        );
                
                        // Allowed internal domains
                        $allowed_domains = [
                            'precedenceresearch.com',
                            'towardspackaging.com',
                            'towardshealthcare.com',
                            'towardsautomotive.com',
                            'towardschemandmaterials.com',
                            'towardsfnb.com',
                            'statifacts.com',
                            'towardsconsumergoods.com',
                            'novaoneadvisor.com',
                            'towardsdental.com',
                            'visionresearchreports.com'
                        ];
                
                        // Callback to process <a> tags
                        $marketDefination_with_links = preg_replace_callback(
                            '/<a(.*?)href="(.*?)"(.*?)>/i',
                            function($matches) use ($allowed_domains) {
                                $before_href = $matches[1];
                                $url = $matches[2];
                                $after_href = $matches[3];
                
                                $target = ' target="_blank"';
                                $rel = '';
                
                                // Check if external
                                $is_external = true;
                                $url_parts = parse_url($url);
                                if (isset($url_parts['host'])) {
                                    $host = $url_parts['host'];
                                    foreach ($allowed_domains as $domain) {
                                        if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                                            $is_external = false;
                                            break;
                                        }
                                    }
                                } else {
                                    // internal anchors, mailto:, etc.
                                    $is_external = false;
                                }
                
                                if ($is_external) {
                                    $rel = ' rel="nofollow"'; 
                                }
                
                                // If original link already has rel, overwrite with our rel for external
                                if (preg_match('/rel="(.*?)"/', $matches[0])) {
                                    $modified_link = preg_replace('/rel="(.*?)"/', trim($rel), $matches[0]);
                                    // ensure target="_blank" is added
                                    if (!str_contains($modified_link, 'target=')) {
                                        $modified_link = str_replace('<a', '<a' . $target, $modified_link);
                                    }
                                    return $modified_link;
                                }
                
                                return '<a' . $before_href . 'href="' . $url . '"' . $after_href . $rel . $target . '>';
                            },
                            $marketDefination_with_links
                        );
                
                        if ($report_detail_specific['isBulk']==1) {
                            echo '<p class="bulk-p">'.nl2br(htmlspecialchars($marketDefination_with_links)).'</p>';
                        } else {
                            echo str_replace("<p>&nbsp;</p>","",$marketDefination_with_links);
                        }
                    ?>
                </div>
                <?php endif; ?>

                       <!-- Key Players -->
                <?php if (!empty($report_detail_specific['keyPlayer'])): ?>
                    <div class="tab-data mb-4">
                        <?php
                            if ($report_detail_specific['isBulk'] == 1) {
                                echo '<p class="bulk-p">' . nl2br(htmlspecialchars($report_detail_specific['keyPlayer'])) . '</p>';
                            } else {
                                $htmlString = '<html><body>' . $report_detail_specific['keyPlayer'] . '</body></html>';
                                $dom = new DOMDocument();
                                libxml_use_internal_errors(true); 
                                $dom->loadHTML($htmlString);
                                libxml_clear_errors();
                                
                                // ✅ Add rel="nofollow" to all links
                                $aTags = $dom->getElementsByTagName('a');
                                foreach ($aTags as $a) {
                                    $a->setAttribute('rel', 'nofollow');
                                }
                
                                // Extract updated HTML for <body> only
                                $body = $dom->getElementsByTagName('body')->item(0);
                                $updatedHTML = '';
                                foreach ($body->childNodes as $node) {
                                    $updatedHTML .= $dom->saveHTML($node);
                                }
                
                                $dom2 = new DOMDocument();
                                libxml_use_internal_errors(true); 
                                $dom2->loadHTML('<html><body>' . $updatedHTML . '</body></html>');
                                libxml_clear_errors();
                
                                $h2Tags = $dom2->getElementsByTagName('h2');
                                $title = $h2Tags->length > 0 ? $h2Tags->item(0)->textContent : '';
                
                                $pTags = $dom2->getElementsByTagName('p');
                                $keyPlayersHTML = $pTags->length > 0 ? $dom2->saveHTML($pTags->item(0)) : '';
                
                                if (!empty($keyPlayersHTML)) {
                                    if (!empty($title)) {
                                        echo "<h2>" . htmlspecialchars(trim($title)) . "</h2>";
                                    }
                
                                    // Keep <a> tags (with rel already added)
                                    $plainTextKeyPlayers = strip_tags($keyPlayersHTML, '<a>');
                
                                    if (strpos($plainTextKeyPlayers, ',') !== false) {
                                        $keyPlayersArray = preg_split('/,\s*/', $plainTextKeyPlayers);
                                        echo "<ul>";
                                        foreach ($keyPlayersArray as $player) {
                                            echo "<li>" . trim($player) . "</li>";
                                        }
                                        echo "</ul>";
                                    } else {
                                        echo $keyPlayersHTML;
                                    }
                                } else {
                                    echo $updatedHTML;
                                }
                            }
                        ?>
                    </div>
                <?php endif; ?>

                        <!-- In Scope / Out of Scope -->
                        <?php if (!empty($report_detail_specific['inScopeOutScope'])): ?>
                            <div class="tab-data mb-4">
                                <?php 
                                    if ($report_detail_specific['isBulk'] == 1) {
                                        echo '<p class="bulk-p">' . nl2br(htmlspecialchars($report_detail_specific['inScopeOutScope'])) . '</p>';
                                    } else {
                                        echo $report_detail_specific['inScopeOutScope'];
                                    }
                                ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Published Info -->
                        <?php if (isset($author_id) && !empty($author_id)) { ?>
                            <div class="text-end mb-4">
                                <p class="text-muted" style="font-size: 1.4rem; color:black; font-weight: 500;">
                                    Published by 
                                    <a href="<?php echo SITEPATH ?>author/<?php echo $author_id ?>" 
                                       data-bs-toggle="tooltip" target="_blank"
                                       data-bs-html="true" 
                                       title='...'>
                                       <?php echo  $author_details['author_name']; ?>
                                    </a>
                                </p>
                            </div>
                        <?php } ?>
                    
                    </div>

                <div class="tab-pane fade" id="nav-tab3" role="tabpanel" aria-labelledby="nav-tab3-tab">   
            
                    <!-- stacked Graph  -->
                    <?php 
                       if (!empty($regionFull) || !empty($counties_data['country'])) {
                        
                           $regions = explode(', ', $regionFull);
                          
                       if (isset($counties_data['country']) && !empty($counties_data['country'])) {
                           $countries = explode(', ', $counties_data['country']);
                       }
                       ?>
                    <div class="">
                       <div class="container ">
                          <div class="row padding-right padding-left ">
                             <div class="container">
                                <div class="row">
                                   <div class="col-md-12">
                                      <h3 class="pt-5 pb-5">Covered Regions:
                                         <span>
                                         <?php
                                        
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
                    <?php
                    if(isset($graph_data_json) && !empty($graph_data_json)){
                       $graphData = $graph_data_json;
                       $firstRecord = $graphData[0];
                       $years = explode(',', $firstRecord['years']);
                       $subsegments = $firstRecord['subsegments'];
                       
                       $ii=1; foreach($subsegments as $ff){
                       $ii++;   }
                    }
                       ?>
                    <div class="">
                       <div class=" light-gr-clr mt-4 container ps-0" id="nav-tab6">
                          <div class="container ps-0">
                             <div class="row padding-right">
                                <div class="col-md-12">
                                    <?php if((isset($ff['revenue_value']) && !empty($ff['revenue_value'])) || (isset($ff['revenue_trend']) && !empty($ff['revenue_trend']))){ ?>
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
                                      Market <?php if ($report_detail_specific['is_table'] == 0) { ?>  Statistics <?php }else{ echo "Revenue"; } ?>
                                   </h2>
                                   <?php } ?>
                                   <div class="row">
                                     
                                      <div class="col-md-12">
                                    
                                    <?php if ($report_detail_specific['is_table'] == 0 ) { ?>      
                                          
                                    <?php if((isset($ff['revenue_value']) && !empty($ff['revenue_value'])) || (isset($ff['revenue_trend']) && !empty($ff['revenue_trend']))){ ?>
                                         <div class="row shadow p-3">
                                            <div class="col-12">
                                               <div class="menu mb-3 d-flex border-bottom">
                                                  <button id="btn-home" class="btn btn-link me-3 menu-btn active" onclick="showContent('home')">Revenuee</button>
                                               </div>
                                               <div class="row">
                                                  <div id="content" class="col-11 content">
                                                     <canvas id="chartRevenue"></canvas>
                                                     <div class="para"  style="    margin-top: 15px;">
                                                        <p style="margin-top: -10px;">Last Updated: <?php echo date("d M Y", strtotime($ff['updatedDate'])); ?> </p>
                                                        <p style="margin-top: -10px;">Source: Statifacts</p>
                                                     </div>
                                                  </div>
                                                  <div class="col-1" id="no-mobile">
                                                    
                                                     <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  " >
                                                        <div id="icon-pie" class="sidebar-item text-center mb-2 active" onclick="setActiveIcon('pie')">
                                                           <i class="fas fa-chart-bar fa-2x"></i>
                                                        </div>
                                                        <div id="icon-table" class="sidebar-item text-center mb-2" onclick="scrollToTable()">
                                                           <i class="fas fa-table fa-2x"></i>
                                                        </div>
                                                     </div>
                                                     
                                                     <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  mt-3" style="width: 50px;">
                                                        <div id="icon-download" class="sidebar-item text-center" onclick="setActiveIcon('download')">
                                                           <i class="fas fa-download fa-2x"></i>
                                                        </div>
                                                     </div>
                                                     
                                                     <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  mt-3" style="width: 50px;">
                                                        <div id="icon-expand" class="sidebar-item text-center" onclick="setActiveIcon('expand')">
                                                           <i class="fas fa-expand fa-2x"></i>
                                                        </div>
                                                     </div>
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                                        
                                            <div class="row shadow p-3 mt-5">
                                            <div class="col-12">
                                               <div class="menu mb-3 d-flex border-bottom">
                                                  <button id="btn-office" class="btn btn-link menu-btn active" onclick="showContent('office')">Revenue Trend (Y-o-Y)</button>
                                               </div>
                                               <div class="row">
                                                  <div id="content" class="col-11 content">
                                                     <canvas id="chartTrend"></canvas>
                                                     <div class="para"  style="margin-top: 15px;">
                                                        <p style="margin-top: -10px;">Last Updated: <?php echo date("d M Y", strtotime($ff['updatedDate'])); ?> </p>
                                                        <p style="margin-top: -10px;">Source: Statifacts</p>
                                                     </div>
                                                  </div>
                                                  <div class="col-1" id="no-mobile">
                                                    
                                                     <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons " style="width: 50px;">
                                                        <div id="icon-line" class="sidebar-item text-center mt-2 mb-2 active" onclick="setActiveIcon('line')">
                                                           <i class="fas fa-chart-line fa-2x"></i>
                                                        </div>
                                                        <div id="icon-table" class="sidebar-item text-center mb-2" onclick="scrollToTable()">
                                                           <i class="fas fa-table fa-2x"></i>
                                                        </div>
                                                     </div>
                                                     <!-- Download Icon -->
                                                     <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  mt-3" style="width: 50px;">
                                                        <div id="icon-download" class="sidebar-item text-center" onclick="setActiveIcon('download')">
                                                           <i class="fas fa-download fa-2x"></i>
                                                        </div>
                                                     </div>
                                                     <!-- Full Screen Icon -->
                                                     <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  mt-3" style="width: 50px;">
                                                        <div id="icon-expand" class="sidebar-item text-center" onclick="setActiveIcon('expand')">
                                                           <i class="fas fa-expand fa-2x"></i>
                                                        </div>
                                                     </div>
                                                     <!-- View Icon -->
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                              
                                         <?php
                                            $graphData = $graph_data_json;
                                            $firstRecord = $graphData[0];
                                            $years = explode(',', $firstRecord['years']);
                                            $subsegments = $firstRecord['subsegments'];
                                            ?>
                                         <div id="data-table-section" class="" style="margin-top: 4rem;margin-bottom: 4rem;">
                                            <h3 style="font-size: 1.75rem;"><?php echo isset($titlessa['table_title']) ? htmlspecialchars($titlessa['table_title']) : ''; ?></h3>
                                            <?php
                                               if (!empty($subsegments) && !empty($years)) {
                                                   echo '<div class="table-responsive mt-4">';
                                                   echo '<table class="table table-bordered  table-hover custom-hover" style="font-size: 1.2rem;">'; // Increased font size
                                                   
                                                   // Header Row
                                                   echo '<thead><tr style="background-color: #e6f0fa; font-weight: bold;">';
                                                   echo '<th style="background-color: #e6f0fa; font-weight: bold;">Subsegment</th>';
                                                   foreach ($years as $year) {
                                                       echo '<th>' . trim($year) . '</th>';
                                                   }
                                                   echo '</tr></thead>';
                                               
                                                   // Body Rows
                                                   echo '<tbody>';
                                                   foreach ($subsegments as $subsegment) {
                                                       echo '<tr>';
                                                       echo '<td style="background-color: #e6f0fa; font-weight: bold; width:20%;">' . htmlspecialchars($subsegment['subsegmentTitle']) . '</td>';
                                               
                                                       $values = !empty($subsegment['revenue_value']) 
                                                           ? explode(',', $subsegment['revenue_value']) 
                                                           : [];
                                               
                                                       foreach ($years as $i => $year) {
                                                           echo '<td>' . (isset($values[$i]) ? number_format((float)trim($values[$i]), 2) : '-') . '</td>';
                                                       }
                                               
                                                       echo '</tr>';
                                                   }
                                                   echo '</tbody>';
                                               
                                                   echo '</table>';
                                                   echo '</div>';
                                               }
                                               ?>
                                         </div>
                                         
                                    <?php } } ?>   
                                         
                        <?php if ($report_detail_specific['is_table'] == 1) { ?>  
                    
                        <?php
                        
                        // Loop through each graph data entry in the array
                        foreach ($graph_data_json as $graphData) {
                            $years = isset($graphData['years']) ? explode(',', $graphData['years']) : [];
                            $subsegments = isset($graphData['subsegments']) ? $graphData['subsegments'] : [];
                            $tableTitle = isset($graphData['table_title']) ? $graphData['table_title'] : (isset($titlessa['table_title']) ? $titlessa['table_title'] : '');
                            
                            
                            $subject = $report_detail_specific['reportSubject'];
                            $marketPos = strpos($subject, 'Market');
                            
                            if ($marketPos !== false) {
                                // Add strlen('Market') to include the word "Market" itself in the result
                                $subjectTillMarket = substr($subject, 0, $marketPos + strlen('Market'));
                            } else {
                                // If "Market" not found, use the whole string or handle as needed
                                $subjectTillMarket = $subject;
                            }
                        ?>
                    
                            <div id="data-table-section" class="" style="margin-bottom: 1.6rem;">
                                
                                 <?php if (isset($report_detail_specific['report_volume']) && !empty($report_detail_specific['report_volume'])){ ?>
                                    <h3 style="font-size: 1.75rem;"><?php echo $subjectTillMarket.' Revenue, '.$graphData['segmentTitle'].' 2024 to 2034 (USD '.$report_detail_specific['report_volume'].')'; ?></h3>
                               <?php }else{ ?>
                                      <h3 style="font-size: 1.75rem;">
                                            <?php 
                                                $radioUnit = !empty($graphData['radio_value']) ? $graphData['radio_value'] : 'Million';
                                                echo $subjectTillMarket . ' Revenue, ' . $graphData['segmentTitle'] . ' 2024 to 2034 (USD ' . $radioUnit . ')'; 
                                            ?>
                                        </h3>                               
                                <?php } ?>
            
                                <?php
                                if (!empty($subsegments) && !empty($years)) {
                                    echo '<div class="table-responsive mt-4">';
                                    echo '<table class="table table-bordered table-hover custom-hover" style="font-size: 1.2rem;">';
                    
                                    // Header Row
                                    echo '<thead><tr style="background-color: #e6f0fa; font-weight: bold;">';
                                    echo '<th style="background-color: #e6f0fa; font-weight: bold;">Subsegment</th>';
                                    foreach ($years as $year) {
                                        echo '<th>' . trim($year) . '</th>';
                                    }
                                    echo '</tr></thead>';
                    
                                    // Body Rows
                                    echo '<tbody>';
                                    foreach ($subsegments as $subsegment) {
                                        echo '<tr>';
                                        echo '<td style="background-color: #e6f0fa; font-weight: bold;width:20%;">' . htmlspecialchars($subsegment['subsegmentTitle']) . '</td>';
                    
                                        $values = !empty($subsegment['revenue_value'])
                                            ? explode(',', $subsegment['revenue_value'])
                                            : [];
                    
                                        foreach ($years as $i => $year) {
                                            if (isset($values[$i]) && is_numeric(trim($values[$i]))) {
                                                $number = (float) trim($values[$i]);
                                                echo '<td>' . ((floor($number) == $number) ? (int)$number : number_format($number, 2)) . '</td>';
                                            } else {
                                                echo '<td>-</td>';
                                            }
                                        }
                    
                                        echo '</tr>';
                                    }
                                    echo '</tbody>';
                    
                                    echo '</table>';
                                    echo '</div>';
                                }
                                ?>
                                
                                
                            </div>
                    
                        <?php }  ?>
         
                        <?php if(isset($report_detail_specific['list_of_figure']) && !empty($report_detail_specific['list_of_figure'])){ ?>
                        
                          <h2 class="sub-ttl space-bottom-3">List of Tables & Figures</h2>
                        <div class="table_figure">
                            <?php echo $report_detail_specific['list_of_figure']; ?>
                        </div>   
                        
                    <?php    } } // end foreach ?>
                    
                <?php if(isset($companies_end) && !empty($companies_end)){ ?>     
                     <div class="row shadow p-3 mt-5">
                        <div class="col-12">
                           <div class="menu mb-3 d-flex border-bottom">
                              <button id="btn-office" class="btn btn-link menu-btn active" onclick="showContent('office')">Company Market Share</button>
                           </div>
                           <div class="row">
                              <div id="content" class="col-11 content ">
                                 <canvas id="paichartTrend" width="400" height="400" style="display: block; margin: 0 auto;"></canvas>
                                 <div class="para">
                                    <p style="margin-top: -10px;">Last Updated: <?php echo date("d M Y", strtotime($companies_end['created_date'])); ?> </p>
                                    <p style="margin-top: -10px;">Source: Statifacts</p>
                                 </div>
                              </div>
                              <div class="col-1" id="no-mobile">
                                 <!-- Sidebar for Icons -->
                                 <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons " style="width: 50px;">
                                    <div id="icon-pie" class="sidebar-item text-center mb-2 active" onclick="setActiveIcon('pie')">
                                       <i class="fas fa-chart-bar fa-2x"></i>
                                    </div>
                                 </div>
                                 <!-- Download Icon -->
                                 <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  mt-3" style="width: 50px;">
                                    <div id="icon-download" class="sidebar-item text-center" onclick="setActiveIcon('download')">
                                       <i class="fas fa-download fa-2x"></i>
                                    </div>
                                 </div>
                                 <!-- Full Screen Icon -->
                                 <div class="p-1 bg-white shadow-sm rounded Sidebar_Icons  mt-3" style="width: 50px;">
                                    <div id="icon-expand" class="sidebar-item text-center" onclick="setActiveIcon('expand')">
                                       <i class="fas fa-expand fa-2x"></i>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                <?php } ?>     
                    
                                         
                 <?php if(isset($report_detail_specific['experts_opinion']) && !empty($report_detail_specific['experts_opinion'])){ ?>
                 <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow">
                    <div class="tab-data">
                       <h2 id="experts_opinion"><strong>Experts Opinion</strong></h2>
                       <?php echo str_replace("<p ", "<p class='para'", $report_detail_specific['experts_opinion']); ?>
                    </div>
                 </div>
                 <?php  } ?>
                 <?php if (isset($report_detail_specific['references']) && !empty($report_detail_specific['references'])) { ?>
                 <div class="position-relative shadow p-4 mb-5 bg-white GraphsShow mt-4">
                    <div class="tab-data pt-4">
                       <h2 id="references"><strong>References</strong></h2>
                       <?php 
                          echo str_replace("<p ", "<p class='para'", str_replace("<a ", "<a rel='nofollow'", $report_detail_specific['references']));
                          ?>
                    </div>
                 </div>
                 <?php } ?>
              </div>

           </div>
        </div>
     </div>
  </div>
</div>
</div>
<!-- End stacked Graph  -->
                     
            </div>      
 
                <div class="tab-pane fade" id="nav-tab4" role="tabpanel" aria-labelledby="nav-tab4-tab">
                   <div class="row padding-right padding-left">
                            <div class="col-md-12">
                                <?php if((isset($ff['revenue_value']) && !empty($ff['revenue_value'])) || (isset($ff['revenue_trend']) && !empty($ff['revenue_trend']))){ ?>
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
                                  Market <?php if ($report_detail_specific['is_table'] == 0) { ?>  Statistics <?php }else{ echo "Revenue"; } ?>
                               </h2>
                               <?php } ?>
                               <div class="row">
                                 
                                  <div class="col-md-12">
                                
                                <?php if ($report_detail_specific['is_table'] == 0) {  } ?>   
                                     
                                <?php if ($report_detail_specific['is_table'] == 1 || $report_detail_specific['is_table'] == 0) { ?>  
                
                                <?php
                                // Loop through each graph data entry in the array
                                foreach ($graph_data_json as $graphData) {
                                    $years = isset($graphData['years']) ? explode(',', $graphData['years']) : [];
                                    $subsegments = isset($graphData['subsegments']) ? $graphData['subsegments'] : [];
                                    $tableTitle = isset($graphData['table_title']) ? $graphData['table_title'] : (isset($titlessa['table_title']) ? $titlessa['table_title'] : '');
                                    
                                    
                                    $subject = $report_detail_specific['reportSubject'];
                                    $marketPos = strpos($subject, 'Market');
                                    
                                    if ($marketPos !== false) {
                                        // Add strlen('Market') to include the word "Market" itself in the result
                                        $subjectTillMarket = substr($subject, 0, $marketPos + strlen('Market'));
                                    } else {
                                        // If "Market" not found, use the whole string or handle as needed
                                        $subjectTillMarket = $subject;
                                    }
                                ?>
                            
                                    <div id="data-table-section" class="" style="margin-bottom: 1.6rem;">
                                        <?php if ($report_detail_specific['million'] == 1){ ?>
                                            <h3 style="font-size: 1.75rem;"><?php echo $subjectTillMarket.' Revenue, '.$graphData['segmentTitle'].' 2024 to 2034 (USD Million)'; ?></h3>
                                       <?php }else{ ?>
                                        <h3 style="font-size: 1.75rem;"><?php echo $subjectTillMarket.' Revenue, '.$graphData['segmentTitle'].' 2024 to 2034 (USD Billion)'; ?></h3>
                                       <?php } ?>
                                        <?php
                                        if (!empty($subsegments) && !empty($years)) {
                                            echo '<div class="table-responsive mt-4">';
                                            echo '<table class="table table-bordered table-hover custom-hover" style="font-size: 1.2rem;">';
                            
                                            // Header Row
                                            echo '<thead><tr style="background-color: #e6f0fa; font-weight: bold;">';
                                            echo '<th style="background-color: #e6f0fa; font-weight: bold;">Subsegment</th>';
                                            foreach ($years as $year) {
                                                echo '<th>' . trim($year) . '</th>';
                                            }
                                            echo '</tr></thead>';
                            
                                            // Body Rows
                                            echo '<tbody>';
                                            foreach ($subsegments as $subsegment) {
                                                echo '<tr>';
                                                echo '<td style="background-color: #e6f0fa; font-weight: bold;width:20%;">' . htmlspecialchars($subsegment['subsegmentTitle']) . '</td>';
                            
                                                $values = !empty($subsegment['revenue_value'])
                                                    ? explode(',', $subsegment['revenue_value'])
                                                    : [];
                            
                                                foreach ($years as $i => $year) {
                                                    if (isset($values[$i]) && is_numeric(trim($values[$i]))) {
                                                        $number = (float) trim($values[$i]);
                                                        echo '<td>' . ((floor($number) == $number) ? (int)$number : number_format($number, 2)) . '</td>';
                                                    } else {
                                                        echo '<td>-</td>';
                                                    }
                                                }
                            
                                                echo '</tr>';
                                            }
                                            echo '</tbody>';
                            
                                            echo '</table>';
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>
                            
                                            <?php } // end foreach ?>
                                        <?php } ?>
                            
                                              </div>
                                              
                                           </div>
                                        </div>
                                     </div>
            </div>

               <div class="tab-pane fade" id="nav-tab7" role="tabpanel" aria-labelledby="nav-tab7-tab">
                  <div class="tab-data pt-4">
                     <div class="row">
                        <div class="col-md-4">
                           <img src="<?php echo SITEPATH;?>images/check-out-subscription-bg.webp" alt="" class="img-fluid">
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

            </div>
             <?php if (isset($report_detail_specific['keywords']) && !empty($report_detail_specific['keywords'])) { ?>
                <h3 id="keywords" class="mb-3"><strong>Tags</strong></h3>
                <div class="mb-3">
                    <?php
                    $keywords = explode(',', $report_detail_specific['keywords']); 
                    foreach ($keywords as $keyword) {
                        $keyword = trim($keyword);
                        if (!empty($keyword)) {
                            echo '<a href="/search.php?q=' . urlencode($keyword) . '" target="_blank" class="btn btn-sm custom-tag m-1">'
                                    . htmlspecialchars($keyword) . 
                                 '</a>';
                        }
                    }
                    ?>
                </div>
            <?php } ?>
  
         </div>

         
             <div class="col-md-3 ps-5">
                <div class="right-btn" id="right-sidebar-info1">
                  
                <div class="cust-hld-1 mb-4">
                   <div class="pb-3">
                      <h3 class="mb-4">Proceed to Buy</h3>
                      <form action="<?php echo SITEPATH . 'order-databook/' . $report_id; ?>" method="POST">
                         <!-- ðŸ”’ Hidden input (unique per form) -->
                         <input type="hidden" name="selected_option" class="selected-option-input" value="databook">
                
                         <table class="table buy-now-table mb-0 border-0 text-white">
               <!-- Option 1: DataBook -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin: 16px 0; font-size: 16px;">
                          <div style="display: flex; align-items: center; gap: 10px;">
                            <input type="radio" name="reportOption"
                                   class="linked-radio" data-value="databook"
                                   value="<?php echo $price; ?>" id="databook" checked>
                        
                            <label for="databook">Databook:</label>
                          </div>
                        
                          <span>$<?php echo $price; ?></span>
                        </div>
                        
                        <!-- Option 2: Deep Dive Analysis -->
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 16px;">
                          <div style="display: flex; align-items: center; gap: 10px;">
                            <input type="radio" name="reportOption"
                                   class="linked-radio" data-value="deepdive"
                                   value="<?php echo $deep_dive_price; ?>" id="deepdive">
                        
                            <label for="deepdive">Deep Dive Analysis:</label>
                          </div>
                        
                          <span>$<?php echo $deep_dive_price; ?></span>
                        </div>
                         </table>
                         <div class="text-center mt-4">
                            <button type="submit" class="btn common-btn btn-OD">Order Databook</button>
                         </div>
                      </form>
                   </div>
                </div>
                
                 <div class="cust-hld pt-4">
                     <h3 class="mb-4"><b>Looking for a Customized Solution?</b></h3>
                      <h4>50% customization is on us! Shape the insights, trends and strategic planning your way. 
                        </h4>
                      <div class="text-center">
                          <a href="<?php echo SITEPATH.'stats/customization/'.$report_detail_specific['report_id'] ?>"  class="btn-download-custom">Customize Request
                    </a>
                      </div>
                   </div>
             
                 <div class="text-center mt-4">  <a href="<?php echo SITEPATH.'schedule-meeting'; ?>" class="btn common-btn btn-3"> Schedule Meeting<img src="<?php echo SITEPATH; ?>images/meeting.webp" class="schedule-meeting ms-3"></a>
                                           </div>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="container">
  <div class="row">
    <div class="col-9 p-2 mt-4 bg-warning">
      <div class="row align-items-center "style="padding-left: 5px;    padding-right: 5px;">

        <!-- First Section: col-3 -->
        <div class="col-3 mt-2 d-flex">
          <h3><b>Download Databook</b></h3>
         
        </div>

        <!-- Middle Section: col-6 -->
        <div class="col-6 mt-3">
          <p style="font-size: 1.6rem;">
           Unlock Strategic Data, Get Your Sample Databook for Industry Intelligence.
          </p>
        </div>

        <!-- Last Section: col-3 -->
        <div class="col-3 text-left" style="text-align: end"><a href="<?php echo SITEPATH; ?>stats/databook-download/<?php echo $report_detail_specific['report_id']; ?>"> <button class="custom-rpt-btn">Downlaod</button> </a> </div>
      </div>
    </div>
  </div>
</div>


<!-- End stacked Graph  -->
<?php
   $searchKey = str_replace("Market", "", $report_detail_specific['meta_title']);
   $catId = $report_detail_specific['CatId'];
   $words = explode(' ', $searchKey);
   $searchTerms = array_slice($words, 0, 4);
   $searchConditionParts = [];
   
   foreach ($searchTerms as $word) {
       $word = trim($word);
       if (!empty($word)) {
           $searchConditionParts[] = 'meta_title LIKE "%$word%"';
       }
   }
   
   $searchCondition = implode(" OR ", $searchConditionParts);
   $fields_report = "report_id, meta_title, CatId, reportDate, highlights, marketDefination, reportSubject, slug";
   $condition_report = "predr_reports.status='Active' AND ($searchCondition) AND report_id!=".$report_detail_specific['report_id']."";
   $orderby_report = "predr_reports.report_id DESC";
   $report_details = $obj_report->getReportDetails($fields_report, $condition_report, $orderby_report, 3, 0);
?>
<?php

$limit = 4;

if (!empty($recentReports)) {
    // Keep only the first occurrence of each ID (since list is newest-first,
    // array_unique() preserves the latest view)
    $recentReports = array_values(array_unique($recentReports));

    // Exclude the current report from the widget
    $displayOrder = array_values(array_filter($recentReports, fn($id) => $id !== $currentId));

    if (!empty($displayOrder)) {
        // Overfetch a bit in case some are inactive/missing
        $orderedIds = array_slice($displayOrder, 0, max($limit * 3, $limit));
        $ids = implode(',', array_map('intval', $orderedIds));

        $fields_recent    = "report_id, reportSubject, slug, reportDate, shortDescription";
        $condition_recent = "`predr_reports`.`report_id` IN ($ids) AND `status`='Active'";

        // Preserve the exact order (newest-first) from $orderedIds
        $order_recent     = "FIELD(`predr_reports`.`report_id`, $ids)";

        // Signature: getReportDetails($fields, $where, $orderBy, $limit, $offset)
        $recently_viewed = $obj_report->getReportDetails($fields_recent, $condition_recent, $order_recent, $limit, 0);

        if (!empty($recently_viewed)) {
            ?>
            <section class="recently-viewed py-5">
                <div class="container">
                    <h2 class="r-ttl mb-4">Recently Viewed Reports</h2>
                    <div class="d-flex align-items-center position-relative">
            
                        <div class="recent-carousel d-flex overflow-hidden flex-grow-1" style="scroll-behavior:smooth;">
                            <?php foreach ($recently_viewed as $report): ?>
                                <?php
                                $subjectSafe = htmlspecialchars($report['reportSubject'] ?? '', ENT_QUOTES, 'UTF-8');
                                $slugSafe    = htmlspecialchars($report['slug'] ?? '', ENT_QUOTES, 'UTF-8');
                                $descRaw     = trim((string)($report['shortDescription'] ?? ''));
                                $descStr     = strip_tags($descRaw);
                                if (function_exists('mb_strlen')) {
                                    $descShort = mb_substr($descStr, 0, 150);
                                    $ellipsis  = (mb_strlen($descStr) > 150) ? '...' : '';
                                } else {
                                    $descShort = substr($descStr, 0, 150);
                                    $ellipsis  = (strlen($descStr) > 150) ? '...' : '';
                                }
                                ?>
                                
                               <div class="col-3">
                                    <div class="card rv-card h-100  me-4">
                                        <div class="card-body d-flex flex-column">
                                            <h3 class="card-title mb-2" style="font-size:1.6rem; line-height:1.5;">
                                                <a class="txt-blue text-decoration-none" target="_blank" href="<?php echo SITEPATH . 'outlook/' . $slugSafe; ?>">
                                                    <?php echo $subjectSafe; ?>
                                                </a>
                                            </h3>
                                            <?php if (!empty($descShort)): ?>
                                                <p class="card-text description mb-0 para" style="font-size:1.4rem; color:#555; line-height:1.6;">
                                                    <?php echo htmlspecialchars($descShort . $ellipsis, ENT_QUOTES, 'UTF-8'); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        </div>

                    </div>
                </div>
            </section>
            <?php
        }
    }
}
?>


<?php if(isset($report_details) && !empty($report_details)){ ?> 
<div class="ptb pt-4">
   <div class="container">
      <p class="text-center ttl-up space-bottom-7">Related Reports</p>
      <div class="row">
         <?php $i=1; foreach($report_details as $report){ ?>
         <div class="col-md-4">
                <?php
                   $first_image_url = '';
                   if (preg_match('/<img[^>]+src="([^">]+)"/i', $report['marketDefination'], $match)) {
                       $first_image_url = $match[1]; 
                   } else {
                       $first_image_url = SITEPATH . 'images/gr-pr.png';
                   }
                    $reportSubject = $report['reportSubject'];
                   if (stripos($reportSubject, 'Market') !== false) { 
                       $reportSubject = strstr($reportSubject, 'Market', true) . 'Market';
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
   $condition_report = "predr_reports.status='Active'";
   $orderby_report = "RAND()";
   $report_detailsRandom = $obj_report->getReportDetails($fields_report, $condition_report, $orderby_report, 3, 0);
   ?>
<div class="ptb pt-4">
   <div class="container">
      <p class="text-center ttl-up space-bottom-7">Related Reports</p>
     
      <div class="row">
         <?php $i=1; foreach($report_detailsRandom as $report){ ?>
         <div class="col-md-4">
            <?php
              
               $first_image_url = '';
               if (preg_match('/<img[^>]+src="([^">]+)"/i', $report['highlights'], $match)) {
                   $first_image_url = $match[1]; 
               } else {
                   $first_image_url = SITEPATH . 'images/gr-pr.png'; 
               }
             
               $reportSubject = $report['reportSubject'];
               if (stripos($reportSubject, 'Market') !== false) { 
                   $reportSubject = strstr($reportSubject, 'Market', true) . 'Market';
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
<!--download graph popup-->
<!-- Modal -->
<div class="modal fade" id="accessModal" tabindex="-1" aria-labelledby="accessModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-white p-4" style="font-size: 1.5rem; line-height: 2.5rem; background: #061944;">
         <div class="modal-header border-0">
            <h5 class="modal-title" id="accessModalLabel" style="font-size: 1.9rem;">Professional Access Required</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <p><strong>To get full access to our Market Insights</strong>, you need a <strong>Professional Account</strong> or a <strong>Business Suite</strong>.</p>
            <ul>
               <li>Unlimited access to our Market Insights</li>
               <li>Statistics and reports</li>
               <li>Usage and publication rights</li>
            </ul>
         </div>
         <div class="modal-footer border-0">
            <a href="<?php echo SITEPATH; ?>register" target="_blank" class="btn btn-primary text-white px-4 py-2" style="font-size: 1.6rem;">Get Access</a>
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
<?php
   $variable_title = isset($titlessa['revenue_title']) ? htmlspecialchars($titlessa['revenue_title'], ENT_QUOTES) : $report_detail_specific['reportSubject'];
   $trend_title = isset($titlessa['revenue_trend_title']) ? htmlspecialchars($titlessa['revenue_trend_title'], ENT_QUOTES) : $report_detail_specific['reportSubject'];
    $pie_title = isset($titlessa['company_title']) ? htmlspecialchars($titlessa['company_title'], ENT_QUOTES) : $report_detail_specific['reportSubject'];
   ?>
   

<?php include("inner-footer.php");?>
<?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!--New Graph-->
<script>
document.addEventListener("scroll", function() {
  let strip = document.getElementById("scrollStrip");
  if (window.scrollY > 400) {
    strip.classList.add("show");
  } else {
    strip.classList.remove("show");
  }
});

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll('.nav-link').forEach(function(tab) {
    tab.addEventListener('shown.bs.tab', function (e) {
      let target = e.target.getAttribute("data-bs-target");
      document.querySelectorAll('[data-bs-target="' + target + '"]').forEach(function (el) {
        if (el !== e.target) {
          let tabTrigger = new bootstrap.Tab(el);
          tabTrigger.show();
        }
      });
      window.scrollTo({
        top: 0,
        behavior: "smooth"   
      });
    });
  });
});
</script>

<script>
    const carousel = document.querySelector('.recent-carousel');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    
    const cardWidth = document.querySelector('.recent-carousel .card').offsetWidth + 12; // include margin
    
    function updateButtons() {
        prevBtn.disabled = carousel.scrollLeft <= 0;
        nextBtn.disabled = carousel.scrollLeft + carousel.offsetWidth >= carousel.scrollWidth - 1;
    }
    
    updateButtons();
    
    prevBtn.addEventListener('click', () => {
        carousel.scrollBy({ left: -cardWidth * 4, behavior: 'smooth' });
        setTimeout(updateButtons, 300);
    });
    
    nextBtn.addEventListener('click', () => {
        carousel.scrollBy({ left: cardWidth * 4, behavior: 'smooth' });
        setTimeout(updateButtons, 300);
    });
    
    carousel.addEventListener('scroll', updateButtons);
</script>

<script>
document.querySelectorAll('.linked-radio').forEach(radio => {
   radio.addEventListener('change', function () {
      const selectedValue = this.getAttribute('data-value');

      document.querySelectorAll('.linked-radio').forEach(r => {
         r.checked = r.getAttribute('data-value') === selectedValue;
      });

      document.querySelectorAll('.selected-option-input').forEach(input => {
         input.value = selectedValue;
      });
   });
});
</script>

<script>
   const graphData = <?php echo json_encode($graph_data_json); ?>;
   const firstRecord = graphData[0] || {};
   const years = firstRecord.years ? firstRecord.years.split(',').map(y => y.trim()) : [];
   const subsegments = firstRecord.subsegments || [];

   const revenueDatasets = [];
   const trendDatasets = [];

   subsegments.forEach((sub, index) => {
     const revenue = sub.revenue_value ? sub.revenue_value.split(',').map(Number) : [];
     const trend = sub.revenue_trend ? sub.revenue_trend.split(',').map(Number) : [];

     revenueDatasets.push({
       label: sub.subsegmentTitle || `Subsegment ${index + 1}`,
       data: revenue,
       backgroundColor: getColor(index, 0.6)
     });

     trendDatasets.push({
       label: sub.subsegmentTitle || `Subsegment ${index + 1}`,
       data: trend,
       borderColor: getColor(index, 1),
       pointBackgroundColor: getColor(index, 1),
       fill: false,
       tension: 0.4
     });
   });

   function getColor(index, alpha = 1) {
     const baseColors = [
       `rgba(3, 34, 75, ${alpha})`,
       `rgba(4, 54, 118, ${alpha})`,
       `rgba(5, 73, 161, ${alpha})`,
       `rgba(7, 93, 204, ${alpha})`,
       `rgba(8, 112, 247, ${alpha})`,
       `rgba(51, 137, 248, ${alpha})`,
       `rgba(94, 162, 250, ${alpha})`,
       `rgba(137, 187, 251, ${alpha})`,
       `rgba(180, 212, 252, ${alpha})`,
       `rgba(223, 236, 254, ${alpha})`
     ];
     return baseColors[index % baseColors.length];
   }

   // Chart instances
   let chartRevenueInstance;
   let chartTrendInstance;

   function renderCharts() {
     const revenueTitle = "<?php echo $variable_title; ?>";
     const trendTitle = "<?php echo $trend_title; ?>";

     const revenueCtx = document.getElementById('chartRevenue')?.getContext('2d');
     const trendCtx = document.getElementById('chartTrend')?.getContext('2d');
     

     if (!revenueCtx || !trendCtx) {
       console.error('Canvas elements not found');
       return;
     }

     // Destroy previous charts if exist
     if (chartRevenueInstance) chartRevenueInstance.destroy();
     if (chartTrendInstance) chartTrendInstance.destroy();

     // Revenue chart
     chartRevenueInstance = new Chart(revenueCtx, {
       type: 'bar',
       data: { labels: years, datasets: revenueDatasets },
       options: {
         responsive: true,
         plugins: {
           legend: { display: true, position: 'bottom', labels: { usePointStyle: true } },
           title: { display: true, text: revenueTitle }
         },
         scales: { x: { stacked: true }, y: { stacked: true } }
       }
     });

     // Trend chart
     chartTrendInstance = new Chart(trendCtx, {
       type: 'line',
       data: { labels: years, datasets: trendDatasets },
       options: {
         responsive: true,
         plugins: {
           legend: { display: true, position: 'bottom', labels: { usePointStyle: true } },
           title: { display: true, text: trendTitle },
           tooltip: { enabled: true }
         },
         scales: {
           x: { display: true, title: { display: true, text: 'Year' } },
           y: { display: true, ticks: { display: true }, grid: { drawTicks: false } }
         }
       }
     });
   }

   // Render charts when tab becomes visible
   document.querySelector('#nav-tab3-tab').addEventListener('shown.bs.tab', function () {
     renderCharts();
   });

   // Optional: if this tab is default active on page load
   if (document.querySelector('#nav-tab3').classList.contains('show')) {
     renderCharts();
   }
</script>


<script>
  // Keep one instance
  let pieChartInstance = null;

  function renderPieChart() {
    const canvas = document.getElementById('paichartTrend');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    // Labels from PHP
    const companies = <?php echo json_encode(array_map(fn($item) => $item['company_title'], $companies_details)); ?>;
    if (!companies || companies.length === 0) return;

    const alpha = 0.7;
    const baseColors = [
      `rgba(137,187,251,${alpha})`,`rgba(94,162,250,${alpha})`,`rgba(51,137,248,${alpha})`,
      `rgba(8,112,247,${alpha})`,`rgba(7,93,204,${alpha})`,`rgba(5,73,161,${alpha})`,
      `rgba(4,54,118,${alpha})`,`rgba(3,34,75,${alpha})`,`rgba(2,25,55,${alpha})`,`rgba(1,15,35,${alpha})`
    ];

    const dataValues = new Array(companies.length).fill(100 / companies.length);
    const pieTitle = "<?php echo $pie_title; ?>";

    // destroy & recreate to avoid duplicates on repeated tab shows
    if (pieChartInstance) {
      pieChartInstance.destroy();
      pieChartInstance = null;
    }

    pieChartInstance = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: companies,
        datasets: [{
          label: 'Company Share',
          data: dataValues,
          backgroundColor: baseColors.slice(0, companies.length),
          borderColor: '#fff',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: { position: 'bottom', labels: { usePointStyle: true } },
          title: { display: true, text: pieTitle },
          tooltip: { enabled: false }
        },
        animation: { animateRotate: true, animateScale: true }
      }
    });
  }

  // Build charts after the Table tab becomes visible
  document.querySelector('#nav-tab3-tab').addEventListener('shown.bs.tab', function () {
    renderCharts();      // existing function for bar/line
    renderPieChart();    // NEW: build pie here too
  });

  // If the tab is already visible on load (edge case), render once
  if (document.querySelector('#nav-tab3').classList.contains('show')) {
    renderCharts();
    renderPieChart();
  }
</script>

<script>
   function setActiveIcon(type) {
     const icons = ['line', 'pie', 'table', 'download', 'expand', 'eye'];
     if (['download', 'expand', 'eye'].includes(type)) {
       const modal = new bootstrap.Modal(document.getElementById('accessModal'));
       modal.show();
     }
     if (type === 'line') {
       showChart('line');
     } else if (type === 'pie') {
       showChart('pie');
     } else if (type === 'table') {
       showTable();
     }
   }
   
   function showChart(type) {
     console.log('Showing chart:', type);
   }
   
   function showTable() {
     console.log('Showing table');
   }
</script>

<script>
   $(document).on('click', '.open-image-popup', function(e) {
   e.preventDefault();
 
   var imgSrc = $(this).find('img').attr('src');
 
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
   
   var topPosition = documentHeight - windowHeight - rightBox1.outerHeight();
   
   if (scrollTop > 530 && !isSticky1) {
   rightBox1.addClass("sticky-s");
   rightBox1.css("display","block");
   isSticky1 = true;
   } else if (scrollTop <= 530 && isSticky1) {
   rightBox1.removeClass("sticky-s");
   rightBox1.css("display","none");
   isSticky1 = false;
   } else if (scrollTop >= topPosition) {
    } else {
   rightBox1.css("top", "");
   }
   });
   }); 
</script>
<script>
   $('#cust-form form').on('submit', function(e) {
   e.preventDefault(); // Prevent form submission
   $('#cust-form').modal('hide');
    $('#thank-form').modal('show');
   });
</script> 
<script>
   document.getElementById('downloadImage').addEventListener('click', function() {
   var image = document.getElementById('popupImage').src;
   var link = document.createElement('a');
   link.href = image;
   link.download = 'image-download.jpg';
   document.body.appendChild(link);
   link.click();
   document.body.removeChild(link);
   });
</script>
<?php endif; ?>   
<script>
   document.getElementById('nav-tab6-tab').addEventListener('click', function(event) {
   event.preventDefault(); // Prevent default anchor behavior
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
   var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
   var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
   return new bootstrap.Tooltip(tooltipTriggerEl);
   });
</script>
<script>
   document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.accordion-button').forEach(button => {
   button.addEventListener('click', () => {
   const collapseId = button.getAttribute('data-target');
   const targetBody = document.getElementById(collapseId);
   const isOpen = targetBody.classList.contains('show');
   document.querySelectorAll('.accordion-collapse').forEach(body => body.classList.remove('show'));
   document.querySelectorAll('.accordion-button').forEach(btn => btn.classList.add('collapsed'));
   
   if (!isOpen) {
   targetBody.classList.add('show');
   button.classList.remove('collapsed');
   }
   });
   });
   });
</script>
<script>
   function scrollToTable() {
     const section = document.getElementById('data-table-section');
     if (section) {
       const offset = 100; 
       const topPosition = section.getBoundingClientRect().top + window.pageYOffset;
       window.scrollTo({
         top: topPosition - offset,
         behavior: 'smooth'
       });
       setActiveIcon('table'); // Optional
     }
   }
</script>
<script>
  window.addEventListener('scroll', function() {
    const sidebar = document.getElementById('right-sidebar-info1');
    if (window.scrollY > 100) {
      sidebar.classList.add('sticky-after-100');
    } else {
      sidebar.classList.remove('sticky-after-100');
    }
  });
</script>