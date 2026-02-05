<?php
require_once("classes/cls-report.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$obj_report = new Report();

if (!isset($_SESSION['ifg_admin'])) {
    header("Location:login.php");
    exit;
}

$faq_list = [];
$report_id = base64_decode($_GET['report_id']);
if (isset($_GET['report_id'])) {
    $condition = "`predr_faq`.`report_id` = $report_id";
    $faq_list = $obj_report->getReportFAQNewDetails('*', $condition, '', '', 0);
}

$condition_report = "`predr_reports`.`report_id` = $report_id";
$report_name = $obj_report->getReportDetails('reportSubject', $condition_report, '', '', 0);
$report_name= $report_name[0]['reportSubject'];
    
?>

<?php include('header.php'); ?>
<?php include('sidebar-menu.php'); ?>
<style>
    td {
        border-style: none;
    }

    tbody {
        border: 1px solid grey;
    }

    .btn_remove {
        float: right;
    }
</style>
<div class="home-section">
    <?php include("top-bar.php"); ?>
    <section class="common-space pt-3_7">
        <div><img src="images/Top.svg" class="img-fluid top-right-pattern"></div>
        <div id="page-wrapper">
            <div class="container-fluid">
                <div class="row d-flex align-items-center pb-3 light-bg">
                    <div class="col-lg-7">
                        <h5 class="page-header mb-2">
                            <i class="fa fa-user"></i> <?php echo isset($_GET['report_id']) ? "Edit" : "Add"; ?> Report FAQ
                        </h5>
                    </div>
                    <div class="col-md-5">
                        <a href="<?php echo SITEADMIN; ?>manage-report" class="btn s-btn float-end">
                            <i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 offset-lg-2 ft-size">
                            <div class="shadow-lg add-card bg-white mt-3 mb-3">
                                <label style="font-size: 0.9rem;font-weight: 400;margin-bottom: 0;padding-bottom: .4rem;color: #5062c4;">Report ID</label>
                                <input type="text" name="report_id" class="form-control" id="report_id" value="<?php echo base64_decode($_GET['report_id']); ?>"  readonly>
                                <br>
                                <label style="font-size: 0.9rem;font-weight: 400;margin-bottom: 0;padding-bottom: .4rem;color: #5062c4;">Report Name</label>
                                <input type="text" name="report_id" class="form-control" id="report_name" value="<?php echo $report_name?>" style readonly>
                                <br>
                            </div>
                        <div class="shadow-lg add-card bg-white mt-3 mb-3">
                            
                            <form method="POST" class="lead-info-form support-box-form p-0" id="report-form">
                                <div class="table-responsive">
                                    <table class="table" id="dynamic_field">
                                        <?php
                                        $counter = 1;
                                        if (!empty($faq_list)) {
                                            foreach ($faq_list as $faq) {
                                        ?>
                                                <tbody id="row<?php echo $counter; ?>">
                                                    <tr>
                                                        <td>
                                                            <input type="hidden" name="faq_id[]" value="<?php echo $faq['faq_id']; ?>">
                                                            <label>Question <?php echo $counter; ?> <span class="error">*</span></label>
                                                            <input type="text" name="question[]" id="question<?php echo $counter; ?>" class="form-control" value="<?php echo htmlspecialchars($faq['question']); ?>">
                                                            <span class="error" id="errorquestion<?php echo $counter; ?>"></span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label>Answer <?php echo $counter; ?> <span class="error">*</span></label>
                                                            <textarea name="answer[]" id="answer<?php echo $counter; ?>" class="form-control" rows="3"><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                                                            <span class="error" id="erroranswer<?php echo $counter; ?>"></span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><button type="button" name="remove" id="<?php echo $counter; ?>" class="btn btn-danger btn_remove">X</button></td>
                                                    </tr>
                                                </tbody>
                                        <?php
                                                $counter++;
                                            }
                                        } else {
                                        ?>
                                            <tbody id="row1">
                                                <tr>
                                                    <td>
                                                        <input type="hidden" name="faq_id[]" value="">
                                                        <label>Question 1 <span class="error">*</span></label>
                                                        <input type="text" name="question[]" id="question1" class="form-control">
                                                        <span class="error" id="errorquestion1"></span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <label>Answer 1 <span class="error">*</span></label>
                                                        <textarea name="answer[]" id="answer1" class="form-control" rows="3"></textarea>
                                                        <span class="error" id="erroranswer1"></span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        <?php } ?>
                                    </table>
                                    <button type="button" name="add" id="add" class="btn s-btn col-md-2">+ ADD</button>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-12 text-center">
                                        <button type="submit" class="btn s-btn col-md-4" id="btn_faq_submit">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div><img src="images/Bottom.svg" class="img-fluid bottom-left-pattern"></div>
            </div>
        </div>
    </section>
</div>

<?php include("footer.php"); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?php echo SITEADMIN; ?>bower_components/jquery-validation/jquery.validate.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script>
    $(document).ready(function () {
        let i = <?php echo $counter; ?>;

        $('#add').click(function () {
            if (i < 15) {
                i++;
                $('#dynamic_field').append(`
                    <tbody id="row${i}">
                        <tr><td>
                            <input type="hidden" name="faq_id[]" value="">
                            <label>Question ${i} <span class="error">*</span></label>
                            <input type="text" name="question[]" id="question${i}" class="form-control">
                            <span class="error" id="errorquestion${i}"></span>
                        </td></tr>
                        <tr><td>
                            <label>Answer ${i} <span class="error">*</span></label>
                            <textarea name="answer[]" id="answer${i}" class="form-control" rows="3"></textarea>
                            <span class="error" id="erroranswer${i}"></span>
                        </td></tr>
                        <tr><td><button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove">X</button></td></tr>
                    </tbody>
                `);
            } else {
                swal("Limit Reached", "You can add only 15 FAQs", "warning");
            }
        });

        $(document).on('click', '.btn_remove', function () {
            let id = $(this).attr("id");
            $('#row' + id).remove();
        });

        $('#report-form').submit(function (e) {
            e.preventDefault();

            let valid = true;
            let faqs = [];

            $('input[name="question[]"]').each(function (index) {
                let question = $(this).val().trim();
                let answer = $('textarea[name="answer[]"]').eq(index).val().trim();
                let faq_id = $('input[name="faq_id[]"]').eq(index).val();

                if (!question) {
                    $('#errorquestion' + (index + 1)).text("Please enter question");
                    valid = false;
                } else {
                    $('#errorquestion' + (index + 1)).text("");
                }

                if (!answer) {
                    $('#erroranswer' + (index + 1)).text("Please enter answer");
                    valid = false;
                } else {
                    $('#erroranswer' + (index + 1)).text("");
                }

                faqs.push({ faq_id, question, answer });
            });

            if (!valid) return;

            $.ajax({
                url: "<?php echo SITEADMIN; ?>add-report-faq-action.php",
                type: "POST",
                data: {
                    report_id: "<?php echo base64_decode($_GET['report_id']); ?>",
                    faqs: JSON.stringify(faqs)
                },
                success: function (response) {
                    if (response == 1) {
                        swal("Success", "FAQs have been successfully saved!", "success").then(() => {
                        window.location.href = "<?php echo SITEADMIN; ?>manage-report";
                    });
                    } else {
                        swal("Error", "Failed to save FAQs", "error");
                    }
                }
            });
        });
    });
</script>