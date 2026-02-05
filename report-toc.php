<?php 
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");
require_once("precedence/classes/cls-author.php");

$obj_author = new Author();
$obj_report = new Report();
$obj_category = new Category();

$noindex=1;
 
if(isset($_GET['slug']))
{
    $slug=$_GET['slug'];
    $fields_report="report_id,CatId,reportSubject,shortDescription,reportLDesc,toc,reportDate,Price_SUL,Price_CUL,Price_Multi,No_Pages,slug,meta_title,meta_description,meta_keywords,author_id";
    $condition_report="`predr_reports`.`slug`='".$slug."'";
    $report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
    $report_detail_specific=end($report_detail_specifics);
    
    if(empty($report_detail_specific)){
    header('Location: '.SITEPATH);
    die();
}
    
    $fields_category = "catId,catName,slug";
    $condition_category="`predr_category`.`catId`='".$report_detail_specific['CatId']."'";
    $category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);
    $category_detail=end($category_details);
    
    $fields_faq="*";
    $condition_faq="`predr_faq`.`report_id`='".$report_detail_specific['report_id']."'";
    $faq_details=$obj_report->getReportFAQNewDetails($fields_faq, $condition_faq, '', '', 0);
    //$faq_detail=end($faq_details);
    
    $fields_author="*";
    $condition_author="`predr_author`.`author_id`='".$report_detail_specific['author_id']."'";
    $author_details=$obj_author->getAuthorDetails($fields_author, $condition_author, '', '', 0);
    $author_detail=end($author_details);
    
    $fields_popular_report="report_id,meta_title,CatId,reportDate,slug";
    $condition_popular_report="`predr_reports`.`status`='Active'";
    $orderby_popular_report="rand()";
    $report_popular_detail_all=$obj_report->getReportDetails($fields_popular_report,$condition_popular_report,$orderby_popular_report,5,0);

    $meta_title=$report_detail_specific['meta_title'];
    $meta_description=strip_tags($report_detail_specific['meta_description']);
    $meta_keyword=strip_tags($report_detail_specific['meta_keywords']); 
    $canonical= SITEPATH.$report_detail_specific['slug'];
}
if(isset($_GET['reportid']))
{
    $reportid=$_GET['reportid'];
    $fields_report="report_id,CatId,reportSubject,shortDescription,reportLDesc,toc,Price_SUL,Price_CUL,Price_Multi,No_Pages,slug,meta_title,meta_description,meta_keywords";
    $condition_report="`predr_reports`.`report_id`='".$reportid."'";
    $report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
    $report_detail_specific=end($report_detail_specifics);
    
    $fields_category = "catId,catName,slug";
    $condition_category="`predr_category`.`catId`='".$report_detail_specific['CatId']."'";
    $category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);
    $category_detail=end($category_details);
    
    $fields_faq="*";
    $condition_faq="`predr_faq`.`report_id`='".$report_detail_specific['report_id']."'";
    $faq_details=$obj_report->getReportFAQNewDetails($fields_faq, $condition_faq, '', '', 0);
    
    $fields_author="*";
    $condition_author="`predr_author`.`author_id`='".$report_detail_specific['author_id']."'";
    $author_details=$obj_author->getAuthorDetails($fields_author, $condition_author, '', '', 0);
    $author_detail=end($author_details);
    
    $fields_popular_report="report_id,meta_title,CatId,reportDate,slug";
    $condition_popular_report="`predr_reports`.`status`='Active' and `predr_reports`.`popular`='1'";
    $orderby_popular_report="rand()";
    $report_popular_detail_all=$obj_report->getReportDetails($fields_popular_report,$condition_popular_report,$orderby_popular_report,5,0);

    $meta_title=$report_detail_specific['meta_title'];
    $meta_description=strip_tags($report_detail_specific['meta_description']);
    $meta_keyword=strip_tags($report_detail_specific['meta_keywords']); 
    $canonical= SITEPATH.$report_detail_specific['slug'];
}

$page = "report-detail";
$meta_title=$meta_title;
$meta_keyword=$meta_keyword;
$meta_description=$meta_description;

?>
<?php include("header.php");?>

<?php 
if(isset($_GET['slug']) && !empty($_GET['slug'])){
    $currentURL = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<script type="application/ld+json" data-structured-data>
    [
        {
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Dataset",
      "name": "<?php echo $report_detail_specific['meta_title']; ?>",
      "temporalCoverage": "2024/2033",
      "spatialCoverage": "Global",
      "license":"<?php echo SITEPATH; ?>privacy-policy",
      "legalName": "Towards Healthcare",
      "creator": { 
        "@type": "Organization",
        "url": "<?php echo SITEPATH; ?>",
        "name": "Towards Healthcare"
      },
      "includedInDataCatalog": {
        "@type": "DataCatalog",
        "name": "Towards Healthcare",
        "url": "<?php echo SITEPATH; ?>"
      },
      "dateModified": "<?php echo $report_detail_specific['reportDate']; ?>",
      "keywords": [
        "<?php echo $report_detail_specific['meta_title']; ?>"
      ],
      "url": "<?php echo $currentURL; ?>",
      "sameAs": "<?php echo $currentURL; ?>",
      "description": "<?php echo strip_tags($meta_description); ?>",
      "distribution": [
        {
          "@type": "DataDownload",
          "contentUrl": "<?php echo SITEPATH."personalized-scope/".$report_detail_specific['report_id'];?>",
          "encodingFormat": "pdf/ppt/excel"
        }
      ]
    }
  ]
}
    ]
</script>
<?php
}
?>

<div class="bg-dark-blue sticky-option" id="detail-sticky">
    <div class="container">
        <div class="row pt-4 pb-4 align-items-center">
            <div class="col-md-2">
                <a class="no-mob-data" href="<?php echo SITEPATH;?>" >
                     <img src="<?php echo SITEPATH;?>images/Logo.png" alt="Towards Healthcare" title="Towards Healthcare" class="img-fluid company-logo" width="141" height="41">
                </a>     
            </div>
            <div class="col-md-4">
                <div class="report-sticky-ttl no-mob-data">
                    <h5 class="mb-0 text-white" title="<?php echo strip_tags(trim($report_detail_specific['meta_title']));?>"><?php if(strlen($report_detail_specific['meta_title'])>80) { echo substr(strip_tags(trim($report_detail_specific['meta_title'])), 0, 78) . "..."; } else { echo strip_tags(trim($report_detail_specific['meta_title']));}?></h5>
                </div>
            </div>
            <div class="col-md-6">
                <div class="banner-btn text-end">
            <?php 
            $message1_c = '<table>';
            $message1_c .= '<tr><td>Dear,</td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= "<tr><td>Thank you for your inquiry on <b> ".$report_detail_specific['meta_title']."</b>. Soon our sales team will be sharing a sample of the report. Meanwhile, it would be great if you can answer the following questions:</td></tr>";
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td>1. Do you have any specific requirements? </td></tr>';
            $message1_c .= '<tr><td>Ans: </td></tr>';
            $message1_c .= '<tr><td>2. How soon do you want to purchase the project?</td></tr>';
            $message1_c .= '<tr><td>Ans: </td></tr>';
            $message1_c .= '<tr><td>3. Do you have any budget in your mind for the project</td></tr>';
            $message1_c .= '<tr><td>Ans: </td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td>We look forward to hearing from you.</td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '<tr><td>Regards,</td></tr>';
            $message1_c .= '<tr><td></td></tr>';
            $message1_c .= '</table>';
            ?>         
                     <a href="<?php echo SITEPATH."personalized-scope/".$report_detail_specific['report_id'];?>" class="btn purple-btn bg-white text-dark me-4 mt-0">Get a Sample
                        <img src="<?php echo SITEPATH;?>images/home-page/Right-arrow-button.png" alt="next-arrow" class="img-fluid nxt-arrow" width="15" height="15">
                    </a>
                    <!--<a href="mailto:sales@towardshealthcare.com?subject=Sales Enquiry - <?php echo $report_detail_specific['reportSubject'];?>&body=Dear Towards Healthcare Team, %0D%0A %0D%0A -->
                    <!--1 Do you have any specific requirements%3F %0D%0A-->
                    <!--Ans: %0D%0A-->
                    <!--2 How soon do you want to purchase the project%3F %0D%0A-->
                    <!--Ans: %0D%0A-->
                    <!--3 Do you have any budget in your mind for the project%3F %0D%0A %0D%0A-->
                    <!--Ans: %0D%0A-->
                    <!--We look forward to hearing from you. %0D%0A %0D%0A %0D%0A %0D%0A-->
                    <!--Regards, %0D%0A-->
                    <!--" class="btn mt-0 green-btn">Ask to Expert-->
                    <!--    <img src="<?php echo SITEPATH;?>images/home-page/Right-arrow-button.png" alt="next-arrow" class="img-fluid nxt-arrow" width="15" height="15">-->
                    <!--</a>-->
                    <a href="<?php echo SITEPATH.'price/'.$report_detail_specific['report_id']; ?>" class="btn green-btn mt-0" target="_blank">Order Now <img src="<?php echo SITEPATH;?>images/home-page/Right-arrow-button.png" alt="next-arrow" class="img-fluid nxt-arrow" width="15" height="15">
                    </a>
                   
                 </div>
            </div>
        </div>
    </div>
</div>
 <div class="report-banner ptb pt-0 report-banner-bg">
     <div class="container">
         <div class="row pb-5">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH;?>" rel="nofollow">
                            <img src="<?php echo SITEPATH;?>images/home-page/Home-light.png" alt="home-icon" class="img-fluid home-icon" width="14" height="14">
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="<?php echo SITEPATH;?>reports-store" class="text-white" rel="nofollow">Insights</a></li>
                    <!--<li class="breadcrumb-item"><a href="<?php echo SITEPATH."industry/".$category_detail['slug'];?>" class="text-white"><?php echo $category_detail['catName'];?></a></li>-->
                    <li class="breadcrumb-item active text-white" aria-current="page"><?php echo ucwords(str_replace("-"," ",$report_detail_specific['slug']));?></li>
                  </ol>
                </nav>
            </div>
        </div>
         <div class="row align-items-center">
             <div class="col-md-7">
                 <div class="r-banner-txt shortD">
                    <h1 class="mb-0 text-white"><?php echo $report_detail_specific['reportSubject'];?></h1>
                    <?php if(isset($report_detail_specific['shortDescription']) && !empty($report_detail_specific['shortDescription'])){ ?>
                     <p class="short-description">
                        <?php echo preg_replace('/<p([^>]*)>/', '<p$1 class="short-description">', $report_detail_specific['shortDescription']); ?>  
                    </p>
                    <?php }else{ ?>
                        <strong class="text-white">Status: <span class="fw-normal border-end pe-4">Published</span></strong>
                        <strong class="ps-4 text-white">Category: <span class="fw-normal"><?php echo $category_detail['catName'];?></span></strong>
                        <span class="d-block pb-3"></span>
                        <strong class="text-white">Insight Code: <span class="fw-normal border-end pe-4"><?php echo $report_detail_specific['report_id'];?></span></strong>
                        <strong class="ps-4 text-white">Format: <span class="fw-bold">PDF / PPT / Excel</span></strong>
                   <?php } ?>
                 </div>
                 <div class="banner-btn">
                     <a href="<?php echo SITEPATH."personalized-scope/".$report_detail_specific['report_id'];?>" class="btn purple-btn bg-white text-dark me-4">Get a Sample
                        <img src="<?php echo SITEPATH;?>images/home-page/Right-arrow-button.png" alt="next-arrow" class="img-fluid nxt-arrow" width="15" height="15">
                    </a>
                    <a href="<?php echo SITEPATH.'insights/'.$report_detail_specific['slug']; ?>" class="btn green-btn">Report Description
                        <img src="<?php echo SITEPATH;?>images/home-page/Right-arrow-button.png" alt="next-arrow" class="img-fluid nxt-arrow" width="15" height="15">
                    </a>
                 </div>
             </div>
         </div>
     </div>
 </div>
 
 <div class="container-fluid space-right-left-3">
     <div class="row ptb">
         <div class="col-md-2">
             <div class="sticky-holder left-data">  
                <h2 class="f-20">Content</h2>
                <div id="navLeft" class="list-group h2_tags thr-scroll" id="style-11">
                    <?php // Create a DOMDocument object
                     $html = stripslashes($report_detail_specific['toc']);
                         if($html=="" && empty($html)){
                                $html = "<h2>TOC Content is not Available for this Report</h2>";
                            }
                    $dom = new DOMDocument();
                    
                    // Load HTML content
                    $dom->loadHTML($html);
                    
                    // Get all <h2> tags
                    $h2_tags = $dom->getElementsByTagName('h2');
                    
                    // Iterate through each <h2> tag and print its content
                    foreach ($h2_tags as $tag) {
                    ?>
                    <a class="list-group-item list-group-item-action" href="#<?php echo preg_replace('/[^a-zA-Z0-9\-]/', '', strtolower(str_replace(' ', '-', strip_tags(strtolower($tag->textContent))))); ?>"> <?php echo $tag->textContent . "\n"; ?></a>
                    
                    <?php  } ?>
                </div>
            </div>
         </div>
         <div class="col-md-7">
             <div class="report-details-data-info">
                <?php $output = stripslashes($report_detail_specific['toc']);
                // Load the HTML content into a DOMDocument
                if($output=="" && empty($output)){
                    $output = "<h2>TOC is not Available for this Report</h2>";
                }
            	// Load the HTML content into a DOMDocument
            $doc = new DOMDocument();
            $doc->loadHTML($output);
            
            // Find the first img tag
            $imgTag = $doc->getElementsByTagName('img')->item(0);
            if(isset($imgTag)){
            // Create a new DOMDocument for your HTML content
            $newContent = new DOMDocument();
            $newContent->loadHTML('<p style="text-align: center;margin-top: 20px; color:#000;"><strong>Unlock Infinite Advantages: <a href="https://www.towardshealthcare.com/get-an-annual-membership" target="_blank" style="color: #9804d7; text-decoration: auto;">Subscribe to Annual Membership</a></strong></p>');
            
            // Import the new content into the main document
            $newContent = $doc->importNode($newContent->documentElement, true);
            
            // Insert the new content after the first img tag
            $imgTag->parentNode->insertBefore($newContent, $imgTag->nextSibling);
            
            // Get the updated HTML content
            $updatedHTML = $doc->saveHTML();
            
             // Regular expression pattern to match <h2> tags
                $pattern = '/<h2[^>]*>(.*?)<\/h2>/si';
                
                // Replace <h2> tags with ID attribute containing the title
                $updatedHTML = preg_replace_callback($pattern, function($match) {
                    $title = $match[1]; // Get the content of the <h2> tag
                    $id = strtolower(str_replace(' ', '-', strip_tags($title))); // Create ID from the title without <strong> tag
                    $id = preg_replace('/[^a-zA-Z0-9\-]/', '', strtolower(str_replace(' ', '-', strip_tags($title))));
                    $id = strtolower(str_replace('amp', 'and', $id));
                    return '<h2 id="' . $id . '">' . $title . '</h2>'; // Replace with ID attribute
                }, $updatedHTML);
                
                echo $updatedHTML;
                
            }else{
                echo stripslashes($report_detail_specific['toc']);;
            }
            ?>    
                
             </div>
         </div>
         <div class="col-md-3">
             <div class="right-side-content shadow-common" id="right-sidebar-info">
                <ul class="list-unstyled">
                    <li>
                        <strong>Insight Code:</strong> <?php echo $report_detail_specific['report_id']; ?>                            
                    </li>
                    <li>
                        <strong>No. of Pages:</strong> <?php echo $report_detail_specific['No_Pages']; ?>                    
                    </li>
                    <li>
                        <strong>Format:</strong> PDF/PPT/Excel
                    </li>                            
                    <li>
                        <strong>Published:</strong> <?php echo date("F Y", strtotime($report_detail_specific['reportDate'])); ?>                       
                    </li>
                    <li co=""><strong>Report Covered:</strong> [<span style="color:red;">Revenue + Volume</span>]</li> 
                    <li><strong>Historical Year:</strong> 2021-2022 </li>
                    <li><strong>Base Year:</strong> 2023 </li>
                    <li><strong>Estimated Years:</strong> 2024-2033 </li>
                </ul>
            </div>
            <h2 class="font-18">Proceed To Buy</h2>
            <div class="price-hld mt-4">
                <form method="POST" action="<?php echo SITEPATH.'price/'.$report_detail_specific['report_id']; ?>">
                    <input type="hidden" name="licen_type" id="licen_type" value="Single User License">
                            <div id="single_table">
                                <div class="d-flex justify-content-between space-top-bottom ">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" id="rad02" name="lty" value="5400" checked="">
                                      <label class="form-check-label" for="rad02">
                                            Global Deep Dive Analysis  
                                      </label>
                                    </div>
                                    <span>USD 5400</span>
                                </div>
                                <div class="d-flex justify-content-between space-top-bottom">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" id="rad03" name="lty" value="3800">
                                      <label class="form-check-label" for="rad03">
                                        Single Region<span class="d-block"> (NA,EU,APAC,LA,MEA) </span> 
                                      </label>
                                    </div>
                                    <span>USD 3800</span>
                                </div>
                                <div class="d-flex justify-content-between space-top-bottom">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" id="rad04" name="lty" value="2100">
                                      <label class="form-check-label" for="rad04">
                                        Databook  
                                      </label>
                                    </div>
                                    <span>USD 2100</span>
                                </div>
                                <div class="d-flex justify-content-between space-top-bottom">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" id="rad05" name="lty" value="2100">
                                      <label class="form-check-label" for="rad05">
                                        Competitive Intelligence  
                                      </label>
                                    </div>
                                    <span>USD 2100</span>
                                </div>
                                <div class="d-flex justify-content-between space-top-bottom">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" id="rad06" name="lty" value="7500">
                                      <label class="form-check-label" for="rad06">
                                        Cross-Sectional Analysis 
                                      </label>
                                    </div>
                                    <span>USD 7500</span>
                                </div>
                            </div> 
                    	  <!--<div class="blink_me text-center"> <span style="color:#9804d7;"> Immediate Delivery Available<span> </span></span></div>-->
                        <button type="submit" class="btn green-btn d-block m-auto mt-4">
                            Proceed to Checkout
                            <img src="<?php echo SITEPATH;?>images/home-page/Right-arrow-button.png" alt="next-arrow" class="img-fluid nxt-arrow" width="15" height="15">
                        </button>
                    </form>
            </div>
         </div>
     </div>
     
     <?php if(isset($author_details) && !empty($author_details)){?>
     <div class="row ptb pb-4 pt-0">
         <div class="col-md-12">
            <h4 class="r-ttl text-center">
                About The Author
            </h4>
            <p class="para">
                <?php echo $author_detail['author_description'];?>
            </p>
            <div class="text-center">
                <a href="<?php echo SITEPATH."customization/".$report_detail_specific['report_id'];?>" class="btn purple-btn">Talk to us</a>
            </div>
         </div>
     </div>
     <?php }?>
     
<?php if(isset($faq_details) && !empty($faq_details)){?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
<?php

    $finalCount = count($faq_details);
    $i=1;
     foreach($faq_details as $faq_detail){
	 ?>{
		"@type": "Question",
		"name": "<?php echo trim($faq_detail['question']); ?>",
		"acceptedAnswer": {
		  "@type": "Answer",
		  "text": "<?php echo trim($faq_detail['answer']); ?>"
		}
    }<?php if($i!=$finalCount){ echo ","; } ?><?php $i++; } ?>
]}
</script>
<?php } ?>
     
     <?php if(isset($faq_details) && !empty($faq_details)){?>
     <div class="row ptb">
         <div class="col-md-10 offset-md-1">
             <h5 class="text-center r-ttl border-bottom pb-4"> FAQ's</h5>
             <div class="faq-holder">
                 <div class="accordion accordion-flush" id="accordionFlushExample">
                    <?php $i=0;foreach($faq_details as $faq_detail){?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse<?php echo $i;?>" aria-expanded="false" aria-controls="flush-collapse<?php echo $i;?>">
                            <?php echo $faq_detail['question'];?>
                          </button>
                        </h2>
                        <div id="flush-collapse<?php echo $i;?>" class="accordion-collapse collapse" aria-labelledby="flush-heading<?php echo $i;?>" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body"><?php echo $faq_detail['answer'];?></div>
                        </div>
                    </div>
                    <?php $i++;}?>
                </div>
                <div class="text-center">
                    <a href="<?php echo SITEPATH."customization/".$report_detail_specific['report_id'];?>" class="btn purple-btn">Any Questions</a>
                </div>
             </div>
         </div>
     </div>
     <?php }?>
     <!--<div class="row ptb pt-0">-->
     <!--    <div class="col-md-12">-->
     <!--        <h5 class="r-ttl text-center">Related Articles</h5>-->
     <!--    </div>-->
     <!--    <div class="col-md-4">-->
     <!--        <div class="article-holder">-->
     <!--            <img src="">-->
     <!--            <div class="article-content">-->
     <!--                <p class="para">At a time when more students are-->
     <!--                   learning remotely and many office spaces -->
     <!--                   have remained close-->
     <!--                </p>-->
     <!--               <a href="#">Read More</a>-->
     <!--            </div>-->
     <!--        </div>-->
     <!--    </div>-->
     <!--    <div class="col-md-4">-->
     <!--        <div class="article-holder">-->
     <!--            <img src="">-->
     <!--            <div class="article-content">-->
     <!--                <p class="para">At a time when more students are-->
     <!--                   learning remotely and many office spaces -->
     <!--                   have remained close-->
     <!--                </p>-->
     <!--               <a href="#">Read More</a>-->
     <!--            </div>-->
     <!--        </div>-->
     <!--    </div>-->
     <!--    <div class="col-md-4">-->
     <!--        <div class="article-holder">-->
     <!--            <img src="">-->
     <!--            <div class="article-content">-->
     <!--                <p class="para">At a time when more students are-->
     <!--                   learning remotely and many office spaces -->
     <!--                   have remained close-->
     <!--                </p>-->
     <!--               <a href="#">Read More</a>-->
     <!--            </div>-->
     <!--        </div>-->
     <!--    </div>-->
     <!--</div>-->
 </div>

<?php include("footer.php");?>
<?php include("report-detail-graphs.php");?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    window.onscroll = function() {myFunction()};
    function myFunction() 
    {
        var header = document.getElementById("myHeader");
        var detail_sticky = document.getElementById("detail-sticky")
        var sticky = header.offsetTop;
        if (window.pageYOffset > 320) 
        {   
            //header.classList.add("sticky");
            detail_sticky.style.display = "block";
             detail_sticky.classList.add("sticky");
             
            //document.getElementById("myHeader").style.display = "block";
        } 
        else 
        {   //alert("dd");
            detail_sticky.classList.remove("sticky");
            detail_sticky.style.display = "none";
         // detail_sticky.classList.add("sticky");
           // document.getElementById("stickyheader").style.display = "none";
            
        }
    }
</script>
<script>
    $(document).ready(function() {
    var rightBox1 = $("#right-sidebar-info");
    var isSticky1 = false;

    $(window).scroll(function() {
        var scrollTop = $(window).scrollTop();
        var windowHeight = $(window).height();
        var documentHeight = $(document).height();

        // Calculate the position for the sticky div to move up with the page when scrolled to the end
        var topPosition = documentHeight - windowHeight - rightBox1.outerHeight();

        // Toggle sticky class based on scroll position
        if (scrollTop > 1130 && !isSticky1) {
            rightBox1.addClass("sticky-s");
            isSticky1 = true;
        } else if (scrollTop <= 1130 && isSticky1) {
            rightBox1.removeClass("sticky-s");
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
      $(document).ready(function() {
    // Smooth scrolling when clicking on the links inside the ul
    $('.h2_tags a').on('click', function(e) {
        e.preventDefault();
        var target = $(this).attr('href');
        var headerHeight = $('header').outerHeight(); // Get the height of the header
        var offset = headerHeight + 20; // Add a buffer if needed
        $('html, body').animate({
            scrollTop: $(target).offset().top - offset
        }, 200); // Adjust the duration (200 milliseconds) as needed
    });
});
  </script>
  <script>
    $(document).ready(function() {
    var lastId,
        topMenu = $("#navLeft"),
        topMenuHeight = $('header').outerHeight(); // Get the height of the header
       // topMenuHeight = topMenu.outerHeight(),
        menuItems = topMenu.find("a"),
        scrollItems = menuItems.map(function() {
            var item = $($(this).attr("href"));
            if (item.length) {
                return item;
            }
        });

    $(window).scroll(function() {
        var fromTop = $(this).scrollTop() + topMenuHeight + 50;

        var current = scrollItems.map(function() {
            if ($(this).offset().top < fromTop)
                return this;
        });

        current = current[current.length - 1];
        var id = current && current.length ? current[0].id : "";

        if (lastId !== id) {
            lastId = id;
            menuItems.removeClass("active");
            menuItems.filter("[href='#" + id + "']").addClass("active");
        }
    });

    // Trigger the scroll event to initialize the active menu item
    $(window).trigger('scroll');
});
</script>