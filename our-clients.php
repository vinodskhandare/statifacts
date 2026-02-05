<?php
require_once("precedence/classes/cls-report.php");

$page = "common"; 

$meta_title = "Our Clients | Trusted Global Brands & Partners | Statifacts";

$meta_description = "Discover the global brands and organizations that trust Statifacts for data-driven insights, market intelligence, and strategic business solutions.";

$meta_keyword = "Statifacts, Our Clients, Trusted Partners, Market Intelligence, Data Analytics";

$noindex = "noindex";

$clients = [
  "stat1","stat2","stat3","stat4","stat5","stat1",
];
?>

<?php include("header.php")?>
<style>
    .client-logo-box {
    background: #fff;
    padding: 3px 10px;
    text-align: center;
    border-radius: 6px;
    height: 85%;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    box-shadow: 0px 0px 24px 0px #0F297A17;
    overflow: hidden;
    width: 95%;
}

</style>
    <div class="ptb-1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb  mb-0 ">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Our Clients</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

  <div class="container">
    <div class="row text-center">
      <?php 
        for ($i = 1; $i <= 8; $i++) {
      ?>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
          <div class="client-logo-box">
            <img 
              src="<?= SITEPATH; ?>images/stat<?= $i; ?>.webp" 
              alt="Stat Logo <?= $i; ?>" 
              class="img-fluid"
            >
          </div>
        </div>
      <?php } ?>
    </div>
  </div>



<?php include("footer.php")?>
