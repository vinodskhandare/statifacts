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
$meta_title="Statifacts";
$meta_keyword="";
$meta_description="";
?>
<?php include("header.php");?>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <form class="purchase-fm">
                    <div class="row">
                        <?php if(isset($graph_details) && !empty($graph_details)) { $stackNo = 1; foreach($graph_details as $stack) { ?>    
                            <div class="col-md-6">
                                <div class="form-group" style="display: flex; align-items: center;">
                                    <input type="checkbox" id="id_<?php echo $stackNo; ?>" style="margin-right: 10px;" checked="checked" disabled="disabled">
                                    <label for="id_<?php echo $stackNo; ?>"><?php echo $stack['reportTitle']; ?></label>
                                </div>
                            </div>
                        <?php $stackNo++; } } ?>
                    </div>
                </form>

            </div>
            <div class="col-md-5">
                <div class="sub-hld-main">
                    <h1 class="mb-0">Subscription Plan</h1>
                    <span>From USD</span>
                    <h2>$ 990/Monthly<span>{Billing Annually}</span></h2>
                    <ul class="subr-list list-unstyled ps-5">
                        <li>Retrieve reports easily with the most secure payment gateway</li>
                        <li>Easy transactions with multiple secure payment choices </li>
                        <li>Effortless payments guarantee timely access to reports </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 space-bottom-7">Our Add-ons</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="shadow p-5 text-center">
                    <h4 class="mb-0 ttl-h4">
                        Sales intelligence
                    </h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="shadow p-5 text-center">
                    <h4 class="mb-0 ttl-h4">
                        Sales intelligence
                    </h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="shadow p-5 text-center">
                    <h4 class="mb-0 ttl-h4">
                        Sales intelligence
                    </h4>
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
                    Campare the set plans
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="comparison-table">
                  <thead>
                    <th></th>
                    <th class="dark-bl text-white">Our company</th>
                    <th class="dark-bl text-white">The competition</th>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>✅</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                    <tr>
                      <td>Comparison item</td>
                      <td>✅</td>
                      <td>❌</td>
                    </tr>
                  </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 space-bottom-7">Common Questions</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="accordion accordion-flush faq-main" id="accordionFlushExample">
                  <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingOne">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                         How big is the offshore support vessel industry?
                      </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>
                              Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the first item's
                              accordion body.
                          </p>
                          </div>
                    </div>
                  </div>
                  <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingTwo">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                         How big is the offshore support vessel industry?
                      </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the second item's
                            accordion body. Let's imagine this being filled with some actual content.
                          </p>
                          </div>
                    </div>
                  </div>
                  <div class="accordion-item shadow mb-3">
                    <h2 class="accordion-header" id="flush-headingThree">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                        How big is the offshore support vessel industry?
                      </button>
                    </h2>
                    <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                      <div class="accordion-body">
                          <p>Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third 
                          item's accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at
                          first glance, a bit more representative of how this would look in a real-world application.
                          </p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2 class="ttl-h3 space-bottom-7">Find out why users love us!</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="testimonial-hld p-5 shadow bg-white">
                    <h3 class="ttl-h4">Fantastic Product: Great for your business</h3>
                    <p class="para">
                        It's a great way for you social media managers to track what consumers are saying about your brands via comments. It keeps you fresh perspectives 
                        on what the general public want and think about.
                    </p>
                    <h4>--Dilip</h4>
                </div>
            </div>
             <div class="col-md-4">
                 <div class="testimonial-hld p-5 shadow bg-white">
                    <h3 class="ttl-h4">Fantastic Product: Great for your business</h3>
                    <p class="para">
                        It's a great way for you social media managers to track what consumers are saying about your brands via comments. It keeps you fresh perspectives 
                        on what the general public want and think about.
                    </p>
                    <h4>--Dilip</h4>
                </div>
             </div>
             <div class="col-md-4">
                 <div class="testimonial-hld p-5 shadow bg-white">
                    <h3 class="ttl-h4">Fantastic Product: Great for your business</h3>
                    <p class="para">
                        It's a great way for you social media managers to track what consumers are saying about your brands via comments. It keeps you fresh perspectives 
                        on what the general public want and think about.
                    </p>
                    <h4>--Dilip</h4>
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
                <img src="<?php echo SITEPATH;?>images/clients.webp" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include("footer.php");?>