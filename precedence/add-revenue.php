<?php
require_once("classes/cls-report.php");
require_once("classes/cls-sample.php");

$obj_report = new Report();
$obj_sample = new Sample();


if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
}

$report_id = $_GET['report_id'];

$condition="`report_id`='".base64_decode($report_id)."'";
$fields = "report_id,reportSubject";
$report_details = $obj_report->getReportDetails($fields, $condition, '', '', 0);
$report_detail=end($report_details);

$condition="`report_id`='".base64_decode($report_id)."'";
$fields = "report_id,segmentTitle,segmentId";
$report_details2 = $obj_sample->getSegmentSingleDetails($fields, $condition, '', '', 0);


$condition_company="`report_id`='".base64_decode($report_id)."'";
$field = "*";
$companyData = $obj_sample->getCompanies($field, $condition_company, '', '', 0);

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
.error{ color:red;}
.seg {
    color: #11238d !important;
}
.datah2{
    font-size: 16px;
    color: #2070f0;
}
.datah{    font-size: 18px;
    color: #9500e6;}
.subseg{font-size: 14px;}    
td{
        border-style:none;
    }
    tbody{
        border: 1px solid grey;
    }
    .btn_remove{
        float:right;
        line-height:1.0rem;
    }
    .RegionalData{
            background: #f4f8ff;
            padding: 1.5rem;
        }
    .SegmentalData{
        background: #fff9f8;
            padding: 1.5rem;
    }    
    .GlobalData{
        background: #f4f8ff;
            padding: 1.5rem;
    }

</style>

   <div class="home-section">
        <?php include("top-bar.php"); ?>
        <section class="common-space pt-3_7">
            <!-- Page Content -->
           
         <!--<div>-->
         <!--    <img src="images/Top.svg" class="img-fluid top-right-pattern">-->
         <!--</div>-->
        <div id="page-wrapper">
            <div class="container-fluid">
                <div class="row d-flex align-items-center pb-3 light-bg">
                    <div class="col-lg-7">
                        <h5 class="page-header mb-2"><i class="fa fa-user"></i> Add Revenue Value </h5>
                    </div>
                    <div class="col-md-5">
                         <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="page-header mb-2 text-center"><?php echo $report_detail['reportSubject']; ?></h5>
                    </div>
                </div>
                
                <!-- /.row -->
             <div class="row">
                    <div class="col-lg-10 offset-lg-1 ft-size">
                        <div class="panel panel-default">
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                <form role="form" method="POST" action="" class="lead-info-form support-box-form p-0" enctype="multipart/form-data" name="report-form" id="report-form">
                                    
                                    <!-- Hidden fields -->
                                    <input type="hidden" name="update_type" id="update_type" value="<?php echo (isset($_GET['report_id'])) ? "edit" : "add"; ?>">
                                    <input type="hidden" name="report_id" id="report_id" value="<?php echo (isset($_GET['report_id'])) ? base64_decode($_GET['report_id']) : ""; ?>">
                                    
                                    <!-- Global Section -->
                                    <h5 class="pb-2 datah d-none">Global</h5>  
                                    <div class="GlobalData d-none">     
                                        <div class="table-responsive">
                                            <table class="table table-qtype" id="dynamic_field">  
                                                <tbody style="border: 1px solid #e0e0e0 !important;">
                                                    <?php $i = 0; foreach ($report_details2 as $segm) { 
                                                        $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                        $fields = "segmentId,subsegmentTitle,revenue_trend,revenue_value";
                                                        $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                    ?>
                                                        <tr>  
                                                            <td colspan="2">
                                                                <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                            </td>
                                                            <td style="width:60%">
                                                                <input type="hidden" class="form-control" name="segmentId_<?php echo $segm['segmentId'] ?>" value="<?php echo $segm['segmentId'] ?>">
                                                                <input type="text" class="form-control" name="segmentValue_<?php echo $segm['segmentId'] ?>" placeholder="Value : 2024, 2025, ... , 2034">
                                                            </td>
                                                        </tr> 
                                                    <?php $i++; } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <!-- Revenue Section -->
                                    <h5 class="pb-2 mt-3 datah">Revenue</h5> 
                                   
                
                                    <div class="SegmentalData">
                                         <div class="pb-2 mt-3 form-group">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="radio_unit" id="million" value="Million" checked>
                                            <label class="form-check-label" for="million">Million</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="radio_unit" id="billion" value="Billion">
                                            <label class="form-check-label" for="billion">Billion</label>
                                        </div>
                                    </div>
                                        <div class="table-responsive pt-1">
                                            <table class="table table-qtype" id="dynamic_field">  
                                                <tbody style="border: 1px solid #e0e0e0 !important;">
                                                    <?php 
                                                    $j = 1; 
                                                    foreach ($report_details2 as $segm) { 
                                                        $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                        $fields = "*";
                                                        $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                
                                                        $fields_revenue = "*";
                                                        $condition_revenue = "`predr_revenue_desc`.`report_id` = '" . base64_decode($report_id) . "'";
                                                        $titless = $obj_sample->getRevenueDesc($fields_revenue, $condition_revenue, '', '', 0);
                                                        $titlessa = end($titless);
                
                                                        $subject = $report_detail['reportSubject'];
                                                        $marketPos = strpos($subject, 'Market');
                                                        $subjectTillMarket = ($marketPos !== false) 
                                                            ? substr($subject, 0, $marketPos + strlen('Market')) 
                                                            : $subject;
                                                    ?>
                                                        <!-- Segment Title -->
                                                        <tr>
                                                            <td colspan="2">
                                                                <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                            </td>
                                                        </tr>
                
                                                        <!-- Revenue Title -->
                                                        <div class="form-group">
                                                            <label>Revenue Title <?php echo $j; ?></label>
                                                            <input type="text" class="form-control" name="revenue_title_<?php echo $j; ?>" placeholder="Revenue Title" value="<?php echo $subjectTillMarket.' Revenue, '.$segm['segmentTitle']; ?>">
                                                        </div>
                
                                                        <!-- Subsegments -->
                                                        <?php if (!empty($report_details3)) { ?>
                                                            <?php foreach ($report_details3 as $subs) { ?>
                                                                <tr class="pb-4">  
                                                                    <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                    <td style="width:60%">
                                                                        <input type="hidden" name="subsegmentId_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" value="<?php echo $subs['id']; ?>">
                                                                        <input type="text" class="form-control" name="revenue_value_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" value="<?php echo !empty($subs['revenue_value']) ? $subs['revenue_value'] : ''; ?>" placeholder="Value : 2024, 2025, ... , 2034">
                                                                    </td>
                                                                </tr> 
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <tr>
                                                                <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                            </tr>
                                                        <?php } ?>
                                                    <?php $j++; } ?>
                                                </tbody>
                                            </table>
                                            
                                            <!-- Revenue Note -->
                                            <div class="form-group">
                                                <label>Revenue Note</label>
                                                <textarea rows="4" class="form-control tinytextarea" name="revenue_note" id="revenue_note" placeholder="Revenue Note"><?php echo !empty($titlessa['revenue_description']) ? $titlessa['revenue_description'] : ''; ?></textarea>
                                            </div>    
                                        </div>
                                    </div>
                                    
                                    <!-- Revenue Trend Section -->
                                    <h5 class="pb-2 mt-3 datah">Revenue Trend</h5> 
                                    <div class="SegmentalData">
                                        <div class="table-responsive pt-1">
                                            <table class="table table-qtype" id="dynamic_field">  
                                                <tbody style="border: 1px solid #e0e0e0 !important;">
                                                    <div class="form-group">
                                                        <label>Revenue Trend Title</label>
                                                        <input type="text" class="form-control" name="revenue_trend_title" id="revenue_trend_title" placeholder="Revenue Trend Title" value="<?php echo !empty($titlessa['revenue_trend_title']) ? $titlessa['revenue_trend_title'] : ''; ?>">
                                                    </div>  
                
                                                    <?php 
                                                    $j = 1; 
                                                    foreach ($report_details2 as $segm) { 
                                                        $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                        $fields = "id,segmentId,subsegmentTitle,revenue_trend,revenue_value";
                                                        $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                
                                                        $fields_revenue = "*";
                                                        $condition_revenue = "`predr_revenue_desc`.`report_id` = '" . base64_decode($report_id) . "'";
                                                        $titless = $obj_sample->getRevenueDesc($fields_revenue, $condition_revenue, '', '', 0);
                                                        $titlessa = end($titless);
                                                    ?>
                                                        <!-- Segment Title -->
                                                        <tr>
                                                            <td colspan="2">
                                                                <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                            </td>
                                                        </tr>
                
                                                        <!-- Subsegments -->
                                                        <?php if (!empty($report_details3)) { ?>
                                                            <?php foreach ($report_details3 as $subs) { ?>
                                                                <tr class="pb-4">  
                                                                    <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                    <td style="width:60%">
                                                                        <input type="hidden" name="subsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                        <input type="text" class="form-control" name="revenue_trend_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" value="<?php echo !empty($subs['revenue_trend']) ? $subs['revenue_trend'] : ''; ?>" placeholder="Value : 2024, 2025, ... , 2034">
                                                                    </td>
                                                                </tr> 
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <tr>
                                                                <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                            </tr>
                                                        <?php } ?>
                                                    <?php $j++; } ?>
                                                </tbody>
                                            </table>
                
                                            <!-- Revenue Trend Note -->
                                            <div class="form-group">
                                                <label>Revenue Trend Note</label>
                                                <textarea rows="2" class="form-control tinytextarea" name="revenue_trend_note" id="revenue_trend_note" placeholder="Revenue Trend Note"><?php echo !empty($titlessa['revenue_trend_description']) ? $titlessa['revenue_trend_description'] : ''; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Company Section -->
                                    <div class="mb-2 company-group d-none">
                                        <label>Table Title</label>
                                        <input type="text" class="form-control" name="table_title" id="table_title" placeholder="Table Title" value="<?php echo !empty($titlessa['table_title']) ? $titlessa['table_title'] : ''; ?>">
                                    </div>
                                    
                                    <div class="mb-2 company-group">
                                        <label>Company Title</label>
                                        <input type="text" class="form-control" name="pie_title" id="pie_title" placeholder="Company Title" value="<?php echo !empty($titlessa['company_title']) ? $titlessa['company_title'] : ''; ?>">
                                    </div>
                
                                    <div id="companyFields">
                                        <label>Companies</label>
                                        <input type="hidden" name="removed_company_ids" id="removedCompanyIds">
                                        <?php if (!empty($companyData)) { ?>
                                            <?php foreach ($companyData as $index => $company) { ?>
                                                <div class="mb-2 company-group d-flex align-items-center">
                                                    <input type="hidden" name="company_id[]" value="<?php echo $company['id']; ?>">
                                                    <input type="text" name="company_title[]" value="<?php echo htmlspecialchars($company['company_title']); ?>" placeholder="Company Title" class="form-control w-25 me-2">
                                                    <?php if ($index === 0) { ?>
                                                        <button type="button" onclick="addCompanyField()" style="cursor:pointer;background:#b464df;color:white;border:white;">+</button>
                                                    <?php } else { ?>
                                                        <button type="button" onclick="removeCompanyField(this)" style="cursor:pointer;background:#b464df;color:white;border:white;">×</button>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <div class="mb-2 company-group d-flex align-items-center">
                                                <input type="text" name="company_title[]" placeholder="Company Title" class="form-control w-25 me-2">
                                                <button type="button" onclick="addCompanyField()" style="cursor:pointer;background:#b464df;color:white;border:white;">+</button>
                                            </div>
                                        <?php } ?>
                                    </div>
                
                                    <!-- Submit -->
                                    <div class="row">
                                        <div class="col-md-12 mt-2">
                                            <div class="text-center">
                                                <div id="loader1" style="text-align:center;display:none;">
                                                    <img src="<?php echo SITEADMIN;?>images/loading.gif" height="30px" width="30px">
                                                </div>
                                                <button type="submit" class="btn s-btn col-md-4" id="btn_segment_submit" name="btn_segment_submit">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
       <div>
             <img src="images/Bottom.svg" class="img-fluid bottom-left-pattern">
         </div>
       </section>
   </div>

   
 <?php include("footer.php"); ?>
    <script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
 <script>
$(document).ready(function () {
    $('#btn_segment_submit').click(function(e){
        e.preventDefault();
        
        var formData = new FormData($('#report-form')[0]);

        $.ajax({
            type: 'POST',
            url: '<?php echo SITEADMIN; ?>add-revenue-action.php', 
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            beforeSend: function(){
                $("#loader1").show();
                $("#btn_segment_submit").attr("disabled", true);
            },
            success: function(data) { 
                console.log(data);
                if (data.status === 'success') {
                    // Optional: show success alert before redirecting
                    swal({
                        title: 'Success!',
                        text: 'Data inserted successfully',
                        icon: 'success',
                        button: 'OK',
                    }).then(function () {
                        // window.location.href = 'manage-report.php';
                    });
                } else {
                    // Handle unexpected response
                    console.error('Unexpected response:', data);
                }

                $("#loader1").hide();
                $("#btn_segment_submit").attr("disabled", false);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Error:', textStatus, errorThrown);
                $("#loader1").hide();
                $("#btn_segment_submit").attr("disabled", false);
            }
        });
    });
});
</script>

<script>
    function addCompanyField() {
        const container = document.getElementById("companyFields");

        const div = document.createElement("div");
        div.className = "mb-2 company-group d-flex align-items-center";
        div.innerHTML = `
            <input type="text" name="company_title[]" placeholder="Company Title" class="form-control w-25 me-2">
            <button type="button" style="cursor:pointer;background: #b464df;color: white;border: white;" onclick="removeCompanyField(this)">×</button>
        `;
        container.appendChild(div);
    }
 function removeCompanyField(button) {
        const parentDiv = button.closest('.company-group');

        // Check if this row has a hidden input for company_id
        const companyIdInput = parentDiv.querySelector('input[name="company_id[]"]');
        if (companyIdInput) {
            const removedId = companyIdInput.value;
            let removedIdsField = document.getElementById('removedCompanyIds');
            let currentValue = removedIdsField.value;

            // Append the removed ID to the list (comma-separated)
            removedIdsField.value = currentValue ? currentValue + ',' + removedId : removedId;
        }

        // Remove the row
        parentDiv.remove();
    }


</script>