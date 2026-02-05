<?php
require_once("classes/cls-paylink.php");

$obj_paylink = new Paylink();

if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
}

?>
<style>
input[type="checkbox"] {
	 height: 0;
	 width: 0;
	 visibility: hidden;
}
 .toglabel {
	 cursor: pointer;
	 text-indent: -9999px;
	 width: 44px;
	 height: 25px;
	 background: #f81708;
	 display: block;
	 border-radius: 100px;
	 position: relative;
	 content: "No";
	 color:#fff;
	 margin-top: -11px;
}
 .toglabel:after {
	 content: "No";
	 position: absolute;
	 top: 3px;
	 left: 5px;
	 width: 18px;
	 height: 18px;
	 background: #fff;
	 border-radius: 90px;
	 transition: 0.3s;
}
 input:checked + .toglabel {
	 background: #34a615;
	  
}
 input:checked + .toglabel:after {
	 left: calc(100% - 5px);
	 transform: translateX(-100%);
}
 .toglabel:active:after {
	 width: 130px;
}
</style>

<?php include('header.php')?>

<?php include('sidebar-menu.php')?>
    <div class="home-section">
    <?php include("top-bar.php"); ?>
    <section class="common-space pt-3_7">
    <div class="container">
            <div class="row d-flex align-items-center pb-3 light-bg">
                    <div class="col-md-3">
                        <h5 class="page-header"><i class="fa fa-user"></i> Manage Payment Status</h5>
                        <!--<ol class="breadcrumb">
                            <li><a href="index.php">Dashboard</a></li>
                            <li class="active">Manage Payment Link</li>
                        </ol>-->
                        
                    </div>
                       <div class="col-md-3"></div>
                    <div class="col-md-3">
                         <a href="<?php echo SITEADMIN; ?>add-postinvoice.php" class="s-btn ml-1 btn">
                            <i class="fa fa-plus-circle"></i>
                                Add Invoice
                        </a>
                    </div>
                    <div class="col-md-3">
                        
                            <select class="form-select" aria-label="Default select example" id="formtype" name="formtype">
                              <option value="">All</option>
                              <option value="Pending">Pending</option>
                              <option value="Completed">Completed</option>
                             </select>
                        
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <?php if (isset($_SESSION['success'])) { ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close border-0" data-bs-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <?php
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                        
                    </div>
                <?php } elseif (isset($_SESSION['error'])) { ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close border-0" data-bs-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                        
                    </div>
                <?php } ?>
                <!-- /.row -->

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="table-responsive bg-white position-relative" id="target-content">
                           
                        </div>
                    </div>
                </div>
            </div>
       </section>
   </div>
<!--PA Details View Modal HTML -->
<div class="modal fade" id="viewLead" aria-labelledby="leadsLabel" aria-hidden="true" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Lead Detail</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close" id="lead_close"></button>
      </div>
      <div class="modal-body">
          
               <div class="bg-white position-relative" id="lead-content">
                   
                </div>
      </div>
      <div class="modal-footer">
         <button type="button" class="btn reset-btn" data-dismiss="modal" id="lead_close1">Close</button>
      </div>
    </div>
  </div>
</div>
 <?php include('footer.php') ?>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
   <script type="text/javascript">
        $(document).ready(function () {
         $.ajax({
				url: "<?php echo SITEADMIN; ?>manage-paymentStatus.php",
				type: "GET",
				data: {
					page : "1"
				},
				cache: false,
			    beforeSend: function(){
                },
				success: function(dataResult){
				    //alert(dataResult);
				   // $("#loader1").hide();
					$("#target-content").html(dataResult);
					$(".pageitem").removeClass("active");
					$("#1").addClass("active");
				}
			});
        });
        
    </script>
  <script>
    $(document).ready(function(){
        $("#formtype").change(function(){
            var formtype = $(this).val();

            $.ajax({
                url: "<?php echo SITEADMIN; ?>manage-paymentStatus.php",
                type: "GET",
                data: {
                    page: "1",
                formtype: formtype
                },
                cache: false,
                beforeSend: function(){
                    // Show image container
                    $("#target-content").html("");
                    $("#loader1").show();
                },
                success: function(dataResult){
                    // alert(dataResult);
                    $("#loader1").hide();
                    $("#target-content").html(dataResult);
                    $(".pageitem").removeClass("active");
                    $("#1").addClass("active");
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