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
       
   $page = "report-detail";
   include("header.php");
   require_once("precedence/classes/cls-graph.php");
   $obj_graph = new Graph();
   
   // Fetch report details from predr_sample_sampleTitle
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
   $graph_data_json = $graph_details_with_subsegments;
   
   }
   
   //print_r($graph_data_json);
   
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
   
   
   $price = $report_detail_specific['price'];
    $deep_dive_price = $report_detail_specific['deep_dive_price'];
    $report_id = $report_detail_specific['report_id'];
   
   // print_r($faq_details);
   ?>
<?php
   $content = $report_detail_specific['highlights'];
   
   // Use a regular expression to extract the first image source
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


<div class="ptb-1">
   <div class="container">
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
               FAQs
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
               <!--<div class="bg-bl-new p-3 mb-4">-->
               <!--   <p class="para mb-0 pb-0"></p>-->
               <!--</div>-->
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
                     </table>
                  </div>
               </div>
<div class="cust-hld-1 bg-white shadow mb-4">
   <div class="pb-3">
      <h4 class="mb-2">Proceed to Buy</h4>
      <form action="<?php echo SITEPATH . 'order-databook/' . $report_id; ?>" method="POST">
         <!-- 🔒 Hidden input (unique per form) -->
         <input type="hidden" name="selected_option" class="selected-option-input" value="databook">

         <table class="table buy-now-table mb-0 border-0">
            <tr class="border-0">
               <td>
                  <input type="radio" name="reportOption"
                         class="linked-radio" data-value="databook"
                         value="<?php echo $price; ?>" checked>
               </td>
               <td class="fw-600">Data Book:</td>
               <td>$ <?php echo $price; ?></td>
            </tr>
            <tr>
               <td>
                  <input type="radio" name="reportOption"
                         class="linked-radio" data-value="deepdive"
                         value="<?php echo $deep_dive_price; ?>">
               </td>
               <td class="fw-600">Deep Dive Analysis:</td>
               <td>$ <?php echo $deep_dive_price; ?></td>
            </tr>
         </table>

         <div class="text-center mt-4">
            <button type="submit" class="btn common-btn btn-2">Order Databook</button>
         </div>
      </form>
   </div>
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
          <h3><b>CUSTOMIZE THIS REPORT</b></h3>
         
        </div>

        <!-- Middle Section: col-6 -->
        <div class="col-6 mt-3">
          <p style="font-size: 1.5rem;">
           The report offers key market data-from trends to estimates and forecasts-customizable for strategic planning.
          </p>
        </div>

        <!-- Last Section: col-3 -->
        <div class="col-3 text-left" style="text-align: end"><a href="<?php echo SITEPATH; ?>stats/customization/<?php echo $report_detail_specific['report_id']; ?>"> <button class="custom-rpt-btn">ENQUIRY NOW</button> </a> </div>
      </div>
    </div>
  </div>
</div>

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
   $ii++; break;  }
}
   ?>
<div class="">
   <div class=" light-gr-clr pt-4 mt-4 container" id="nav-tab6">
      <div class="container ">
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
                  Market <?php if ($report_detail_specific['report_id'] != 8585 && $report_detail_specific['report_id'] != 8584
                  && $report_detail_specific['report_id'] != 8591 && $report_detail_specific['report_id'] != 8592 && $report_detail_specific['report_id'] != 8593
                  && $report_detail_specific['report_id'] != 8594 && $report_detail_specific['report_id'] != 8595) { ?> Statistics <?php }else{ echo "Revenue"; } ?>
               </h2>
               <?php } ?>
               <div class="row">
                 
                  <div class="col-md-9">
                      
            <?php if ($report_detail_specific['report_id'] == 8594) { ?>
                    <!-- For Region Graph -->
                <div class="row shadow p-3">
                        <div class="col-12">
                           <div class="menu mb-3 d-flex border-bottom">
                              <button id="btn-home" class="btn btn-link me-3 menu-btn active" onclick="showContent('home')">Region</button>
                           </div>
                           <div class="row">
                              <div id="content" class="col-11 content">
                                 <canvas id="chartRegion"></canvas>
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
       <!-- End Region Graph -->
       
        <?php } ?>       
                
                <?php if ($report_detail_specific['report_id'] != 8585 && $report_detail_specific['report_id'] != 8584
                  && $report_detail_specific['report_id'] != 8591 && $report_detail_specific['report_id'] != 8592 && $report_detail_specific['report_id'] != 8593
                  && $report_detail_specific['report_id'] != 8594 && $report_detail_specific['report_id'] != 8595) { ?>      
                      
                <?php if((isset($ff['revenue_value']) && !empty($ff['revenue_value'])) || (isset($ff['revenue_trend']) && !empty($ff['revenue_trend']))){ ?>
                
        <!-- For Revenue Graph -->        
                     <div class="row shadow p-3">
                        <div class="col-12">
                           <div class="menu mb-3 d-flex border-bottom">
                              <button id="btn-home" class="btn btn-link me-3 menu-btn active" onclick="showContent('home')">Revenue</button>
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
        <!-- For Revenue Graph -->
        
        <!-- For Trend Graph -->    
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
        <!-- For Trend Graph -->  
        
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
                                   echo '<td style="background-color: #e6f0fa; font-weight: bold;">' . htmlspecialchars($subsegment['subsegmentTitle']) . '</td>';
                           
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
                
                
    <?php if ($report_detail_specific['report_id'] == 8585 || $report_detail_specific['report_id'] == 8584 
    || $report_detail_specific['report_id'] == 8591 || $report_detail_specific['report_id'] == 8592 || $report_detail_specific['report_id'] == 8593
    || $report_detail_specific['report_id'] == 8594 || $report_detail_specific['report_id'] == 8595) { ?>  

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
        <?php if($graphData['segmentTitle']!="By Region"){ ?>
            <div id="data-table-section" style="margin-bottom: 2rem;    margin-top: 2rem;">
            <h3 style="font-size: 1.75rem;"><?php echo $subjectTillMarket.' Revenue, '.$graphData['segmentTitle'].' 2024 to 2034 (USD Billion)'; ?></h3>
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
                    echo '<td style="background-color: #e6f0fa; font-weight: bold;">' . htmlspecialchars($subsegment['subsegmentTitle']) . '</td>';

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
        <?php } ?>
    <?php } // end foreach ?>
<?php } ?>

   <?php if ($report_detail_specific['report_id'] != 8585 && $report_detail_specific['report_id'] != 8584
                  && $report_detail_specific['report_id'] != 8591 && $report_detail_specific['report_id'] != 8592 && $report_detail_specific['report_id'] != 8593
                  && $report_detail_specific['report_id'] != 8595) { ?>      
                     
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
                <?php } } ?>  

                     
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
                  <div class="col-md-3 ps-5">
                     <div class="right-btn" id="right-sidebar-info2">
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
                              <h4 class="mb-2">Proceed to Buy</h4>
                              <form action="<?php echo SITEPATH . 'order-databook/' . $report_id; ?>" method="POST">
                                 <!-- 🔒 Hidden input (unique per form) -->
                                 <input type="hidden" name="selected_option" class="selected-option-input" value="databook">
                        
                                 <table class="table buy-now-table mb-0 border-0">
                                    <tr class="border-0">
                                       <td>
                                          <input type="radio" name="reportOption"
                                                 class="linked-radio" data-value="databook"
                                                 value="<?php echo $price; ?>" checked>
                                       </td>
                                       <td class="fw-600">Data Book:</td>
                                       <td>$ <?php echo $price; ?></td>
                                    </tr>
                                    <tr>
                                       <td>
                                          <input type="radio" name="reportOption"
                                                 class="linked-radio" data-value="deepdive"
                                                 value="<?php echo $deep_dive_price; ?>">
                                       </td>
                                       <td class="fw-600">Deep Dive Analysis:</td>
                                       <td>$ <?php echo $deep_dive_price; ?></td>
                                    </tr>
                                 </table>
                        
                                 <div class="text-center mt-4">
                                    <button type="submit" class="btn common-btn btn-2">Order Databook</button>
                                 </div>
                              </form>
                           </div>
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
   $fields_report = "report_id, meta_title, CatId, reportDate, highlights, reportSubject, slug";
   $condition_report = "predr_reports.status='Active' AND ($searchCondition) AND report_id!=".$report_detail_specific['report_id']."";
   $orderby_report = "predr_reports.report_id DESC";
   $report_details = $obj_report->getReportDetails($fields_report, $condition_report, $orderby_report, 3, 0);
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
<!--New Graph-->

<script>
document.querySelectorAll('.linked-radio').forEach(radio => {
   radio.addEventListener('change', function () {
      const selectedValue = this.getAttribute('data-value');

      // Sync radio buttons across all cards
      document.querySelectorAll('.linked-radio').forEach(r => {
         r.checked = r.getAttribute('data-value') === selectedValue;
      });

      // Sync hidden input in all forms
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

  function renderCharts() {
    const revenueTitle = "<?php echo $variable_title; ?>";
    const trendTitle = "<?php echo $trend_title; ?>";

    const revenueCtx = document.getElementById('chartRevenue')?.getContext('2d');
    const trendCtx = document.getElementById('chartTrend')?.getContext('2d');
    const regionCtx = document.getElementById('chartRegion')?.getContext('2d');

    if (revenueCtx) {
      new Chart(revenueCtx, {
        type: 'bar',
        data: {
          labels: years,
          datasets: revenueDatasets
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: true,
              position: 'bottom',
              labels: {
                usePointStyle: true
              }
            },
            title: {
              display: true,
              text: revenueTitle
            }
          },
          scales: {
            x: { stacked: true },
            y: { stacked: true }
          }
        }
      });
    }

    if (trendCtx) {
      new Chart(trendCtx, {
        type: 'line',
        data: {
          labels: years,
          datasets: trendDatasets
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: true,
              position: 'bottom',
              labels: {
                usePointStyle: true
              }
            },
            title: {
              display: true,
              text: trendTitle
            },
            tooltip: {
              enabled: false
            }
          },
          scales: {
            x: {
              display: true,
              title: {
                display: true,
                text: 'Year'
              }
            },
            y: {
              display: true,
              ticks: {
                display: false
              },
              title: {
                display: false
              },
              grid: {
                drawTicks: false
              }
            }
          }
        }
      });
    }

    if (regionCtx) {
      new Chart(regionCtx, {
        type: 'bar',
        data: {
          labels: years,
          datasets: revenueDatasets
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: true,
              position: 'bottom',
              labels: {
                usePointStyle: true
              }
            },
            title: {
              display: true,
              text: revenueTitle
            }
          },
          scales: {
            x: { stacked: true },
            y: { stacked: true }
          }
        }
      });
    }
  }

  window.addEventListener('DOMContentLoaded', renderCharts);
</script>


<!--pai chart script -->
<script>
   const companies = <?php echo json_encode(array_map(function($item) {
      return $item['company_title'];
      }, $companies_details)); ?>;
   
   document.addEventListener('DOMContentLoaded', function () {
       const alpha = 0.7;
   
  const baseColors = [
  `rgba(137, 187, 251, ${alpha})`, 
  `rgba(94, 162, 250, ${alpha})`,
  `rgba(51, 137, 248, ${alpha})`,
  `rgba(8, 112, 247, ${alpha})`,
  `rgba(7, 93, 204, ${alpha})`,
  `rgba(5, 73, 161, ${alpha})`,
  `rgba(4, 54, 118, ${alpha})`,
  `rgba(3, 34, 75, ${alpha})`,     
  `rgba(2, 25, 55, ${alpha})`,    
  `rgba(1, 15, 35, ${alpha})`      
];

   
       const dataLabels = companies;
       const pieTitle = "<?php echo $pie_title; ?>";
       const dataValues = new Array(dataLabels.length).fill(100 / dataLabels.length); 
   
       const ctx = document.getElementById('paichartTrend').getContext('2d');
       const pieChart = new Chart(ctx, {
           type: 'pie',
           data: {
               labels: dataLabels,
               datasets: [{
                   label: 'Company Share',
                   data: dataValues,
                   backgroundColor: baseColors.slice(0, dataLabels.length),
                   borderColor: '#fff',
                   borderWidth: 1
               }]
           },
           options: {
               responsive: true,
               plugins: {
                   legend: {
                       position: 'bottom',
                       labels: {
                           usePointStyle: true
                       }
                   },
                   tooltip: {
                           enabled: false 
                       },
                   title: {
                       display: true,
                       text: pieTitle
                   }
               },
               animation: {
                   animateRotate: true,
                   animateScale: true
               }
           }
       });
   });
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- End New Graph-->
<script>
   document.addEventListener("DOMContentLoaded", function () {
       window.addEventListener("scroll", myFunction);
   
       function myFunction() {
           var header = document.getElementById("nav-tab");
           if (!header) return; 
   
           if (window.pageYOffset > 980) {
               header.classList.add("detail-sticky");
   
               if (typeof $ !== "undefined") {
                   $(".menu-tabs button").css("padding", "1rem 3.3rem");
                   $(".menu-tabs button").css("color","#000");
                   $(".re_metho").hide();
               }
           } else {
               header.classList.remove("detail-sticky");
   
               if (typeof $ !== "undefined") {
                   $(".menu-tabs button").css("padding", "1rem 1.3rem");
                   $(".menu-tabs button").css("color","#000");
                   $(".re_metho").show();
               }
           }
       }
   
       document.querySelectorAll(".nav-link_ea").forEach(button => {
           button.addEventListener("click", function () {
               window.scrollTo({
                   top: 0,
                   behavior: "smooth" 
               });
           });
       });
   });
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