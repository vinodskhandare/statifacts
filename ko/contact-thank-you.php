<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();
$noindex = "1";

$_SESSION['captcha']=rand(1000,9999);

$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);

$page = "common"; 
$meta_title="Statifacts";
$meta_keyword="Statifacts";
$meta_description="";
?>
<?php include("header.php")?>
<link rel="stylesheet" href="css/common.css">
<div class="ptb thanks-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center text-white">
                <h1 class="th-ttl pb-3 ">Thank You</h1>
                <p class="font-16 mb-0 space-bottom-8">Our dedicated specialists are on it! We are actively working on your request and will get back
                to you as soon as possible. We appreciate your patience as we work to enhance your experience. 
                has context menu</p>
                 <a href="#" class="para text-white">
                    <strong class="fw-bold">USA : </strong> +1 804 441 9344  <span class="pe-4 ps-4"> | </span>
                </a>
                <a href="#" class="para text-white">
                    <strong class="fw-bold">APAC : </strong> +61 485 981 310 or +91 87933 22019 <span class="pe-4 ps-4"> | </span>
                </a>
                <a href="#" class="para text-white">
                    <strong class="fw-bold">Europe : </strong> +44 7383 092 044 
                </a>
                <a href="#" class="para d-block text-center text-white">
                    <strong class="fw-bold">Email : </strong> sales@statifacts.com
                </a>
            </div>
        </div>
    </div>
</div>
<div class="ptb d-none">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <h2 class="ttl-h3 txt-bl">Book a meeting</h2>
                <p class="para">
                    The easiest way to talk with us is to book a 30 min meeting.
                </p>
                <p class="para">
                    In the meeting, we can:
                </p>
                <ol class="para">
                    <li>Give you a demo</li>
                    <li>Find best package for you</li>
                    <li>Answer other questions you might have</li>
                </ol>
                
                <div class="author-st shadow p-4 w-70 mt-5">
                    <img src="<?php echo SITEPATH;?>images/author-profile.webp" alt="" class="img-fluid" width="90" height="90">
                    <div class="ps-4">
                        <span class="font-14">
                            Asia Pacific
                        </span>
                        <h4 class="ttl-h4 mb-0 pt-3">Mr.Piyush Patil</h4>
                        <p class="para"><a href="#" class="text-dark"><strong class="fw-bold">Email : </strong>alex@precedenceresearch.com</a></p>
                        <p class="para"><a href="#" class=" text-dark"><strong class="fw-bold">Call : </strong>(+44)-284841229</a></p>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <img src="<?php echo SITEPATH;?>images/calender.webp" alt="" class="img-fluid" width="650">
            </div>
        </div>
    </div>
</div>
<?php include("footer.php")?>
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