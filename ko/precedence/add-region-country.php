<?php
require_once("classes/cls-sample.php");
require_once("classes/cls-report.php");
require_once("classes/cls-category.php");
$obj_category = new Category();
$obj_report = new Sample();
$obj_sample = new Report();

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
$country_details = $obj_country->getCountryDetailswithRegion($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='Asia Pacific'";
$countryAPAC_details = $obj_country->getCountryDetailsAPAC($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='Europe'";
$countryEurope_details = $obj_country->getCountryDetailsEurope($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='North America'";
$countryNorthAmerica_details = $obj_country->getCountryDetailsNorthAmerica($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='South / Latin America'";
$countryLA_details = $obj_country->getCountryDetailsLAMEA($fields, $condition, '', '', 0);

$fields = "*";
$condition = "region='Middle East' OR region='Africa'";
$countryMEA_details = $obj_country->getCountryDetailsLAMEA($fields, $condition, '', '', 0);

if (isset($_GET['report_id']) && $_GET['report_id'] != "") {
    $report_id = base64_decode($_GET['report_id']);
    $condition = "`report_id` = '" . base64_decode($_GET['report_id']) . "'";
    $report_details = $obj_sample->getReportDetails('*', $condition, '', '', 0);
    $report_details_specific = end($report_details);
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
    .js-select2{ font-size:14px;}
    .intro-region{padding: 16px;border: 1px solid #f2f2f2;margin-top:1rem;}
    .lead-info-form .form-group{margin-bottom: 0rem;}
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
                        <div class="col-lg-7">
                            <h5 class="page-header mb-2"><i class="fa fa-user"></i> Report Graphs </h5>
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
                                <input type="text" class="d-none" name="user_id" id="user_id" value="<?php if(isset($_SESSION['ifg_admin']['admin_id']) && !empty($_SESSION['ifg_admin']['admin_id'])){ echo $_SESSION['ifg_admin']['admin_id']; } ?>">
                                <!-- Report Title -->
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-2 pb-3">
                                    <div class="form-gro row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Report ID</label>
                                                <input type="text" name="reportId" id="reportId" class="form-control" placeholder="Report ID" value="<?php echo base64_decode($_GET['report_id']); ?>" readonly> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Report Title</label>
                                                <input type="text" name="report_title" id="report_title" class="form-control" value="<?php echo $report_details_specific['reportSubject']; ?>" readonly> 
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-4">
                                    <div class="form-group d-flex">
                                        <div class="radio">
                                            <label class="padding-0">
                                                <input type="radio" name="radio_graph" id="status1" value="Regional" checked>
                                                Regional Level Graph
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label class="padding-0" style="margin-left: 19px;">
                                                <input type="radio" name="radio_graph" id="status2" value="Country">
                                                Country Level Graph
                                            </label>
                                        </div>
                                    </div>
                                    <div id="status-div"></div>
                                </div>
                            
                            <div class="regional_graph" id="regional_graph">
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-3">
                                <div class="form-group row pb-2">
                                    <div class="radio col">
                                                <label class="padding-0 d-flex" >
                                                    <input type="checkbox" name="northAmericac[]" id="northAmericac" value="North America" style="height:18px; width:18px; margin-right: 5px;">
                                                    North America
                                                </label>
                                                <select name="northAmerica[]" id="northAmerica" class="form-group js-select2" multiple>
                                                    <option value="" data-badge="">--Select Country--</option>
                                    				<?php if(isset($countryNorthAmerica_details) && !empty($countryNorthAmerica_details)){ foreach($countryNorthAmerica_details as $countryNorthA){ ?>
                                    				    <option value="<?php echo $countryNorthA['country'] ?>" data-badge=""><?php echo $countryNorthA['country'] ?></option>
                                    				<?php } } ?>
                                    				<option value="Rest of North America" data-badge="">Rest of North America</option>
                                                </select>
                                            <div class="intro-region">	
                                                <label>Meta Title</label>
                                                <input type="text" class="form-control" name="northAmericacMetaTitle" id="northAmericacMetaTitle" placeholder="North America Meta Title">
                                            </div>
                                            <div class="intro-region">	
                                                <label>Meta Description</label>
                                                <input type="text" class="form-control" name="northAmericacMetaDescription" id="northAmericacMetaDescription" placeholder="North America Meta Description">
                                            </div>
                                            <div class="intro-region">	
                                    			<label>Introduction </label>
                                                 <textarea rows="7" class="form-control tinytextarea" name="northAmericacDescription" id="northAmericacDescription" placeholder="North America Description"></textarea>
                                		    </div>    
                                		    
                                    </div>
                                </div>
                                </div>
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-3">
                                <div class="form-group row pb-2">
                                    <div class="radio col-md-12">
                                                <label class="padding-0 d-flex" >
                                                <input type="checkbox" name="europec[]" id="europec" value="Europe" style="height:18px; width:18px; margin-right: 5px;">
                                                    Europe
                                                </label>
                                                <select name="europe[]" id="europe" class="form-group js-select2" multiple>
                                                   <option value="" data-badge="">--Select Country--</option>
                                    				<?php if(isset($countryEurope_details) && !empty($countryEurope_details)){ foreach($countryEurope_details as $countryEurope){ ?>
                                    				    <option value="<?php echo $countryEurope['country'] ?>" data-badge=""><?php echo $countryEurope['country'] ?></option>
                                    				<?php } } ?>
                                    				<option value="Rest of Europe" data-badge="">Rest of Europe</option>
                                                </select>
                                            
                                            <div class="intro-region">	
                                                <label>Meta Title</label>
                                                <input type="text" class="form-control" name="europecMetaTitle" id="europecMetaTitle" placeholder="Europe Meta Title">
                                            </div>
                                            <div class="intro-region">	
                                                <label>Meta Description</label>
                                                <input type="text" class="form-control" name="europecMetaDescription" id="europecMetaDescription" placeholder="Europe Meta Description">
                                            </div>
                                            <div class="intro-region">	
                                    			<label>Introduction </label>
                                                 <textarea rows="7" class="form-control tinytextarea" name="europecDescription" id="europecDescription" placeholder="Europe Description"></textarea>
                                		    </div>    
                                                
                                            </div>
                                </div>
                                </div>
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-3">
                                <div class="form-group row pb-2">
                                    <div class="radio col-md-12">
                                            <label class="padding-0 d-flex">
                                                <input type="checkbox" name="asiaPacificc[]" id="asiaPacificc" value="Asia Pacific" style="height:18px; width:18px; margin-right: 5px;">
                                                Asia Pacific
                                            </label>
                                            <select class="js-select2" name="asiaPacific[]" multiple="multiple">
                                				<option value="" data-badge="">--Select Country--</option>
                                				<?php if(isset($countryAPAC_details) && !empty($countryAPAC_details)){ foreach($countryAPAC_details as $countryAPAC){ ?>
                                				    <option value="<?php echo $countryAPAC['country'] ?>" data-badge=""><?php echo $countryAPAC['country'] ?></option>
                                				<?php } } ?>
                                				<option value="Rest of Asia Pacific" data-badge="">Rest of Asia Pacific</option>
                                			</select>
                                			
                                    		<div class="intro-region">	
                                                    <label>Meta Title</label>
                                                    <input type="text" class="form-control" name="asiaPacificcMetaTitle" id="asiaPacificcMetaTitle" placeholder="Asia Pacific Meta Title">
                                            </div>
                                            <div class="intro-region">	
                                                <label>Meta Description</label>
                                                <input type="text" class="form-control" name="asiaPacificcMetaDescription" id="asiaPacificcMetaDescription" placeholder="Asia Pacific Meta Description">
                                            </div>	
                                    		<div class="intro-region">	
                                    			<label>Introduction </label>
                                                 <textarea rows="7" class="form-control tinytextarea" name="asiaPacificcDescription" id="asiaPacificcDescription" placeholder="Asia Pacific Description"></textarea>
                                    		</div>
                                    </div>
                                </div>    
                                </div>
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-3">
                                <div class="form-group row pb-2">
                                    <div class="radio col">
                                                <label class="padding-0 d-flex" >
                                                    <input type="checkbox" name="lac[]" id="lac" value="Latin America" style="height:18px; width:18px; margin-right: 5px;">
                                                    Latin America (LA)
                                                </label>
                                                <select name="la[]" id="la" class="form-group js-select2" multiple>
                                                    <option value="" data-badge="">--Select Country--</option>
                                    				<?php if(isset($countryLA_details) && !empty($countryLA_details)){ foreach($countryLA_details as $countryLA){ ?>
                                    				    <option value="<?php echo $countryLA['country'] ?>" data-badge=""><?php echo $countryLA['country'] ?></option>
                                    				<?php } } ?>
                                    				<option value="Rest of LA" data-badge="">Rest of LA</option>
                                                </select>   
                                                
                                                <div class="intro-region">	
                                                    <label>Meta Title</label>
                                                    <input type="text" class="form-control" name="lacMetaTitle" id="lacMetaTitle" placeholder="Latin America Meta Title">
                                                </div>
                                                <div class="intro-region">	
                                                    <label>Meta Description</label>
                                                    <input type="text" class="form-control" name="lacMetaDescription" id="lacMetaDescription" placeholder="Latin America Meta Description">
                                                </div>    
                                                <div class="intro-region">	
                                        			<label>Introduction </label>
                                                     <textarea rows="7" class="form-control tinytextarea" name="lacDescription" id="lacDescription" placeholder="Latin America Description"></textarea>
                                    		    </div>       
                                    </div>
                                </div>
                                </div>
                                
                                <div class="lg-shadow bg-white mt-3 mb-4 p-3">
                                <div class="form-group row pb-2">
                                    <div class="radio col">
                                                <label class="padding-0 d-flex" >
                                                    <input type="checkbox" name="meac[]" id="meac" value="MEA" style="height:18px; width:18px; margin-right: 5px;">
                                                    Middle East Africa (MEA)
                                                </label>
                                                <select name="mea[]" id="mea" class="form-group js-select2" multiple>
                                                    <option value="" data-badge="">--Select Country--</option>
                                    				<?php if(isset($countryMEA_details) && !empty($countryMEA_details)){ foreach($countryMEA_details as $countryMEA){ ?>
                                    				    <option value="<?php echo $countryMEA['country'] ?>" data-badge=""><?php echo $countryMEA['country'] ?></option>
                                    				<?php } } ?>
                                    				<option value="Rest of MEA" data-badge="">Rest of MEA</option>
                                                </select> 
                                             
                                                <div class="intro-region">	
                                                    <label>Meta Title</label>
                                                    <input type="text" class="form-control" name="meacMetaTitle" id="meacMetaTitle" placeholder="Middle-East Meta Title">
                                                </div>
                                                <div class="intro-region">	
                                                    <label>Meta Description</label>
                                                    <input type="text" class="form-control" name="meacMetaDescription" id="meacMetaDescription" placeholder="Middle-East Meta Description">
                                                </div>     
                                                <div class="intro-region">	
                                        			<label>Introduction </label>
                                                     <textarea rows="7" class="form-control tinytextarea" name="meacDescription" id="meacDescription" placeholder="Middle-East Africa Description"></textarea>
                                    		    </div>        
                                    </div>
                                </div>    
                                <div id="status-div"></div>
                            </div>
                            
                            </div>
                            
                            <div class="country_graph" id="country_graph" style="display: none;">
                                <div class="lg-shadow bg-white mt-3 mb-4 p-3">
                                    <div class="form-group row pb-2">
                                        <div class="radio col">
                                            <label class="padding-0 d-flex">
                                                Select Countries
                                            </label>
                                            <select name="allCountries[]" id="allCountries" class="form-group js-select2" multiple>
                                                <option value="" data-badge="">--Select Country--</option>
                                                <?php if(isset($country_details) && !empty($country_details)){ foreach($country_details as $country){ ?>
                                                    <option value="<?php echo $country['country'] ?>" data-badge=""><?php echo $country['country'] ?></option>
                                                <?php } } ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div id="countryIntroContainer">
                                        <!-- Dynamic intro, meta title, and meta description boxes will be appended here -->
                                    </div>
                                </div>
                            </div>
                            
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
<script src="https://code.jquery.com/jquery-latest.min.js"></script>
<script src="https://cdn.tiny.cloud/1/rq21nep9x685euodgqcz9zazuspsjti0u00fr60g5c5rlp6b/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="<?php echo SITEADMIN; ?>js/regional-dropdown.js" ></script>
<script>
$(document).ready(function () {

     $('#submitForm').on('click', function(e) {

        var reprtid = $("#reportId").val();
        if(reprtid===""){
            alert("Add Report ID and other Infomration in input fields..");
           return false;
        }
        e.preventDefault();
        
        tinymce.triggerSave();
        
        const formData = new FormData($('#myForm')[0]);
        
        // Collect introduction text data
        formData.append('asiaPacificcMetaTitle', $('#asiaPacificcMetaTitle').val());
        formData.append('europecMetaTitle', $('#europecMetaTitle').val());
        formData.append('northAmericacMetaTitle', $('#northAmericacMetaTitle').val());
        formData.append('lacMetaTitle', $('#lacMetaTitle').val());
        formData.append('meacMetaTitle', $('#meacMetaTitle').val());
        
        formData.append('asiaPacificcMetaDescription', $('#asiaPacificcMetaDescription').val());
        formData.append('europecMetaDescription', $('#europecMetaDescription').val());
        formData.append('northAmericacMetaDescription', $('#northAmericacMetaDescription').val());
        formData.append('lacMetaDescription', $('#lacMetaDescription').val());
        formData.append('meacMetaDescription', $('#meacMetaDescription').val());
        
        formData.append('asiaPacificcDescription', $('#asiaPacificcDescription').val());
        formData.append('europecDescription', $('#europecDescription').val());
        formData.append('northAmericacDescription', $('#northAmericacDescription').val());
        formData.append('lacDescription', $('#lacDescription').val());
        formData.append('meacDescription', $('#meacDescription').val());
        
        $.ajax({
            type: 'POST',
            url: '<?php echo SITEADMIN; ?>add-region-country-action.php', // Update the URL to your PHP backend script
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
   $(document).ready(function() {
       // Initially hide all textareas
       $('#asiaPacificcDescription').closest('.intro-region').hide();
       $('#europecDescription').closest('.intro-region').hide();
       $('#northAmericacDescription').closest('.intro-region').hide();
       $('#lacDescription').closest('.intro-region').hide();
       $('#meacDescription').closest('.intro-region').hide();
       
       $('#asiaPacificcMetaTitle').closest('.intro-region').hide();
       $('#europecMetaTitle').closest('.intro-region').hide();
       $('#northAmericacMetaTitle').closest('.intro-region').hide();
       $('#lacMetaTitle').closest('.intro-region').hide();
       $('#meacMetaTitle').closest('.intro-region').hide();
       
       $('#asiaPacificcMetaDescription').closest('.intro-region').hide();
       $('#europecMetaDescription').closest('.intro-region').hide();
       $('#northAmericacMetaDescription').closest('.intro-region').hide();
       $('#lacMetaDescription').closest('.intro-region').hide();
       $('#meacMetaDescription').closest('.intro-region').hide();
       
       
       // Function to handle checkbox change
       function handleCheckboxChange(checkboxId, textareaId) {
           $(checkboxId).change(function() {
               if ($(this).is(':checked')) {
                   // Show the textarea if the checkbox is checked
                   $(textareaId).closest('.intro-region').show();
               } else {
                   // Hide the textarea if the checkbox is unchecked
                   $(textareaId).closest('.intro-region').hide();
               }
           });
       }

       // Call the function for each checkbox-textarea pair
       handleCheckboxChange('#asiaPacificc', '#asiaPacificcDescription');
       handleCheckboxChange('#europec', '#europecDescription');
       handleCheckboxChange('#northAmericac', '#northAmericacDescription');
       handleCheckboxChange('#lac', '#lacDescription');
       handleCheckboxChange('#meac', '#meacDescription');
       
       handleCheckboxChange('#asiaPacificc', '#asiaPacificcMetaTitle');
       handleCheckboxChange('#europec', '#europecMetaTitle');
       handleCheckboxChange('#northAmericac', '#northAmericacMetaTitle');
       handleCheckboxChange('#lac', '#lacMetaTitle');
       handleCheckboxChange('#meac', '#meacMetaTitle');
       
       handleCheckboxChange('#asiaPacificc', '#asiaPacificcMetaDescription');
       handleCheckboxChange('#europec', '#europecMetaDescription');
       handleCheckboxChange('#northAmericac', '#northAmericacMetaDescription');
       handleCheckboxChange('#lac', '#lacMetaDescription');
       handleCheckboxChange('#meac', '#meacMetaDescription');
   });
</script>

<script>
    $(document).ready(function() {
    // Listen for change events on radio buttons
    $('input[name="radio_graph"]').change(function() {
        if ($(this).val() === "Regional") {
            $('#regional_graph').show();  // Show the regional graph
            $('#country_graph').hide();  // Hide the country graph
        } else if ($(this).val() === "Country") {
            $('#regional_graph').hide(); // Hide the regional graph
            $('#country_graph').show(); // Show the country graph
        }
    });
});

</script>
  <script>
tinymce.init({
    selector: "textarea",
    plugins: 'advlist autolink lists link image imagetools charmap print preview hr anchor pagebreak table paragraphgroup code',
    toolbar: 'undo redo | h1 h2 h3 h4 h5 h6 | styleselect | forecolor | bold italic | paragraphgroup | alignleft aligncenter alignright alignjustify | outdent indent | link image | code | numlist bullist table ',
    skin: 'outside',
    forced_root_block : 'p',
	image_title: true,
	content_style: "h2 { font-size: 1.2rem; }"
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

<script>

document.addEventListener("DOMContentLoaded", function() {
    const countrySelect = document.getElementById('allCountries');
    const introContainer = document.getElementById('countryIntroContainer');

    countrySelect.addEventListener('change', function() {
        const selectedCountries = Array.from(countrySelect.selectedOptions).map(option => option.value);
        
        // Clear existing input boxes
        introContainer.innerHTML = '';

        // Add input boxes for each selected country
        selectedCountries.forEach(country => {
            const countryBox = document.createElement('div');
            countryBox.className = 'intro-region mb-4';

            countryBox.innerHTML = `
                <h5>${country}</h5>
                <div class="intro-region mb-3">
                    <label>Meta Title</label>
                    <input type="text" class="form-control" name="metaTitle[${country}]" 
                        id="metaTitle_${country}" placeholder="${country} Meta Title">
                </div>
                <div class="intro-region mb-3">
                    <label>Meta Description</label>
                    <input type="text" class="form-control" name="metaDescription[${country}]" 
                        id="metaDescription_${country}" placeholder="${country} Meta Description">
                </div>
                <div class="intro-region mb-3">
                    <label>Introduction for ${country}</label>
                    <textarea rows="5" class="form-control tinytextarea" name="countryDescription[${country}]" 
                        id="countryDescription_${country}" placeholder="Country Introduction"></textarea>
                </div>
                
            `;

            introContainer.appendChild(countryBox);
        });
        tinymce.remove('.tinytextarea'); // Remove any existing editors first
        tinymce.init({
            selector: '.tinytextarea', // Use the class of the dynamically added textareas
            plugins: 'advlist autolink lists link image imagetools charmap print preview hr anchor pagebreak table paragraphgroup code',
            toolbar: 'undo redo | h1 h2 h3 h4 h5 h6 | styleselect | forecolor | bold italic | paragraphgroup | alignleft aligncenter alignright alignjustify | outdent indent | link image | code | numlist bullist table',
            skin: 'outside',
            forced_root_block: 'p',
            image_title: true,
            content_style: "h2 { font-size: 1.2rem; }"
        });
    });
});
</script>