<?php 
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();
$page = "chartList";

$meta_title="Statifacts";
$meta_keyword="";
$meta_description="";
?>
<?php include("header.php");?>
<link rel="stylesheet" href="css/common.css">
<div class="ptb-1 pb-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb pb-3 mb-0 border-bottom">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Report Bug</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <p class="txt-bl text-uppercase font-16 mb-0">Report a bug</p>
                <h1 class="ttl-h2 space-top-bottom-1 fw-normal">Technical support</h1>
                <p class="para">
                    Help us to improve our services for you. Please let us know if you encounter a technical issue or any other problem.
                </p>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <form class="request-form" novalidate method="POST" action="<?php echo SITEPATH;?>contact-us-action.php">
                    <div class="form-group">
                        <label>Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" required placeholder="Enter Your Name *" data-error-msg="Please enter your name" id="fname" name="fname" value="<?php if(isset($_POST['fname'])){ echo $_POST['fname'];}?>">
                        <div class="invalid-feedback">Name field cannot be blank!</div>
                    </div>
                    <div class="form-group">
                        <label>Email<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Use Corporate Email ID *" required data-error-msg="Please enter your Email" value="<?php if(isset($_POST['email'])){ echo $_POST['email'];}?>">
                        <div class="invalid-feedback">Email field cannot be blank!(Use email format)</div>
                    </div>
                    <div class="form-group">
                        <label>URL<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="https://www.statifacts.com/report *" required data-error-msg="Please enter your Email" value="<?php if(isset($_POST['email'])){ echo $_POST['email'];}?>">
                        <div class="invalid-feedback">Email field cannot be blank!(Use email format)</div>
                    </div>
                     <div class="form-group">
                        <label>ERROR TYPE<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="https://www.statifacts.com/report *" required data-error-msg="Please enter your Email" value="<?php if(isset($_POST['email'])){ echo $_POST['email'];}?>">
                        <div class="invalid-feedback">Email field cannot be blank!(Use email format)</div>
                    </div>
                    <div class="form-group">
                        <label>Message<span class="text-danger">*</span></label>
                        <textarea row="5" col="15" class="form-control" id="message" name="message" placeholder="Descibe the problem *" required data-error-msg="Write your message" rows="5"><?php if(isset($_POST['message'])){ echo $_POST['message'];}?></textarea>
                        <div class="invalid-feedback">Message field cannot be blank!</div>
                    </div>
                    <div class="s-code d-flex">
                        <div class="code-holder me-5">
                            <span></span>
                        </div>
                        <input type="text" class="w-50 mb-0 form-control" name="captchatxt" id="captchatxt" placeholder="Security code" maxlength="4" required>
                        <div class="invalid-feedback">Security Code field cannot be blank!</div>
                        <div class="invalid-feedback" id="invalid-captcha" style="display:none;">Invalid Captcha!</div>
                    </div>
                    <div class="text-center pt-5">
                        <button type="submit" class="btn common-btn">Send Feedback</button>
                    </div>
                </form>
            </div>
            <div class="col-md-4 offset-md-1">
                <div class="p-5 shadow mb-5">
                    <h4 class="font-16">Questions about your account?</h4>
                    <p class="para space-bottom-8">
                        Here you will learn everything you need to know about your account
                    </p>
                    <a href="#" class="a-link">Know More</a>
                </div>
                <p class="para space space-bottom-9 border-bottom"> Contact</p>
                <div class="author-st pt-4">
                    <img src="https://www.statifacts.com/images/author-profile.webp" alt="" class="img-fluid">
                    <div class="ps-4">
                        <h4 class="ttl-h4 mb-0">Alex</h4>
                        <p class="para">Sales Manager</p>
                        <p class="para"><a href="">alex@precedenceresearch.com</a></p>
                        <p class="para"><a href="#" class="a-link">(+44)-284841229</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include("footer.php");?>