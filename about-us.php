<?php
include("precedence/classes/cls-connection.php");
$page = "aboutus"; 
$meta_title="Statifacts: Transforming Data into Actionable Insights";
$meta_description="Statifacts turns data into clear, actionable insights, revealing market trends and opportunities to help you make informed decisions";
$meta_keyword="";
?>
<?php include("header.php");?>
<div class="ptb-1 pb-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb pb-3 mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo SITEPATH; ?>">
                            Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                  </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="ptb pt-0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 padding-right">
                <p class="para pb-3">
                    In a world drowning in data, where every decision feels like a gamble, there's a place where clarity reigns supreme. A place where insights are not just
                    found but created. Welcome to Statifacts, where we transform raw numbers into actionable strategies, and where every piece of data offers a deep dive into
                    industry’s insights. 
                </p>
                <p class="para">
                    We believe in data with a heartbeat. Numbers should be more than just figures on a screen; they should pulse with the life of your market, echoing 
                    the trends, the shifts, the opportunities that are just around the corner. Our statistics are curated, crafted, and delivered in a way that speaks
                    directly to you, helping you make sense of the noise and find the signal that matters. 
                </p>
            </div>
            <div class="col-md-5">
                 <img src="<?php echo SITEPATH;?>images/about-top.webp" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1 text-center">
                <h2 class="sub-ttl text-center space-bottom-9">We Offer: The Tools to See What Others Can't</h2>
                <p class="para text-center space-bottom-7">
                    At Statifacts, we're not just crunching numbers. We're distilling wisdom. Our in-house production platform is where data meets strategy, and
                    where the future is always within reach. This is where your next big decision begins. 
                </p>
            </div>
        </div>
        <div class="row shadow bg-white align-items-center">
            <div class="col-md-3 b-right p-0">
                 <div class="nav flex-column nav-pills  nav-v-tabs" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" id="v-pills-offer1-tab" data-bs-toggle="pill" data-bs-target="#v-pills-offer1" type="button" role="tab" 
                    aria-controls="v-pills-offer1" aria-selected="true">In-House Production Platform </button>
                    <button class="nav-link" id="v-pills-offer2-tab" data-bs-toggle="pill" data-bs-target="#v-pills-offer2" type="button" role="tab" 
                    aria-controls="v-pills-offer2" aria-selected="false">Insight-Driven Intelligence </button>
                    <button class="nav-link" id="v-pills-offer3-tab" data-bs-toggle="pill" data-bs-target="#v-pills-offer3" type="button" role="tab"
                    aria-controls="v-pills-offer3" aria-selected="false">A Library of 5000+ Ready Reports </button>
                    <button class="nav-link" id="v-pills-offer4-tab" data-bs-toggle="pill" data-bs-target="#v-pills-offer4" type="button" role="tab"
                    aria-controls="v-pills-offer4" aria-selected="false">Always Current, Always Relevan</button>
                    <button class="nav-link" id="v-pills-offer5-tab" data-bs-toggle="pill" data-bs-target="#v-pills-offer5" type="button" role="tab"
                    aria-controls="v-pills-offer5" aria-selected="false">Experts at Your Service </button>
                </div>
            </div>
            <div class="col-md-9">
                 <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-offer1" role="tabpanel" aria-labelledby="v-pills-offer1-tab">
                        <div class="row align-items-center">
                            <div class="col-md-6 padding-right padding-left">
                                <h2 class="font-22 pb-4 mb-0">In-House Production Platform </h2>
                                <p class="para">
                                    No third-party shortcuts, no delays. Everything you need, from research to strategy, is crafted under one roof, ensuring you get the most
                                    accurate, relevant, and timely insights. 
                                </p>
                            </div>
                            <div class="col-md-6">
                                <img src="<?php echo SITEPATH;?>images/in-house-production-platform.webp" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-offer2" role="tabpanel" aria-labelledby="v-pills-offer2-tab">
                        <div class="row align-items-center">
                            <div class="col-md-6 padding-right padding-left">
                                <h2 class="font-22 pb-4 mb-0">Insight-Driven Intelligence </h2>
                                <p class="para">
                                   Dive into a reservoir of knowledge, where every statistic is a stepping stone towards smarter decisions. We don't just give you the numbers;
                                   we give you the rationale behind them, so you understand the "why" as much as the "what." 
                                </p>
                            </div>
                            <div class="col-md-6">
                                <img src="<?php echo SITEPATH;?>images/insight-driven-intelligence-1.webp" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-offer3" role="tabpanel" aria-labelledby="v-pills-offer3-tab">
                        <div class="row align-items-center">
                            <div class="col-md-6 padding-right padding-left">
                                <h2 class="font-22 pb-4 mb-0">A Library of 5000+ Ready Reports  </h2>
                                <p class="para">
                                   Whether you're looking to understand a niche market or a global trend, our library of over 5,000 reports has you covered. We're not stopping, 
                                   new insights are constantly being crafted, ensuring you're always ahead of the curve. 
                                </p>
                            </div>
                            <div class="col-md-6">
                                <img src="<?php echo SITEPATH;?>images/library-ready-reports.webp" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-offer4" role="tabpanel" aria-labelledby="v-pills-offer4-tab">
                        <div class="row align-items-center">
                            <div class="col-md-6 padding-right padding-left">
                                <h2 class="font-22 pb-4 mb-0">Always Current, Always Relevant </h2>
                                <p class="para">
                                   In the fast-paced world of business, yesterday's data is already old news. Our platform offers real-time updates, keeping you informed with
                                   the latest shifts, trends, and opportunities as they happen. 
                                </p>
                            </div>
                            <div class="col-md-6">
                                <img src="<?php echo SITEPATH;?>images/always-current-always-relevant.webp" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-offer5" role="tabpanel" aria-labelledby="v-pills-offer5-tab">
                        <div class="row align-items-center">
                            <div class="col-md-6 padding-right padding-left">
                                <h2 class="font-22 pb-3 mb-0">Experts at Your Service  </h2>
                                <p class="para">
                                   Behind every great report is a team of experts who live and breathe data. Our dedicated team works tirelessly to provide you with the insights
                                   that matter, when they matter
                                </p>
                            </div>
                            <div class="col-md-6">
                                <img src="<?php echo SITEPATH;?>images/experts-at-your-service.webp" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                  </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1 text-center">
                <h2 class="sub-ttl text-center space-bottom-9 ">Our Purpose: Form Numbers to Narratives </h2>
                <p class="para text-center space-bottom-7">
                   At Statifacts, we aim to transform raw data into insightful narratives that provide a deep understanding of market trends, consumer behaviors,
                   and industry dynamics. What sets us apart? We don’t just deliver numbers, we help you make sense of them. 
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 d-flex">
                <div class="purpose-hld text-center">
                    <img src="<?php echo SITEPATH;?>images/comprehensive-data.webp" alt="Comprehensive Data Reporting" class="img-fluid mb-4" width="50" height="50">
                    <h3>Comprehensive Data Reporting</h3>
                    <p class="para text-center">
                        We provide real-time data on industries ranging from technology to healthcare, automotive to energy, and everything in between. Our extensive
                        database is your one-stop destination for market statistics, trade data, and industry forecasts. 
                    </p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="purpose-hld text-center">
                    <img src="<?php echo SITEPATH;?>images/advanced-market.webp" alt="Advanced Market Insights " class="img-fluid mb-4" width="50" height="50">
                    <h3>Advanced Market Insights </h3>
                    <p class="para text-center">
                        Our analytics go beyond the surface. We provide in-depth market insights, trend analysis, and predictive models to help you identify opportunities, 
                        assess risks, and gain a deeper understanding of market movements. 
                    </p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="purpose-hld text-center">
                    <img src="<?php echo SITEPATH;?>images/Visualized data.webp" alt="Visualized Data " class="img-fluid mb-4" width="50" height="50">
                    <h3>Visualized Data </h3>
                    <p class="para text-center">
                        Understanding data shouldn’t be hard. At Statifacts, we turn complex datasets into visually intuitive charts, graphs, and dashboards. Our user-friendly
                        tools make it easy for you to interact with the data and make quick, strategic decisions. 
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ptb">
    <div class="container plr">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="sub-ttl text-center space-bottom-9 ">More Than Just Numbers: The Insights That Drive Success </h2>
                <p class="para text-center space-bottom-7">
                   Understanding the market isn't just about knowing what's happening, it's about knowing what it means. </br>
                   At Statifacts, we go beyond the surface, offering
                   deep dives into the metrics that matter. 
                </p>
                <img src="<?php echo SITEPATH;?>images/infographic.webp" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1 text-center">
                <h2 class="sub-ttl text-center space-bottom-7 ">Who We Serve: Empowering Decision Makers Across Industries</h2>
            </div>
        </div>
        <div class="row bg-white shadow align-items-center position-sticky top-0 z-10">
            <div class="col-md-6 all-p">
                <div class="serv-txt">
                    <h2 class="ttl-h3">Businesses & Startups </h2>
                    <ul class="">
                        <li>
                            For new entrants looking to break into competitive markets, we provide comprehensive market research reports, identifying potential
                            opportunities, risks, and key competitors. 
                        </li>
                        <li>
                            Statifacts helps businesses understand their position in the market through detailed competitive analysis, ensuring they can make informed 
                            decisions to enhance their market standing. 
                        </li>
                        <li>
                            For startups developing new products, our consumer behavior data helps understand trends, purchasing behaviors, and market demand, ensuring
                            products meet customer expectations. 
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 p-0">
                <img src="<?php echo SITEPATH;?>images/businesses-startups.webp" alt="Businesses & Startups" class="img-fluid">
            </div>
        </div>
        <div class="row bg-white shadow align-items-center position-sticky top-0 z-20">
            <div class="col-md-6 all-p">
                <div class="serv-txt">
                    <h2 class="ttl-h3"> Investors & Financial Analysts  </h2>
                    <ul class="">
                        <li>
                            With our detailed financial statistics, market trends, and future forecasts, investors can make data-backed decisions for portfolio 
                            diversification and risk management. 
                        </li>
                        <li>
                            We provide real-time market trends and future outlook reports to identify potential areas of growth and emerging industries, empowering 
                            investors to make strategic investments. 
                        </li>
                        <li>
                            Statifacts offers risk analysis models to help investors evaluate market volatility, ensuring that investments are made with calculated precision. 
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 p-0">
                <img src="<?php echo SITEPATH;?>images/investors-financial-analysts.webp" alt="Investors & Financial Analysts" class="img-fluid">
            </div>
        </div>
        <div class="row bg-white shadow align-items-center position-sticky top-0 z-30">
            <div class="col-md-6 all-p">
                <div class="serv-txt">
                    <h2 class="ttl-h3">Multinational Corporations </h2>
                    <ul class="">
                        <li>
                            Our global trade statistics help businesses navigate international markets, ensuring compliance with trade regulations, import-export 
                            dynamics, and currency exchange trends. 
                        </li>
                        <li>
                            We deliver detailed reports on key performance indicators (KPIs) within industries, allowing multinational corporations to benchmark 
                            their performance against competitors and identify areas for improvement. 
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 p-0">
                <img src="<?php echo SITEPATH;?>images/multinational-corporations.webp" alt="" class="img-fluid">
            </div>
        </div>
        <div class="row bg-white shadow align-items-center position-sticky top-0 z-40">
            <div class="col-md-6 all-p">
                <div class="serv-txt">
                    <h2 class="ttl-h3">Marketing Professionals</h2>
                    <ul class="">
                        <li>
                            Statifacts provides data on consumer behavior, including segmentation and buying trends, enabling marketing teams to create more effective,
                            targeted campaigns. 
                        </li>
                        <li>
                            With real-time market analysis, companies can launch data-driven product development strategies that cater to current trends and consumer needs. 
                        </li>
                        <li>
                            We offer detailed insights into customer demographics and psychographics, allowing for precise targeting in marketing efforts. 
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 p-0">
                <img src="<?php echo SITEPATH;?>images/marketing-professionals.webp" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include("footer.php");?>