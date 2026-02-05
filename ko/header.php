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
<html lang="ko">
  <head>
<!-- Required meta tags -->
<title><?php echo $meta_title; ?></title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if(isset($meta_keyword)){ ?>
<meta name="keywords" content="<?php echo $meta_keyword;?>">
<?php } ?>
<?php if(isset($meta_description)){ ?>
<meta name="description" content="<?php echo $meta_description;?>">
<?php } ?>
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
<?php if(isset($meta_title)){ ?>
<meta name="title" content="<?php echo $meta_title;?>">
<?php } ?>
<?php  $current_url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";         
 echo '<link rel="canonical" href="' . $current_url . '">';?>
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
    
    <script type="text/javascript" src="https://cdn.weglot.com/weglot.min.js"></script>
<script>
    Weglot.initialize({
        api_key: 'wg_53a2d393b6c67637600120062165d9516'
    });
</script>
    
  </head>
  <body>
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
                  <!--<li class="nav-item dropdown">-->
                  <!--  <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Categories</a>-->
                  <!--  <div class="dropdown-menu" aria-labelledby="navbarDropdown">-->
                  <!--      <div class="submenu-list">-->
                  <!--          <ul class="list-unstyled category-submenu-list">-->
                  <!--          <?php foreach($category_details as $cat) {?>    -->
                  <!--              <li>-->
                  <!--                  <a href="<?php echo SITEPATH; ?>industry/<?php echo $cat['slug']; ?>"><?php echo $cat['catName']; ?></a>-->
                  <!--              </li>-->
                  <!--          <?php } ?>     -->
                  <!--          </ul>-->
                  <!--      </div>-->
                  <!--  </div>-->
                  <!--</li>-->
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>chart-listing">Chart Library</a> 
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>about-us">About Us</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEPATH;?>contact-us">Contact Us</a>
                  </li>
                  <form class="d-flex mb-0 search-btn-inner" action="search.php" method="GET">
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
    
    <div class="modal fade mobile-modal-new" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <div class="site-mobile-menu-close mt-3">
                <span class="js-menu-toggle text-white search-bar-close">
                    <img src="<?php echo SITEPATH;?>images/close-icon.png" alt="towards-healthcare" class="img-fluid"
                    width="15" height="15" data-bs-dismiss="modal" aria-label="Close">
                </span>
            </div>
            <div class="wrapper">
                <div class="text-center">
                    <a class="navbar-brand" href="<?php echo SITEPATH;?>">
                        <img src="<?php echo SITEPATH;?>images/towards-healthcare-logo-lg.png" alt="towards-healthcare" class="img-fluid company-logo" width="150" height="44">
                    </a>
                </div>
                <div id="form">
                    <img src="<?php echo SITEPATH;?>images/search-inner-icon.png" alt="search-icon" class="img-fluid search-tab-logo search-icon search-icon-mob" width="30" height="30">
                    <input class="popup-search1" type="search" placeholder="Find Industry Insights" id="search-holder" name="search" autofocus>
                    <!--<button id="start-record-btn1" title="Search by voice" class="sp-icon">-->
                    <!--    <img src="<?php echo SITEPATH;?>images/voice.png" id="voiceSpeakMob" class="img-fluid voice-icon">-->
                    <!--    <img src="<?php echo SITEPATH;?>images/voice-search.gif" id="voiceGifMob" style="display:none;" class="img-fluid voice-icon">-->
                    <!--</button>-->
                    <div class="searchrow">
                        <div class="col-md-12">
                            <div id="searchpopup" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
     <div class="modal fade login-modal" id="login" tabindex="-1" aria-labelledby="loginLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-body padding-right-left-1">
                <div class="row">
                    <div class="col-md-6 social-btn pb-0">
                        <h2 class="space-bottom-7 text-center p-ttl fw-nml">Log in to your account</h2>
                        <form action="" method="POST" name="login-form" class="form-control border-0">
                            <div>
                                <p class="text-end fs-6 text-secondary">Required Fields*</p>
                            </div>
                            <div class="form-group d-flex align-items-center position-relative">
                              <input type="text" class="form-control" placeholder="Login/User Name *" required="">
                              <img src="<?php echo SITEPATH;?>images/user-id-icon.webp" alt="user-id-icon" class="img-fluid">
                            </div>
                            <div class="form-group d-flex align-items-center position-relative">
                              <input type="password" class="form-control" placeholder="Password*" required="">
                               <img src="<?php echo SITEPATH;?>images/lock-icon.webp" alt="user-id-icon" class="img-fluid">
                            </div>
                            <div class="d-flex justify-content-between">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="RM">
                                  <label class="form-check-label" for="RM">
                                    Remenber Me
                                  </label>
                                </div>
                                <a href="#" class="a-link pt-0">Forgot Password</a>
                            </div>
                            <div class="text-center pb-4 border-bottom">
                                <button class="btn common-btn margin-top-1 mb-5">
                                    Login
                                </button>
                            </div>
                            <p class="pt-3">  
                                Information on when we delete personal data, the countries where we save data (e.g., US, EU, Singapore), and the companies we
                                collaborate with can be found in our <a href="#" class="text-primary fw-normal">privacy statement.</a>
                            </p>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <div class="dark-bl p-all reg-form ms-6">
                            <div class="modal-header border-bottom-0 position-relative p-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    <img src="<?php echo SITEPATH;?>images/close-icon.webp" alt="" class="img-fluid" width="24" height="24">
                                </button>
                            </div>
                            <img src="<?php echo SITEPATH;?>images/statifacts-logo-white.svg" alt="" class="img-fluid d-block m-auto space-top-bottom-1" width="150" height="100">
                            <p class="text-white">
                                Our customers work more efficiently and benefit from
                            </p>
                            <ul class="ps-4">
                                <li>Full access to all statistics</li>
                                <li>1,000,000 market and customer data sets</li>
                                <li>Download as XLS, PDF & PNG</li>
                            </ul>
                            <div class="text-center">
                                <a href="<?php echo SITEPATH;?>register" class="btn btn-4 common-btn margin-top-1">
                                    Register Now
                                </a>
                            </div>
                        </div>
                        <div class="ps-5">
                            <h5 class="font-16 pt-5">Other services</h5>
                            <a href="#" class="a-link d-block pt-0 pb-2">Campus Access</a>
                            <a href="#" class="a-link d-block pt-0 pb-2">Resend confirmation mail</a>
                            <a href="#" class="a-link d-block pt-0">Contact Us</a>
                        </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>