<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();
$noindex = "1";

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

$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);

$reportId=$_GET['reportId'];
$fields_report="`report_id`,`meta_title`,`reportDate`,`slug`, `CatId`";
$condition_report="`predr_reports`.`report_id`='".$reportId."'";
$report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
$report_detail_specific=end($report_detail_specifics);

$fields_category = "catId,catName,slug";
$condition_category="`predr_category`.`catId`='".$report_detail_specific['CatId']."'";
$category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);
$category_detail=end($category_details);

$pricing = 1550;

$page = "common"; 
$meta_title="Order: ".$report_detail_specific['meta_title']."";
$meta_keyword="Statifacts";
$meta_description="";
?>
<?php include("header.php")?>
<link rel="stylesheet" href="css/common.css">
<div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb  mb-0 ">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="<?php echo SITEPATH.'outlook/'.$report_detail_specific['slug']; ?>"><?php echo ucwords(str_replace("-", " ", $report_detail_specific['slug'])); ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Purchase</li>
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
            <h3 class="font-20 "><a class="txt-bl" href="<?php echo SITEPATH.'outlook/'.$report_detail_specific['slug']; ?>">
                <?php echo $report_detail_specific['meta_title']; ?></a></h3>
            <div class="col-md-8">
                <div class="p-3 bg-warning border-left-bl mb-4 me_5">
                    <p class="" style="font-size:15px; font-weight:400;margin-bottom:0"><strong>Note: </strong>This report is readily available for immediate delivery.</p> 
                </div>
                <form class="request-form space-right" novalidate method="POST" id="contactForm" name="contactForm" action="">
                  <input type="hidden" name="report_id" id="report_id" value="<?php echo $_GET['reportId'];?>">
                 <input type="hidden" name="form_type" id="form_type" value="Buy Now">
                 <input type="hidden" name="category" id="category" value="<?php echo $category_detail['catName'];?>">
                 <input type="hidden" name="payment_amount" id="payment_amount" value="<?php echo $pricing; ?>">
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
                    <input type="text" class="form-control" required placeholder="Enter Your Full Name *" data-error-msg="Please Enter Your Full Name" id="fname" name="fname" value="<?php if(isset($_POST['fname'])){ echo $_POST['fname'];}?>">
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
                      <option value="<?php if(isset($_POST['country'])){ echo $_POST['country'];}else{ echo $country_detail['phonecode']."*".$country_detail['name'];}?>"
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
           
            </form>
            </div>
            <div class="col-md-4">
                <div class="cust-hld-1 bg-white shadow mt-0">
                    <div class="pb-4 border-bottom">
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
                                <td class="fw-600">Source:</td>
                                <td>Statifacts</td>
                            </tr>
                        </table>
                    </div>
                    <div class="pb-3 border-bottom">
                        <table class="table buy-now-table mb-0">
                            <tr>
                                <td class="fw-600">
                                    Price
                                </td>
                                <td>
                                    USD 1550
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="row trusted-partner-img mt-5">
                    <h2 class="ttl-h4 space-bottom-1">Trusted Partner</h2>
                    <div class="col-md-4 all-border">
                        <img src="<?php echo SITEPATH;?>images/C_1.jpg" alt="partner-logo" class="img-fluid"> 
                    </div>
                    <div class="col-md-4 all-border">
                         <img src="<?php echo SITEPATH;?>images/C_2.jpg" alt="partner-logo" class="img-fluid"> 
                    </div>
                    <div class="col-md-4 all-border">
                         <img src="<?php echo SITEPATH;?>images/C_3.jpg" alt="partner-logo" class="img-fluid"> 
                    </div>
                    <div class="col-md-4 all-border">
                        <img src="<?php echo SITEPATH;?>images/C_4.jpg" alt="partner-logo" class="img-fluid"> 
                    </div>
                    <div class="col-md-4 all-border">
                         <img src="<?php echo SITEPATH;?>images/C_5.jpg" alt="partner-logo" class="img-fluid"> 
                    </div>
                    <div class="col-md-4 all-border">
                         <img src="<?php echo SITEPATH;?>images/C_6.jpg" alt="partner-logo" class="img-fluid"> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include("footer.php")?>

<script src="https://www.paypal.com/sdk/js?client-id=AWvHG4vfcsKydIgi5E1SXaz6CSVhb79BrhqRyEH8JvKGymLt7_P81DaVsoKVXy1Dl66lmUv8VufO6nkv&currency=USD"></script>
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