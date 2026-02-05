<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");
require_once("precedence/classes/cls-leads.php");

$obj_lead = new Lead();
$obj_report = new Report();
$obj_category = new Category();
$noindex = "1";

$_SESSION['captcha']=rand(1000,9999);

$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);

$fields="*";
$condition="`predr_formdetails`.`transaction_id`='".$_GET['transaction_id']."'";
$lead_details=$obj_lead->getLeadDetails($fields,$condition,'','',0);
$lead_details = end($lead_details);

$fieldss="`report_id`,`meta_title`";
$conditions="`report_id`=".$lead_details['report_id']."";
$lead_detailss=$obj_report->getReportDetails($fieldss,$conditions,'','',0);
$lead_detailss = end($lead_detailss);

$page = "common"; 
$meta_title="Thank You - Statifacts";
$meta_keyword="Statifacts";
$meta_description="";
?>
<?php include('header.php')?>
<div class="space-top-bottom-2">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <!--<div class="shadow p-5 mb-5 text-center bg-white rounded-5">-->
                <!--    <h1 class="th-ttl pb-3 txt-bl">Thank You</h1>-->
                <!--    <p class="font-20 text-uppercase">for reaching out! Here’s what you need to know</p>-->
                <!--</div>-->
                 <div class="row align-items-center">
                    <div class="col-md-6">
                        <img src="<?php echo SITEPATH;?>images/payment-illustration.webp" alt="" class="img-fluid"> 
                    </div>
                    <div class="col-md-6">
                        <p class="para space-bottom-7">
                            Your Payment has been Successfully Processed. Thank you for
                            choosing Statifacts! We appreciate your trust in us and hope
                            you’re satisfied with your purchase.
                        </p>
                        <p class="ttl-up space-bottom-8"><strong class="fw-bold">Transaction Details:</strong></p>
                        <p class="para pb-3">
                            <strong class="fw-bold">Transaction ID:</strong> <?php echo $lead_details['transaction_id']; ?>
                        </p>
                        <p class="para pb-3">
                            <strong class="fw-bold">Payment Amount:</strong> USD <?php echo $lead_details['price']; ?>
                        </p>
                        <p class="para pb-3">
                            <strong class="fw-bold">Date & Time:</strong> <?php echo $lead_details['createddate']; ?>
                        </p>
                        <?php if($lead_details['formname']=="Buy Now"){ ?>
                            <p class="para pb-3">
                                <strong class="fw-bold">Product/Service Purchased:</strong> <?php echo $lead_detailss['meta_title']; ?>
                            </p>
                        <?php }else if($lead_details['formname']=="Annual Subscription"){ ?>
                            <p class="para pb-3">
                                <strong class="fw-bold">Product/Service Purchased:</strong> <?php echo $lead_details['formname'].' - '.$lead_details['subscription_type']; ?>
                            </p>
                        <?php } ?>    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--<div class="ptb ">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-md-12">-->
<!--                <h2 class="ttl-h3 w-50 space-bottom-7">Hello,-->
<!--                You are one step closer to-->
<!--                build your perfect company</h2>-->
<!--                <img src="<?php echo SITEPATH;?>images/thank-you-infographic.svg" alt="" class="img-fluid">-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 txt-bl space-bottom-8">Need Help or Have Questions?</h2>
                <p class="para text-center space-bottom-8">
                    If you have any concerns or need further assistance, please do not hesitate to reach out to us.
                    Our support team is here to assist you.
                </p>
                <a href="tel:+1 804 441 9344" class="para text-dark">
                    <strong class="fw-bold">USA : </strong> +1 804 441 9344   <span class="pe-4 ps-4"> | </span>
                </a>
                <a href="tel:+61 485 981 310" class="para text-dark">
                    <strong class="fw-bold">APAC : </strong> +61 485 981 310 or +91 87933 22019 <span class="pe-4 ps-4"> | </span>
                </a>
                <a href="tel:+44 7383 092 044" class="para text-dark">
                    <strong class="fw-bold">Europe : </strong> +44 7383 092 044 
                </a>
                <a href="mailto:sales@statifacts.com" class="para d-block text-center text-dark">
                    <strong class="fw-bold">Email : </strong> sales@statifacts.com
                </a>
            </div>
        </div>
    </div>
</div>
<?php include('footer.php')?>