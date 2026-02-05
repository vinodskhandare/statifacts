<?php
require_once("classes/cls-media.php");

$obj_media = new Media();

if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
}


if(isset($_GET['editimgid']))
{
    $fields="*";
    $condition = "`predr_media`.`id`='".$_GET['editimgid']."'";
    $media_edits = $obj_media->getMediaDetails($fields, $condition, '', '', 0);
    $media_edit = end($media_edits);
}
?>

<style>
    .field-icon {
  float: right;
  margin-left: -25px;
  margin-top: -25px;
  position: relative;
  z-index: 2;
  margin-right: 0.5rem;
}
.clipboard {
  position: relative;
}
/* You just need to get this field */
.copy-input {
  max-width: 500px;
  width: 70%;
  cursor: pointer;
  /*background-color: #eaeaeb;*/
  border:none;
  color:#6c6c6c;
  font-size: 14px;
  border-radius: 1px;
  padding: 7px;
  border:1px solid #010B44;
  font-family: 'Montserrat', sans-serif;
  background-color: #e9ecef;
  opacity: 1;
  background-clip: padding-box;
    border: 1px solid #ced4da;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0.25rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
  /*box-shadow: 0 3px 15px #b8c6db;*/
  /*-moz-box-shadow: 0 3px 15px #b8c6db;*/
  /*-webkit-box-shadow: 0 3px 15px #b8c6db;*/
}
.copy-input:focus {
  outline:none;
}

.copy-btn {
  /*width:40px;*/
  background-color: #010B44;
  font-size: 14px;
  padding: 6px 9px;
  border-radius: 0px;
  border:none;
  color:#fff;
  margin-left:-4px;
  height:30px;
  /*transition: all .4s;*/
}
.copy-btn:hover {
  /*transform: scale(1.3);*/
  color:#fff;
  cursor:pointer;
}

.copy-btn:focus {
  outline:none;
}

.copied {
  font-family: 'Montserrat', sans-serif;
  width: 75px;
  display: none;
  position:fixed;
  /*top: 284px;*/
  left: 580px;
  right: 0;
  margin: auto;
  color:#000;
  padding: 10px 10px;
  background-color: #fff;
  border-radius: 5px;
  box-shadow: 0 3px 15px #b8c6db;
  -moz-box-shadow: 0 3px 15px #b8c6db;
  -webkit-box-shadow: 0 3px 15px #b8c6db;
}
.active{
    background:#010B44 !important;
    color:#fff !important;
}
</style>
<link rel="stylesheet" href="<?php echo SITEADMIN; ?>dist/css/lightbox.min.css">
<?php include('header.php')?>

<?php include('sidebar-menu.php')?>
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
                        <h5 class="page-header mb-2"><i class="fa fa-user"></i> Import Graphs</h5>
                    </div>
                    <div class="col-md-5">
                         <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
                
                
                <!-- /.row -->
             <div class="row">
                <div class="col-lg-10 offset-lg-1 ft-size">
                        <div class="panel panel-default">
                          <!--  <div class="panel-heading">
                                General User Form
                            </div>-->
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                
                                <!-- Form to upload CSV -->
                                <form id="importForm" action="importGraph-verify.php" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="reportId">Report ID</label>
                                            <input type="text" name="reportId" class="form-control" id="reportId" required>
                                        </div>
                                
                                        <div class="col-md-8">
                                            <label for="file" style="color:blue;font-size: 13px;">Select CSV file:</label>
                                            <input type="file" name="file" id="file" class="form-control" accept=".csv" required>
                                        </div>
                                    </div>
                                
                                    <div class="row pt-5">
                                        <div class="col-md-12 text-center">
                                            <input type="submit" class="btn btn-primary w-25 form-control" value="Verify">
                                            <br>
                                            <p id="error-message" style="color:red;" class="pt-4"></p>
                                        </div>
                                    </div>
                                </form>
                                
                            </div>
                </div>
            </div>
                
                 <div class="col-lg-10 offset-lg-1 ft-size">
                        <div class="panel panel-default">
                          <!--  <div class="panel-heading">
                                General User Form
                            </div>-->
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                
                                <!-- Form to upload CSV -->
                                <form action="<?php echo SITEADMIN; ?>importGraph-actioncopy.php" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        
                                        <div class="col-md-4">
                                            <label for="csv_file">Report ID</label>
                                            <input type="text" name="reportId" class="form-control" id="reportId" required>
                                        </div>
                                        
                                        <div class="col-md-8">
                                            <label for="csv_file" style="color:blue;font-size: 13px;">Select CSV file: </label>
                                            <input type="file" name="file" id="file" class="form-control" accept=".csv" required>
                                        </div>
                                        
                                    </div>
                                      
                                        <div class="row pt-5">
                                            <div class="col-md-12 text-center">
                                               <input type="submit" class="btn btn-primary w-25 form-control" value="Upload">
                                               <br>
                                            <p style="color:green;" class="pt-4"><?php if(isset($_SESSION['success']) && !empty($_SESSION['success'])){ echo $_SESSION['success']; } ?></p>
                                            </div>
                                        </div>
                                    
                                </form>
                                
                            </div>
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
   <?php unset($_SESSION['success']); ?>
 <?php include("footer.php"); ?>
<script src="<?php echo SITEADMIN; ?>dist/js/lightbox-plus-jquery.min.js"></script>
<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
<script src="<?php echo SITEADMIN; ?>js/add-media.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<style>
    .sr-only{display:none!important;}
</style>

<script>
document.getElementById('importForm').addEventListener('submit', function(event) {
    const fileInput = document.getElementById('file');
    const file = fileInput.files[0];
    const errorMessage = document.getElementById('error-message');
    
    // Reset error message
    errorMessage.innerText = '';

    if (!file) {
        errorMessage.innerText = 'Please select a CSV file.';
        event.preventDefault();
        return;
    }

    const validMimeTypes = ['text/csv', 'application/vnd.ms-excel'];
    if (!validMimeTypes.includes(file.type)) {
        errorMessage.innerText = 'The file must be in CSV format.';
        event.preventDefault();
        return;
    }

    // Additional validation can be added here if needed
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