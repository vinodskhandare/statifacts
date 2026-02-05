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
$meta_title="Thank You - Statifacts";
$meta_keyword="Statifacts";
$meta_description="";
?>
<?php include('header.php')?>
<div class="ptb thanks-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                 <div class="row align-items-center">
                    <div class="col-md-6 p-0 d-flex">
                        <div class="p-5">
                            <!--<img src="<?php echo SITEPATH;?>images/thank-you-img.png" alt="" class="img-fluid d-block m-auto" width="300">-->
                            <div class="text-cente pb-4">
                                <h1 class="th-ttl pb-3 text-white">Thank You</h1>
                                <p class="font-16 mb-0 text-white">Thank you for registering with Statifacts! Please verify your email by clicking [here] or send mail to
                                <a href="#" class="a-link">sales@statifacts.com</a></p>
                            </div>
                            <a href="#" class="para d-block text-white">
                                <strong class="fw-bold">USA : </strong> +1 804 441 9344
                            </a>
                            <a href="#" class="para d-block pt-2 pb-2 text-white">
                                <strong class="fw-bold">APAC : </strong> +61 485 981 310 or +91 87933 22019
                            </a>
                            <a href="#" class="para d-block pt-2 pb-2 text-white">
                                <strong class="fw-bold">Europe : </strong> +44 7383 092 044
                            </a>
                            <a href="#" class="para d-block pt-2 pb-2 text-white">
                                <strong class="fw-bold">Email : </strong> sales@statifacts.com
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 p-0 d-flex">
                        <div class=" p-5  text-white">
                            <h3 class="pb-4 font-tl">
                                Benefits of Membership
                            </h3>
                            <ul class="list-unstyled">
                                <li class="para pt-4 pb-4">
                                    <img src="<?php echo SITEPATH;?>images/access-to-exclusive.webp" alt="" class="img-fluid me-2" width="35" height="35">
                                    Access to exclusive content/features.
                                </li>
                                <li class="para pt-4 pb-4">
                                    <img src="<?php echo SITEPATH;?>images/personalized-recommendations.webp" alt="" class="img-fluid me-2" width="35" height="35">
                                    Personalized recommendations.
                                </li>
                                <li class="para pt-4 pb-4">
                                    <img src="<?php echo SITEPATH;?>images/Discounts-registration.webp" alt="" class="img-fluid me-2" width="35" height="35">
                                    [Discounts, promotions, or rewards] for registered users.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="ttl-h3 txt-bl">Next Steps</h2>
                <img src="<?php echo SITEPATH;?>images/step-infographic.webp" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<div class="ptb bg-light-bl d-none">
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
<?php include('footer.php')?>