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

$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);

$page = "chartList";

$meta_title="New Registration - ".SITETITLE;
$meta_keyword="";
$meta_description="";

?>
<?php include("header.php");?>
<link rel="stylesheet" href="css/common.css">
<style>
    .error{
    padding-bottom: 7px;
    color: red;
    font-size: 13px;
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
                    <li class="breadcrumb-item active" aria-current="page">New Registration</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class=" ">
    <div class="container plr pb-4">
        <div class="row border space-top-bottom-4 p-all-4">
            <div class="col-md-8 space-right">
                <form class="request-form" novalidate method="POST" action="<?php echo SITEPATH;?>register-action.php">
                      <input type="hidden" name="capsess" id="capsess" value="<?php echo $_SESSION['captcha'];?>">
                      <input type="hidden" name="form_type" id="form_type" value="New Registration">
                      <input type="hidden" name="form_type_table" id="form_type_table" value="New Registration">
                      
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
                        <input type="text" class="form-control" required placeholder="Enter Your Name *" data-error-msg="Please enter your name" id="fname" name="fname" value="<?php if(isset($_POST['fname'])){ echo $_POST['fname'];}?>">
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
                                 ?>><?php echo $country_detail['name']." (+".$country_detail['phonecode'].")";?></option>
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
                     <div class="form-group row">
                        <div class="col-md-6">
                          <!--<label>Company<span class="text-danger">*</span></label>-->
                          <input type="text" placeholder="Company *" class="form-control" name="company" id="company" required value="<?php if(isset($_POST['company'])){ echo $_POST['company'];}?>">
                          <div class="invalid-feedback">Company field cannot be blank!</div>
                        </div>
                        <div class="col-md-6">
                          <!--<label>Designation<span class="text-danger">*</span></label>-->
                          <input type="text" placeholder="Designation *" class="form-control" name="designation" id="designation" required value="<?php if(isset($_POST['designation'])){ echo $_POST['designation'];}?>">
                          <div class="invalid-feedback">Designation field cannot be blank!</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <!--<label>Password<span class="text-danger">*</span></label>-->
                        <input type="password" class="form-control" name="password" id="password" placeholder="password *" required data-error-msg="Please enter your Password" value="<?php if(isset($_POST['password'])){ echo $_POST['password'];}?>">
                        <div class="invalid-feedback">Password field cannot be blank!</div>
                    </div>
                    
                    <div class="form-check pb-3">
                      <input class="form-check-input" type="checkbox" id="chk1">
                      <label class="form-check-label fw-normal reg-txt " for="chk1">
                        Keep up-to-date! With our daily newsletters you will never miss any trends and keep up-to-date on all current topics.
                      </label>
                    </div>
                    <div class="form-check pb-3">
                      <input class="form-check-input" type="checkbox" id="chk2">
                      <label class="form-check-label reg-txt " for="chk2">
                        I accept the <a href="<?php echo SITEPATH; ?>terms-and-conditions" target="_blank" class="text-primary fw-normal">Terms and Conditions. *</a>
                      </label>
                    </div>
                    <p class="pt-3 reg-txt">  
                        Information on when we delete personal data, the countries where we save data (e.g., US, EU, Singapore), and the companies we
                        collaborate with can be found in our <a href="<?php echo SITEPATH; ?>privacy-policy" target="_blank" class="text-primary fw-normal">privacy statement.</a>
                    </p>
                    
                    <div class="s-code d-flex">
                            <div class="code-holder me-5">
                                <span><?php echo $_SESSION['captcha'];?></span>
                            </div>
                            <input type="text" class="w-50 mb-0 form-control" name="captchatxt" id="captchatxt" placeholder="Security code" maxlength="4" required>
                            <div class="invalid-feedback">Security Code field cannot be blank!</div>
                            <div class="invalid-feedback" id="invalid-captcha" style="display:none;">Invalid Captcha!</div>
                        </div>
                    
                    <div class="text-center pt-5">
                        <button type="submit" class="btn common-btn">Create Account</button>
                    </div>
                </form>
            </div>
            <div class="col-md-4">
                <div class=" border-left">
                    <p class="para space space-bottom-9 border-bottom">Discover Data Access, Register Today</p>
                    <ul class="checklist">
                        <li class="check">Quick sign-up, instant accessc</li>
                        <li class="check">Elevate Decisions with Trusted Data </li>
                        <li class="check">Visualize Trends with Powerful Graphs</li>
                        <li class="check">Exclusive Access to Vital Stats </li>
                    </ul>
                    <div class="">
                        <h3 class="font-20 w-75 border-bottom pb-4 text-secondary">
                            <em>One Step Click, Insights Unlocked! Join the Elite Circle and Experience the Power of Data.</em>
                        </h3>
                        <!--<div class="space-top-bottom-1">-->
                        <!--    <p class="font-16 mb-0">-->
                        <!--        <strong>Christof Baron</strong> about Statifacts-->
                        <!--    </p>-->
                        <!--    <p class="small">CEO, MindShare Germany</p>-->
                        <!--</div>-->
                    </div>
                    <div class="p-4 border w-75 mt-4">
                        <p class="txt mb-0 fw-nml">
                            Don't Miss Out Our Exclusive Offerings. Sign-up Now for Instant Access to Actionable Statistics that Drive Your Business Towards Success.
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<?php include("footer.php");?>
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