<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");
require_once("precedence/classes/cls-sample.php");

$obj_report = new Report();
$obj_category = new Category();
$obj_sample = new Sample();
$noindex = "1";

$_SESSION['captcha']=rand(1000,9999);

function get_client_country_name() {
    $client_ip = $_SERVER['REMOTE_ADDR'];
    
    $url ="http://ip-api.com/json/{$client_ip}?fields=status,country";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);
   
    $location_data = json_decode($response, true);
  
    if ($location_data['status'] === 'success' && !empty($location_data['country'])) {
        return $location_data['country']; // Full country name
    }
    
    return null; // Return null if no country is detected
}
$detected_country_name = get_client_country_name(); // Get the detected full country name



$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);

if(isset($_GET['reportId']) && !empty($_GET['reportId'])){
    $reportId=$_GET['reportId'];
    $fields_report="`report_id`,`meta_title`,`reportDate`,`slug`, `CatId`, `price`, `deep_dive_price`";
    $condition_report="`predr_reports`.`report_id`='".$reportId."'";
    $report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
    $report_detail_specific=end($report_detail_specifics);
    
    $fields_category = "catId,catName,slug";
    $condition_category="`predr_category`.`catId`='".$report_detail_specific['CatId']."'";
    $category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);
    $category_detail=end($category_details);

}elseif(isset($_GET['region']) && !empty($_GET['region'])){
    
    $report_id = $report_detail_specific['report_id'];
    $fields = "*"; // Update with your actual column names
    $condition = "`predr_sample_RegionalData`.`sampleId` = '$report_id'";
    $region_data = $obj_sample->getRegionalDetails($fields, $condition, '', '', 0);
    $region_data = end($region_data);
    
    if(!isset($region_data) && empty($region_data)){
        header('Location: '.SITEPATH);
        die();
    }

    $regionShort = $_GET['region'];

    if($regionShort=="north-america"){
    $regionFull = $region_data['northAmericac'];
    $regionCountry = $region_data['northAmerica'];
    $region = "NA";
    
        if(empty($region_data['northAmericac'])){
            header('Location: '.SITEPATH);
            die();
        }
    
    }else if($regionShort=="europe"){
        $regionFull = $region_data['europec'];
        $regionCountry = $region_data['europe'];
        $region = "EU";
        
        if(empty($region_data['europec'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else if($regionShort=="asia-pacific"){
        $regionFull = $region_data['asiaPacificc'];
        $regionCountry = $region_data['asiaPacific'];
        $region = "APAC";
        
        if(empty($region_data['asiaPacificc'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else if($regionShort=="latin-america"){
        $regionFull = $region_data['lac'];
        $regionCountry = $region_data['la'];
        $region = "LA";
        
        if(empty($region_data['lac'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else if($regionShort=="middle-east-africa"){
        $regionFull = $region_data['meac'];
        $regionCountry = $region_data['mea'];
        $region = "MEA";
        
        if(empty($region_data['meac'])){
            header('Location: '.SITEPATH);
            die();
        }
        
    }else{
    
    // Country 
            
    $report_id = $report_detail_specific['report_id'];
    $fields = "*"; // Update with your actual column names
    $condition = "`predr_sample_CountryData`.`sampleId` = '$report_id'";
    $counties_data = $obj_sample->getCountryDataDetails($fields, $condition, '', '', 0);
    $counties_data = end($counties_data);
    
    $regionShort = str_replace("-"," ", $regionShort);
    
    $counties_array = $counties_data['country'];
    
    // Convert the comma-separated string into an array
$countries_array = explode(", ", $counties_array);

// Convert both $regionShort and $countries_array to lowercase for case-insensitive comparison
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
    
    // End Country
    }

}else{
    location:header(SITEPATH);
}

//print_r($report_detail_specific);exit;

if(isset($report_detail_specific) && !empty($report_detail_specific)){
    $page = "common"; 
    $meta_title="Order: ".$report_detail_specific['meta_title']."";
    $meta_keyword="Statifacts";
    $meta_description="";
    $report_price = $report_detail_specific['price'];
    $deep_dive_price = $report_detail_specific['deep_dive_price'];
}else{

    $page = "common"; 
    $meta_title="Subscribe us: ".SITETITLE;
    $meta_keyword="";
    $meta_description="";
    
    $var = "Checkout Annual Subscription";
    if(isset($_POST['price']) && !empty($_POST['price'])){
        $varPrice = $_POST['price'];
    }else{
        $varPrice = 950;
    }
    if($varPrice==950){
        $subs_type="Single User";
    }else if($varPrice==1250){
        $subs_type="Corporate License";
    }
}
$selected_option = $_POST['selected_option'] ?? 'databook';

// These should already be available from your report details
// Example:

?>
<?php include("header.php")?>
<link rel="stylesheet" href="<?php echo SITEPATH; ?>css/common.css">
<div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb  mb-0 ">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?php if(!isset($var) && empty($var)){ ?>
                    <a href="<?php echo SITEPATH.'outlook/'; ?><?php if(isset($regionShort) && !empty($regionShort)){ echo $report_detail_specific['slug'].'/'.$regionShort; }else{ echo $report_detail_specific['slug']; } ?>">
                    <?php if(isset($CountryN) && !empty($CountryN)){ echo $CountryN.' '.$report_detail_specific['meta_title']; }elseif(isset($regionFull) && !empty($regionFull)){ echo $regionFull.' '.$report_detail_specific['meta_title']; }else{ echo $report_detail_specific['meta_title']; } ?>
                    </a>
                    <?php }else{ ?>
                        <a><?php echo $var; ?></a>
                    <?php } ?>
                    </li>    
                    <li class="breadcrumb-item active" aria-current="page">Order Databook</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="">
    <div class="container plr pb-4">
        <div class="row border space-top-bottom-4 p-all-4">
            <h2 class="ttl-up pb-3">Purchase</h2>
            <h3 class="font-20 ">
                <?php if(!isset($var) && empty($var)){ ?>
                    <a  class="txt-bl" href="<?php echo SITEPATH.'outlook/'; ?><?php if(isset($regionShort) && !empty($regionShort)){ echo $report_detail_specific['slug'].'/'.$regionShort; }else{ echo $report_detail_specific['slug']; } ?>">
                    <?php if(isset($CountryN) && !empty($CountryN)){ echo $CountryN.' '.$report_detail_specific['meta_title']; }elseif(isset($regionFull) && !empty($regionFull)){ echo $regionFull.' '.$report_detail_specific['meta_title']; }else{ echo $report_detail_specific['meta_title']; } ?>
                    </a>
                <?php }else{ ?>
                    <h1><?php echo $var; ?></h1>
                <?php } ?>
            </h3>
            <div class="col-md-8">
                <?php if(!isset($var) && empty($var)){ ?>
                    <div class="p-3 bg-warning border-left-bl mb-4 me_5">
                        <p class="" style="font-size:15px; font-weight:400;margin-bottom:0"><strong>Note: </strong>This report is readily available for immediate delivery.</p> 
                    </div>
                <?php } ?>
                
                 <?php if(isset($_POST['reportOption']) && !empty($_POST['reportOption'])){ 
                    $report_detail_specific['price'] = $_POST['reportOption'];
                 }
                ?>
                
                <form class="request-form space-right" novalidate method="POST" id="contactForm" name="contactForm" action="">
                 <input type="hidden" name="subscription_type" value="<?php if(isset($varPrice) && !empty($varPrice)){echo $subs_type;} ?>">         
                 <input type="hidden" name="report_id" id="report_id" value="<?php if(isset($_GET['reportId']) && !empty($_GET['reportId'])){ echo $_GET['reportId']; }elseif(isset($varPrice) && !empty($varPrice)){ echo 0; } ?>">
                 <input type="hidden" name="form_type" id="form_type" value="<?php if(isset($_GET['reportId']) && !empty($_GET['reportId'])){echo "Buy Now";}else{echo "Annual Subscription";} ?>">
                 <input type="hidden" name="category" id="category" value="<?php if(isset($category_detail['catName']) && !empty($category_detail['catName'])){ echo $category_detail['catName']; }?>">
                 <input type="hidden" id="paylinkPaypal" name="paylinkPaypal" value="DPLink">
                <?php if(isset($var) && !empty($var)){ ?>
                    <input type="hidden" name="payment_amount" value="<?php if(isset($varPrice) && !empty($varPrice)){echo $varPrice;} ?>"> 
                <?php } ?>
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
                    <input type="text" class="form-control" required placeholder="Enter Your Full Name *" data-error-msg="Please Enter Your Full Name" id="name" name="name" value="<?php if(isset($_POST['fname'])){ echo $_POST['fname'];}?>">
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
                      <option value="">Select Country *</option>
                      <?php foreach($country_details as $country_detail){?>
                      <option value="<?php if(isset($_POST['country'])){ echo $_POST['country'];}else{ echo $country_detail['name']; } ?>"
                      <?php
                            // Preselect the country if it's detected or already submitted
                            if ((isset($detected_country_name) && $detected_country_name == $country_detail['name']) || 
                                (isset($_POST['country']) && $_POST['country'] == $country_detail['name'])) {
                                echo "selected";
                            }
                         ?>
                      ><?php echo $country_detail['name']." (+".$country_detail['phonecode'].")";?></option>
                      <?php }?>
                      </select>
                      <div class="invalid-feedback">Please select country!</div>
                    </div>
                    <div class="col-md-6">
                      <!--<label>Contact No<span class="text-danger">*</span></label>-->
                      <input type="text" class="form-control" name="phone_no" id="phone_no" required data-error-msg="Please enter your phone number" placeholder="Phone Number(Business) *" maxlength="12" value="<?php if(isset($_POST['phone_no'])){echo $_POST['phone_no'];}?>" onkeypress="return isNumber(event)">
                      <div class="invalid-feedback">Contact No field cannot be blank!</div>
                    </div>
                </div>
                <div class="form-group">
                    <!--<label>Message<span class="text-danger">*</span></label>-->
                    <textarea rows="2" col="15" class="form-control" id="address" name="address" placeholder="Write your address" required data-error-msg="Write your address"><?php if(isset($_POST['address'])){ echo $_POST['address'];}?></textarea>
                    <!--<div class="invalid-feedback">Address field cannot be blank!</div>-->
                </div>
                <div class="s-code d-flex">
                    <div class="code-holder me-5">
                        <span><?php echo $_SESSION['captcha'];?></span>
                    </div>
                    <input type="text" class="w-25 mb-0 form-control" name="captchatxt" id="captchatxt" placeholder="Security code" maxlength="4" required>
                    <div class="invalid-feedback">Security Code field cannot be blank!</div>
                    <div class="invalid-feedback" id="invalid-captcha" style="display:none;">Invalid Captcha!</div>
                </div>
                
                 <div class="row pt-5">
            	    <div class="col-md-8 offset-md-2">
                        <div id="paypal-button-container"></div>
                    </div>
            	 </div>
                
                <!--<div class="text-center pt-5">-->
                <!--    <button type="submit" class="btn common-btn btn-1">Download</button>-->
                <!--</div>-->
           
            
            </div>
            <div class="col-md-4">
                <div class="cust-hld-1 bg-white shadow mt-0">
                    <div class="">
                        <table class="table buy-now-table mb-0">
                            <?php if(!isset($varPrice) && empty($var)){ ?>
                            <tr>
                                <td class="fw-600">Stats ID:</td>
                                <td><?php echo $report_detail_specific['report_id']; ?></td>
                            </tr>
                            <tr>
                                <td class="fw-600">Updated Date:</td>
                                <td><?php echo date("F Y", strtotime($report_detail_specific['reportDate'])); ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td class="fw-600">Source:</td>
                                <td>Statifacts</td>
                            </tr>
                            <?php if(!isset($var) && empty($var)){ ?>
                            <tr>
                                <td class="fw-600">Delivery Format:</td>
                                <td style="color:red;font-weight:bold;">Immediate</td>
                            </tr>
                            <?php } ?>
                            <?php if(isset($var) && !empty($var)){ ?>
                                <tr>
                                    <td class="fw-600">License Type:</td>
                                    <td><?php if($varPrice=="495"){ echo "Single User"; }else{ echo "Corporate License"; } ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-600">Price:</td>
                                    <td>USD <?php echo $varPrice; ?></td>
                                </tr>
                            <?php } ?>
                          
                        </table>
                    </div>
                        <!--<div class="">-->
                        <!--    <p class="font-14 text-center" style="color:#001eff;margin-top: 1rem;">Immediate Delivery</p>-->
                            
                        <!--</div>-->
                    
                </div>
                 <?php if(!isset($var) && empty($var)){ ?>
                    <div class="cust-hld-1 bg-white shadow">
                   <div class="pb-3">
                      <h4 class="mb-4">Proceed to Buy</h4>
                         <!-- Pass the selected option forward if needed -->
                         <input type="hidden" name="selected_option" value="<?php echo htmlspecialchars($selected_option); ?>">
                
                         <table class="table buy-now-table mb-0 border-0">
                            <tr class="border-0">
                               <td>
                                         <input type="radio" name="payment_amount"
                                               value="<?php echo $report_price; ?>"
                                               id="radio-databook"
                                               data-price="<?php echo $report_price; ?>"
                                               <?php echo ($selected_option === 'databook') ? 'checked' : ''; ?>>
                               </td>
                               <td class="fw-600">Data Book:</td>
                               <td><del style="color:red;font-size:13px;">$2200</del>&nbsp; $<?php echo $report_price; ?></td>
                            </tr>
                            <tr>
                               <td>
                                  <input type="radio" name="payment_amount"
                                       value="<?php echo $deep_dive_price; ?>"
                                       id="radio-deepdive"
                                       data-price="<?php echo $deep_dive_price; ?>"
                                       <?php echo ($selected_option === 'deepdive') ? 'checked' : ''; ?>>
                               </td>
                               <td class="fw-600">Deep Dive:</td>
                               <td><del style="color:red;font-size:13px;">$3200</del>&nbsp; $<?php echo $deep_dive_price; ?></td>
                            </tr>
                         </table>
                      </form>
                   </div>
                </div>
                <?php } ?>
                <?php if(!isset($var) && empty($var)){ ?>
                    <div class="subr-hld mt-5">
                        <h2>Access All Reports Year-Round with Subscription </h2>
                        <p class="para">
                            Enjoy instant data, personalized support, unlimited report updates, and quick query resolution 
                        </p>
                        <div class="text-center">
                            <a href="<?php echo SITEPATH;?>get-a-subscription" class="btn vb-btn" target="_blank">Get a Annual Subscription</a>
                        </div>
                    </div>
                <?php }else{ ?>
                <div class="subr-hld mt-5">
                    <h2>Supercharge the Strategy! Get Plans Made for Every Need</h2>
                    <ul>
                        <li class="para">
                            Personalized Account Support
                        </li>
                        <li class="para">
                            Enterprise-grade Access
                        </li>
                        <li class="para">
                            Continuous Report Updates
                        </li>
                        <li class="para">
                            Entirely Customizable Range
                        </li>
                        <li class="para">
                            Real-Time Insights
                        </li>
                    </ul>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="sub-ttl space-bottom-8">Trusted by industry leaders</h2>
                <img src="<?php echo SITEPATH;?>images/clients-logo.webp" alt="clients" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include("footer.php")?>
 <script src="https://www.paypal.com/sdk/js?client-id=AfvGfkwIW_-RYveJOsfxhvoeHaZserCcD3NEuo08wxBPHLMPTBBzX7frwx8snyuZJTQaYHnSjvlJHAFW&currency=USD"></script>
 <script src="<?php echo SITEPATH; ?>js/paypal_script.js"></script>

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
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    const paymentInput = document.getElementById('payment_amount');
    const radioButtons = document.querySelectorAll('input[name="reportOption"]');

    form.addEventListener('submit', function () {
        // Only update if payment_amount is empty
        if (!paymentInput.value || paymentInput.value.trim() === '') {
            radioButtons.forEach(function (radio) {
                if (radio.checked) {
                    paymentInput.value = radio.value;
                }
            });
        }
    });
});
</script>
