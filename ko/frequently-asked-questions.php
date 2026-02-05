<?php
require_once("precedence/classes/cls-report.php");
$obj_report = new Report();
$_SESSION['captcha']=rand(1000,9999);
$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);
$page = "common"; 
$meta_title="FAQs - Frequently Asked Questions | Statifacts";
$meta_keyword="";
$meta_description="Find answers to common questions about our research services, methodologies, data insights, and more.";
$noindex="noindex";
?>
<?php include('header.php')?>
<div class="top-banner1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <p class="ttl-up pb-3">Help & FAQ</p>
                <h2 class="sub-ttl space-bottom-9">Frequently asked questions</h2>
                <p class="para">Well informed about Statifacts - from your account to your research.</p>
            </div>
            <div class="col-md-5">
                <img src="<?php echo SITEPATH;?>images/faq-illustration.webp" class="img-fluid" width="450" height="300">
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-2">
                <div class="nav flex-column nav-pills faq-tabs" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" id="v-pills-account-tab" data-bs-toggle="pill" data-bs-target="#v-pills-account" type="button" role="tab"
                    aria-controls="v-pills-account" aria-selected="true">Account</button>
                    <button class="nav-link" id="v-pills-DATA-tab" data-bs-toggle="pill" data-bs-target="#v-pills-DATA" type="button" role="tab" 
                    aria-controls="v-pills-DATA" aria-selected="false">Data</button>
                    <button class="nav-link" id="v-pills-features-tab" data-bs-toggle="pill" data-bs-target="#v-pills-features" type="button" role="tab" 
                    aria-controls="v-pills-features" aria-selected="false">Features</button>
                    <button class="nav-link" id="v-pills-statifacts-tab" data-bs-toggle="pill" data-bs-target="#v-pills-statifacts" type="button" role="tab"
                    aria-controls="v-pills-statifacts" aria-selected="false">Statifacts</button>
                    <button class="nav-link" id="v-pills-search-tab" data-bs-toggle="pill" data-bs-target="#v-pills-search" type="button" role="tab"
                    aria-controls="v-pills-search" aria-selected="false">Search</button>
                    <button class="nav-link" id="v-pills-ci-tab" data-bs-toggle="pill" data-bs-target="#v-pills-ci" type="button" role="tab"
                    aria-controls="v-pills-ci" aria-selected="false">Citation and Integration</button>
                    <button class="nav-link" id="v-pills-cr-tab" data-bs-toggle="pill" data-bs-target="#v-pills-cr" type="button" role="tab"
                    aria-controls="v-pills-cr" aria-selected="false">Career</button>
                </div>
            </div>
            <div class="col-md-10"> 
              <div class="tab-content faq-tabs-details shadow" id="v-pills-tabContent">
                <div class="tab-pane fade show active" id="v-pills-account" role="tabpanel" aria-labelledby="v-pills-account-tab">
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" 
                          aria-controls="flush-collapseOne">
                           Can individuals sign up for a paid account? 
                          </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body">
                              This option is currently unavailable for private users. Paid accounts are offered exclusively to business customers. When making a purchase, 
                              users are required to confirm that it is for business purposes. Please be aware that the terms and conditions for business customers differ 
                              from those applicable to private users. 
                          </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingTwo">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                            How can I obtain paid access to statistical data? 
                          </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body ">
                              With a paid subscription, you gain seamless access to exclusive Premium statistics.  Additionally, comprehensive information about the features
                              of each plan can be found at the bottom of the page. 
                            </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-headingThree">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                What is the duration of the account subscription? 
                              </button>
                          </h2>
                          <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                              <div class="accordion-body">
                                  The accounts for users are available with a 12-month subscription. For further details, feel free to reach out to us.  
                              </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-headingfour">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsefour" aria-expanded="false"
                              aria-controls="flush-collapsefour">
                                    How to request for a refund? 
                              </button>
                          </h2>
                          <div id="flush-collapsefour" class="accordion-collapse collapse" aria-labelledby="flush-headingfour" data-bs-parent="#accordionFlushExample">
                              <div class="accordion-body">
                                  A large selection of our content is available at no cost through our basic account. However, upgrading to a paid subscription unlocks a
                                  broader array of premium content not accessible with the basic plan. Given the digital format of our products and the instant access 
                                  provided upon subscription, we do not offer refunds once a purchase is made, or a product is downloaded. If you’re unsure which subscription
                                  plan best suits your needs, our team of experts is here to help before you make a purchase. Refunds are only considered in rare, 
                                  exceptional circumstances, at the discretion of management. 
                          </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-headingfive">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsefive" aria-expanded="false"
                              aria-controls="flush-collapsefive">
                               How can I unsubscribe from my subscription account plan? 
                              </button>
                          </h2>
                          <div id="flush-collapsefive" class="accordion-collapse collapse" aria-labelledby="flush-headingfive" data-bs-parent="#accordionFlushExample">
                              <div class="accordion-body">
                                  To cancel or unsubscribe the plan or service, kindly contact with our support team. 
                          </div>
                          </div>
                      </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-DATA" role="tabpanel" aria-labelledby="v-pills-DATA-tab">
                    <div class="accordion accordion-flush" id="accordionFlushExample1">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading1">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse1" aria-expanded="false" 
                          aria-controls="flush-collapse1">
                           Are published surveys and polls truly reflective? 
                          </button>
                        </h2>
                        <div id="flush-collapse1" class="accordion-collapse collapse" aria-labelledby="flush-heading1" data-bs-parent="#accordionFlushExample1">
                          <div class="accordion-body">
                              To learn more about the source and reliability of a statistic, please refer to the information box directly below the data. This section 
                              provides all relevant details regarding the source and the data provided. 
                          </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading2">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                          aria-controls="flush-collapse2">
                           What are the relevant sources for the data available on the website? 
                          </button>
                        </h2>
                        <div id="flush-collapse2" class="accordion-collapse collapse" aria-labelledby="flush-heading2" data-bs-parent="#accordionFlushExample1">
                          <div class="accordion-body ">
                             The data is compiled from various sources such as research studies, scientific journals, official announcements, trade reports, books,
                             and other pertinent statistical publications. 
                            </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false" 
                              aria-controls="flush-collapse3">
                                When was the data collected? 
                              </button>
                          </h2>
                          <div id="flush-collapse3" class="accordion-collapse collapse" aria-labelledby="flush-heading3" data-bs-parent="#accordionFlushExample1">
                              <div class="accordion-body">
                                  You can locate details about the release date and the time frame during which the data was gathered in the <a href="<?php echo SITEPATH;?>outlook"
                                  class="a-link">'Source'.</a>
                              </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading4">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" 
                              aria-controls="flush-collapseThree">
                               Does the information evolve over time? 
                              </button>
                          </h2>
                          <div id="flush-collapse4" class="accordion-collapse collapse" aria-labelledby="flush-heading4" data-bs-parent="#accordionFlushExample1">
                              <div class="accordion-body">
                                For most topics, only the latest statistics are published. If you are searching for statistics on a particular time period. In case of any 
                                requirement regarding updated and latest content, Statifacts has the availability of customization. Kindly connect to our <a href="<?php echo SITEPATH;?>contact-us" class="a-link">support</a> team for 
                                such requirements.  
                              </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading6">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse6" aria-expanded="false" 
                              aria-controls="flush-collapse6">
                               What is your process for releasing data provided by third-party sources?
                              </button>
                          </h2>
                          <div id="flush-collapse6" class="accordion-collapse collapse" aria-labelledby="flush-heading6" data-bs-parent="#accordionFlushExample1">
                              <div class="accordion-body">
                                Our approach aligns with comparable editorial and scientific publications. All data undergo thorough research, evaluation, selection, and
                                processing. Unlike traditional publication formats, however, there is no accompanying textual analysis. Instead, only the data are presented,
                                with full details of the data sources provided. For online sources, not only is the source cited, but a direct link is often included for 
                                immediate access. As with other editorial services, some of the researched content is available for free, while access to other sections
                                requires payment. If you have any questions about our data publications, please contact us at <a href="<?php echo SITEPATH;?>contact-us" class="a-link">support.</a>  
                              </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading7">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse7" aria-expanded="false" 
                              aria-controls="flush-collapse7">
                               Is the evaluation of studies the initial step? 
                              </button>
                          </h2>
                          <div id="flush-collapse7" class="accordion-collapse collapse" aria-labelledby="flush-heading7" data-bs-parent="#accordionFlushExample1">
                              <div class="accordion-body">
                                Most topics feature the latest available statistics. If you're looking for data from a specific time frame and need assistance, feel free to 
                                contact us at <a href="<?php echo SITEPATH;?>contact-us" class="a-link">support. </a> 
                              </div>
                          </div>
                      </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-features" role="tabpanel" aria-labelledby="v-pills-features-tab">
                    <div class="accordion accordion-flush" id="accordionFlushExample1-1">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading1-1">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse1-1" aria-expanded="false" 
                          aria-controls="flush-collapse1-1">
                           Why am I unable to find the option to download a specific statistic? 
                          </button>
                        </h2>
                        <div id="flush-collapse1-1" class="accordion-collapse collapse" aria-labelledby="flush-heading1-1" data-bs-parent="#accordionFlushExample1-1">
                          <div class="accordion-body">
                              The Statifacts platform offers content downloads in various formats, including image (JPG), PowerPoint, and Excel. Please note that access 
                              to PowerPoint and Excel downloads requires either a Starter or Professional account. 
                          </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading1-2">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse1-2" aria-expanded="false"
                          aria-controls="flush-collapse1-2">
                            Is it possible to access statistics for particular target audiences? 
                          </button>
                        </h2>
                        <div id="flush-collapse1-2" class="accordion-collapse collapse" aria-labelledby="flush-heading1-2" data-bs-parent="#accordionFlushExample1-1">
                          <div class="accordion-body ">
                              For comprehensive research and evaluation of a specific target group, our Research & Analysis service offers tailored, detailed solutions.
                              We will supply you with all pertinent information about the target group and, when feasible, provide insightful analysis to enhance your
                              understanding. 
                            </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading1-3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse1-3" aria-expanded="false" 
                              aria-controls="flush-collapse1-3">
                                How to download a sample of data? 
                              </button>
                          </h2>
                          <div id="flush-collapse1-3" class="accordion-collapse collapse" aria-labelledby="flush-heading1-3" data-bs-parent="#accordionFlushExample1-1">
                              <div class="accordion-body">
                                 You can find ‘Download’ option on the right side of the screen on every dataset’s webpage. The option for free sample download has been
                                 offered for readers along with an option for ordering report. 
                              </div>
                          </div>
                      </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-statifacts" role="tabpanel" aria-labelledby="v-pills-statifacts-tab">
                     <div class="accordion accordion-flush" id="accordionFlushExample1-2">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading2-1">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse2-1" aria-expanded="false" 
                          aria-controls="flush-collapse2-1">
                           How can I get in touch with Statifacts? 
                          </button>
                        </h2>
                        <div id="flush-collapse2-1" class="accordion-collapse collapse" aria-labelledby="flush-heading2-1" data-bs-parent="#accordionFlushExample1-2">
                          <div class="accordion-body">
                              Feel free to reach out to us through our <a href="<?php echo SITEPATH;?>" class="a-link">website</a> for any inquiries or suggestions. We review each submission thoughtfully, though we
                              kindly ask for your understanding regarding our response times. 
                          </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading2-2">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse2-2" aria-expanded="false"
                          aria-controls="flush-collapse2-2">
                            How do I report any issues or bugs? 
                          </button>
                        </h2>
                        <div id="flush-collapse2-2" class="accordion-collapse collapse" aria-labelledby="flush-heading2-2" data-bs-parent="#accordionFlushExample1-2">
                          <div class="accordion-body ">
                             Statifacts ensures the accuracy of its data through a rigorous dual-control process. However, if you come across any errors or discrepancies, 
                             feel free to notify us.  
                            </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading2-3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse2-3" aria-expanded="false" 
                              aria-controls="flush-collapse2-3">
                                Why is enabling cookies important for Statifacts? 
                              </button>
                          </h2>
                          <div id="flush-collapse2-3" class="accordion-collapse collapse" aria-labelledby="flush-heading2-3" data-bs-parent="#accordionFlushExample1-2">
                              <div class="accordion-body">
                                 Cookies are small data files saved on your device when you visit a website. They enable features like allowing you to stay logged in
                                 while navigating between pages on Statifacts. Additionally, cookies help us provide personalized services, such as recommending relevant
                                 content to enhance your experience. Rest assured, cookies pose no security threat to you. 
                              </div>
                          </div>
                      </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-search" role="tabpanel" aria-labelledby="v-pills-search-tab">
                     <div class="accordion accordion-flush" id="accordionFlushExample1-3">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading3-1">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse3-1" aria-expanded="false" 
                          aria-controls="flush-collapse3-1">
                           How can I locate statistics on particular subjects? 
                          </button>
                        </h2>
                        <div id="flush-collapse3-1" class="accordion-collapse collapse" aria-labelledby="flush-heading3-1" data-bs-parent="#accordionFlushExample1-3">
                          <div class="accordion-body">
                              Directly input the preferred keyword (e.g., "healthcare") into the search bar. The search will display all relevant results for that term. 
                          </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading3-2">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse3-2" aria-expanded="false"
                          aria-controls="flush-collapse3-2">
                            Why are several statistics displayed for the same topic? 
                          </button>
                        </h2>
                        <div id="flush-collapse3-2" class="accordion-collapse collapse" aria-labelledby="flush-heading3-2" data-bs-parent="#accordionFlushExample1-3">
                          <div class="accordion-body ">
                             The statistics are collected from various sources, which means there may be several instances of similar data on the same topic. 
                            </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading3-3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse3-3" aria-expanded="false" 
                              aria-controls="flush-collapse3-3">
                                How can I locate a particular statistic? 
                              </button>
                          </h2>
                          <div id="flush-collapse3-3" class="accordion-collapse collapse" aria-labelledby="flush-heading3-3" data-bs-parent="#accordionFlushExample1-3">
                              <div class="accordion-body">
                                  To locate a specific statistic, use the search feature by entering a keyword into the search bar. This will display a list of all
                                  statistics associated with that keyword. If you input two keywords, the results will only include statistics that feature both terms. 
                              </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading3-4">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse3-4" aria-expanded="false" 
                              aria-controls="flush-collapse3-4">
                                Does Statifacts assist with data research? 
                              </button>
                          </h2>
                          <div id="flush-collapse3-4" class="accordion-collapse collapse" aria-labelledby="flush-heading3-4" data-bs-parent="#accordionFlushExample1-3">
                              <div class="accordion-body">
                                  We appreciate your understanding that we are unable to provide complimentary assistance for research or data inquiries due to the high 
                                  volume of requests we receive. For more detailed research or information, we encourage you to consider our Connect with us service. 
                              </div>
                          </div>
                      </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-ci" role="tabpanel" aria-labelledby="v-pills-ci-tab">
                     <div class="accordion accordion-flush" id="accordionFlushExample1-4">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading4-1">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4-1" aria-expanded="false" 
                          aria-controls="flush-collapse4-1">
                           Is it permissible to reference statistics? 
                          </button>
                        </h2>
                        <div id="flush-collapse4-1" class="accordion-collapse collapse" aria-labelledby="flush-heading4-1" data-bs-parent="#accordionFlushExample1-4">
                          <div class="accordion-body">
                             Our statistics are available for citation and reference. If you wish to cite a specific statistic, please include the corresponding URL and give us appropriate credit. 
                          </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-heading4-2">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4-2" aria-expanded="false"
                          aria-controls="flush-collapse4-2">
                           How can I connect statistics? 
                          </button>
                        </h2>
                        <div id="flush-collapse4-2" class="accordion-collapse collapse" aria-labelledby="flush-heading4-2" data-bs-parent="#accordionFlushExample1-4">
                          <div class="accordion-body ">
                              You can easily link any statistic by copying and pasting the URL of the website. The linked site will display exactly as you see it now,
                              regardless of its format or layout. 
                            </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading4-3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4-3" aria-expanded="false" 
                              aria-controls="flush-collapse4-3">
                                Is it permissible to use Statifacts charts and graphs online? 
                              </button>
                          </h2>
                          <div id="flush-collapse4-3" class="accordion-collapse collapse" aria-labelledby="flush-heading4-3" data-bs-parent="#accordionFlushExample1-4">
                              <div class="accordion-body">
                                  Yes, you are permitted to use the diagrams and charts from our Basic Statistics section in accordance with our <a href="<?php echo SITEPATH;?>terms-and-conditions" class="a-link">Terms of Use.</a> 
                                  If you incorporate a Basic Statistic on your website, please ensure to provide a link back to the original statistic on our platform. 
                              </div>
                          </div>
                      </div>
                      <div class="accordion-item">
                          <h2 class="accordion-header" id="flush-heading4-4">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4-4" aria-expanded="false" 
                              aria-controls="flush-collapse4-4">
                               What is the general approach for citing statistics? 
                              </button>
                          </h2>
                          <div id="flush-collapse4-4" class="accordion-collapse collapse" aria-labelledby="flush-heading4-4" data-bs-parent="#accordionFlushExample1-4">
                              <div class="accordion-body">Quoting or citing us online is straightforward; simply reference the link to the specific statistic you wish to use.
                              For further details on how to cite for scientific or educational purposes, please refer to the following FAQ. </div>
                          </div>
                      </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-cr" role="tabpanel" aria-labelledby="v-pills-cr-tab">
                    <div class="accordion accordion-flush" id="accordionFlushExample1-5">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-1">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-1" aria-expanded="false" 
                                  aria-controls="flush-collapse5-1">
                                  Is there any vacancy at Statifacts? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-1" class="accordion-collapse collapse" aria-labelledby="flush-heading4-1" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  The positions, visible on Statifact’s career page are open. If you are interested in any of job postings, you can apply with simple steps.  
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-2">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-2" aria-expanded="false" 
                                  aria-controls="flush-collapse5-2">
                                   How to track my application for job? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-2" class="accordion-collapse collapse" aria-labelledby="flush-heading5-2" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  As soon as you submit the application for any vacancy, you will be sent a mail by our team. The team will get back to you within few days.  
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-3" aria-expanded="false" 
                                  aria-controls="flush-collapse5-3">
                                   I am unable to submit my application. What steps should I take? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-3" class="accordion-collapse collapse" aria-labelledby="flush-heading5-3" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  Before submitting, please ensure that all required fields in the application form are completed and verify that your attachments are in 
                                  the correct format and within the size limit. If the issue persists, try again later. Should the problem continue, feel free to reach out
                                  to us via email.   
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-4">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-4" aria-expanded="false" 
                                  aria-controls="flush-collapse5-4">
                                   Is it possible to apply for multiple jobs simultaneously? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-4" class="accordion-collapse collapse" aria-labelledby="flush-heading5-4" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  Feel free to apply for multiple positions if you come across several job offers that interest you. If you are selected for one or more of
                                  the roles you’ve applied for, we will discuss your options during the next steps to determine which position aligns best with your skills
                                  and goals.   
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-5">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-5" aria-expanded="false" 
                                  aria-controls="flush-collapse5-5">
                                   Is it possible for me to submit a speculative application as well?  
                              </button>
                            </h2>
                            <div id="flush-collapse5-5" class="accordion-collapse collapse" aria-labelledby="flush-heading5-5" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  Thank you for your interest in joining Statifacts! Currently, we are only accepting applications for the specific positions listed on 
                                  our careers page, and we are unable to consider unsolicited applications at this time. We encourage you to check back periodically, as 
                                  we are continually expanding and new opportunities are added regularly. You may find a suitable position during your next visit.   
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-6">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-6" aria-expanded="false" 
                                  aria-controls="flush-collapse5-6">
                                   Can I submit my application via email as well? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-6" class="accordion-collapse collapse" aria-labelledby="flush-heading5-6" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  The simplest method to apply is through our career page. This enables us to directly assign your application and expedite the processing time. 
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-7">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-7" aria-expanded="false" 
                                  aria-controls="flush-collapse5-7">
                                   Is it possible to submit my application via postal mail? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-7" class="accordion-collapse collapse" aria-labelledby="flush-heading5-7" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  Please refrain from sending any application documents through postal mail. Instead, we encourage you to submit your application online through our career page. 
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-8">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-8" aria-expanded="false" 
                                  aria-controls="flush-collapse5-8">
                                   What does the application procedure entail? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-8" class="accordion-collapse collapse" aria-labelledby="flush-heading5-8" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  <strong class="d-block">Screening: Document Review </strong>
                                  <p class="pb-2">
                                  Once we receive your application, our recruitment team will carefully review your submitted documents. Please be patient during this process,
                                  as it may take some time. We will reach out to you as soon as we determine your suitability for the position or if we need to conclude the 
                                  process. </p> 
                                  
                                  <strong class="d-block">Introduction Phase: Getting Acquainted  </strong>
                                  <p class="pb-2">
                                  In this stage, you'll have an initial conversation with a member of our recruitment team. This interview aims to learn more about you 
                                  and your background. Afterward, we will inform you if you are still in consideration for the role. </p>
                                   <strong class="d-block">Interview Phase: Assessing Compatibility  </strong>
                                   <p class="pb-2">
                                   During this phase, you will meet with your potential department head and possibly some colleagues in one or two in-depth interviews. 
                                   Depending on the position, we may request that you prepare a case study, and we will provide details if this applies to you. 
                                   We will outline the specifics of your interview process during the initial conversation and will ensure you are updated on every step 
                                   along the way. The entire process may take between two to four weeks, but we will strive to provide you with prompt feedback at each stage. </p>
                              </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5-9">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5-9" aria-expanded="false" 
                                  aria-controls="flush-collapse5-9">
                                   What is the duration of the application process? 
                              </button>
                            </h2>
                            <div id="flush-collapse5-9" class="accordion-collapse collapse" aria-labelledby="flush-heading5-9" data-bs-parent="#accordionFlushExample1-5">
                              <div class="accordion-body">
                                  The overall timeline for the process varies based on several factors, including the number of interviews and the coordination of
                                  scheduling. Therefore, we cannot provide a specific duration for your application process. Typically, it takes about two to four
                                  weeks from the time we receive your application for both parties to determine if we are a suitable match. 
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
</div>
<!--<div class="ptb border-top">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-md-8 offset-md-2 text-center">-->
<!--                <p class="ttl-up">First Steps</p>-->
<!--                <h1 class="sub-ttl space-bottom-5">Tips and tricks - use Statista to its full potential</h1>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="row">-->
<!--            <div class="col-md-4">-->
<!--                <div class="chart-hld chart-content">-->
<!--                    <h4 class="font-16 mb-0">What is Statista?</h4>-->
<!--                    <p class="font-14 pb-3">Get an overview in under two minutes</p>-->
<!--                    <a href="#" class="a-link">Play Now</a>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-md-4">-->
<!--                <div class="chart-hld chart-content">-->
<!--                    <h4 class="font-16 mb-0">Getting started with Statista</h4>-->
<!--                    <p class="font-14 pb-3">Benefit from all the resources of our platform</p>-->
<!--                    <a href="#" class="a-link">Find out Now</a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<div class="ptb bg-light-bl">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="ttl-h3 space-bottom-8">Contact</h2>
                <h3 class="ttl-h4 fw-nl space-bottom-7">Get in touch with Us. We are happy to help</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 offset-md-1">
                <p class="para space space-bottom-9 border-bottom">Do you still any question?</p>
                <p class="para pt-4">
                    Feel free to <a href="https://www.statifacts.com/contact-us" class="a-link">contact us</a> anytime using our contact form or visit our <a href="#" class="a-link">FAQ</a> page.
                </p>
            </div>
            <div class="col-md-4 offset-md-1">
                <p class="para space space-bottom-9 border-bottom">Your contact to the Infographics Newsroom</p>
                <div class="author-st pt-4">
                    <img src="https://www.statifacts.com/images/author-profile.jpeg" alt="author" class="img-fluid rounded-circle border" width="90" height="90">
                    <div class="ps-4">
                        <h4 class="ttl-h4 mb-0">Alex</h4>
                        <p class="para">Sales Manager</p>
                        <p class="para"><a href="tel:+1 650 460 3308" class="a-link text-dark">+1 650 460 3308</a></p>
                        <p class="para"><a href="mailto:sales@statifacts.com" class="a-link">sales@statifacts.com</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('footer.php')?>