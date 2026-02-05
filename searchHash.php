<?php 
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();

$_SESSION['captcha']=rand(1000,9999);

// Get Country by ip address
// Function to get full country name from IP using ip-api.com
function get_client_country_name() {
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

$detected_country_name = get_client_country_name(); // Get the detected full country name

// End Country by ip address

$topic = str_replace("-"," ", $_GET['topic']);

$fields_report="report_id,meta_title,CatId,reportDate,popular,No_Pages,reportSubject,slug,meta_description";
if(is_numeric($_GET['topic'])){
    $condition_report = "`predr_reports`.`status`='Active' and `predr_reports`.`report_id`='".$_GET['topic']."'";
}else{

    $escaped_topic = addslashes($_GET['topic']);
    
    if (strtolower($escaped_topic) == "ai") {
        // Specific case for exact "AI" match
        $condition_report = "`predr_reports`.`status`='Active' and ((`reportSubject` LIKE '% AI %' OR `reportSubject` LIKE 'AI %' OR `reportSubject` LIKE '% AI' OR `reportSubject` = 'AI') OR (`reportSubject` LIKE '% Artificial Intelligence %' OR `reportSubject` LIKE 'Artificial Intelligence %' OR `reportSubject` LIKE '% Artificial Intelligence'))";
    } if (strtolower($escaped_topic) == "iot") {
        // Specific case for exact "IOT" match
        $condition_report = "`predr_reports`.`status`='Active' and (`reportSubject` LIKE '% IOT %' OR `reportSubject` LIKE 'IOT %' OR `reportSubject` LIKE '% IOT' OR `reportSubject` = 'IOT')";
    } else {
        // Default search logic for other terms
        $escaped_topic = str_replace("-"," ",$escaped_topic);
        if($escaped_topic=="packaging"){
            $escaped_topic2 = "Package";
            $condition_report = "`predr_reports`.`status`='Active' and ((`reportSubject` LIKE '%" . $escaped_topic . "%' OR `reportSubject` LIKE '%" . $escaped_topic . "' OR `reportSubject` LIKE '" . $escaped_topic . "%') OR (`reportSubject` LIKE '%" . $escaped_topic2 . "%' OR `reportSubject` LIKE '%" . $escaped_topic2 . "' OR `reportSubject` LIKE '" . $escaped_topic2 . "%'))";
        }else{
            $condition_report = "`predr_reports`.`status`='Active' and (`reportSubject` LIKE '% " . $escaped_topic . " %' OR `reportSubject` LIKE '% " . $escaped_topic . "' OR `reportSubject` LIKE '" . $escaped_topic . " %')";
        }
    }
   
}
$orderby_report="`predr_reports`.`report_id` desc";
$report_details=$obj_report->getReportDetails($fields_report,$condition_report,$orderby_report,'',0);

$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);

$page= "report-list"; 
$meta_title=ucwords($_GET['topic'])." - ".SITETITLE;
$meta_keyword="Statifacts";
$meta_description="";
$noindex="noindex";
?>
<style>
    .pagedots{
        font-size: 1.2rem;
        color: #000;
        padding: 0.7rem 1.2rem;
        border-radius: 0.5rem;
    }
</style>
<?php include("header.php");?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "<?php echo $_GET['topic']; ?>",
  "description": "<?php echo $meta_description; ?>",
  "imageUrl": "",
  "author": {
    "@type": "Organization",
    "name": "Statifacts"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Statifacts ",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.statifacts.com/images/statifacts-logo.svg"
    }
  },
  "datePublished": "2024-10-16",
  "dateModified": "2024-10-16"
}
</script>

<link rel="stylesheet" href="<?php echo SITEPATH; ?>css/common.css">

<div class="pb-4 pt-5">
    <div class="container">
        <h1>Search: <?php if($topic=="ai"){ echo "AI"; }else if($topic=="generative ai"){ echo "Generative AI"; }else if($topic=="iot"){ echo "IoT"; }else if($topic=="healthcare it"){ echo "Healthcare IT"; }else{ echo ucwords($topic); } ?></h1>
        <hr>
        <?php 
            if(isset($report_details) && !empty($report_details))
            {
            foreach($report_details as $report_detail){
            $condition_report_category="`predr_category`.`catId`='".$report_detail['CatId']."'";
            $category_report_details=$obj_category->getCategoryDetails($fields_category, $condition_report_category, '', '', 0);
            $category_report_detail=end($category_report_details);
        ?>
            <div class="row space-top-bottom-2 border-bottom">
            <!--<div class="col-md-3">-->
            <!--    <h4 class="ttl-h4"><?php echo $category_report_detail['catName'];?></h4>-->
            <!--    <img src="<?php echo SITEPATH;?>images/A1-01.webp" alt="sample-img" class="img-fluid rp-img">-->
            <!--</div>-->
            <div class="col-md-12">
                <div class="report-lst-main">
                    <h2 class="ttl-h3">
                        <a href="<?php echo SITEPATH.'outlook/'.$report_detail['slug']; ?>"><?php echo str_replace("-","-",$report_detail['reportSubject']);?></a>
                    </h2>
                    <p class="para">
                        <?php echo $report_detail['meta_description'];?>
                    </p>
                    <p class="ttl-h3 pt-3 pb-2 rprice">$ 1550</p>
                    <p class="date"><?php echo date("F d, Y",strtotime($report_detail['reportDate']));?></p>
                </div> 
            </div>
        </div>
        
        <?php } } else {?>
                <div class="report-lists pt-3">
                   <h2 class="green-txt text-center">No Reports Found</h2>
                </div>
                <?php }?>
                
            <?php  if(empty($report_details)){ ?>
                <div class="">
                    <h2 class="ttl green-txt text-center pb-3 pt-3 mb-0">Connect with Us for All Your Queries
                    </h2>
                    <div class="row">
                       
                        <div class="col-md-8 offset-md-2 bg-shadow">
                            
                            <form class="request-form" novalidate method="POST" action="<?php echo SITEPATH;?>search-action.php">
                                 <input type="hidden" name="capsess" id="capsess" value="<?php echo $_SESSION['captcha'];?>">
                                 <input type="hidden" name="ip_address_country" id="ip_address_country" value="<?php echo $detected_country_name; ?>">
                                 <input type="hidden" name="search_text" id="search_text" value="<?php echo $_GET['topic'];?>">
                                <?php if(isset($_SESSION['caperr'])) { ?>
                                    <div class="error">
                                        <?php
                                        echo $_SESSION['caperr'];
                                        unset($_SESSION['caperr']);
                                        ?>
                                    </div> 
                                <?php } ?>
                                <div class="form-group">
                                    <!--<label>Name<span class="text-danger">*</span></label>-->
                                    <input type="text" class="form-control" required data-error-msg="Please enter your name" placeholder="Enter Your Name *" id="fname" name="fname" value="<?php if(isset($_POST['fname'])){ echo $_POST['fname'];}?>">
                                    <div class="invalid-feedback">Name field cannot be blank!</div>
                                </div>
                                <div class="form-group">
                                    <!--<label>Email<span class="text-danger">*</span></label>-->
                                    <input type="email" class="form-control" name="email" id="email" placeholder="Use Corporate Email ID *" required data-error-msg="Please enter your Email" value="<?php if(isset($_POST['email'])){ echo $_POST['email'];}?>">
                                    <div class="invalid-feedback">Email field cannot be blank!(Use email format)</div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                      <!--<label>Country<span class="text-danger">*</span></label>-->
                                      <select class="form-select selbox" name="country" id="country" required>
                                      <option value="">Select Country</option>
                                      <?php foreach($country_details as $country_detail){?>
                                      <option value="<?php if(isset($_POST['country'])){ echo $_POST['country'];}else{ echo $country_detail['phonecode']."*".$country_detail['name'];}?>"><?php echo $country_detail['name']." (+".$country_detail['phonecode'].")";?></option>
                                      <?php }?>
                                      </select>
                                      <div class="invalid-feedback">Please select country!</div>
                                    </div>
                                    <div class="col-md-6">
                                      <!--<label>Contact No<span class="text-danger">*</span></label>-->
                                      <input type="text" class="form-control" name="phone_no" id="phone_no" required data-error-msg="Please enter your phone number" placeholder="Phone Number(Business)*" maxlength="12" value="<?php if(isset($_POST['phone_no'])){echo $_POST['phone_no'];}?>" onkeypress="return isNumber(event)">
                                      <div class="invalid-feedback">Contact No field cannot be blank!</div>
                                    </div>
                                </div>
                                 <div class="form-group row">
                                    <div class="col-md-6">
                                      <!--<label>Company<span class="text-danger">*</span></label>-->
                                      <input type="text" class="form-control" name="company" id="company" PLaceholder="Company" required value="<?php if(isset($_POST['company'])){ echo $_POST['company'];}?>">
                                      <div class="invalid-feedback">Company field cannot be blank!</div>
                                    </div>
                                    <div class="col-md-6">
                                      <!--<label>Designation<span class="text-danger">*</span></label>-->
                                      <input type="text" class="form-control" name="designation" id="designation" Placeholder="Designation" required value="<?php if(isset($_POST['designation'])){ echo $_POST['designation'];}?>">
                                      <div class="invalid-feedback">Designation field cannot be blank!</div>
                                    </div>
                                    
                                </div>
                                <div class="form-group">
                                    <!--<label>Message<span class="text-danger">*</span></label>-->
                                    <textarea row="5" col="15" class="form-control" id="message" name="message" placeholder="Comment*" required data-error-msg="Write your message"><?php if(isset($_POST['message'])){ echo $_POST['message'];}?></textarea>
                                    <div class="invalid-feedback">Message field cannot be blank!</div>
                                </div>
                                <div class="s-code d-flex">
                                    <div class="code-holder me-5">
                                        <span><?php echo $_SESSION['captcha'];?></span>
                                    </div>
                                    <input type="text" class="w-50 mb-0 form-control" name="captchatxt" id="captchatxt" placeholder="Security code" maxlength="4" required>
                                    <div class="invalid-feedback">Security Code field cannot be blank!</div>
                                    <div class="invalid-feedback" id="invalid-captcha" style="display:none;">Invalid Captcha!</div>
                                </div>
                                <div class="text-center pt-5">
                                    <button type="submit" class="btn common-btn ms-3">Submit
                                       
                                    </button>
                                </div>
                            </form>
                        </div>
                </div>
                </div>
                <?php } ?>    
                
            <?php if(isset($pagination) && $pagination != "") { ?>
                    <nav aria-label="Page navigation example">
                        <?php echo $pagination ?>
                        <!--<ul class="pagination">-->
                        <!--    <li class="page-item"><a class="page-link" href="#">Previous</a></li>-->
                        <!--    <li class="page-item"><a class="page-link active" href="#">1</a></li>-->
                        <!--    <li class="page-item"><a class="page-link" href="#">2</a></li>-->
                        <!--    <li class="page-item"><a class="page-link" href="#">3</a></li>-->
                        <!--    <li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                        <!--</ul>-->
                    </nav>
                
                <?php }?>    
    </div>
</div>


<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <p class="text-center ttl-up">Insights</p>
                    <h2 class="sub-ttl text-center space-bottom-9">Key Insights for Your Analysis</h2>
                
                <ul class="taglist m-0">
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'ai'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/ai-icon.webp" class="img-fluid" alt="ai" width="32" height="32"></span>AI</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'iot'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/lot-icon.webp" class="img-fluid" alt="iot" width="32" height="32"></span> IOT</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'generative-ai'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/generative-icon.webp" class="img-fluid" alt="generative" width="32" height="32"></span> Generative AI</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'sensor'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/sensor-icon.webp" class="img-fluid" alt="Sensor" width="32" height="32"></span> Sensor</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'healthcare-it'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/healthcare-icon.webp" class="img-fluid" alt="Healthcare IT" width="32" height="32"></span> Healthcare IT</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'dental'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/dental-icon.webp" class="img-fluid" alt="" width="32" height="32"></span> Dental</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'biotechnology'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/biotechnology-icon.webp" class="img-fluid" alt="biotechnology" width="32" height="32"></span> Biotechnology</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'solar'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/solar-icon.webp" class="img-fluid" alt="Solar" width="32" height="32"></span> Solar</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'electric-vehicle'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/electric-vehicle-icon.webp" class="img-fluid" alt="electric-vehicle" width="32" height="32"></span> Electric Vehicle</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'packaging'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/packaging-icon.webp" class="img-fluid" alt="Packaging" width="32" height="32"></span> Packaging</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'hydrogen'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/hydrogen-icon.webp" class="img-fluid" alt="Hydrogen" width="32" height="32"></span> Hydrogen</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'semiconductor'; ?>" class="tags"><span><img src="<?php echo SITEPATH; ?>images/semiconductor-icon.webp" class="img-fluid" alt="Semiconductor" width="32" height="32"></span> Semiconductor</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php");?>

<script>
    $(document).ready(function(e) {
        e.preventDefault();
    // Function to handle search button click or enter key press
    function search_button(keyword) {
        var selkeyword = keyword || $('#search-holder').val();
        if (!selkeyword) {
            alert("Please enter a keyword");
            return;
        }

        var url = "<?php echo SITEPATH;?>search.php?q=" + encodeURIComponent(selkeyword);
        window.location.href = url;
    }

    // Event listener for the enter key in the search input
    $('#search-holder').on('keypress', function(event) {
        if (event.keyCode === 13) {
            event.preventDefault(); // Prevent default form submission behavior
            search_button(); // Call your search function
        }
    });
});
</script>

<script>
(function () {
'use strict'
const forms = document.querySelectorAll('.request-form')
Array.from(forms)
  .forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
       
      }
      form.classList.add('was-validated')
     }, false) 
  })
  
})()

function isNumber(evt)
{
 var charCode = (evt.which) ? evt.which : event.keyCode
 if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;

 return true;
}

</script>