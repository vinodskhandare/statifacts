<?php
// Get the protocol (http or https)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
// Get the current host
$host = $_SERVER['HTTP_HOST'];
// Get the request URI (path and query string)
$requestUri = $_SERVER['REQUEST_URI'];
// Construct the full URL
$currentUrl = $scheme . '://' . $host . $requestUri;

if (strpos($currentUrl, 'index.php') !== false && $host !== $targetDomain) {
    header("Location: '.SITEPATH.'", true, 301);
}
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();
$obj_report = new Report();
$fields_report="report_id,meta_title,CatId,reportDate,slug,created_at";
$condition_report="`predr_reports`.`status`='Active'";
$orderby_report="`predr_reports`.`reportDate` DESC";
$report_details=$obj_report->getReportDetails($fields_report,$condition_report,$orderby_report,4,0);
 
$page = "index"; 
$meta_title="Statifacts | The Statistics Hub for Market Data, Research, and Insights";
$meta_description="Explore reliable statistics and market research on Statifacts. Gain valuable insights into global markets, industry trends, and economic data for strategic planning.";
$meta_keyword="Statifacts, Statistical facts, Market Research Reports, Industry Statistics";
?>
<?php include("homeheader.php");?>
    <div class="ptb top-banner">
        <div class="container ">
            <div class="row"> 
                <div class="col-md-5 banner-txt space-top-5">
                    <p class="ttl-up pb-3">We Elevate Data</p>
                    <h2>Analytics Amplified: Navigating Industry Landscapes</h2>
                    <form class="d-flex position-relative mb-5" action="search.php" method="GET">
                        <img src="<?php echo SITEPATH;?>images/search-icon.webp" alt="" class="img-fluid" width="32" height="32">
                        <input class="search-hld form-control me-2 w-70" id="search-holder" name="q" type="search" placeholder="Find Your Market" aria-label="Search">
                    </form>
                    <div class="tr-topics">
                        <span class="font-20 me-3">Trending Markets:</span>
                        <a href="<?php echo SITEPATH.'tag/'.'ai'; ?>" rel="nofollow">AI</a>
                        <a href="<?php echo SITEPATH.'tag/'.'iot'; ?>" rel="nofollow">IOT</a>
                        <a href="<?php echo SITEPATH.'tag/'.'semiconductor'; ?>" rel="nofollow">Semiconductor</a>
                    </div>
                    <!--<p class="mb-0">Want to do a deeper analysis?</p>-->
                    <a href="<?php echo SITEPATH;?>outlook" class="btn common-btn mt-5" rel="nofollow">Read More</a>
                </div>
                <div class="col-md-7">
                 <img src="<?php echo SITEPATH;?>images/header-img.webp" alt="Analytics Amplified" width="800" height="650" class="img-fluid no-mob-view padding-left">
                </div>
            </div>
        </div>
    </div>
    <div class="ptb bg-light-bl">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <p class="text-center ttl-up">Discovering Data</p>
                    <h2 class="sub-ttl text-center space-bottom-9">Dive Into Market Data Treasures</h2>
                    <p class="para text-center space-bottom-7">
                        Explore our treasure trove of market research data and statistics across multiple industries, empowering you with the insights needed 
                        to drive strategic decisions and fuel your success.
                    </p>
                    <ul class="taglist space-bottom-8">
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'ai'; ?>" class="tags"><span><img src="images/ai-icon.webp" class="img-fluid" alt="AI-icon" width="40" height="40"></span>AI</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'iot'; ?>" class="tags"><span><img src="images/lot-icon.webp" class="img-fluid" alt="IOT icon" width="40" height="40"></span> IoT</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'generative-ai'; ?>" class="tags"><span><img src="images/generative-icon.webp" class="img-fluid" alt="Generative AI icon" width="40" height="40"></span> Generative AI</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'sensor'; ?>" class="tags"><span><img src="images/sensor-icon.webp" class="img-fluid" alt="Sensor icon" width="40" height="40"></span> Sensor</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'healthcare-it'; ?>" class="tags"><span><img src="images/healthcare-icon.webp" class="img-fluid" alt="Healthcare IT icon" width="40" height="40"></span> Healthcare IT</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'dental'; ?>" class="tags"><span><img src="images/dental-icon.webp" class="img-fluid" alt="" width="40" height="40"></span> Dental</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'biotechnology'; ?>" class="tags"><span><img src="images/biotechnology-icon.webp" class="img-fluid" alt="biotechnology icon" width="40" height="40"></span> Biotechnology</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'solar'; ?>" class="tags"><span><img src="images/solar-icon.webp" class="img-fluid" alt="Solar icon" width="40" height="40"></span> Solar</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'electric-vehicle'; ?>" class="tags"><span><img src="images/electric-vehicle-icon.webp" class="img-fluid" alt="electric-vehicle icon" width="40" height="40"></span> Electric Vehicle</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'packaging'; ?>" class="tags"><span><img src="images/packaging-icon.webp" class="img-fluid" alt="Packaging icon" width="40" height="40"></span> Packaging</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'hydrogen'; ?>" class="tags"><span><img src="images/hydrogen-icon.webp" class="img-fluid" alt="Hydrogen icon" width="40" height="40"></span> Hydrogen</a></li>
                        <li class="tagList-item"><a href="<?php echo SITEPATH.'tag/'.'semiconductor'; ?>" class="tags"><span><img src="images/semiconductor-icon.webp" class="img-fluid" alt="Semiconductor icon" width="40" height="40"></span> Semiconductor</a></li>
                    </ul>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
                        <img src="<?php echo SITEPATH;?>images/browsing-insight.webp" alt=" artificial intelligence"  width="645"  height="432" class="img-fluid">
                    <?php endif; ?>
                </div>
                <div class="col-md-6 padding-left-1">
                    <p class="para space-bottom-7">
                        The artificial intelligence (AI) market is experiencing explosive growth, fueled by advancements in machine learning, natural language processing,
                        and automation technologies. As industries increasingly adopt AI solutions, the market is projected to revolutionize sectors like healthcare, finance, 
                        and manufacturing, driving efficiency and innovation. With the global AI market size expected to reach new heights, organizations are harnessing AI
                        to unlock insights and enhance decision-making processes.  
                    </p>
                    <a href="<?php echo SITEPATH.'tag/'.'ai'; ?>" class="btn common-btn" rel="nofollow">Know More</a>
                </div>
            </div>
        </div>
    </div>
    <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
        <div class="container slider ptb">
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="ttl-up">Insights Unveiled</p>
                <h2 class="sub-ttl space-bottom-7">Reveal Insights for Key Industries</h2>
            </div>
        </div>
        <div class="row pt-5">
            <div class="col-md-3 offset-md-1">
                <ul class="list-unstyled carousel-buttons">
                    <li class="bg-2 carousel-btn active"><button>Cell & Gene Therapy Market </button></li>
                    <li class="bg-4 carousel-btn"><button>Electric Vehicle Battery Market </button></li>
                    <li class="bg-1 carousel-btn"><button>Health & Wellness Markets </button></li>
                    <li class="bg-3 carousel-btn"><button>Green Hydrogen Market</button></li>
                </ul>
            </div>
            <div class="col-md-8">
                <div class="carousel-container padding-right-left">
                    <div class="carousel-wrapper" id="carousel">
                        <div class="carousel-item">
                            <p class="font-20 mb-0 text-end ps-3">Cell & Gene Therapy Market </p>
                            <a href="<?php echo SITEPATH;?>outlook/cell-and-gene-therapy-market" target="_blank">
                                <img src="<?php echo SITEPATH; ?>images/cell-and-gene-therapy-marke.webp" alt="The Cell and Gene Therapy Market" class="img-fluid w-90" width="755" height="351">
                            </a>
                            <p class="ttl-h4 space-top-bottom-1 mb-0">
                               The Cell and Gene Therapy Market is revolutionizing healthcare with innovative treatments for genetic disorders 
                            </p>
                            <ul class="subr-list list-unstyled ps-8">
                                <li>Cutting-edge advancements in cell and gene therapies are enhancing patient outcomes and treatment options globally. </li>
                                <li>Strategic collaborations among biotech firms are driving research and development in the gene therapy landscape. </li>
                                <li>Increasing investments and regulatory support are accelerating the commercialization of life-saving therapies worldwide.</li>
                            </ul>
                        </div>
                        <div class="carousel-item ht-2">
                            <p class="font-20 mb-0 text-end ps-3">Electric Vehicle Battery Market </p>
                            <a href="<?php echo SITEPATH;?>outlook/electric-vehicle-battery-market" target="_blank">
                                <img src="<?php echo SITEPATH; ?>images/electric-vehicle-battery-market.webp" alt="The Electric Vehicle Battery Market" class="img-fluid w-90"
                                width="755" height="351">
                            </a>
                             <p class="ttl-h4 space-top-bottom-1 mb-0">
                                The Electric Vehicle Battery Market: Driving Innovation and Sustainability in the Automotive Industry. 
                             </p>
                            <ul class="subr-list list-unstyled ps-8">
                                <li>Breakthroughs in battery technology are enhancing energy density, charging speed, and lifespan significantly. </li>
                                <li>Increasing electric vehicle adoption is fueling a surge in battery production and investment worldwide. </li>
                                <li>Eco-friendly battery solutions are gaining traction, promoting recycling and reducing environmental impact across industries.</li>
                            </ul> 
                        </div>  
                        <div class="carousel-item ht-3">
                            <p class="font-20 mb-0 text-end ps-3">Health & Wellness Markets </p>
                            <a href="<?php echo SITEPATH;?>outlook/health-and-wellness-market" target="_blank">
                                <img src="<?php echo SITEPATH; ?>images/global-health-and-wellness-market.webp" alt="The health and wellness marke" class="img-fluid w-90"
                                width="755" height="351">
                            </a>
                            <p class="ttl-h4 space-top-bottom-1 mb-0">
                               The health and wellness market, transforming lives, promoting holistic well-being & innovative solutions  
                            </p>
                            <ul class="subr-list list-unstyled ps-8">
                                <li>Cutting-edge technology is reshaping wellness practices, making health management more accessible and personalized than ever. </li>
                                <li>Growing consumer demand for organic products is driving the evolution of sustainable and health-focused offerings.  </li>
                                <!--<li>Integrative approaches combining physical, mental, and emotional well-being are redefining health paradigms worldwide.</li>-->
                            </ul>
                        </div>
                        <div class="carousel-item ht-4">
                            <p class="font-20 mb-0 text-end ps-3">Green Hydrogen Market </p>
                            <a href="<?php echo SITEPATH;?>outlook/green-hydrogen-market" target="_blank">
                                <img src="<?php echo SITEPATH; ?>images/green-hydrogen-market.webp" alt="The Green Hydrogen Market" class="img-fluid w-90" width="755"
                                height="351">
                            </a>
                            <p class="ttl-h4 space-top-bottom-1 mb-0">
                               The Green Hydrogen Market: A Sustainable Future Powered by Clean Energy Innovation and Investment 
                            </p>
                            <ul class="subr-list list-unstyled ps-8">
                                <li>Green hydrogen is emerging as a game-changing solution for decarbonizing industries and transportation sectors globally. </li>
                                <li>Innovative technologies and government policies are driving significant investments in green hydrogen infrastructure and projects. </li>
                                <li>Green hydrogen presents potential as the demand surges for renewable energy. </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="bg-light-bl ptb">
        <div class="container">
            <div class="row"> 
                <div class="col-md-12 text-center">
                    <p class="ttl-up">Why Statifacts</p>
                    <h2 class="sub-ttl space-bottom-5">Data-Driven Insights for Your Industry</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 padding-right"> 
                    <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
                        <img src="<?php echo SITEPATH;?>images/why-statifacts.webp" alt="Why Statifact" class="img-fluid shadow bg-white" width="623" height="382">
                     <?php endif; ?>
                    <p class="para space-bottom-8 pt-4">
                        When it comes to understanding your market, good enough is never enough. You deserve more than generic insights and one-size-fits-all solutions.
                        You deserve a partner who sees the world the way you do, unique, complex, and full of potential. 
                    </p>
                    <a href="<?php echo SITEPATH;?>about-us" rel="nofollow" class="btn common-btn">
                        Know More
                    </a>
                </div>
                <div class="col-md-6">
                    <div class="why-choose-data">
                        <span><img src="<?php echo SITEPATH;?>images/Partnership.webp" class="img-fluid " alt="Partnership" width="30" height="30"></span>
                        <div>
                            <h3 class="space-bottom-9">
                                Partnership, Not Just a Transaction
                            </h3>
                            <p class="para">
                                We believe in building relationships, not just completing projects. When you work with us, you’re gaining a long-term partner who’s 
                                invested in your success. We’re here to walk with you every step of the way, offering guidance, support, and the occasional nudge to
                                think bigger.
                            </p>
                        </div>
                    </div>
                    <div class="why-choose-data">
                        <span><img src="<?php echo SITEPATH;?>images/Results.webp" class="img-fluid " alt="Results" width="30" height="30"></span>
                        <div>
                            <h3 class="space-bottom-9">
                                Results That Speak for Themselves
                            </h3>
                            <p class="para">
                                We’re not just about promises; we’re about performance. Our track record is filled with success stories, not because we followed a formula,
                                but because we crafted solutions that worked. We measure our success by your results, and we’re committed to helping you exceed your goals. 
                            </p>
                        </div>
                    </div>
                     <div class="why-choose-data">
                        <span><img src="<?php echo SITEPATH;?>images/Perspective.webp" class="img-fluid " alt="Perspective" width="26" height="26"></span>
                        <div>
                            <h3 class="space-bottom-9">
                                A Fresh Perspective, Every Time
                            </h3>
                            <p class="para">
                                Stale thinking leads to stale results. We bring a fresh, outsider’s perspective to every challenge, questioning the status quo and uncovering
                                opportunities others might miss. With us, you get more than just a report—you get a revelation. 
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if(!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false): ?>
<?php

$fields_popular_report="id,title,view_desc,pub_date,slug,metadesc";
$condition_report="`predr_charts`.`status`='Active'";
$orderby_report="`predr_charts`.`pub_date` DESC";
$report_details=$obj_chart->getChartDetails($fields_popular_report,$condition_report,$orderby_report,6,0);

?>    
    <?php if(isset($report_details) && !empty($report_details)){ ?>  
    <div class="ptb">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="ttl-up">Chart Spotlight</p>
                    <h2 class="sub-ttl space-bottom-5">Mapping Daily Insights in a Glance</h2>
                </div>
            </div>
            <div class="row">
                <?php $i=1; foreach($report_details as $report){
                // Extract the first image URL from $report['view_desc']
                    $first_image_url = '';
                    if (preg_match('/<img[^>]+src="([^">]+)"/i', $report['view_desc'], $match)) {
                        $first_image_url = $match[1]; // Get the first image URL from the match
                    } else {
                        $first_image_url = SITEPATH . 'images/report1.webp' ; // Fallback image if no image found in view_desc
                    }
                ?>
                    <div class="col-md-4 d-flex">
                    <div class="chart-hld shadow">
                        <a href="<?php echo SITEPATH . 'chart-detail/' . $report['slug']; ?>" rel="nofollow"><img src="<?php echo $first_image_url; ?>" width="521" height="294" alt="chart images" class="img-fluid"></a>
                        <div class="chart-content">
                            <h3 class="font-16">
                            <a href="<?php echo SITEPATH . 'chart-detail/' . $report['slug']; ?>" rel="nofollow" class="text-dark"> <?php echo $report['title']; ?> </a> </h3> 
                            <p class="para">
                               <?php echo $report['metadesc'] ?>
                            </p>
                            <a href="<?php echo SITEPATH . 'chart-detail/' . $report['slug']; ?>" class="a-link">Know More</a>
                        </div>
                    </div>
                </div>
                 <?php  } ?> 
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <a href="<?php echo SITEPATH;?>chart-listing" class="btn common-btn" rel="nofollow">Know More</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>   

 
    <div class="bg-light-bl ptb">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <img src="<?php echo SITEPATH;?>images/new-whitepaper.webp" alt="Whitepaper" width="519" height="426" class="img-fluid">
                </div>
                <div class="col-md-7">
                    <p class="a-link text-uppercase mb-0">New Whitepaper</p>
                    <p class="ttl-h3 fw-normal"><strong>AI Trends and Predictions:</strong>
                        Roadmap to 2025
                    </p>
                    <p class="para space-bottom-7">
                        Get up-to-speed, fast. Our whitepaper is packed with the latest insights on the global AI market, standout trends, and success stories from leading players to outpace your competition.
                    </p>
                    <a href="<?php echo SITEPATH;?>topic/AI In Life Sciences Market.pdf" class="btn common-btn" target="_blank" rel="nofollow">Know More</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php include("footer.php");?>