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

if (isset($_GET['invoice_id']) && $_GET['invoice_id'] != "") {
    $report_id = base64_decode($_GET['invoice_id']);
    $condition = "`payid` = '" . base64_decode($_GET['invoice_id']) . "'";
    $report_details = $obj_lead->getInvoiceDetails('*', $condition, '', '','', 0);
    $report_details_specific = end($report_details);
}
else {
    $report_details_specific['status'] = ""; 
    $report_details_specific['popular'] = "";
    $report_details_specific['CatId'] = "";
}
$fields = "catName,catId";
$condition = "`predr_category`.`status`='Active'";
$category_details = $obj_category->getCategoryDetails($fields, $condition, '', '','', 0);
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
                        <a href="<?php echo SITEADMIN; ?>manage-preinvoice.php" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
               
                <div class="row">
                    <div class="col-lg-10 offset-lg-1 ft-size">
                        <div class="panel panel-default">
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                <form role="form" method="POST" action="<?php echo SITEADMIN; ?>add-preinvoice-action.php" class="lead-info-form support-box-form p-0" enctype="multipart/form-data" name="report-form" id="report-form">
                                      
                                    <input type="hidden" name="update_type" id="update_type" value="<?php echo (isset($_GET['invoice_id'])) ? "edit" : "add"; ?>">
                                    <input type="hidden" name="invoice_id" id="invoice_id" value="<?php echo (isset($_GET['invoice_id'])) ? $_GET['invoice_id'] : ""; ?>">
                                    <div class="row">
                                        
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>User<span class="error">*</span></label>
                                                <select class="form-control" name="user" id="user">
                                                    <option value="">Select User</option>
                                                    <option value="Admin" <?php echo (isset($report_details_specific['user']) && $report_details_specific['user'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                                    <option value="Sandeep Shinde" <?php echo (isset($report_details_specific['user']) && $report_details_specific['user'] == 'Sandeep Shinde') ? 'selected' : ''; ?>>Sandeep Shinde</option>
                                                    <option value="Piyush Pawar" <?php echo (isset($report_details_specific['user']) && $report_details_specific['user'] == 'Piyush Pawar') ? 'selected' : ''; ?>>Piyush Pawar</option>
                                                    <option value="Ankita Dey" <?php echo (isset($report_details_specific['user']) && $report_details_specific['user'] == 'Ankita Dey') ? 'selected' : ''; ?>>Ankita Dey</option>
                                                    <option value="Prasad P" <?php echo (isset($report_details_specific['user']) && $report_details_specific['user'] == 'Prasad P') ? 'selected' : ''; ?>>Prasad P</option>
                                                    <option value="Akhilesh D" <?php echo (isset($report_details_specific['user']) && $report_details_specific['user'] == 'Akhilesh D') ? 'selected' : ''; ?>>Akhilesh D</option>

                                                </select>                                            
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Report Code <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="rcode" id="rcode" placeholder="Report Code" value="<?php echo (isset($report_details_specific['rcode'])) ? $report_details_specific['rcode'] : ""; ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Report Name <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="rname" id="rname" placeholder="Report Name" value="<?php echo (isset($report_details_specific['rname'])) ? $report_details_specific['rname'] : ""; ?>">
                                            </div>
                                        </div>
                                   
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Client Company Name : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="company" id="company" placeholder="Company" value="<?php echo (isset($report_details_specific['company'])) ? $report_details_specific['company'] : ""; ?>">
                                            </div>
                                        </div>
                                            
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Client Name : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="cname" id="cname" placeholder="Client Name" value="<?php echo (isset($report_details_specific['cname'])) ? $report_details_specific['cname'] : ""; ?>">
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
                                                <label>Phone Number : <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="phone_no" id="phone_no" placeholder="Phone No" value="<?php echo (isset($report_details_specific['phone_no'])) ? $report_details_specific['phone_no'] : ""; ?>">
                                            </div>
                                        </div>
                                         
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Address: <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="address" id="address" placeholder="Address" value="<?php echo (isset($report_details_specific['address'])) ? $report_details_specific['address'] : ""; ?>">
                                            </div>
                                        </div>
                                    
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Date of Invoice <span class="error">*</span></label>
                                                <input type="date" class="form-control" placeholder="YYYY-MM-DD" name="dateInvoice" id="dateInvoice" value="<?php echo (isset($report_details_specific['dateInvoice'])) ? $report_details_specific['dateInvoice'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="ltype" value="Single User License" checked>
                                                            Single Lic
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="ltype" value="Multi User License">
                                                            Multi Lic
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="ltype" value="Corporate License">
                                                            Corporate Lic
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="form-group col-md-1">
                                                    <label>Currency</label>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="radio">
                                                        <label>
                                                            <input name="currency" type="radio" value="USD" checked />
                                                            USD
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="radio">
                                                        <label>
                                                            <input name="currency" type="radio" value="EUR" />
                                                           Euro
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="radio">
                                                        <label>
                                                             <input name="currency" type="radio" value="INR" />
                                                             INR
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                      
                                          <div class="row">
                                             
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Amount :</label>
                                                    <input type="text" class="form-control" placeholder="Amount" name="amount" id="amount" value="<?php echo (isset($report_details_specific['amount'])) ? $report_details_specific['amount'] : ""; ?>" style="margin-left:4px">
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
                                        <div class="row">
                                            <div class="col-md-12 mt-2">
                                                <div class="text-center">
                                                    <button type="submit" class="btn s-btn col-md-4" id="btn_lead_submit" name="btn_lead_submit">Submit</button>
                                                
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