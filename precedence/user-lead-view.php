<?php 

require_once("classes/cls-leads.php");
require_once("classes/cls-report.php");

$obj_report = new Report();
$obj_lead = new Lead();

$leadid=$_GET['leadid'];
$fields1="*";
$condition1="`predr_formdetails`.`id`='".$leadid."'";
$specific_lead_details=$obj_lead->getLeadDetails($fields1, $condition1, '', '', 0);
    
$condition2="`predr_formdetails`.`report_id`='".$specific_lead_details[0]['report_id']."'";
$lead_count=$obj_lead->getLeadDetails($fields1, $condition2, '', '', 0);

$lead_total = is_array($lead_count) ? count($lead_count) : 0;

?>
<style>
   
.thleftcol { 
	background: #3498db!important; 
	color: white!important;
	font-weight: bold!important;
	padding: 10px!important;
	border: 1px solid #ccc!important;
	text-align: left!important;
	font-size: 14px!important;
	width:20%;
	}

.tdrightcol { 
	padding: 10px!important;
	border: 1px solid #ccc!important;
	text-align: left!important;
	font-size: 14px!important;
	}

</style>
                    

                            
                            
                                <?php foreach($specific_lead_details as $specific_lead_detail){ 
                                    
                                    if(isset($specific_lead_detail['report_id'])){
                                    $fields_report="report_id,slug,reportSubject,meta_title";
                                    $condition_report="`predr_reports`.`report_id`='".$specific_lead_detail['report_id']."'";
                                    $report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
                                    $report_detail_specific=end($report_detail_specifics);
                                    
                                    $product_title = (isset($report_detail_specific['reportSubject']) && !empty($report_detail_specific['reportSubject'])) ? $report_detail_specific['reportSubject'] : "-"; 

            
                                    if (strpos($product_title, 'Market') !== false) {
                                    
                                    $prod_title = strstr($product_title, 'Market', true);
                                    
                                    $prod_title = substr_replace($prod_title, " Market", -1);
                                    
                                    }
                                    else
                                    {
                                        $prod_title = str_replace("-", " ", (isset($report_detail_specific['reportSubject']) && !empty($report_detail_specific['reportSubject'])) ? $report_detail_specific['reportSubject'] : "-");
                                        $prod_title = ucwords($prod_title);
                                    }
                                    }
                                ?>
                                <table class="table">
                                <tbody>
                                  <?php if(isset($specific_lead_detail['formname']) && !empty($specific_lead_detail['formname'])): ?>
                                        <tr>
                                            <th class="thleftcol">Form Name</th>
                                            <td class="tdrightcol"><?php echo $specific_lead_detail['formname']; ?></td>
                                        </tr>
                                        <?php endif; ?>
                                         <tr>
                                            <th class="thleftcol">LEAD ID</th><td class="tdrightcol"><?php echo (isset($specific_lead_detail['id']) && !empty($specific_lead_detail['id'])) ? $specific_lead_detail['id'] : "-"; ?></td>
                                        </tr>
                                        <?php if(isset($specific_lead_detail['report_id']) && !empty($specific_lead_detail['report_id'])): ?>
                                        <tr>
                                            <th class="thleftcol">Report ID</th>
                                            <td class="tdrightcol"><?php echo $specific_lead_detail['report_id']; ?></td>
                                        </tr>
                                        <?php endif; ?>
                                        
                                        <?php if(isset($report_detail_specific['reportSubject']) && !empty($report_detail_specific['reportSubject'])): ?>
                                        <tr>
                                            <th class="thleftcol">Report Title</th>
                                            <td class="tdrightcol">
                                                <a href="<?php echo SITEPATH.'insights/'.$report_detail_specific['slug']; ?>" target="_blank">
                                                    <?php echo $report_detail_specific['reportSubject']; ?>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                        
                                        <?php if(isset($lead_total) && !empty($lead_total)): ?>
                                        <tr>
                                            <th class="thleftcol">Report Lead Count</th>
                                            <td class="tdrightcol"><?php echo $lead_total; ?></td>
                                        </tr>
                                        <?php endif; ?>
                                        
                                        <?php if(isset($specific_lead_detail['IPAddr']) && !empty($specific_lead_detail['IPAddr'])): ?>
                                        <tr>
                                            <th class="thleftcol">Lead IP Address</th>
                                            <td class="tdrightcol"><?php echo $specific_lead_detail['IPAddr']; ?></td>
                                        </tr>
                                        <?php endif; ?>

                                </tbody>
                                 </table>
                                 
                                <table class="table">
                                <tbody>
                                 
                                 <?php if(isset($specific_lead_detail['firstname']) && !empty($specific_lead_detail['firstname'])): ?>
                                    <tr>
                                        <th class="thleftcol">Lead Name</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['firstname']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if(isset($specific_lead_detail['email']) && !empty($specific_lead_detail['email'])): ?>
                                    <tr>
                                        <th class="thleftcol">Email</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['email']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if(isset($specific_lead_detail['company']) && !empty($specific_lead_detail['company'])): ?>
                                    <tr>
                                        <th class="thleftcol">Company</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['company']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if(isset($specific_lead_detail['designation']) && !empty($specific_lead_detail['designation'])): ?>
                                    <tr>
                                        <th class="thleftcol">Designation</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['designation']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if(isset($specific_lead_detail['phone']) && !empty($specific_lead_detail['phone'])): ?>
                                    <tr>
                                        <th class="thleftcol">Phone</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['phone']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if(isset($specific_lead_detail['country']) && !empty($specific_lead_detail['country'])): ?>
                                    <tr>
                                        <th class="thleftcol">Country</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['country']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if(isset($specific_lead_detail['comments']) && !empty($specific_lead_detail['comments'])): ?>
                                    <tr>
                                        <th class="thleftcol">Message</th>
                                        <td class="tdrightcol"><?php echo $specific_lead_detail['comments']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                 </tbody>
                                 </table>
                                 <table class="table">
                                 <tbody>
                                     <?php if(isset($specific_lead_detail['report_price']) && !empty($specific_lead_detail['report_price'])): ?>
                                        <tr>
                                            <th class="thleftcol">Price</th>
                                            <td class="tdrightcol"><?php echo $specific_lead_detail['report_price']; ?></td>
                                        </tr>
                                        <?php endif; ?>
                                         <?php if(isset($specific_lead_detail['payment_status']) && !empty($specific_lead_detail['payment_status'])): ?>
                                             <tr>
                                               <th class="thleftcol">Payment Status</th><td class="tdrightcol"><?php echo (isset($specific_lead_detail['payment_status']) && !empty($specific_lead_detail['payment_status'])) ? $specific_lead_detail['payment_status'] : "-"; ?></td>
                                             </tr>
                                              <?php endif; ?>
                                     
                                        <?php if(isset($specific_lead_detail['createddate']) && !empty($specific_lead_detail['createddate'])): ?>
                                        <tr>
                                            <th class="thleftcol">Date</th>
                                            <td class="tdrightcol"><?php echo $specific_lead_detail['createddate']; ?></td>
                                        </tr>
                                        <?php endif; ?>
                                  </tbody>
                            </table>
                            <?php }?>
                           
