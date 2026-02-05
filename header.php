<?php
require_once("precedence/classes/cls-category.php");
$obj_category = new Category();
if(isset($_GET['q']))
{
    $srchkeyword=$_GET['q'];
}
else
{
    $srchkeyword="";
}
$fields_category = "catId,catName,slug";
$condition_category="`predr_category`.`status`='Active'";
$category_details=$obj_category->getCategoryDetails($fields_category, $condition_category, '', '', 0);

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $meta_title; ?></title>
<?php if(isset($meta_title)){ ?>
<meta name="title" content="<?php echo $meta_title;?>">
<?php } ?>
<?php if(isset($meta_description)){ ?>
<meta name="description" content="<?php echo $meta_description;?>">
<?php } ?>
<?php if(isset($meta_keyword)){ ?>
<meta name="keywords" content="<?php echo $meta_keyword;?>">
<?php } ?>
<?php  $current_url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";         
 echo '<link rel="canonical" href="' . $current_url . '">';?>
<?php if(isset($noindex) && !empty($noindex)){ ?>
<meta name="robots" content="noindex">
<meta name="googlebot" content="noindex">
<?php } ?>
<?php if(isset($indexYes) && !empty($indexYes)){ ?>
<meta name="Robots" content="index, follow" />
<?php } ?>
<?php if(isset($social) && !empty($social)){ ?>

<meta content="summary_large_image" name="twitter:card"/>
<meta content="@Statifacts" name="twitter:site"/>
<meta content="<?php if(isset($meta_title) && !empty($meta_title)){ echo $meta_title; }else{ echo ""; } ?>" name="twitter:title" />
<meta content="<?php if(isset($meta_description) && !empty($meta_description)){ echo $meta_description; }else{ echo ""; } ?>" name="twitter:description" /> 
<meta content="<?php echo str_replace("../insightimg","https://www.statifacts.com/insightimg",$firstImageSrc); ?>" />
<meta name="twitter:image:alt" content="<?php if(isset($meta_title) && !empty($meta_title)){ echo $meta_title; }else{ echo ""; } ?>" />
<meta property="og:image:secure_url" content="<?php echo htmlspecialchars(str_replace("../insightimg", "https://www.statifacts.com/insightimg", $firstImageSrc), ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:title" content="<?php if(isset($meta_title) && !empty($meta_title)){ echo $meta_title; }else{ echo ""; } ?>" />
<meta property="og:description" content="<?php if(isset($meta_description) && !empty($meta_description)){ echo $meta_description; }else{ echo ""; } ?>" />
<meta property="og:image" content="<?php echo str_replace("../insightimg","https://www.statifacts.com/insightimg",$firstImageSrc); ?>" />
<meta property="og:url" content="<?php echo SITEPATH.'outlook/'.$_GET['slug']; ?>" />
<meta property="og:type" content="article" />
<meta property="og:site_name" content="Statifacts" />
<?php } ?>
<link rel="icon" href="<?php echo SITEPATH;?>favicon.ico"/>
<!-- Bootstrap CSS -->
<link rel="preload" as="style" href="<?php echo SITEPATH;?>css/style.css?v=1.0" type="text/css" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/style.css" type="text/css">
<link rel="preload" as="style" href="<?php echo SITEPATH;?>css/home.css?v=1.0" type="text/css" crossorigin="anonymous">
<?php if($page=="index"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/home.css" type="text/css">
<?php }?>
<?php if($page=="aboutus"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/about-us.css" type="text/css">
<?php }?>
<?php if($page=="pricing"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/pricing.css" type="text/css">
<?php }?>
<?php if($page=="common"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/common.css" type="text/css">
<?php }?>
<?php if($page=="services"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/services.css" type="text/css">
<?php }?>
<?php if($page=="thank-you"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/thank-you.css" type="text/css">
<?php }?>
<?php if($page=="report-list"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/report-list.css" type="text/css">
<?php }?>
<?php if($page=="report-detail"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/report-details.css" type="text/css">
<?php }?>
<?php if($page=="search"){ ?>
<link rel="stylesheet" href="<?php echo SITEPATH;?>css/search.css" type="text/css">
<?php }?>

<?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
    <meta name="google-site-verification" content="mAUV-OxU9GH1TDpOzFOOQBIaU28K9NpEQUd7E8vm_mU" />
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-H59X61YMTP"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-H59X61YMTP');
</script>
<?php endif; ?>
    <script type="application/ld+json" data-structured-data="">
    [
        {
            "@context": "https://schema.org/",
            "@graph": [
                {
                    "@context": "https://schema.org",
                    "@type": "Organization",
                    "url": "https://www.statifacts.com",
                    "name": "Statifacts",
                    "logo": {
                        "@type": "ImageObject",
                        "url": "https://www.statifacts.com/images/statifacts-logo.svg"
                    }
                },
                {
                    "@context": "https://schema.org",
                    "@type": "WebSite",
                    "url": "https://www.statifacts.com",
                    "name": "Statifacts",
                    "alternateName": "Statifacts: The Statistics Hub for Market Data, Research, and Insights",
                    "potentialAction": {
                        "@type": "SearchAction",
                        "target": "https://www.statifacts.com/search.php?q={query}",
                        "query-input": "required name=query"
                    }
                }
            ]
        }
    ]
    </script>
    <style>
   .cookieConsent {
  display: none;
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  background: #ffffff;
  border-top: 1px solid #ddd;
  padding: 1rem 5rem;
  box-shadow: 0 -2px 8px rgba(0,0,0,0.1);
  z-index: 99999;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  font-size: 14px;
}

.cookieConsent p {
  margin: 0;
  color: #333;
  flex: 1 1 60%;
}

.cookie-buttons {
  display: flex;
  gap: 10px;
  flex: 1 1 auto;
  justify-content: flex-end;
  align-items: center;
}

.cookie-settings {
  color: #0F297A;
  text-decoration: underline;
  font-weight: 500;
}

.btn-reject, .btn-accept {
  border: none;
  padding: 0.7rem 2rem;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
}

.btn-reject {
  background: #e0e0e0;
  color: #333;
}

.btn-accept {
  background: #0F297A;
  color: #fff;
}
</style>
  </head>
  <body>
          <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
    <!-- Cookie Consent Banner -->
           <div id="cookieConsent" class="cookieConsent" style="display:none;">
         
          <div class="cookie-buttons">
               <p>
            By clicking “Accept All Cookies” you agree to the storing of cookies on your device 
            to enhance site navigation, analyze site usage, and assist in our marketing efforts.
          </p>
            <a href="<?php echo SITEPATH; ?>privacy-policy" target="_blank" class="cookie-settings">Privacy Policy</a>
            <button id="rejectCookies" class="btn-reject">Reject All</button>
            <button id="acceptCookies" class="btn-accept">Accept All Cookies</button>
          </div>
        </div>

  
<?php endif; ?>
    <header class="top-navbar home-navbar bg-light-blu shadow" id="myHeader">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
              <a class="navbar-brand" href="<?php echo SITEPATH;?>" title="<?php echo SITETITLE ?>">
                <img src="<?php echo SITEPATH;?>images/statifacts-logo.svg" alt="Statifacts" title="Statifacts" class="img-fluid"
                width="170" height="70"> 
              </a>
              <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-menubar" aria-controls="offcanvas-menubar" 
              aria-label="Name">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                  <li class="nav-item">
                    <a class="nav-link active" href="<?php echo SITEPATH;?>">Home</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>outlook">Databook</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>chart-listing">Chart Library</a> 
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>about-us">About Us</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>contact-us">Contact Us</a>
                  </li>
                  <form class="d-flex mb-0 search-btn-inner" action="<?php echo SITEPATH; ?>search.php" method="GET">
                    <input class="form-control" type="text" id="search-holder" name="q" placeholder="Search" aria-label="Search" required>
                    <button class="btn me-4" type="submit">
                        <img src="<?php echo SITEPATH;?>images/search-icon-1.png" alt="search-icon" class="img-fluid" width="18" height="18">
                    </button>
                 </form>
                 <li class="nav-item mt-2">
                    <button class="nav-link btn common-btn text-white login-btn" data-bs-toggle="modal" data-bs-target="#login">Login</button>
                 </li>
                </ul>
              </div>
            </div>
        </nav>
    </header>
    
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvas-menubar" aria-labelledby="offcanvas-menubar">
      <div class="offcanvas-header">
          <img src="<?php echo SITEPATH;?>images/statifacts-logo.svg" alt="Statifacts" title="Statifacts" class="img-fluid"
            width="170" height="70">
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" href="<?php echo SITEPATH;?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo SITEPATH;?>outlook">Datasets</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo SITEPATH;?>chart-listing">Chart Library</a> 
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo SITEPATH;?>about-us">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo SITEPATH;?>contact-us">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>