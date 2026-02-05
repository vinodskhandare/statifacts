<?php
require_once("classes/cls-chart.php");

$obj_chart = new Chart();

if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
}

if (isset($_GET['stat_id']) && $_GET['stat_id'] != "") {
    $chart_id = base64_decode($_GET['stat_id']);
    $condition = "`id` = '" . base64_decode($_GET['stat_id']) . "'";
    $chart_details = $obj_chart->getStatsDetails('', $condition, '', '', 0);
    $chart_details_specific = end($chart_details);
}
else {
    $chart_details_specific['status'] = ""; 
    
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
.barGraph{
    background: #e8ebf8;
    margin-top: 1rem;
    margin-bottom: 1rem;
}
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
                        <h5 class="page-header mb-2"><i class="fa fa-user"></i> <?php echo (isset($_GET['stat_id'])) ? "Edit" : "Add"; ?> Statistics</h5>
                    </div>
                    <?php if (isset($_GET['stat_id']) && $_GET['stat_id'] != "") {?>
                     <div class="col-md-3">
                         <!--<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="btn s-btn float-end">-->
                         <!--    View Graphs</a>-->
                         <a href="graph-list.php?stat_id=<?php echo $_GET['stat_id'];?>" target="_blank" class="btn s-btn float-end">
                             View Graphs</a>
                    </div>
                    <div class="col-md-2">
                         <a href="<?php echo SITEADMIN; ?>manage-statistics" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                    <?php } else {?>
                    <div class="col-md-5">
                         <a href="<?php echo SITEADMIN; ?>manage-statistics" class="btn s-btn float-end">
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
                                <form role="form" method="POST" action="<?php echo SITEADMIN; ?>add-statistics-action.php" class="lead-info-form support-box-form p-0" enctype="multipart/form-data" name="blog-form" id="blog-form">
                                        <!-- hidden fields -->
                                        <input type="hidden" name="update_type" id="update_type" value="<?php echo (isset($_GET['stat_id'])) ? "edit" : "add"; ?>">
                                        <input type="hidden" name="chart_id" id="chart_id" value="<?php echo (isset($_GET['stat_id'])) ? $_GET['stat_id'] : ""; ?>">
                                        <input type="hidden" name="admin_id" id="admin_id" value="<?php echo $_SESSION['ifg_admin']['admin_id']; ?>">
                                        <div class="row">
                                            
                                        <!-- / hidden fields -->
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Stats Title <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="charttitle" id="charttitle" placeholder="Stats Title" value="<?php echo (isset($chart_details_specific['title'])) ? $chart_details_specific['title'] : ""; ?>" required="">
                                        </div>
                                        </div>
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Stats URL Keyword <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="charturl" id="charturl" placeholder="Stats URL Keyword" value="<?php echo (isset($chart_details_specific['slug'])) ? $chart_details_specific['slug'] : ""; ?>" required="">
                                        </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Publish Date <span class="error">*</span></label>
                                                <input readonly type="date" class="form-control" placeholder="YYYY-MM-DD" name="pubdate" id="pubdate" value="<?php echo (isset($chart_details_specific['pub_date'])) ? $chart_details_specific['pub_date'] : ""; ?>" required="">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                             <label>Description </label>
                                             <textarea class="form-control tinytextarea" name="description" id="description" placeholder="Description"><?php echo (isset($chart_details_specific['view_desc'])) ? $chart_details_specific['view_desc'] : ""; ?></textarea>
                                        </div>
                                        </div>
                                        <div class="col-lg-12">
                                        <div class="form-group">  
                                             <label>Meta Title </label>
                                             <input type="text" class="form-control" name="metatitle" id="metatitle" placeholder="Meta Title" value="<?php echo (isset($chart_details_specific['metatitle'])) ? $chart_details_specific['metatitle'] : ""; ?>">
                                        </div>
                                        </div>
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Meta Description </label>
                                            <input type="text" class="form-control" name="metadescription" id="metadescription" placeholder="Meta Description" value="<?php echo (isset($chart_details_specific['metadesc'])) ? $chart_details_specific['metadesc'] : ""; ?>">
                                        </div>
                                        </div>
                                        <div class="col-lg-12">
                                        <div class="form-group">
                                             <label>Meta Keyword </label>
                                             <input type="text" class="form-control" name="metakeyword" id="metakeyword" placeholder="Meta Keyword" value="<?php echo (isset($chart_details_specific['metakeywords'])) ? $chart_details_specific['metakeywords'] : ""; ?>">
                                        </div>
                                        </div>
                                    
                                      <!--Bar Chart-->
                                    
                                   
                                      
                                    <div id="bar-chart" style="<?php if(isset($_GET['stat_id']) && !empty($_GET['stat_id'])){ echo "display:none;"; }else { echo "display:block;"; } ?> ">
                                        <div class="text-center barGraph pt-3 pb-3">    
                                            <h2 class="fs-5">Bar Graph</h2>    
                                        </div>   
                                        <!-- hidden fields -->
                                        <input type="hidden" name="graph" id="graph" value="Bar Chart" class="me-1">
                                        <input type="hidden" name="stat_graph_id" id="stat_graph_id" value="" class="me-1">
                                        <input type="hidden" name="stat_id" id="stat_id" value="<?php echo (isset($_GET['stat_id'])) ? base64_decode($_GET['stat_id']) : ""; ?>">
                                        <div class="col-lg-6">
                                            <div class="form-group pb-2">
                                                 <label>Bar Value Display</label>
                                                 <select class="form-select" name="bar2Display" id="bar2Display">
                                                     <option value="">--Value Display--</option>
                                                     <option value="1">Yes</option>
                                                     <option value="0">No</option>
                                                 </select>
                                            </div>
                                            </div>
                   
                                        <div class="row">
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Graph Title </label>
                                                 <input type="text" class="form-control" name="headerbartitle" id="headerbartitle" placeholder="Header Main Title " value="">
                                                 
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Graph Descreption </label>
                                                 <input type="text" class="form-control" name="headerbarsubtitle" id="headerbarsubtitle" placeholder="Header Sub Title " value="">
                                                 
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>X-Coordinate Title ( --- ) <span class="error">*</span></label>
                                                 <input type="text" class="form-control" name="xcordtitle" id="xcordtitle" placeholder="X-Coordinate Title " value="">
                                                 <div class="star" id="xcordtitle_error_message"></div>
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Y-Coordinate Title ( | ) <span class="error">*</span></label>
                                                 <input type="text" class="form-control" name="ycordtitle" id="ycordtitle" placeholder="Y-Coordinate Title " value="">
                                                 <div class="star" id="ycordtitle_error_message"></div>
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>X-Coordinate ( --- ) (Comma Separated Values with one Space) <span class="error">*</span></label>
                                                 <input type="text" class="form-control" name="xcord" id="xcord" placeholder="X-Coordinate " value="">
                                                 <div class="star" id="xcord_error_message"></div>
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Bar Chart Value (Comma Separated Values with one Space) <span class="error">*</span></label>
                                                 <input type="text" class="form-control" name="bval" id="bval" placeholder="Bar Chart Value " value="">
                                                 <div class="star" id="bval_error_message"></div>
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Bar Graph Color (Comma Separated Values with one Space) <span class="error">*</span></label>
                                                 <input type="text" class="form-control" name="bcol" id="bcol" placeholder="Bar Chart Color " value="">
                                                 <div class="star" id="bcol_error_message"></div>
                                                 <div class="text-end pt-1">
                                                      <input type="color" id="colorpicker pt-3" value="#0000ff">
                                                 </div>
                                            </div>
                                            </div>
                                            
                                            <div class="col-lg-12">
                                            <div class="form-group">
                                                 <label>Bar Chart Format ($ or %) </label>
                                                 <select class="form-select" name="bformat" id="bformat">
                                                     <option value="">Bar Chart Format</option>
                                                     <option value="$">$</option>
                                                     <option value="%">%</option>
                                                 </select>
                                            </div>
                                            </div>
                                            
                                           
                                            <div class="col-lg-12">
                                            <div class="form-group text-center pt-3">
                                                 <button type="button" class="btn s-btn col-md-12" id="generate_bar_graph" name="generate_bar_graph">Generate Graph(Click Button To Visualise Your Graph)</button>
                                            </div>
                                            </div>
                                            
                                        
                                        </div>
                                        
                                        <div class="row">
                                            <div id="bar_graphG" class="shadow p-4 mb-5 bg-white" style="display:none;">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12" id="bar-chart-graph" style="display:none;">
                                         <div class="form-group" style="padding-top:20px;">
                                             <label>Script For Bar Chart</label>
                                             <input type="text" id="barscript" name="barscript" class="form-control" style="height:33px;" readonly>
                                         </div>
                                        </div>
                                    </div>   
                                    <!--End Bar Chart-->
                                    
                            
                                        <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <div class="radio">
                                                        <label class="padding-0">
                                                            <input type="radio" name="status" id="status1" value="Active" <?php echo (isset($chart_details_specific['status']) && $chart_details_specific['status'] == 'Active'|| $chart_details_specific['status'] == '' ) ? "checked" : ""; ?>>
                                                            <span class="cr"><i class="cr-icon fa fa-check"></i></span>
                                                            Active
                                                        </label>
                                                    </div>
                                                    <div class="radio">
                                                        <label class="padding-0">
                                                            <input type="radio" name="status" id="status2" value="Inactive" <?php echo (isset($chart_details_specific['status']) && $chart_details_specific['status'] == 'Inactive') ? "checked" : ""; ?>>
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
<style>
    .tox-promotion{display:none !important;}
</style>

<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/drilldown.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<!-- Bar Graph -->
<script>
    $(document).ready(function() {
        $("#generate_bar_graph").click(function() {
            
             var hmaintitle = $("#headerbartitle").val();
             
                         
            // Example usage:
            var barScriptID = generateUniqueBarScriptID();
                
             if (!hmaintitle) {
                alert("Report Title is Empty");
                return;
            }
            
            $("#bar_graphG").show();
            $("#bar-chart-graph").show();
            $("#barscript").val('<div class="position-relative shadow p-4 mb-5 bg-white"><div id="'+barScriptID+'" class="graph_chart_view"> Bar Graph </div></div>');
            $("#stat_graph_id").val(barScriptID);
            var hsubtitle = $("#headerbarsubtitle").val();
            var xcordtitle = $("#xcordtitle").val();
            var ycordtitle = $("#ycordtitle").val();
            var xcordinate = $("#xcord").val().split(', ').map(function(item) {
                return item.trim(); // Trimming any extra spaces
            });
            var barvalue = $("#bval").val().split(', ').map(Number);
            var barcol = $("#bcol").val().split(', ').map(function(item) {
                return item.trim(); // Trimming extra spaces
            });
            var bformat = $("#bformat").val();

            // Format based on the bar format
            var formatdata;
            if (bformat == "$") {
                formatdata = bformat + '{point.y:.1f}';
            } else if (bformat == "%") {
                formatdata = '{point.y:.1f}' + bformat;
            } else {
                formatdata = '{point.y:.1f}';
            }

            var bardata = [];
            for (var i = 0; i < xcordinate.length; i++) {
                var Headerbar = {
                    name: xcordinate[i],
                    y: barvalue[i],
                    color: barcol[i]
                }
                bardata.push(Headerbar);
            }

            // Highcharts configuration
            Highcharts.chart('bar_graphG', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: hmaintitle,
                    align: 'left',
                    style: {
                        fontSize: '15px',
                        fontWeight: 'bold'
                    }
                },
                subtitle: {
                    text: hsubtitle,
                    align: 'left',
                    style: {
                        fontSize: '12px'
                    }
                },
                xAxis: {
                    categories: xcordinate,
                    title: {
                        text: xcordtitle
                    },
                    labels: {
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ycordtitle,
                        style: {
                            fontSize: '14px'
                        }
                    },
                    stackLabels: {
                        enabled: false
                    }
                },
                legend: {
                    align: 'center',
                    verticalAlign: 'bottom',
                    backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
                    borderColor: '#CCC',
                    borderWidth: 1,
                    shadow: false,
                    itemStyle: {
                        fontSize: '12px'
                    }
                },
                tooltip: {
                    headerFormat: '<b>{point.x}</b><br/>',
                    pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}',
                    style: {
                        fontSize: '12px'
                    }
                },
                plotOptions: {
                    column: {
                        stacking: 'normal',
                        dataLabels: {
                            enabled: true,
                            format: formatdata
                        }
                    }
                },
                series: [{
                    name: xcordtitle,
                    data: bardata
                }]
            });
        });
    
    function generateUniqueBarScriptID() {
    var letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    var digits = '0123456789';
    
    // Generate 5 random uppercase letters
    var randomLetters = '';
    for (var i = 0; i < 5; i++) {
        randomLetters += letters.charAt(Math.floor(Math.random() * letters.length));
    }

    // Generate 5 random digits
    var randomDigits = '';
    for (var j = 0; j < 5; j++) {
        randomDigits += digits.charAt(Math.floor(Math.random() * digits.length));
    }

    // Concatenate letters and digits to form the ID
    var uniqueID = randomLetters + randomDigits;
    
    return uniqueID;
}    
        
    });
</script>
<!--End Bar Graph -->
<script src="https://cdn.tiny.cloud/1/rq21nep9x685euodgqcz9zazuspsjti0u00fr60g5c5rlp6b/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://code.jquery.com/jquery-latest.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/tinymce.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/skins/ui/oxide/content.min.css" rel="stylesheet">
<script>
tinymce.init({
    selector: "textarea:not(#barscript)", // Exclude the textarea with ID 'barscript'
    plugins: 'advlist autolink lists link image imagetools charmap print preview hr anchor pagebreak table paragraphgroup code',
    toolbar: 'undo redo | h1 h2 h3 h4 h5 h6 | styleselect | forecolor | bold italic | paragraphgroup | alignleft aligncenter alignright alignjustify | code | outdent indent | link image | code | numlist bullist table ',
    skin: 'outside',
    forced_root_block : 'p',
	image_title: true
});
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" ></script>
<script>
$(document).ready(function(){
  
  $(function () {
	$('#pubdate').datepicker({
   format: 'yyyy-mm-dd' 
  });
  });
});
</script>
</body>
</html>