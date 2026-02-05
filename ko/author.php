<?php
require_once("precedence/classes/cls-report.php");
$obj_report = new Report();
$_SESSION['captcha']=rand(1000,9999);
$fields_country="*";
$condition_country="";
$country_details=$obj_report->getCountryDetails($fields_country,$condition_country,'','',0);
$page = "common"; 
$meta_title="Author - Towards Healthcare";
$meta_keyword="Towards Healthcare, Business Consulting, Healthcare Consulting, Intelligence Centers, Company Analytics";
$meta_description="Let us know what kind of information you are looking for? Our dedicated client services team is here to answer all enquiries on the same business day. Contact us today!";
$noindex="noindex";
?>
<?php include('header.php')?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <img src="https://www.towardshealthcare.com/images/home-page/Form_Pattern_Left.png" class="top-pattern">
        </div>
    </div>
    <div class="row author-ptb">
        <div class="col-md-12">
            <h1 class="ttl purple-txt pb-3 mb-0 text-center">Authors</h1>
        </div>
    </div>
</div>
<div class="bg-light-pista ptb border-right-left">
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-8">
                <div class="author-data padding-right">
                    <h2>Deepa pandey</h2>
                    <p class="para">
                        Deepa has certified the degree of Master’s in Pharmacy in the Pharmaceutical Quality Assurance department from Dr D.Y.Patil College of Pharmacy. Her research is focused on the healthcare industry. She 
                        is the author or co-author of four Review Articles, which include Solid dispersion a strategic method for 
                        poorly soluble drugs and solubility improvement techniques for poorly soluble drugs, Herbal Drugs Used 
                        In Treatment Of Cataracts, Nano sponges And Their Application in Cancer Prevention and Ayurvedic 
                        Remedies of Peptic ulcer. She has also published a Research Article on the Formulation and Evaluation 
                        of Mucoadhesive Tablets of Miconazole cocrystal which was published in GIS Science Journal Volume 9 
                        Issue 8. Her passion for secondary research and desire to take on the challenge of solving unresolved 
                        issues is making her flourish is the in the research sector.
                    </p>
                    <span class="purple-txt para">Email: <a href="mailto: sales@precedenceresearch.com">sales@precedenceresearch.com</a></span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="author-data padding-right">
                    <h2>Deepa pandey</h2>
                    <p class="para">
                        Deepa has certified the degree of Master’s in Pharmacy in the Pharmaceutical Quality Assurance department from Dr D.Y.Patil College of Pharmacy. Her research is focused on the healthcare industry. She 
                        is the author or co-author of four Review Articles, which include Solid dispersion a strategic method for 
                        poorly soluble drugs and solubility improvement techniques for poorly soluble drugs, Herbal Drugs Used 
                        In Treatment Of Cataracts, Nano sponges And Their Application in Cancer Prevention and Ayurvedic 
                        Remedies of Peptic ulcer. She has also published a Research Article on the Formulation and Evaluation 
                        of Mucoadhesive Tablets of Miconazole cocrystal which was published in GIS Science Journal Volume 9 
                        Issue 8. Her passion for secondary research and desire to take on the challenge of solving unresolved 
                        issues is making her flourish is the in the research sector.
                    </p>
                    <span class="purple-txt para">Email: <a href="mailto: sales@precedenceresearch.com">sales@precedenceresearch.com</a></span>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
</div>
<div class="bg-light-pista ptb border-top-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-8">
                <div class="author-data padding-right">
                    <h2>Deepa pandey</h2>
                    <p class="para">
                        Deepa has certified the degree of Master’s in Pharmacy in the Pharmaceutical Quality Assurance department from Dr D.Y.Patil College of Pharmacy. Her research is focused on the healthcare industry. She 
                        is the author or co-author of four Review Articles, which include Solid dispersion a strategic method for 
                        poorly soluble drugs and solubility improvement techniques for poorly soluble drugs, Herbal Drugs Used 
                        In Treatment Of Cataracts, Nano sponges And Their Application in Cancer Prevention and Ayurvedic 
                        Remedies of Peptic ulcer. She has also published a Research Article on the Formulation and Evaluation 
                        of Mucoadhesive Tablets of Miconazole cocrystal which was published in GIS Science Journal Volume 9 
                        Issue 8. Her passion for secondary research and desire to take on the challenge of solving unresolved 
                        issues is making her flourish is the in the research sector.
                    </p>
                    <span class="purple-txt para">Email: <a href="mailto: sales@precedenceresearch.com">sales@precedenceresearch.com</a></span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ptb">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="author-data padding-right">
                    <h2>Deepa pandey</h2>
                    <p class="para">
                        Deepa has certified the degree of Master’s in Pharmacy in the Pharmaceutical Quality Assurance department from Dr D.Y.Patil College of Pharmacy. Her research is focused on the healthcare industry. She 
                        is the author or co-author of four Review Articles, which include Solid dispersion a strategic method for 
                        poorly soluble drugs and solubility improvement techniques for poorly soluble drugs, Herbal Drugs Used 
                        In Treatment Of Cataracts, Nano sponges And Their Application in Cancer Prevention and Ayurvedic 
                        Remedies of Peptic ulcer. She has also published a Research Article on the Formulation and Evaluation 
                        of Mucoadhesive Tablets of Miconazole cocrystal which was published in GIS Science Journal Volume 9 
                        Issue 8. Her passion for secondary research and desire to take on the challenge of solving unresolved 
                        issues is making her flourish is the in the research sector.
                    </p>
                    <span class="purple-txt para">Email: <a href="mailto: sales@precedenceresearch.com">sales@precedenceresearch.com</a></span>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
</div>
<?php include('footer.php')?>