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
<style>
    @media (min-width: 1021px) {
    .rbALo.TRB3p {
        color: #212121;
        font-size: 28px;
        padding: 35px 0;
        display:none!important;
    }
}
.K78CQ{display:none!important;}
</style>
<div class=" space-top-bottom-2 ">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                 <div class="row">
                    <div class="col-md-6 p-0 d-flex">
                        <div class="shadow p-5 bg-white">
                            <div class="text-center pb-4">
                                <h1 class="th-ttl txt-bl">Thank You</h1>
                                <p class="font-16 mb-0">We are actively working on your request and will get back
                                to you as soon as possible.</p>
                            </div>
                            <img src="<?php echo SITEPATH;?>images/thank-you-img.png" alt="" class="img-fluid d-block m-auto pb-5" width="300">
                            <a href="tel:+1 804 441 9344" class="para d-block text-dark">
                                <strong class="fw-bold">USA : </strong> +1 804 441 9344
                            </a>
                            <a href="tel:+61 485 981 310" class="para d-block pt-2 pb-2 text-dark">
                                <strong class="fw-bold">APAC : </strong> +61 485 981 310 or +91 87933 22019
                            </a>
                            <a href="tel:+44 7383 092 044" class="para d-block pt-2 pb-2 text-dark">
                                <strong class="fw-bold">Europe : </strong> +44 7383 092 044
                            </a>
                            <a href="mailto:sales@statifacts.com" class="para d-block pt-2 pb-2 text-dark">
                                <strong class="fw-bold">Email : </strong> sales@statifacts.com
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 p-0 d-flex">
                        <div class="shadow p-5 dark-bl text-white">
                            <h3 class="space-bottom-8 font-tl">
                                What's the next step?
                            </h3>
                            <div class="steps-container">
                                
                                <div class="step">
                                    <div class="step-icon">
                                        <img src="<?php echo SITEPATH;?>images/icon-1.webp" alt="" class="img-fluid" width="30" height="30">
                                    </div>
                                    <div class="step-content">
                                        <p class="step-title">Drafting sample pages based on your requirements</p>
                                        <!--<p class="step-description">We'll create a preliminary version of the pages, ensuring they align with the specifications -->
                                        <!--provided.</p>-->
                                    </div>
                                    <div class="dotted-line"></div>
                                </div>

                                <div class="step">
                                    <div class="step-icon">
                                        <img src="<?php echo SITEPATH;?>images/icon-2.webp" alt="" class="img-fluid" width="30" height="30">
                                    </div>
                                    <div class="step-content">
                                        <p class="step-title">Our team will call you with research analysts</p>
                                        <!--<p class="step-description">A dedicated team member, along with our research analysts, will reach out to discuss your project -->
                                        <!--in depth.</p>-->
                                    </div>
                                    <div class="dotted-line"></div>
                                </div>
                        
                                <div class="step">
                                    <div class="step-icon">
                                        <img src="<?php echo SITEPATH;?>images/icon-3.webp" alt="" class="img-fluid" width="30" height="30">
                                    </div>
                                    <div class="step-content">
                                        <p class="step-title">To get a better understanding of your requirements</p>
                                        <!--<p class="step-description">This call will help clarify your specific needs, ensuring we tailor our solutions to meet your-->
                                        <!--expectations accurately.</p>-->
                                    </div>
                                    <div class="dotted-line"></div>
                                </div>
                        
                                <div class="step">
                                    <div class="step-icon">
                                        <img src="<?php echo SITEPATH;?>images/icon-4.webp" alt="" class="img-fluid" width="30" height="30">
                                    </div>
                                    <div class="step-content">
                                        <p class="step-title">Visualization will take approximately 25-30 minutes</p>
                                        <!--<p class="step-description">This process includes designing and organizing content to give you a clear visual representation of -->
                                        <!--the final output.</p>-->
                                    </div>
                                    <div class="dotted-line"></div>
                                </div>
                        
                                <div class="step">
                                    <div class="step-icon">
                                        <img src="<?php echo SITEPATH;?>images/icon-5.webp" alt="" class="img-fluid" width="30" height="30">
                                        ️</div>
                                    <div class="step-content">
                                        <p class="step-title">Samples will be sent via email</p>
                                        <!--<p class="step-description">Once completed, the draft pages will be shared with you via email for review and feedback.</p>-->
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
<style>
    .VDHlh ul{ display:none !important;}
</style>
<div class="ptb bg-light-bl pb-0">
    <div class="container-flued">
        <div class="row">
              <iframe src="https://outlook.office365.com/owa/calendar/Statifacts@precedenceresearch.com/bookings/" style="border:0px #ffffff none;" name="myiFrame" scrolling="no" frameborder="1" marginheight="0px" marginwidth="0px" height="1500px" width="600px" allowfullscreen></iframe>
        </div>
    </div>
</div>
<?php include('footer.php')?>