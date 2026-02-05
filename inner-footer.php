  <!----------thank-you-popup--------->
<div class="modal fade cust-form" id="thank-form" tabindex="-1" aria-labelledby="thank-formLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title" id="thank-formLabel">
           
        </h5>
       
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center padding-right-left">
          <img src="<?php echo SITEPATH;?>images/thank-you-img.webp" alt="" class="img-fluid">
        <h2 class="ttl-h2 txt-bl space-top-bottom-2">
            Thank you
        </h2>
        <p class="para text-center pb-4">
            You will receive an email from our Business Development Manager.
            Please be sure to check your SPAM/JUNK folder too.
        </p>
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
    <footer class="dark-bl space-top-bottom-2">
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <ul class="list-unstyled footer-menu-ls d-md-flex justify-content-between mb-0">
                      <li><a href="<?php echo SITEPATH;?>" target="_blank" rel="nofollow">Home</a></li>
                      <li><a href="<?php echo SITEPATH;?>about-us" target="_blank" rel="nofollow">About Statifacts</a></li>
                      <li><a href="">Case Studies</a></li>
                      <li><a href="<?php echo SITEPATH;?>contact-us" target="_blank" rel="nofollow">Contact Us</a></li>
                      <li><a href="<?php echo SITEPATH;?>help-faq" target="_blank" >Help & FAQ</a></li>
                      <li><a href="<?php echo SITEPATH;?>privacy-policy" target="_blank" rel="nofollow">Privacy</a></li>
                      <li><a href="<?php echo SITEPATH;?>terms-and-conditions" target="_blank" rel="nofollow"> Terms and Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script src="<?php echo SITEPATH;?>js/bootstrap.min.js" crossorigin="anonymous" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="<?php echo SITEPATH;?>js/bootstrap.min.js" crossorigin="anonymous" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Function to handle search button click or enter key press
        function searchButton(keyword) {
            var selKeyword = keyword || $('#search-holder').val(); // Get the keyword from input or parameter
            if (!selKeyword) {
                alert("Please enter a keyword");
                return;
            }

            // Use encodeURIComponent to properly encode the search query
            var url = "<?php echo htmlspecialchars(SITEPATH, ENT_QUOTES, 'UTF-8'); ?>search.php?q=" + encodeURIComponent(selKeyword);
            window.location.href = url; // Redirect to the search URL
        }

        // Event listener for the Enter key in the search input
        $('#search-holder').on('keypress', function(event) {
            if (event.key === 'Enter') { // Modern way to check the Enter key
                event.preventDefault(); // Prevent default form submission behavior
                searchButton(); // Call the search function
            }
        });

        // Optional: If you have a search button, add an event listener for click
        $('#search-button').on('click', function() {
            searchButton(); // Call the search function
        });
    });
</script>

    
    <script>
        let currentIndex = 0;
        let totalItems = 4;
        let autoSlideInterval;
        
        function scrollToItem(index) {
            document.getElementById("carousel").style.transform = `translateY(-${index * 630}px)`;
            document.querySelectorAll(".carousel-btn").forEach((btn, idx) => 
                btn.classList.toggle("active", idx === index)
            );
            currentIndex = index;
        }
        
        function autoSlide() {
            scrollToItem((currentIndex + 1) % totalItems);
        }
        
        autoSlideInterval = setInterval(autoSlide, 5000);
        
        document.querySelectorAll(".carousel-btn").forEach((button, index) => {
            button.addEventListener("click", () => {
                clearInterval(autoSlideInterval);
                scrollToItem(index);
                autoSlideInterval = setInterval(autoSlide, 5000);
            });
        });
    </script> 
  </body>
</html>