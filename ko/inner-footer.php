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