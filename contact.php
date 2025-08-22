<?php include('include/header.php'); ?>

        <!-- Begin Hiraola's Breadcrumb Area -->
        <div class="breadcrumb-area">
            <div class="container">
                <div class="breadcrumb-content">
                    <h2>Contact us</h2>
                    
                </div>
            </div>
        </div>
        <!-- Hiraola's Breadcrumb Area End Here -->
        <!-- Begin Contact Main Page Area -->
        <div class="contact-main-page">
            <div class="container">
            <div>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.532281198914!2d77.38740887550013!3d28.613805075674996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce587cbe00343%3A0xc68a3badff3f6cfd!2sTemishaa%20Designs%20%26%20Decors!5e0!3m2!1sen!2sin!4v1746167108822!5m2!1sen!2sin" 
        width="100%" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="Noida" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 offset-lg-1 col-md-12 order-1 order-lg-2">
                        <div class="contact-page-side-content">
                            <h3 class="contact-page-title">Contact Us</h3>
                            <p class="contact-page-message">
  Thank you for visiting Temishaa Designs & Decors. Feel free to contact us for any custom interior or decor requirements. We're here to bring your vision to life.
</p>

                            <div class="single-contact-block">
                                <h4><i class="fa fa-fax"></i> Address</h4>
                                <p>First floor, F-1, B 41, Sector 63, Noida, Uttar Pradesh 201301 -INDIA</p>
                            </div>
                            <div class="single-contact-block">
                                <h4><i class="fa fa-phone"></i> Phone</h4>
                                <p>Mobile: +91 9560432288</p>
                                <p>Mobile: +91 9711626486 </p>
                            </div>
                            <div class="single-contact-block last-child">
                                <h4><i class="fa fa-envelope-o"></i> Email</h4>
                                <p>info@temishaa.com</p>
                               
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 order-2 order-lg-1">
                        <div class="contact-form-content">
                            <h3 class="contact-page-title">Tell Us Your Message</h3>
                            <div class="contact-form">
                                <form id="contact-form" action="https://whizthemes.com/mail-php/mamunur/hiraola/hiraola.php">
                                    <div class="form-group">
                                        <label>Your Name <span class="required">*</span></label>
                                        <input type="text" name="con_name" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Your Email <span class="required">*</span></label>
                                        <input type="email" name="con_email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Subject</label>
                                        <input type="text" name="con_subject">
                                    </div>
                                    <div class="form-group form-group-2">
                                        <label>Your Message</label>
                                        <textarea name="con_message"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" value="submit" id="submit" class="hiraola-contact-form_btn" name="submit">send</button>
                                    </div>
                                </form>
                                <p class="form-message mt-3 mb-0"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php include 'include/footer.php'; ?>
     
    <!-- Begin Hiraola's Google Map Area -->
  <!-- Add this in the body section of your HTML -->


<!-- Add your iframe location -->
<script src="https://maps.google.com/maps/api/js?sensor=false&libraries=geometry&v=3.22&key=AIzaSyChs2QWiAhnzz0a4OEhzqCXwx_qA9ST_lE"></script>

<script>
    // When the window has finished loading, create our google map below
    google.maps.event.addDomListener(window, 'load', init);

    function init() {
        // Options for a simple Google Map
        var mapOptions = {
            zoom: 12,
            scrollwheel: false,
            // Centering the map (you may wish to adjust this to show both locations)
            center: new google.maps.LatLng(40.740610, -73.935242), // Current center is New York
            styles: [
                {
                    "featureType": "water",
                    "elementType": "geometry",
                    "stylers": [
                        { "color": "#e9e9e9" },
                        { "lightness": 17 }
                    ]
                },
                // ... [other style definitions] ...
                {
                    "featureType": "administrative",
                    "elementType": "geometry.stroke",
                    "stylers": [
                        { "color": "#fefefe" },
                        { "lightness": 17 },
                        { "weight": 1.2 }
                    ]
                }
            ]
        };

        // Get the HTML DOM element that will contain your map
        var mapElement = document.getElementById('google-map');
        // Create the Google Map using our element and options defined above
        var map = new google.maps.Map(mapElement, mapOptions);

        // Existing marker (e.g., Limupa location in New York)
        new google.maps.Marker({
            position: new google.maps.LatLng(40.740610, -73.935242),
            map: map,
            title: 'Limupa',
            animation: google.maps.Animation.BOUNCE
        });

        // New marker for Temishaa Designs & Decors
        new google.maps.Marker({
            position: new google.maps.LatLng(28.613805075674996, 77.38740887550013),
            map: map,
            title: 'Temishaa Designs & Decors',
            animation: google.maps.Animation.DROP
        });
    }
</script>

<!-- A container for the map -->


    <!-- Hiraola's Google Map Area End Here -->

</body>

</html>