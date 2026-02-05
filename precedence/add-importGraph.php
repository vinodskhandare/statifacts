<?php
require_once("classes/cls-sample.php");
require_once("classes/cls-report.php");
require_once("classes/cls-category.php");
require_once("classes/cls-sample.php");
$obj_category = new Category();
$obj_report = new Sample();
$obj_sample = new Report();
$obj_rep = new Sample();

require_once("classes/cls-country.php");
$obj_country = new Country();

if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
}
?>
<?php
$fields = "*";
$condition = "status = 'Active'";
$region_details = $obj_report->getRegionDetails($fields, $condition, '', '', 0);

$fields = "*";
$condition = "";
$country_details = $obj_report->getCountryDetails($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='Asia Pacific'";
$countryAPAC_details = $obj_country->getCountryDetailsAPAC($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='Europe'";
$countryEurope_details = $obj_country->getCountryDetailsEurope($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='South / Latin America' OR region='North America'";
$countryNorthAmerica_details = $obj_country->getCountryDetailsNorthAmerica($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='Middle East' OR region='Africa'";
$countryLAMEA_details = $obj_country->getCountryDetailsLAMEA($fields, $condition, '', '', 0);
    if(isset($_GET['report_id']) && !empty($_GET['report_id'])){
        $fields_report="`report_id`,`CatId`,`reportSubject`";
        $condition_report="`predr_reports`.`report_id`='".base64_decode($_GET['report_id'])."'";
        $report_detail_specifics=$obj_sample->getReportDetails($fields_report,$condition_report,'','',0);
        $report_detail_specific=end($report_detail_specifics);
    
        $fields_category = "catId,catName,slug";
        $condition_category="`predr_category`.`catId`='".$report_detail_specific['CatId']."'";
        $category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);
        $category_detail=end($category_details);
        
       $fields_report = "*";
       $condition_report = "`predr_sample_sampleTitle`.`reportId` = '" . base64_decode($_GET['report_id']) . "'";
       $report_detailgraph = $obj_rep->getSampleSingleDetails($fields_report, $condition_report, '', '', 0);
       $graph_detail_specific = end($report_detailgraph);
    }
    ?>
<?php include('header.php')?>
<script src="ckeditor_new/ckeditor.js" ></script>
<style>
    .field-icon {
      float: right;
      margin-left: -25px;
      margin-top: -25px;
      position: relative;
      z-index: 2;
      margin-right: 0.5rem;
    }
.lg-shadow {
    /* box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; */
    -webkit-box-shadow: 0 2px 8px rgb(0 0 0 / 15%)!important;
    box-shadow: 0 2px 8px rgb(0 0 0 / 15%)!important;
}
/*#page-wrapper{*/
/*    background:#f1f1f1;*/
/*}*/
/*Checkmark-1*/
.checkmark {
    top: -10px;
}
.featured-cls{
    padding-top: 4px;
    padding-right: 10px;
}
.segment, .company, .premium{
    border: 1px dashed #b0aeae;
    padding: 15px;
}
    .table tbody tr:hover{
        background-color:transparent;
    }
    /*.segment-td{*/
    /*    padding:1rem 0.5rem 1.5rem !important;*/
    /*}*/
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
    .btn_removeSubsegment{
            line-height: 1.1;
    }
    .btn_remove_reg, .btn_remove_cp{
        float:right;
        line-height:1.0rem;
        
    }
    .w-85{
      width:83%!important;  
    }
    .w-86{
      width:86%!important;  
    }
    .w-72{
        width:72%!important;
    }
    .removeSubsegment,.removeCompany{
        margin-left:10px;
    }
    .segment-button{
        background:#045bc6!important;
    }
    .final-s-btn{
        background:#5b0094!important;
    }
    #regionDiv {
        display: none;
    }
    .removeSegment{
        border: none!important;
        border-radius: 0.2rem;
        padding: 0.23rem 0.5rem;
    }
    .ps-6{
        padding-left:6.4rem!important;
    }
    .StepsCss{
        width: 29rem;
        margin-left: 6.5rem;
    }
    .select2-selection__choice{
      background-color: #e9ecef;
      border: none !important;
      font-size: 12px;
      font-size: 0.85rem !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered .select2-selection__choice .select2-selection__choice__remove {
        width: 0.75rem;
        height: 0.75rem;
        padding: 0.25em;
        margin-right: 0.25rem;
        overflow: hidden;
        text-indent: 100%;
        white-space: nowrap;
    }
    .select2-results__option[aria-selected] {
        background: white;
        cursor: pointer;
        /* color: #fff; */
    }
    .select2-results__option[aria-selected]:hover {
        background: grey !important;
        cursor: pointer;
        color: #fff !important;
    }
</style>
<?php include('sidebar-menu.php'); ?>
   <div class="home-section">
        <?php include("top-bar.php"); ?>
        <section class="common-space pt-3_7">
             <div>
                 <img src="images/Top.svg" class="img-fluid top-right-pattern">
             </div>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row d-flex align-items-center pb-3 light-bg">
                        
                       
                        
                        <div class="col-lg-2">
                            <h5 class="page-header mb-2"><i class="fa fa-user"></i> Report Graphs </h5>
                        </div>
                         <div class="col-lg-5">
                            <h5 class="page-header mb-2"><?php echo $report_detail_specific['reportSubject']; ?></h5>
                        </div>
                        <div class="col-md-5">
                             <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                                <i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                    </div>
    
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-10 offset-lg-1 ft-size">
                            <form id="myForm" enctype="multipart/form-data" class="lead-info-form">
                                <input type="hidden" name="sample_id" id="sample_id" value="<?php if(isset($graph_detail_specific['id']) && !empty($graph_detail_specific['id'])){ echo $graph_detail_specific['id']; } ?>">
                                <input type="text" class="d-none" name="user_id" id="user_id" value="<?php if(isset($_SESSION['ifg_admin']['admin_id']) && !empty($_SESSION['ifg_admin']['admin_id'])){ echo $_SESSION['ifg_admin']['admin_id']; } ?>">
                                <!-- Report Title -->
                                <div class="lg-shadow bg-white mt-3 mb-4 p-4">
                                    <div class="row">
                                        <div class="col-md-4"></div>
                                        <div class="col-md-8">
                                        <div class="form-group d-flex pb-3 justify-content-between">
                                            <div class="radio">
                                                <label class="padding-0">
                                                    <input type="radio" name="regional" id="status1" value="Chemical & Materials" <?php if(isset($category_detail['catName']) && $category_detail['catName']=="Chemical and Materials"){ echo "checked"; } ?>>
                                                    Chemical & Materials
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="padding-0">
                                                    <input type="radio" name="regional" id="status1" value="Healthcare" <?php if(isset($category_detail['catName']) && ($category_detail['catName']=="Healthcare Services" || $category_detail['catName']=="Healthcare IT")){ echo "checked"; } ?>>
                                                    Healthcare
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="padding-0" style="margin-left: 19px;">
                                                    <input type="radio" name="regional" id="status2" value="Other" <?php if (isset($category_detail['catName']) && !empty($category_detail['catName'])) { 
                                                        if ($category_detail['catName'] != "Chemical and Materials" && $category_detail['catName'] != "Healthcare Services") { 
                                                            echo "checked"; 
                                                        } 
                                                    }  ?>>
                                                    Others
                                                </label>
                                            </div>
                                            
                                            <div class="radio">
                                                <label class="padding-0" style="margin-left: 19px;">
                                                    <input type="checkbox" name="by_region" id="by_region" value="1" checked>
                                                    By Region
                                                </label>
                                            </div>
                                            <div id="status-div"></div>
                                        </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Report ID <span class="error">*</span></label>
                                        <input type="text" name="reprtid" id="reprtid" placeholder="Enter Report ID" value="<?php if(isset($_GET['report_id']) && !empty($_GET['report_id'])){ echo base64_decode($_GET['report_id']); } ?>" class="form-control" required="">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Market Size <span class="error">*</span></label>
                                        <input type="text" name="initialValue" id="initialValue" placeholder="Market Size" class="form-control" required="">
                                    </div> 
                                    
                                    <div class="form-group">
                                        <label>Years <span class="error">*</span></label>
                                        <input type="text" name="years" id="years" placeholder="Years" value="2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034" class="form-control" required="">
                                    </div>  
                                    
                                    <div class="form-group">
                                        <label>CAGR <span class="error">*</span></label>
                                        <input type="text" name="cagr" id="cagr" placeholder="Enter CAGR Value" class="form-control" required="">
                                    </div>  
                                   
                                </div>
                                <!-- Initial fields -->
                                 
                                    <div class="lg-shadow bg-white mt-3 mb-2 p-4" id="new-segments">
                                        <h5 class="pb-2">Segmentation <span class="error">*</span></h5>
                                        <div class="segment">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="pb-0">Segment Title 1 <span class="error">*</span></label>
                                                <button type="button" class="addSubsegment segment-button s-btn">Add +</button>
                                            </div>
                                            <input type="text" name="segment_name[0]" placeholder="Segment Name" class="form-control">
                                            <div class="d-flex">
                                                <input type="text" name="graphTitle[0]" placeholder="Graph Title " class="form-control mt-3 me-3">
                                                <input type="text" name="segment_desc[0]" placeholder="Segment Description" class="form-control mt-3 ">
                                            </div>
                                            <div class="subsegmentss mt-3 ps-4">
                                                <!-- Subsegment fields will be added here -->
                                                <!--<div class="SubSubsegments mt-3 ps-4">-->
                                                        <!-- Subsegment fields will be added here -->
                                                <!--</div>-->
                                            </div>
                                        </div>
                                    </div>
                            
                                <div class="mb-4">
                                    <button type="button" id="addSegment" class="add-icon-plus-options s-btn " >Add Segment</button>
                                </div>
                                
                                <div class="text-center mb-3">
                                    <div id="loader1" style="text-align:center;display:none;"><img src="<?php echo SITEADMIN;?>images/loading.gif" height="30px" width="30px"></div>
                                    <button type="button" id="submitForm" class="btn s-btn final-s-btn">Submit Form</button>
                                 </div>
                                 </form>
                        </div>
                        
                     </div>
                                <!-- /.panel-body -->
                </div>
            </div>
                        <!-- /.col-lg-12 -->
        </div>
                    <!-- /.row -->
        <!--<div>-->
        <!--     <img src="images/Bottom.svg" class="img-fluid bottom-left-pattern">-->
        <!-- </div>-->
       </section>
   </div>
   
 <?php include("footer.php"); ?>

<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="<?php echo SITEADMIN; ?>js/regional-dropdown.js" ></script>
<script>
    $(document).ready(function () {
        $('input[name="glob_reg"]').change(function () {
            if ($('#status2').is(':checked')) {
                // If status1 is selected, show the regionDiv
                $('#regionDiv').show();
            } else {
                // If any other status is selected, hide the regionDiv
                $('#regionDiv').hide();
            }
        });
    });
</script>

<script>
$(document).ready(function () {
    let segmentCounter = 0; // Initialize a counter for segments
    let subsegmentCounter = 0;
    let subCount = 0;
    let stepCounter = 0;
    let companyCounter = 0;
    let tableoCounter = 0;
    let premiumCounter = 0;

    $('#addSegment').on('click', function() {
        segmentCounter++; // Increment the segment counter
        const segmentContainer = $('<div>').addClass('segment mt-3');

        segmentContainer.html(`
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label> Segment Title ${segmentCounter+1} <span class="error">*</span></label>
                <div>    
                    <button type="button" class="addSubsegment segment-button s-btn ms-2">Add +</button>
                    <button type="button" class="removeSegment btn-danger">X</button>
                </div>
            </div>

            <input type="text" name="segment_name[${segmentCounter}]" placeholder="Segment Name ${segmentCounter+1}" class="form-control">
             <div class="d-flex">
                <input type="text" name="graphTitle[${segmentCounter}]" placeholder="Graph Title ${segmentCounter+1}" class="form-control mt-3 me-3">
                <input type="text" name="segment_desc[${segmentCounter}]" placeholder="Segment Description ${segmentCounter+1}" class="form-control mt-3 ">
            </div>
            <div class="subsegmentss mt-3 ps-4">
                <!-- Subsegment fields will be added here -->
            </div>
        `);

        $('#new-segments').append(segmentContainer);
    });

    // Delegate the click event to a parent element (in this case, #new-segments)
    // to handle clicks on dynamically added elements
    $('#new-segments').on('click', '.removeSegment', function() {
        // Find the closest .segment element and remove it
        $(this).closest('.segment').remove();
    });

    $('#myForm').on('click', '.addSubsegment', function() {
        subsegmentCounter++;
        const subsegmentContainer = $('<div>').addClass('mb-3 align-items-center subsegments');
        const segmentInput = $(this).closest('.segment').find('input[name^="segment_name"]');
        const segmentId = segmentInput.attr('name').match(/\[(.*?)\]/)[1];

        subsegmentContainer.html(`
            <div class="d-flex align-items-center">
                <label class="pe-3 pb-0">Sub Segment</label>
                <input type="text" name="subsegment_name[${segmentId}][]" placeholder="Sub Segment Name" class="form-control w-72">
                <button type="button" class="removeSubsegment btn-danger">X</button>
            </div> 
            <div class="SubSubsegments mt-3 ps-6">
                
            </div>
        `);

        $(this).closest('.segment').find('.subsegmentss').append(subsegmentContainer);
    });

    $('#myForm').on('click', '.removeSubsegment', function() {
        $(this).closest('.subsegments').remove();
    });

    // Sub to Sub Segmentation

    $('#myForm').on('click', '.addSubSubsegment', function() {
        subCount++;
        const subsegmentContainer = $('<div>').addClass('SubSubsegments_div');
        const segmentInput = $(this).closest('.subsegments').find('input[name^="subsegment_name"]');
        const segmentId = segmentInput.attr('name').match(/\[(.*?)\]/)[1];
        const subsegmentId = $(this).closest('.subsegments').index();  // New line to get the subsegment index

        subsegmentContainer.html(`
            <div class="d-flex align-items-center SubSubDiv">
            <label class="pe-3 pb-0">Sub to Sub</label>
            <input type="text" name="SubSubsegment_name[${segmentId}][${subsegmentId}][]" placeholder="Sub to Sub" class="form-control w-72">
            <button type="button" class="addSteps segment-button s-btn ms-2">Add</button>
            <button type="button" class="removeSubSubsegment btn-danger ms-2">X</button>
            </div> 
            <div class="SubStepsegments mt-3 ps-6">
                
            </div>
        `);

        $(this).closest('.subsegments').find('.SubSubsegments').append(subsegmentContainer);
    });

    $('#myForm').on('click', '.removeSubSubsegment', function() {
        $(this).closest('.SubSubsegments_div').remove();
    });
    

$('#myForm').on('click', '.addSteps', function() {
    const stepContainerS = $('<div>').addClass('d-flex mb-3 align-items-center stepDiv');
    
     const segmentInput = $(this).closest('.subsegments').find('input[name^="subsegment_name"]');
     const segmentId = segmentInput.attr('name').match(/\[(.*?)\]/)[1];
    
     const SubsegmentInputW = $(this).closest('.SubSubDiv').find('input[name^="SubSubsegment_name"]');
     const SubsegmentIdW = SubsegmentInputW.attr('name').match(/\[(.*?)\]/)[1];
      const subsegmentIdWW = $(this).closest('.subsegments').index(); 
     
     const StepsegmentId = $(this).closest('.SubSubsegments_div').index();  // New line to get the subsegment index
    //const StepsegmentId = $(this).closest('.SubSubsegments_div').find('.SubStepsegments').children().length;
    
    stepContainerS.html(`
        <label class="pe-3 pb-0">Last Sub</label>
        <input type="text" name="step_name[${segmentId}][${subsegmentIdWW}][${StepsegmentId}][]" placeholder="Step" class="form-control w-86">
        <button type="button" class="removeSteps btn-danger ms-2">X</button>
    `);
    
    $(this).closest('.SubSubsegments_div').find('.SubStepsegments').append(stepContainerS);
});

$('#myForm').on('click', '.removeSteps', function() {
    $(this).closest('.stepDiv').remove();
});

     $('#submitForm').on('click', function(e) {

        var reprtid = $("#reprtid").val();
        if(reprtid===""){
            alert("Add Report ID and other Infomration in input fields..");
           return false;
        }
        e.preventDefault();
        const formData = new FormData($('#myForm')[0]);
        $.ajax({
            type: 'POST',
            url: '<?php echo SITEADMIN; ?>add-importGraph-action.php', // Update the URL to your PHP backend script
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
                //alert(data);
               // console.log(data); // Log the response for debugging
                swal({
                title: 'Success!',
                text: 'Data received and inserted successfully',
                icon: 'success',
                button: 'OK',
                }).then(function () {
                $("#loader1").hide();
                // Redirect to another page
                var newTabUrl = '<?php echo SITEADMIN; ?>manage-report'; // Update with the desired URL
                window.location.href = newTabUrl;
                //window.location.href = '<?php echo SITEADMIN; ?>brochure/download-pdf/'+data+''; // Update with the desired URL
            });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Error:', textStatus, errorThrown);
            }
        });
    });
});
</script>
<script>
  let arrow = document.querySelectorAll(".arrow");
for (var i = 0; i < arrow.length; i++) {
  arrow[i].addEventListener("click", (e)=>{
 let arrowParent = e.target.parentElement.parentElement;//selecting main parent of arrow
 arrowParent.classList.toggle("showMenu");
  });
}

let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".fa-bars");

sidebarBtn.addEventListener("click",()=>{
  sidebar.classList.toggle("close");
});
</script>