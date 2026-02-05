<?php
require_once("precedence/classes/cls-report.php");

$obj_report = new Report();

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

$page = "common"; 
$meta_title="Contact Statifacts: Connect for Data-Driven Insights and Solutions";
$meta_description="Get in touch with Statifacts for expert data-driven insights and strategies. We're here to help you turn raw data into actionable solutions for your business.";
$meta_keyword="Statifacts";
$noindex="noindex";
?>
<?php include("header.php")?>
<style>
input::-webkit-input-placeholder {
  color: #576f89;
  font-size: 14px;
}
input:-moz-placeholder { /* Firefox 18- */
  color: #576f89;
  font-size: 14px;
}
input::-moz-placeholder { /* Firefox 19+ */
  color: #576f89;
  font-size: 14px;
}
input:-ms-input-placeholder { /* IE 10+ */
  color: #576f89;
  font-size: 14px;
}
</style>
<div class="contact-banner">
    <div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb  mb-0 ">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
    <div class="space-top-bottom-2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 order-md-2">
                    <form class="request-form p-5 bg-white shadow rounded-4" novalidate method="POST" action="<?php echo SITEPATH;?>contact-us-action.php">
                          <input type="hidden" name="capsess" id="capsess" value="<?php echo $_SESSION['captcha'];?>">
                          <input type="hidden" name="form_type" id="form_type" value="Contact Us">
                          <input type="hidden" name="ip_address_country" id="ip_address_country" value="<?php echo $detected_country_name; ?>">
                          <input type="hidden" name="form_type_table" id="form_type_table" value="CONTACT-US">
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
                            <!--<label>Message<span class="text-danger">*</span></label>-->
                            <textarea rows="4" col="15" class="form-control" id="message" name="message" placeholder="Comment *" required data-error-msg="Write your message"><?php if(isset($_POST['message'])){ echo $_POST['message'];}?></textarea>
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
                            <button type="submit" class="btn common-btn">Submit</button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <h2 class="sub-ttl space-bottom-9">Connect with Us for All Your Queries </h2>
                    <p class="font-16 a-link pt-0 pb-3">
                        Get in touch with Us. We are happy to help
                    </p>
                    <div class="contact-holder">
                        <!--<img src="<?php echo SITEPATH;?>images/mail-icon.webp" alt="mail" class="img-fluid" width="30" height="30">-->
                        <div>
                            <p class="mb-0">Have any questions?</p>
                            <span>sales@statifacts.com</span>
                        </div>
                    </div>
                    <div class="contact-holder">
                        <!--<img src="<?php echo SITEPATH;?>images/location-icon.webp" alt="location" class="img-fluid" width="30" height="30">-->
                        <div>
                            <p class="mb-0">Address</p>
                            <span class='mb-2'>
                              <strong> Registered Office :</strong> Office No 707, 7th Floor, Nandan Probiz, 
Laxman Nagar, Balewadi Baner, 
Pune, MH -411045 India
                            </span><br>
                             <span>
                             <strong> Canada Address :</strong> Apt 1408 1785 Riverside Drive Ottawa, ON, K1G 3T7, Ottawa, Canada 
                            </span>
                        </div>
                    </div>
                    <div class="contact-holder">
                        <!--<img src="<?php echo SITEPATH;?>images/location-icon.webp" alt="location" class="img-fluid" width="30" height="30">-->
                        <div>
                            <p class="mb-0">Contact Us</p>
                            <span>
                              USA : +1 8044 419344<br>
                              APAC : +61 4859 81310 or +91 87933 22019<br>
                              Europe : +44 7383 092 044
                              
                            </span>
                        </div>
                    </div>
                    <div class="contact-holder">
                        <p class="mb-0 pe-3">Follow Us: </p>
                        <ul class="list-unstyled d-flex">
                            <li>
                                <a href="https://twitter.com/intent/tweet?url=https%3A%2F%2Fwww.statifacts.com%2Foutlook%2Fanti-reflective-coatings-market&amp;text=Check%20this%20out!" target="_blank" rel="nofollow">
                                    <img src="<?php echo SITEPATH;?>images/twitter-logo-1.webp" alt="Twitter" class="img-fluid" width="24" height="24">
                                </a>
                            </li>
                            <li>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fwww.statifacts.com%2Foutlook%2Fanti-reflective-coatings-market" target="_blank" rel="nofollow">
                                    <img src="<?php echo SITEPATH;?>images/facebook-logo.webp" alt="Facebook" class="img-fluid" width="24" height="24">
                                </a>
                            </li>
                            <li>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=https%3A%2F%2Fwww.statifacts.com%2Foutlook%2Fanti-reflective-coatings-market" target="_blank" rel="nofollow">
                                    <img src="<?php echo SITEPATH;?>images/linkedin-logo.webp" alt="LinkedIn" class="img-fluid" width="24" height="24">
                                </a>
                            </li>
                        </ul>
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
                <h2 class="sub-ttl space-bottom-8">Trusted by industry leaders</h2>
                <img src="https://www.statifacts.com/images/clients-logo.webp" alt="clients" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include("footer.php")?>
<style>
.captcha-code h4 {
    font-size: 3.4rem;
}
.capbox{
    height:64px;width:284px;
}
 .selbox{
    padding-bottom:0.9rem!important;
    font-size:1.3rem!important;
   
}
.invalid-feedback{
    color: #ff606e;
    font-size: 1.3rem;
    font-weight:500;
}
.error{
    color: #ff606e;
    font-size: 1.3rem;
    font-weight:500;
}
</style>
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