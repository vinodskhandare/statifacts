<?php 
include("precedence/classes/cls-connection.php");
$page = "aboutus"; 
$meta_title="Schedule a Meeting | Book Appointments Effortlessly";
$meta_keyword="";
$meta_description="Easily schedule a meeting with our online booking system. Select a convenient time, receive instant confirmations, and streamline your appointments hassle-free.";
?>
<?php include("header.php");?>
<style>
    .caln{
            height: 100rem;
    }
</style>
<div class="ptb bg-light-bl pb-0">
    <div class="container-flued">
        <div class="row caln">
        <iframe src='https://outlook.office.com/book/Bookaconsultant@precedenceresearch.com/?ismsaljsauthenabled' width='100%' height='100%' scrolling='yes' style='border:0'></iframe>
        </div>
    </div>
</div>

<?php include('footer-home.php');?>