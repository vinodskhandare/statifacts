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
                        <h5 class="page-header mb-2"><i class="fa fa-user"></i> Add Value for Global Report</h5>
                    </div>
                    <div class="col-md-5">
                         <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="page-header mb-2 text-center"><?php echo $report_detail['reportSubject']; ?></h5>
                    </div>
                </div>
                
               <!--<div class="row">-->
                   
               <!--    <div class="col-lg-8 ft-size">-->
               <!--    </div>   -->
               <!--     <div class="col-lg-3">-->
               <!--         <a href="<?php echo SITEADMIN; ?>add-report-regional-segment.php?report_id=<?php echo base64_encode($report_detail['report_id']); ?>" target="_blank"> -->
               <!--             <h5 class="page-header mb-1 text-end pt-3" style="color: #0200ff;">-->
               <!--                Add Regional Value-->
               <!--             </h5> -->
               <!--         </a>-->
               <!--     </div>-->
               <!--     <div class="col-lg-1 ft-size">-->
               <!--    </div> -->
               <!-- </div>    -->
                
                <!-- /.row -->
             <div class="row">
                    <div class="col-lg-10 offset-lg-1 ft-size">
                        <div class="panel panel-default">
                          <!--  <div class="panel-heading">
                                General User Form
                            </div>-->
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                <!-- /.panel-heading -->
                                <form role="form" method="POST" action="" class="lead-info-form support-box-form p-0" enctype="multipart/form-data" name="report-form" id="report-form">
                                        <!-- hidden fields -->
                                        <input type="hidden" name="update_type" id="update_type" value="<?php echo (isset($_GET['report_id'])) ? "edit" : "add"; ?>">
                                        <input type="hidden" name="report_id" id="report_id" value="<?php echo (isset($_GET['report_id'])) ? base64_decode($_GET['report_id']) : ""; ?>">
                                        <div class="row">
                                            
                                        <!-- / hidden fields -->
                                        
                                         <h5 class="pb-2 datah">Global</h5>  
                                    <div class="GlobalData">     
                                        <div class="table-responsive" >
                                            <table class="table table-qtype" id="dynamic_field">  
                                                <tbody style="    border: 1px solid #e0e0e0 !important;">
                                                    <?php $i = 0; foreach ($report_details2 as $segm) {
                                                        // Define condition and fetch subsegments
                                                        $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                        $fields = "segmentId,subsegmentTitle";
                                                        $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                    ?>
                                                        <!-- Display Segment Title -->
                                    
                                                    <tr class="">  
                                                        <td colspan="2">
                                                            <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                        </td>
                                                        <td style="width:60%">
                                                            <input type="hidden" class="form-control" name="segmentId_<?php echo $segm['segmentId'] ?>" value="<?php echo $segm['segmentId'] ?>">
                                                            <input type="text" class="form-control" name="segmentValue_<?php echo $segm['segmentId'] ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                        </td>
                                                    </tr> 
                                          
                                                <?php $i++; } ?>
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                       
                                     <h5 class="pb-2  mt-3 datah">Segments</h5> 
                                     <div class="SegmentalData">
                                           <div class="table-responsive pt-1">
                                                <table class="table table-qtype" id="dynamic_field">  
                                                    <tbody style="    border: 1px solid #e0e0e0 !important;">
                                                        <?php $j = 0; foreach ($report_details2 as $segm) { 
                                                            
                                                            $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                            $fields = "id,segmentId,subsegmentTitle";
                                                            $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                            
                                                    
                                                        ?>
                                                            <!-- Display Segment Title -->
                                                            <tr>
                                                                <td colspan="2">
                                                                    <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                                </td>
                                                            </tr>
                                            
                                                            <!-- Display Subsegments under the Segment -->
                                                            <?php if (!empty($report_details3)) { ?>
                                                                <?php foreach ($report_details3 as $subs) { ?>
                                                                    <tr class="pb-4">  
                                                                        <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                        <td style="width:60%">
                                                                            <input type="hidden" class="form-control" name="subsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                            <input type="text" class="form-control" name="subsegmentValue_<?php echo $subs['segmentId']; ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                                        </td>
                                                                    </tr> 
                                                                <?php } ?>
                                                            <?php } else { ?>
                                                                <!-- No Subsegments -->
                                                                <tr>
                                                                    <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                                </tr>
                                                            <?php } ?>
                                                        <?php $j++; } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                    </div>        
                                    
                                    <h5 class="pb-2 mt-3 datah">Regional Data</h5>
                                    <div class="RegionalData">
                                        <div class="table-responsive" >
                                            <h5 class="pb-2 datah2">North America</h5>  
                                            <table class="table table-qtype" id="dynamic_field">  
                                            <tbody style="border: 1px solid #e0e0e0 !important;">
                                                <?php $j = 0; foreach ($report_details2 as $segm) { 
                                                    // Define condition and fetch subsegments
                                                    $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                    $fields = "id,segmentId,subsegmentTitle";
                                                    $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                ?>
                                                    <!-- Display Segment Title -->
                                                    <tr>
                                                        <td colspan="2">
                                                            <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                        </td>
                                                    </tr>
                                    
                                                    <!-- Display Subsegments under the Segment -->
                                                    <?php if (!empty($report_details3)) { ?>
                                                        <?php foreach ($report_details3 as $subs) { ?>
                                                            <tr class="pb-4">  
                                                                <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                <td style="width:60%">
                                                                    <input type="hidden" class="form-control" name="region_title_1" value="NA">
                                                                    <input type="hidden" class="form-control" name="regionsubsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                    <input type="text" class="form-control" name="regionsubsegmentValue_1_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                                </td>
                                                            </tr> 
                                                        <?php } ?>
                                                    <?php } else { ?>
                                                        <!-- No Subsegments -->
                                                        <tr>
                                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                        </tr>
                                                    <?php } ?>
                                                <?php $j++; } ?>
                                            </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="table-responsive mt-3" >
                                            <h5 class="pb-2 datah2">Europe</h5>  
                                            <table class="table table-qtype" id="dynamic_field">  
                                            <tbody style="border: 1px solid #e0e0e0 !important;">
                                                <?php $j = 0; foreach ($report_details2 as $segm) { 
                                                    // Define condition and fetch subsegments
                                                    $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                    $fields = "id,segmentId,subsegmentTitle";
                                                    $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                ?>
                                                    <!-- Display Segment Title -->
                                                    <tr>
                                                        <td colspan="2">
                                                            <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                        </td>
                                                    </tr>
                                    
                                                    <!-- Display Subsegments under the Segment -->
                                                    <?php if (!empty($report_details3)) { ?>
                                                        <?php foreach ($report_details3 as $subs) { ?>
                                                            <tr class="pb-4">  
                                                                <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                <td style="width:60%">
                                                                     <input type="hidden" class="form-control" name="region_title_2" value="EU">
                                                                   <input type="hidden" class="form-control" name="regionsubsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                    <input type="text" class="form-control" name="regionsubsegmentValue_2_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                                </td>
                                                            </tr> 
                                                        <?php } ?>
                                                    <?php } else { ?>
                                                        <!-- No Subsegments -->
                                                        <tr>
                                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                        </tr>
                                                    <?php } ?>
                                                <?php $j++; } ?>
                                            </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="table-responsive mt-3" >
                                            <h5 class="pb-2 datah2">Asia Pacific</h5>  
                                            <table class="table table-qtype" id="dynamic_field">  
                                            <tbody style="border: 1px solid #e0e0e0 !important;">
                                                <?php $j = 0; foreach ($report_details2 as $segm) { 
                                                    // Define condition and fetch subsegments
                                                    $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                    $fields = "id,segmentId,subsegmentTitle";
                                                    $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                ?>
                                                    <!-- Display Segment Title -->
                                                    <tr>
                                                        <td colspan="2">
                                                            <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                        </td>
                                                    </tr>
                                    
                                                    <!-- Display Subsegments under the Segment -->
                                                    <?php if (!empty($report_details3)) { ?>
                                                        <?php foreach ($report_details3 as $subs) { ?>
                                                            <tr class="pb-4">  
                                                                <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                <td style="width:60%">
                                                                     <input type="hidden" class="form-control" name="region_title_3" value="Apac">
                                                                  <input type="hidden" class="form-control" name="regionsubsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                    <input type="text" class="form-control" name="regionsubsegmentValue_3_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                                </td>
                                                            </tr> 
                                                        <?php } ?>
                                                    <?php } else { ?>
                                                        <!-- No Subsegments -->
                                                        <tr>
                                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                        </tr>
                                                    <?php } ?>
                                                <?php $j++; } ?>
                                            </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="table-responsive mt-3" >
                                            <h5 class="pb-2 datah2">Latin America</h5>  
                                            <table class="table table-qtype" id="dynamic_field">  
                                            <tbody style="border: 1px solid #e0e0e0 !important;">
                                                <?php $j = 0; foreach ($report_details2 as $segm) { 
                                                    // Define condition and fetch subsegments
                                                    $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                    $fields = "id,segmentId,subsegmentTitle";
                                                    $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                ?>
                                                    <!-- Display Segment Title -->
                                                    <tr>
                                                        <td colspan="2">
                                                            <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                        </td>
                                                    </tr>
                                    
                                                    <!-- Display Subsegments under the Segment -->
                                                    <?php if (!empty($report_details3)) { ?>
                                                        <?php foreach ($report_details3 as $subs) { ?>
                                                            <tr class="pb-4">  
                                                                <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                <td style="width:60%">
                                                                    <input type="hidden" class="form-control" name="region_title_4" value="LA">
                                                                   <input type="hidden" class="form-control" name="regionsubsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                    <input type="text" class="form-control" name="regionsubsegmentValue_4_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                                </td>
                                                            </tr> 
                                                        <?php } ?>
                                                    <?php } else { ?>
                                                        <!-- No Subsegments -->
                                                        <tr>
                                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                        </tr>
                                                    <?php } ?>
                                                <?php $j++; } ?>
                                            </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="table-responsive mt-3" >
                                            <h5 class="pb-2 datah2">Middle-East Africa</h5>  
                                            <table class="table table-qtype" id="dynamic_field">  
                                            <tbody style="border: 1px solid #e0e0e0 !important;">
                                                <?php $j = 0; foreach ($report_details2 as $segm) { 
                                                    // Define condition and fetch subsegments
                                                    $condition = "`segmentId`='" . $segm['segmentId'] . "'";
                                                    $fields = "id,segmentId,subsegmentTitle";
                                                    $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
                                                ?>
                                                    <!-- Display Segment Title -->
                                                    <tr>
                                                        <td colspan="2">
                                                            <label class="seg"><strong><?php echo $segm['segmentTitle']; ?></strong></label><span class="error">*</span>
                                                        </td>
                                                    </tr>
                                    
                                                    <!-- Display Subsegments under the Segment -->
                                                    <?php if (!empty($report_details3)) { ?>
                                                        <?php foreach ($report_details3 as $subs) { ?>
                                                            <tr class="pb-4">  
                                                                <td class="subseg" style="width:40%">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $subs['subsegmentTitle']; ?></td>
                                                                <td style="width:60%">
                                                                    <input type="hidden" class="form-control" name="region_title_5" value="MEA">
                                                                   <input type="hidden" class="form-control" name="regionsubsegmentId_<?php echo $subs['segmentId']; ?>" value="<?php echo $subs['id']; ?>">
                                                                    <input type="text" class="form-control" name="regionsubsegmentValue_5_<?php echo $subs['segmentId']; ?>_<?php echo $subs['id']; ?>" placeholder="Value : 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034">
                                                                </td>
                                                            </tr> 
                                                        <?php } ?>
                                                    <?php } else { ?>
                                                        <!-- No Subsegments -->
                                                        <tr>
                                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;<em>No subsegments available.</em></td>
                                                        </tr>
                                                    <?php } ?>
                                                <?php $j++; } ?>
                                            </tbody>
                                            </table>
                                        </div>                                        
                                    </div>

                                <div class="row">
                                    <div class="col-md-12 mt-2">
                                        <div class="text-center">
                                            <div id="loader1" style="text-align:center;display:none;"><img src="<?php echo SITEADMIN;?>images/loading.gif" height="30px" width="30px"></div>
                                            <button type="submit" class="btn s-btn col-md-4" id="btn_segment_submit" name="btn_segment_submit">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                                </div>
                                <!-- /.col-lg-6 (nested) -->
                            </div>
                            <!-- /.table-responsive -->
                                </div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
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
            
            console.log(formData);

                $.ajax({
                type: 'POST',
                url: '<?php echo SITEADMIN; ?>add-report-segment-action.php', // Update the URL to your PHP backend script
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function(){
                    $("#loader1").show();
                    $("#submitForm").attr("disabled", true);
                    // Show loading indicator or perform any other actions before sending
                },
                success: function(data) {
                   // alert(data);
                   // console.log(data); // Log the response for debugging
                    swal({
                    title: 'Success!',
                    text: 'Data inserted successfully',
                    icon: 'success',
                    button: 'OK',
                    }).then(function () {
                    $("#loader1").hide();
                    // Redirect to another page
                   // var newTabUrl = '<?php echo SITEADMIN; ?>manage-report'; // Update with the desired URL
                    //window.location.href = newTabUrl;
                });
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Error:', textStatus, errorThrown);
                }
            });

            
        });
        
});
</script>