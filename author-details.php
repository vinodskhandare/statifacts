<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-author.php");
$obj_report = new Report();
$obj_author = new Author();
$_SESSION['captcha']=rand(1000,9999);
$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);
$page = "common"; 
$meta_title="Author - Statifacts";
$meta_keyword="";
$meta_description="";
$noindex="noindex";
$author_id = $_GET['authorid'];

  $fields_report="*";
    $condition_report="`predr_reports`.`author_id`='".$author_id."'";
    $reports = $obj_report->getReportDetails($fields_report,$condition_report,'','',0);
   

 $fields_author = "*";
    $condition_author="`predr_author`.`author_id`='".$author_id."'";
    $author_details=$obj_author->getAuthorDetails($fields_author, $condition_author, '', '', 0);
    $author_details=end($author_details);
?>
<?php include('header.php')?>

<link rel="stylesheet" href="<?php echo SITEPATH; ?>css/report-list.css" type="text/css">

<div class="ptb-1">
    <div class="container plr">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb mb-0">
                  <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">Home</a>
                    </li>
                     <li class="breadcrumb-item">
                        Author
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $author_details['author_name']; ?></li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="bg-light-pista ptb border-right-left">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3">
                <div class="text-center">
                    <img src="https://www.statifacts.com/author-img/<?php echo $author_details['author_pic']; ?>" class="img-fluid border-al me-4" width="240">
                </div>
            </div>
            <div class="col-md-9">
                <div class="author-data padding-right">
                    <h2><?php echo $author_details['author_name']; ?></h2>
                <div> 
                   <?php $description = $author_details['author_description2'];
                        $updated_description = preg_replace('/<p(.*?)>/', '<p class="para"$1>', $description);
                        echo $updated_description; ?>
                </div>
                    <span class="purple-txt para">Email: <a href="mailto: sales@statifacts.com">sales@statifacts.com</a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ptb pt-3">
    <div class="container">
        <div id="report-container">
            <!-- Reports will be loaded here dynamically -->
        
                         <?php  if (!empty($reports)): 
                                foreach ($reports as $row): ?>
                                    <div class="row space-top-bottom-2">
                                        <div class="col-md-10 offset-md-1 border-bottom">
                                            <div class="report-lst-main">
                                                <h2 class="ttl-h3">
                                                    <a href="https://www.statifacts.com/outlook/<?php echo htmlspecialchars($row['slug']); ?>" target="_blank">
                                                        <?php echo htmlspecialchars($row['reportSubject']); ?>
                                                    </a>
                                                </h2>
                                                <p class="para">
                                                    <?php echo htmlspecialchars($row['meta_description']); ?>
                                                </p>
                                                 <p class="ttl-h3 pt-3 pb-2 rprice">$ 1550</p>
                                                <p class="date">
                                                    <?php echo date("D M d Y", strtotime($row['reportDate'])); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; 
                            else: ?>
                                <p>No reports found.</p>
                            <?php endif; ?>
                             
                            
            </div>
        <div class="loader">
            <img src="https://www.statifacts.com/images/loading.gif" alt="Loading..." class="loading-img" style="display: none;">
        </div>
        <!-- Sentinel Element -->
        <div id="sentinel" style="height: 1px;"></div> <!-- This is the observer trigger -->
    </div>
</div>