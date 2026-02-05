<?php
require_once("classes/cls-report.php");
require_once("classes/cls-category.php");
require_once("classes/cls-leads.php");

$obj_report = new Report();
$obj_category = new Category();
$obj_lead = new Lead();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}

if (isset($_GET['id']) && $_GET['id'] != "") {
    
    $id = (int) base64_decode($_GET['id']);
    $condition = "`predr_formdetails`.`id` = $id";
  
    $report_details = $obj_lead->getLeadDetails('*', $condition, '', '','', 0);
    $report_details_specific = end($report_details);
  
}
else {
    $report_details_specific['status'] = ""; 
    $report_details_specific['popular'] = "";
    $report_details_specific['CatId'] = "";
}

?>

<?php include('header.php')?>
<?php include('sidebar-menu.php')?>
<style>
    .field-icon {
  float: right;
  margin-left: -25px;
  margin-top: -25px;
  position: relative;
  z-index: 2;
  margin-right: 0.5rem;
}
.tox-editor-header{
    z-index: auto !important;
}
.shortDescription{
    visibility:visible !important;
        font-size: .9rem !important;
}
.tox-promotion{display:none !important;}
</style>
   <div class="home-section">
        <?php include("top-bar.php"); ?>
        <section class="common-space pt-3_7">
            <!-- Page Content -->
           
         <div>
             <img src="images/Top.svg" class="img-fluid top-right-pattern">
         </div>
        <div id="page-wrapper">
            <div class="container-fluid">
                <div class="row d-flex align-items-center pb-3 light-bg">
                    <div class="col-lg-7">
                        <h5 class="page-header mb-2"><i class="fa fa-user"></i> <?php echo (isset($_GET['admin_id'])) ? "Edit" : "Add"; ?> Report</h5>
                    </div>
                    <div class="col-md-5">
                         <a href="<?php echo SITEADMIN; ?>payment-status" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
               
                <div class="row">
                    <div class="col-lg-10 offset-lg-1 ft-size">
                        <div class="panel panel-default">
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                <form role="form" method="POST" action="<?php echo SITEADMIN; ?>add-postinvoice-action.php" class="lead-info-form support-box-form p-0" enctype="multipart/form-data" name="report-form" id="report-form">
                                      
                                    <input type="hidden" name="update_type" id="update_type" value="<?php echo (isset($id)) ? "edit" : "add"; ?>">
                                    <input type="hidden" name="id" id="id" value="<?php echo (isset($id)) ? $id : ""; ?>">
                                    <div class="row">
                                        
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Report Code </label>
                                                <input type="text" class="form-control" name="report_id" id="report_id" placeholder="Report Code" value="<?php echo (isset($report_details_specific['report_id'])) ? $report_details_specific['report_id'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Report Name : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="report_name" id="report_name" placeholder="Report Name" value="<?php echo (isset($report_details_specific['report_name'])) ? $report_details_specific['report_name'] : ""; ?>">
                                            </div>
                                        </div>

                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Client Email : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="email" id="email" placeholder="Client Email" value="<?php echo (isset($report_details_specific['email'])) ? $report_details_specific['email'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Client Name : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="firstname" id="firstname" placeholder="Client Name" value="<?php echo (isset($report_details_specific['firstname'])) ? $report_details_specific['firstname'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Company Name : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="company" id="company" placeholder="Company" value="<?php echo (isset($report_details_specific['company'])) ? $report_details_specific['company'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Phone Number : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone No" value="<?php echo (isset($report_details_specific['phone'])) ? $report_details_specific['phone'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Address: <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="address" id="address" placeholder="Address" value="<?php echo (isset($report_details_specific['address'])) ? $report_details_specific['address'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Country: <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="country" id="country" placeholder="Country" value="<?php echo (isset($report_details_specific['country'])) ? $report_details_specific['country'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-9 pt-4" style="">
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="licence" value="Single User License" checked>
                                                            Single Lic
                                                        </label>
                                                         
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="licence" value="Multi User License">
                                                            Multi Lic
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="licence" value="Corporate License">
                                                            Corporate Lic
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Amount :</label>
                                                    <input type="text" class="form-control" placeholder="Amount" name="price" id="price" value="<?php echo (isset($report_details_specific['price'])) ? $report_details_specific['price'] : ""; ?>" style="margin-left:4px">
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label>Custom Label Name :</label>
                                                    <input type="text" class="form-control" name="custom_label_name" id="custom_label_name" placeholder="Label Name" value="<?php echo (isset($report_details_specific['custom_label_name'])) ? $report_details_specific['custom_label_name'] : ""; ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label>Custom Label Value :</label>
                                                    <input type="text" class="form-control" name="custom_label_value" id="custom_label_value" placeholder="Label Value" value="<?php echo (isset($report_details_specific['custom_label_value'])) ? $report_details_specific['custom_label_value'] : ""; ?>">
                                                </div>
                                            </div>
                                      </div>
                                       <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Transaction Status : <span class="error">*</span></label>
                                                <select class="form-control" name="payment_status" id="payment_status">
                                                    <option value="COMPLETED" <?php echo (isset($report_details_specific['payment_status']) && $report_details_specific['payment_status'] == 'COMPLETED') ? 'selected' : ''; ?>>COMPLETED</option>
                                                    <option value="Pending" <?php echo (isset($report_details_specific['payment_status']) && $report_details_specific['payment_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mt-2">
                                                <div class="text-center">
                                                    <button type="submit" class="btn s-btn col-md-4" id="btn_lead_submit" name="btn_lead_submit">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                  
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <img src="images/Bottom.svg" class="img-fluid bottom-left-pattern">
        </div>
       </section>
   </div>
   
<?php include("footer.php"); ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" ></script>
<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>

<script src="https://code.jquery.com/jquery-latest.min.js"></script>

<script>
    $(document).ready(function () {
        $('#dateInvoice').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    });
</script>

</body>
</html>