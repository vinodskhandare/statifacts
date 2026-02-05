<?php
require_once("classes/cls-report.php");
require_once("classes/cls-category.php");
require_once("classes/cls-author.php");
require_once("classes/cls-country.php");

$obj_author = new Author();
$obj_report = new Report();
$obj_category = new Category();
$obj_country = new Country();

if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
}

if (isset($_GET['report_id']) && $_GET['report_id'] != "") {
    $report_id = base64_decode($_GET['report_id']);
    $condition = "`report_id` = '" . base64_decode($_GET['report_id']) . "'";
    $report_details = $obj_report->getReportDetails('*', $condition, '', '', 0);
    $report_details_specific = end($report_details);
}
else {
    $report_details_specific['status'] = ""; 
    //$report_details_specific['popular'] = "";
    $report_details_specific['CatId'] = "";
    $report_details_specific['author_id'] = "";
}
$fields = "catName,catId";
$condition = "`predr_category`.`status`='Active'";
$category_details = $obj_category->getCategoryDetails($fields, $condition, '', '','', 0);

$fields_author="author_id,author_name";
$condition_author="`predr_author`.`status`='Active'";
$author_details=$obj_author->getAuthorDetails($fields_author, $condition_author, '', '', 0);

$fields_country="country";
$condition_country="";
$country_details=$obj_country->getCountryDetailswithRegion($fields_country, $condition_country, '', '', 0);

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
.mce-content-body h2{font-size:1.4rem !important;}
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
                        <h5 class="page-header mb-2"><i class="fa fa-user"></i> <?php echo (isset($_GET['report_id'])) ? "Edit" : "Add"; ?> Report</h5>
                    </div>
                    <?php if (isset($_GET['report_id']) && $_GET['report_id'] != "") {?>
                     <div class="col-md-3">
                         <!--<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="btn s-btn float-end">-->
                         <!--    View Graphs</a>-->
                         <a href="graph-list.php?report_id=<?php echo $_GET['report_id'];?>" target="_blank" class="btn s-btn float-end">
                             View Graphs</a>
                    </div>
                    <div class="col-md-2">
                         <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                    <?php } else {?>
                    <div class="col-md-5">
                         <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                    <?php }?>
                </div>

                <!-- /.row -->
             <div class="row">
                 
                    <div class="col-lg-10 offset-lg-1 ft-size">

                        <div class="panel panel-default">
                          <!--  <div class="panel-heading">
                                General User Form
                            </div>-->
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                <!-- /.panel-heading -->
                                <form role="form" method="POST" action="<?php echo SITEADMIN; ?>add-report-action.php" class="lead-info-form support-box-form p-0" enctype="multipart/form-data" name="report-form" id="report-form">
                                        <!-- hidden fields -->
                                        <input type="hidden" name="update_type" id="update_type" value="<?php echo (isset($_GET['report_id'])) ? "edit" : "add"; ?>">
                                        <input type="hidden" name="report_id" id="report_id" value="<?php echo (isset($_GET['report_id'])) ? $_GET['report_id'] : ""; ?>">
                                        <input type="hidden" name="admin_id" id="admin_id" value="<?php echo $_SESSION['ifg_admin']['admin_id']; ?>">
                                        <div class="row">
                                            
                                        <!-- / hidden fields -->
                                        
                                        <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Report Coverage <span class="error">*</span></label>
                                            <select class="form-select" aria-label="Default select example" name="report_coverage" id="report_coverage" style="line-height:1.9;">
                                                <option value="Global" <?php if(isset($report_details_specific['report_coverage']) && $report_details_specific['report_coverage']=="Global"){ echo "selected"; } ?>>Global</option>
                                                <option value="Regional" <?php if(isset($report_details_specific['report_coverage']) && $report_details_specific['report_coverage']=="Regional"){ echo "selected"; } ?>>Regional</option>
                                                <option value="Country" <?php if(isset($report_details_specific['report_coverage']) && $report_details_specific['report_coverage']=="Country"){ echo "selected"; } ?>>Country</option>
                                            </select>    
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Country Coverage <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="coverage_country" id="coverage_country" placeholder="Coverage Country" value="<?php echo (isset($report_details_specific['coverage_country'])) ? $report_details_specific['coverage_country'] : ""; ?>">
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Region Coverage <span class="error">*</span></label>
                                            <select class="form-select" aria-label="Default select example" name="coverage_region" id="coverage_region" style="line-height:1.9;">
                                                  <option value="">--Select Region--</option>
                                                  <option value="North America" <?php if(isset($report_details_specific['coverage_region']) && $report_details_specific['coverage_region']=="North America"){ echo "selected"; } ?>>North America</option>
                                                  <option value="Europe" <?php if(isset($report_details_specific['coverage_region']) && $report_details_specific['coverage_region']=="Europe"){ echo "selected"; } ?>>Europe</option>
                                                  <option value="Asia Pacific" <?php if(isset($report_details_specific['coverage_region']) && $report_details_specific['coverage_region']=="Asia Pacific"){ echo "selected"; } ?>>Asia Pacific</option>
                                                  <option value="Latin America" <?php if(isset($report_details_specific['coverage_region']) && $report_details_specific['coverage_region']=="Latin America"){ echo "selected"; } ?>>Latin America</option>
                                                  <option value="Middle-East Africa" <?php if(isset($report_details_specific['coverage_region']) && $report_details_specific['coverage_region']=="Middle-East Africa"){ echo "selected"; } ?>>Middle-East Africa</option>
                                            </select>      
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Report Title <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="reptitle" id="reptitle" placeholder="Report Title" value="<?php echo (isset($report_details_specific['reportSubject'])) ? $report_details_specific['reportSubject'] : ""; ?>" required="">
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-12 pt-2">
                                        <div class="form-group">
                                             <label>Short Description </label>
                                            <textarea class="form-control" rows="9" name="shortDescription" id="shortDescription" placeholder="Short Description"><?php echo (isset($report_details_specific['shortDescription'])) ? $report_details_specific['shortDescription'] : ""; ?></textarea>
                                             <!--<textarea class="form-control tinytextarea" name="description" id="description" placeholder="Description"></textarea>-->
                                        </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Report URL Keyword <span class="error">*</span></label>
                                                <input type="text" class="form-control" name="repurl" id="repurl" placeholder="Report URL Keyword" value="<?php echo (isset($report_details_specific['slug'])) ? $report_details_specific['slug'] : ""; ?>" required="">
                                                <p id="slug-message"></p> <!-- Placeholder for the validation message -->
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Category <span class="error">*</span></label>
                                                <select class="form-select" aria-label="Default select example" name="repcategory" id="repcategory" style="line-height:1.9;">
                                                  <option value="">Select Category</option>
                                                  <?php foreach($category_details as $category_detail){?>
                                                   <option value="<?php echo $category_detail['catId']; ?>" <?php if($category_detail['catId']==$report_details_specific['CatId']){?> selected <?php }?>><?php echo $category_detail['catName']; ?></option>
                                                  <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Publish Date <span class="error">*</span></label>
                                                <input type="date" class="form-control" placeholder="YYYY-MM-DD" name="pubdate" id="pubdate" value="<?php echo (isset($report_details_specific['reportDate'])) ? $report_details_specific['reportDate'] : ""; ?>" required="">
                                            </div>
                                        </div>
                                    
                                        <div class="col-lg-12 pt-2 <?php if(empty($report_details_specific['highlights']) && !isset($report_details_specific['highlights'])){ echo "d-none"; } ?>">
                                        <div class="form-group">
                                             <label>Highlights </label>
                                             <textarea rows="7" class="form-control tinytextarea" name="highlights" id="highlights" placeholder="Highlights"><?php if(isset($report_details_specific['isBulk']) && $report_details_specific['isBulk']==1){ echo (isset($report_details_specific['highlights'])) ? stripslashes(nl2br(htmlspecialchars($report_details_specific['highlights']))) : ""; }else{echo (isset($report_details_specific['highlights'])) ? stripslashes($report_details_specific['highlights']) : ""; } ?></textarea>
                                             <!--<textarea class="form-control tinytextarea" name="description" id="description" placeholder="Description"></textarea>-->
                                        </div>
                                        </div>
                                    
                                        <div class="col-lg-12 pt-2">
                                        <div class="form-group">
                                            <label>Market Defination</label>
                                            <textarea class="form-control" name="marketDefination" id="marketDefination" placeholder="market Defination"><?php if(isset($report_details_specific['isBulk']) && $report_details_specific['isBulk']==1){ echo (isset($report_details_specific['marketDefination'])) ? stripslashes(nl2br(htmlspecialchars($report_details_specific['marketDefination']))) : ""; }else{echo (isset($report_details_specific['marketDefination'])) ? stripslashes($report_details_specific['marketDefination']) : ""; } ?></textarea>
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-12 pt-2">
                                        <div class="form-group">
                                            <label>In Scope</label>
                                            <textarea class="form-control" name="inScopeOutScope" id="inScopeOutScope" placeholder="In Scope">
                                                <?php if(isset($report_details_specific['isBulk']) && $report_details_specific['isBulk']==1){ echo (isset($report_details_specific['inScopeOutScope'])) ? stripslashes(nl2br(htmlspecialchars($report_details_specific['inScopeOutScope']))) : ""; }else{echo (isset($report_details_specific['inScopeOutScope'])) ? stripslashes($report_details_specific['inScopeOutScope']) : ""; } ?>
                                            </textarea>
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-12 pt-2">
                                        <div class="form-group">
                                            <label>Key Players</label>
                                            <textarea class="form-control" name="keyPlayer" id="keyPlayer" placeholder="key Player">
                                                <?php if(isset($report_details_specific['isBulk']) && $report_details_specific['isBulk']==1){ echo (isset($report_details_specific['keyPlayer'])) ? stripslashes(nl2br(htmlspecialchars($report_details_specific['keyPlayer']))) : ""; }else{echo (isset($report_details_specific['keyPlayer'])) ? stripslashes($report_details_specific['keyPlayer']) : ""; } ?>
                                            </textarea>
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-12 pt-2">
                                        <div class="form-group">
                                            <label>List of Figure</label>
                                            <textarea class="form-control" name="list_of_figure" id="list_of_figure" placeholder="List of Figure">
                                                <?php if(isset($report_details_specific['isBulk']) && $report_details_specific['isBulk']==1){ echo (isset($report_details_specific['list_of_figure'])) ? stripslashes(nl2br(htmlspecialchars($report_details_specific['list_of_figure']))) : ""; }else{echo (isset($report_details_specific['list_of_figure'])) ? stripslashes($report_details_specific['list_of_figure']) : ""; } ?>
                                            </textarea>
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Databook Price</label>
                                                <input type="text" class="form-control" placeholder="Price" name="price" id="price" value="<?php echo (isset($report_details_specific['price'])) ? $report_details_specific['price'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Deep Dive Analysis</label>
                                                <input type="text" class="form-control" placeholder="Deep Dive Analysis" name="deep_dive_price" id="deep_dive_price" value="<?php echo (isset($report_details_specific['deep_dive_price'])) ? $report_details_specific['deep_dive_price'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>No. of Tables and Figures</label>
                                                <input type="text" class="form-control" placeholder="No. of Pages" name="pages" id="pages" value="<?php echo (isset($report_details_specific['No_Pages'])) ? $report_details_specific['No_Pages'] : ""; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Upload Segment Excel (.xlsx or .csv)</label>
                                                <input type="file" class="form-control" name="excel_file" accept=".xlsx,.xls,.csv">
                                        
                                                <?php if (!empty($report_details_specific['excel_file_path'])): ?>
                                                    <small class="text-success">
                                                        Current file: 
                                                        <a href="stats_segment_data_excel/<?= $report_details_specific['excel_file_path'] ?>" target="_blank">
                                                            <?= basename($report_details_specific['excel_file_path']) ?>
                                                        </a>
                                                    </small>
                                                <?php else: ?>
                                                    <small class="text-muted">No file uploaded yet.</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Report Volume <span class="error">*</span></label>
                                            <select class="form-select" aria-label="Default select example" name="report_volume" id="report_volume" style="line-height:1.9;">
                                                <option value="Million" <?php if(isset($report_details_specific['report_volume']) && $report_details_specific['report_volume']=="Million"){ echo "selected"; } ?>>Million</option>
                                                <option value="Billion" <?php if(isset($report_details_specific['report_volume']) && $report_details_specific['report_volume']=="Billion"){ echo "selected"; } ?>>Billion</option>
                                            </select>    
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                             <label>Meta Title <span class="error">*</span></label>
                                             <input type="text" class="form-control" name="metatitle" id="metatitle" placeholder="Meta Title" value="<?php echo (isset($report_details_specific['meta_title'])) ? $report_details_specific['meta_title'] : ""; ?>">
                                        </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Meta Description </label>
                                                <input type="text" class="form-control" name="metadescription" id="metadescription" placeholder="Meta Description" value="<?php echo (isset($report_details_specific['meta_description'])) ? $report_details_specific['meta_description'] : ""; ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Meta Keyword </label>
                                                 <input type="text" class="form-control" name="metakeyword" id="metakeyword" placeholder="Meta Keyword" value="<?php echo (isset($report_details_specific['meta_keywords'])) ? $report_details_specific['meta_keywords'] : ""; ?>">
                                            </div>
                                        </div>
                                         <div class="col-lg-12 d-none">
                                            <div class="form-group">
                                                <label>Experts Opinion</label>
                                                <textarea class="form-control" rows="7" name="experts_opinion" id="experts_opinion" placeholder="Experts Opinion"><?php echo (isset($report_details_specific['experts_opinion'])) ? $report_details_specific['experts_opinion'] : ""; ?></textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 d-none">
                                            <div class="form-group">
                                                <label>References </label>
                                                <textarea class="form-control" rows="7" name="references" id="references" placeholder="References"><?php echo (isset($report_details_specific['references'])) ? $report_details_specific['references'] : ""; ?></textarea>
                                            </div>
                                        </div>
                                         <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Tags</label>
                                                <div id="keyword-wrapper">
                                                    <?php 
                                                    // Get saved keywords from DB (comma separated)
                                                    $keywords = isset($report_details_specific['keywords']) ? $report_details_specific['keywords'] : '';
                                                    $keywordsArray = array_filter(array_map('trim', explode(',', $keywords)));
                                        
                                                    if (!empty($keywordsArray)) {
                                                        foreach ($keywordsArray as $index => $keyword) { ?>
                                                            <div class="input-group mb-2 keyword-input">
                                                                <input type="text" class="form-control" name="keywords[]" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Enter keyword">
                                                                <?php if ($index == 0) { ?>
                                                                    <button type="button" class="btn btn-success add-keyword">+</button>
                                                                <?php } else { ?>
                                                                    <button type="button" class="btn btn-danger remove-keyword">-</button>
                                                                <?php } ?>
                                                            </div>
                                                        <?php }
                                                    } else { ?>
                                                        <!-- Default empty field if no keywords -->
                                                        <div class="input-group mb-2 keyword-input">
                                                            <input type="text" class="form-control" name="keywords[]" placeholder="Enter keyword">
                                                            <button type="button" class="btn btn-success add-keyword">+</button>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <!-- Hidden input to store comma-separated values -->
                                                <input type="hidden" name="keywords_final" id="keywords_final">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Author</label>
                                                <select class="form-select" aria-label="Default select example" name="repauthor" id="repauthor" style="line-height:1.9;">
                                                  <option value="">Select Author</option>
                                                  <?php foreach($author_details as $author_detail){?>
                                                   <option value="<?php echo $author_detail['author_id']; ?>" <?php if($author_detail['author_id']==$report_details_specific['author_id']){?> selected <?php }?>><?php echo $author_detail['author_name']; ?></option>
                                                  <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 d-none">
                                        <div class="form-group">
                                             <label>Analyst Opinion</label>
                                             <textarea class="form-control" name="analyst_opinion" id="analyst_opinion" placeholder="Analyst Opinion"><?php echo (isset($report_details_specific['analyst_opinion'])) ? $report_details_specific['analyst_opinion'] : ""; ?></textarea>
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-2 pt-3">
                                            <div class="form-group">
                                                <input type="checkbox" name="feature" id="feature" value="1" <?php echo (isset($report_details_specific['featured']) && $report_details_specific['featured'] == '1') ? "checked" : ""; ?>>
                                                <label for="feature">Is Featured</label> 
                                            </div>
                                        </div>
                                        <div class="col-lg-10  pt-3">
                                            <div class="form-group">
                                                <input type="checkbox" name="popular" id="popular" value="1" <?php echo (isset($report_details_specific['popular']) && $report_details_specific['popular'] == '1') ? "checked" : ""; ?>>
                                                <label for="popular">Is Popular</label> 
                                            </div>
                                        </div>
                                        <div class="col-lg-10  pt-3">
                                            <div class="form-group">
                                                <input type="checkbox" name="footerreport" id="footerreport" value="1" <?php echo (isset($report_details_specific['footerreport']) && $report_details_specific['footerreport'] == '1') ? "checked" : ""; ?>>
                                                <label for="footerreport">Is Top Selling Insight</label> 
                                            </div>
                                        </div>
                                       
                                        <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <div class="radio">
                                                        <label class="padding-0">
                                                            <input type="radio" name="status" id="status1" value="Active" <?php echo (isset($report_details_specific['status']) && $report_details_specific['status'] == 'Active'|| $report_details_specific['status'] == '' ) ? "checked" : ""; ?>>
                                                            <span class="cr"><i class="cr-icon fa fa-check"></i></span>
                                                            Active
                                                        </label>
                                                    </div>
                                                    <div class="radio">
                                                        <label class="padding-0">
                                                            <input type="radio" name="status" id="status2" value="Inactive" <?php echo (isset($report_details_specific['status']) && $report_details_specific['status'] == 'Inactive') ? "checked" : ""; ?>>
                                                            <span class="cr"><i class="cr-icon fa fa-check"></i></span>
                                                            Inactive
                                                        </label>
                                                    </div>
                                                    <div id="status-div"></div>
                                                </div>
                                        </div>
                                        
                                                <div class="row">
                                                    <div class="col-md-12 mt-2">
                                                        <div class="text-center">
                                                            <button type="submit" class="btn s-btn col-md-4" id="btn_lead_submit" name="btn_lead_submit">Submit</button>
                                                            <!--<button type="reset" class="btn reset-btn" id="reset">Reset</button>-->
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

 
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 
<script>
$(document).ready(function () {
    $('#repcategory').on('change', function () {
        var catId = $(this).val();
        if (catId) {
            $.ajax({
                url: '<?php echo SITEADMIN; ?>get-author.php',
                type: 'POST',
                data: { catId: catId },
                success: function (authorId) {
                    if (authorId) {
                        $('#repauthor').val(authorId); // set the author dropdown
                    }
                }
            });
        }
    });
});
</script>

 
 <script>
document.addEventListener("DOMContentLoaded", function() {
    const wrapper = document.getElementById("keyword-wrapper");
    const hiddenField = document.getElementById("keywords_final");

    // Add new keyword field
    wrapper.addEventListener("click", function(e) {
        if (e.target.classList.contains("add-keyword")) {
            e.preventDefault();
            const div = document.createElement("div");
            div.classList.add("input-group", "mb-2", "keyword-input");
            div.innerHTML = `
                <input type="text" class="form-control" name="keywords[]" placeholder="Enter keyword">
                <button type="button" class="btn btn-danger remove-keyword">-</button>
            `;
            wrapper.appendChild(div);
        }

        // Remove keyword field
        if (e.target.classList.contains("remove-keyword")) {
            e.preventDefault();
            e.target.closest(".keyword-input").remove();
        }
    });

    // Before form submit → collect keywords into hidden field
    document.getElementById("report-form").addEventListener("submit", function() {
        const inputs = document.querySelectorAll("input[name='keywords[]']");
        const values = [];
        inputs.forEach(input => {
            if (input.value.trim() !== "") {
                values.push(input.value.trim());
            }
        });
        hiddenField.value = values.join(",");
    });
});
</script>
 <script>
$(document).ready(function() {
    // Function to show/hide fields based on the selected value
    function toggleFields() {
        var selectedValue = $('#report_coverage').val();

        if (selectedValue === 'Country') {
            $('#coverage_country').closest('.col-lg-4').show();
            $('#coverage_region').closest('.col-lg-4').hide();
        } else if (selectedValue === 'Regional') {
            $('#coverage_region').closest('.col-lg-4').show();
            $('#coverage_country').closest('.col-lg-4').hide();
        } else {
            $('#coverage_country').closest('.col-lg-4').hide();
            $('#coverage_region').closest('.col-lg-4').hide();
        }
    }

    // Call toggleFields() once on page load
    toggleFields();

    // Also call toggleFields() whenever the selection changes
    $('#report_coverage').change(function() {
        toggleFields();
    });
});
</script>

 
<script>
$(document).ready(function() {
    $("#repurl").on("focusout", function() {
        var slug = $(this).val().trim();
        if (slug !== "") {
            console.log("AJAX request triggered with slug: " + slug); // Debugging line
            $.ajax({
                type: "POST",
                url: "check-duplicate-slug.php",
                data: { slug: slug },
                dataType: "json",
                success: function(response) {
                    var messageElement = $("#slug-message");
                    if (response.status === "error") {
                        messageElement.text(response.message).css("color", "red");
                    } else {
                        messageElement.text("");
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX error: ", textStatus, errorThrown);
                    console.log("Full response: ", jqXHR.responseText); // Display the full response
                }
            });
        }
    });
});
</script>
 
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">View Graphs</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <?php include("graph-list.php");?>
      </div>
      
    </div>
  </div>
</div>
<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
<script src="<?php echo SITEADMIN; ?>js/add-report.js"></script>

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

</body>
</html>