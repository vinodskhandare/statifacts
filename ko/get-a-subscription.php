<?php 
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");
require_once("precedence/classes/cls-graph.php");

$obj_graph = new Graph();
$obj_report = new Report();
$obj_category = new Category();

if(isset($_GET['reportId']) && !empty($_GET['reportId'])){
// Stacked Graph
$field_graph="*";
$report_ids = $_GET['reportId'];
$condition_graph = "`predr_bar_graph`.`report_id` = '" . $report_ids . "'";
$graph_details = $obj_graph->getGraphStackedDetails($field_graph, $condition_graph, '', '', 0);
}else{
    location:header(SITEPATH);
}

$page = "pricing";
$meta_title="Get a Subscription - Statifacts";
$meta_keyword="";
$meta_description="Subscribe to Statifacts for comprehensive access to market and customer data sets. Choose between Single User and Corporate License plans to suit your needs.";
?>
<?php include("header.php");?>
<div class="ptb subr-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-1">
                <form class="form-class" action="<?php echo SITEPATH; ?>subscribe-us" method="POST">
                    <div class="radio">
                      <label class="bg-1">
                        <input type="radio" name="price" value="950" checked onchange="toggleDivs()"/>
                        Single User
                        <span class="para d-block subr-list">$950 Per Month (Billing Annually) </span>
                      </label>
                    </div>
                    <div class="radio">
                      <label class="bg-3">
                        <input type="radio" name="price" value="1250" onchange="toggleDivs()"/>
                        Corporate License
                        <span class="para d-block subr-list">$1250 Per Month (Billing Annually) </span>
                      </label>
                    </div>
               
            </div>
            <div class="col-md-6">
                <div class="sub-hld-main show-hide" id="green">
                    <h1 class="mb-0">Single User</h1>
                    <span>From USD</span>
                    <h2>$ 950/Monthly<span>{Billing Annually}</span></h2>
                    <ul class="subr-list list-unstyled ps-5">
                        <li>Affordable pricing for comprehensive, single-user data access.</li>
                        <li>Exclusive insights designed for individual requirements.</li>
                        <li>Flexible billing options, transparent pricing for your research journey.</li>
                    </ul>
                    <button href="" type="submit" class="btn common-btn mt-5" rel="nofollow">Proceed to checkout</button>
                </div>
                <div class="sub-hld-main show-hide" id="red" style="display: none;">
                    <h1 class="mb-0">Corporate License</h1>
                    <span>From USD</span>
                    <h2>$ 1250/Monthly<span>{Billing Annually}</span></h2>
                    <ul class="subr-list list-unstyled ps-5">
                        <li>Cost-effective multi-user plans with expansive data coverage </li>
                        <li>Flexible billing options to suit corporate budget needs </li>
                        <li>Scalable corporate plans designed for team research collaboration </li>
                    </ul>
                    <button href="" type="submit" class="btn common-btn mt-5" rel="nofollow">Proceed to checkout</button>
                </div>
            </div>
             </form>
        </div>
    </div>
</div>
<div class="ptb vt-gradient">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 space-bottom-7">Our Unique Selling Proposition</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 d-flex">
                <div class="shadow p-5 bg-white add-on-data">
                    <h4 class="mb-0 ttl-h2">
                        Rich Repository 
                    </h4>
                    <p class="para">
                        We carry a vast repository of data, offering unmatched insights and customized solutions designed to meet client-specific needs. 
                    </p>
                    <ul>
                        <li>
                            Extensive data collection 
                        </li>
                        <li>
                            Actionable insights delivered 
                        </li>
                        <li>
                            In-depth research solutions 
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="shadow p-5 bg-white add-on-data">
                    <h4 class="mb-0 ttl-h2">
                        In-house Production 
                    </h4>
                    <p class="para">
                        Unlike other service providers, we hold in-house production, ensuring high-quality, tailored market research solutions with complete control and expertise.  
                    </p>
                    <ul>
                        <li>
                            End-to-end production control 
                        </li>
                        <li>
                            Expert in-house analysts 
                        </li>
                        <li>
                            Customized research
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="shadow p-5 bg-white add-on-data">
                    <h4 class="mb-0 ttl-h2">
                        Up-to-Date Data 
                    </h4>
                    <p class="para">
                        Our offering is rooted in consistently providing up-to-date data, ensuring the most relevant insights for informed, decisions. 
                    </p>
                    <ul>
                        <li>
                           Real-time data updates 
                        </li>
                        <li>
                            Timely market intelligence 
                        </li>
                        <li>
                            Fresh, actionable insights 
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <h2 class="ttl-h3 text-center space-bottom-7">
                    Discover the Set Plans
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="comparison-table table-striped ">
                  <thead>
                    <th class="dark-bl text-white">Features & Benefits </th>
                    <th class="dark-bl text-white">Single Users </th>
                    <th class="dark-bl text-white">Corporate Users </th>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Unlimited for Company/Enterprise </td>
                      <td>❌</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Real Time Data Available </td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Data Available in PDF/Excel/PPT </td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Completely Customizable Scope </td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Dedicated Account Manager </td>
                      <td>✅</td>
                      <td>✅</td>
                   </tr>
                    <tr>
                      <td>Query Resolution Within 24 Hours </td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Permission to Print the Report </td>
                      <td>❌</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Unlimited Report Update  </td>
                      <td>❌</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>White Papers </td>
                      <td>❌</td>
                      <td>✅</td>
                    </tr>
                  </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb pt-0">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 space-bottom-7">Common Questions</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="accordion accordion-flush faq-main row" id="accordionFlushExample">
                    <div class="col-md-6">
                        <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingOne">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                         Can I share my subscription with other users? 
                      </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>
                              Our subscription plans are designed for individual or team use. While single-user plans are meant for personal access, multi-user and
                              enterprise plans allow you to share access within your organization, depending on the number of users included in your plan. 
                          </p>
                      </div>
                    </div>
                  </div>
                    </div>
                    <div class="col-md-6">
                        <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingTwo">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                         How can I cancel or pause my subscription?
                      </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">
                          <p>You can easily manage your subscription through your account settings. If you wish to cancel or pause your subscription, simply follow the 
                          cancellation process on the website or contact our customer support team, and we'll assist you promptly. 
                          </p>
                        </div>
                    </div>
                  </div>
                    </div>
                    <div class="col-md-6">
                        <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingThree">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                        Is the data provided continuously updated? 
                      </button>
                    </h2>
                    <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>
                              Yes, our market research data is continuously updated to ensure you receive the most current and relevant insights. We monitor industry trends and update our reports regularly, so you always have access to fresh, actionable information. 
                          </p>
                      </div>
                    </div>
                  </div>
                    </div>
                    <div class="col-md-6">
                        <div class="accordion-item shadow mb-3">
                            <h2 class="accordion-header" id="flush-heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" aria-controls="flush-collapse4">
                                   What types of subscription plans do you offer?
                                </button>
                            </h2>
                            <div id="flush-collapse4" class="accordion-collapse collapse" aria-labelledby="flush-heading4" data-bs-parent="#accordionFlushExample">
                              <div class="accordion-body">
                                  <p>
                                      We offer flexible subscription plans tailored to both individual users and corporate teams. Our plans include single-user access,
                                      multi-user group plans, and enterprise-level subscriptions with customized features and data access based on your specific needs.
                                  </p>
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="accordion-item shadow mb-3">
                            <h2 class="accordion-header" id="flush-heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapse5">
                                   What is included in my subscription plan?
                                </button>
                            </h2>
                            <div id="flush-collapse5" class="accordion-collapse collapse" aria-labelledby="flush-heading5" data-bs-parent="#accordionFlushExample">
                              <div class="accordion-body">
                                  <p>
                                      Each subscription plan provides access to a wide range of market research reports, data, and insights relevant to your industry. 
                                      Depending on your plan, you may also receive additional features like customized research, real-time updates, or multi-user access.
                                  </p>
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="accordion-item shadow mb-3">
                            <h2 class="accordion-header" id="flush-heading6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse6" aria-expanded="false" aria-controls="flush-collapse6">
                                   Can I upgrade or downgrade my subscription plan?
                                </button>
                            </h2>
                            <div id="flush-collapse6" class="accordion-collapse collapse" aria-labelledby="flush-heading6" data-bs-parent="#accordionFlushExample">
                              <div class="accordion-body">
                                  <p>
                                     Yes, you can easily upgrade or downgrade your subscription at any time. To change your plan, simply visit your account settings or 
                                     contact our customer support team, who will assist you in modifying your subscription to best suit your needs.
                                  </p>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb tst-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 space-bottom-7">Hear it From Our Users</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 d-flex">
                <div class="testimonial-hld p-5 shadow bg-white text-center">
                    <img src="<?php echo SITEPATH;?>images/rating-star.webp" alt="" class="img-fluid">
                    <h3 class="ttl-h4 pt-4">"Data that Speaks Volumes"</h3>
                    <p class="para text-center">
                        The subscription was affordable and packed with relevant insights for our entire team. Highly recommend
                    </p>
                    <h4></h4>
                </div>
            </div>
             <div class="col-md-4 d-flex">
                 <div class="testimonial-hld p-5 shadow bg-white text-center">
                    <img src="<?php echo SITEPATH;?>images/rating-star.webp" alt="" class="img-fluid">
                    <h3 class="ttl-h4 pt-4">"Countless Data, Boosted Our Strategic Planning"</h3>
                    <p class="para text-center">
                        We've saved time and resources by accessing up-to-date research. The reports are easy to digest and actionable.
                    </p>
                    <h4></h4>
                </div>
             </div>
             <div class="col-md-4 d-flex">
                 <div class="testimonial-hld p-5 shadow bg-white text-center">
                    <img src="<?php echo SITEPATH;?>images/rating-star.webp" alt="" class="img-fluid">
                    <h3 class="ttl-h4 pt-4">"Incredible Customer Support Made Our Research Easy" </h3>
                    <p class="para text-center">
                        The most comprehensive market research I've used, they truly understand our needs. Our business decisions are now more data driven.
                    </p>
                    <h4></h4>
                </div>
             </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="ttl-h3 space-bottom-8">Trusted by industry leaders</h2>
                <img src="<?php echo SITEPATH;?>images/clients-logo.webp" alt="" class="img-fluid"> 
            </div>
        </div>
    </div> 
</div>
<div class="ptb vt-gradient">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="ttl-h3 space-bottom-8 text-center">Got Questions? Drop a Message Here</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <form class="request-form no-style row" novalidate="" method="POST" action="">
                    <div class="form-group col-md-6">
                        <!--<label>Name<span class="text-danger">*</span></label>-->
                        <input type="text" class="form-control" required="" placeholder="Name*" data-error-msg="Please enter your name" id="name" name="name" data-error="Please enter your name" value="">
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group col-md-6">
                        <!--<label>Email<span class="text-danger">*</span></label>-->
                        <input type="text" class="form-control" required="" placeholder="Email*" data-error-msg="Please enter your name" id="name" name="name" data-error="Please enter your name" value="">
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                        <!--<label>Message<span class="text-danger">*</span></label>-->
                        <textarea row="5" col="15" class="form-control" id="message" Placeholder="Comments" name="message" equired="" data-error="Write your message"></textarea>
                        <div class="invalid-feedback">Message field cannot be blank!</div>
                    </div>
                    <button class="d-block m-auto btn common-btn w-25" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include("footer.php");?> 
<script>
    function toggleDivs() {
        const greenDiv = document.getElementById("green");
        const redDiv = document.getElementById("red");
        const selectedValue = document.querySelector('input[name="price"]:checked').value;
        if (selectedValue === "950") {
          greenDiv.style.display = "block";
          redDiv.style.display = "none";
        } else {
          greenDiv.style.display = "none";
          redDiv.style.display = "block";
        }
      }
</script>