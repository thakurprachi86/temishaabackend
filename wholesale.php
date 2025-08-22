<?php include('include/header.php'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <div class="breadcrumb-content">
            <h2>Wholesale </h2>

        </div>
    </div>
</div>
    <style>
        :root {
            --primary-color: #8B6B4A;
            --secondary-color: #cda557;
            --dark-brown: #5D4736;
            --light-brown: #f4f4f4;
            --white: #FFFFFF;
            --black: #333333;
            --yellow: #cda557;
        }
        body{
            background-color: var(--white);
        }
      
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            color: var(--black);
        }
        
        .header {
            text-align: center;
            padding: 40px 0 20px;
            background-color: var(--light-brown);
            background-image: linear-gradient(to bottom, #F5F1ED, #FFFFFF);
        }
        
        .header h1 {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--black);
        }
        
        .section {
            padding: 40px 0;
            border-bottom: 1px solid var(--secondary-color);
          
        }
        
        .section-title {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 60px;
            height: 2px;
            background-color: var(--light-brown);
        }
        
        .highlight {
            color: var(  --black);
            font-weight: 600;
        }
        
        /* Why Choose Us Section */
        .why-choose-us {
            background-color: var(--light-brown);
            padding: 40px 0;
        }
        
        .choose-us-item {
            background-color: var(--secondary-color);
            border-radius: 5px;
            padding: 15px 20px;
            margin-bottom: 10px;
            transform: translateX(-20px);
            opacity: 0;
            transition: all 0.5s ease;
        }
        
        .choose-us-item.animated {
            transform: translateX(0);
            opacity: 1;
        }
        
        .choose-us-title {
            background-color: var(--dark-brown);
            color: var(--white);
            border-radius: 50%;
            width: 120px;
            height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px;
            margin: 0 auto 20px;
            font-weight: 600;
        }
        
        /* Steps Section */
        .step-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 15px 20px;
            border-radius: 5px;
            background-color: var(--dark-brown);
            color: var(--white);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }
        
        .step-item.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        .step-number {
            background-color: var(--white);
            color: var(--dark-brown);
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 15px;
            font-weight: 600;
        }
        
        .step-content {
            flex: 1;
        }
        
        /* Form Section */
        .form-container {
          
            padding: 30px;
            border-radius: 8px;
            
        }
        
        .form-control {
            border: 1px solid var(--secondary-color);
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--black);
            box-shadow: 0 0 5px rgba(139, 107, 74, 0.3);
        }
        
        .wpcf7-list-item {
            margin-right: 15px;
        }
        
        .wpcf7-submit {
            background-color: var(--dark-brown);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .wpcf7-submit:hover {
            background-color: var(--black);
            transform: translateY(-2px);
        }
        
        .form-control:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 0.25rem rgba(139, 107, 74, 0.25);
        }
        
        .btn-primary {
            background-color: var(--yellow);
            border-color: var(--black);
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--black);
            border-color: var(--yellow);
            background-color: black !important;
            transform: translateY(-2px);
        }
        
      
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .choose-us-title {
                width: 100px;
                height: 100px;
                font-size: 14px;
            }
            
            .section {
                padding: 30px 0;
            }
            
            .step-item, .choose-us-item {
                margin-bottom: 10px;
            }
        }
        
        @media (max-width: 576px) {
            .header h1 {
                font-size: 24px;
            }
            
            .section-title {
                font-size: 20px;
            }
            
            .choose-us-title {
                width: 80px;
                height: 80px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Wholesale Imitation Jewellery by<br>Temishaa Designs & Decors</h1>
        </div>
    </div>
    
    <section class="section" id="introduction">
        <div class="container">
            <h2 class="section-title">Introduction to Temishaa.com</h2>
            <div class="row">
                <div class="col-md-12">
                    <p>Welcome to Temishaa Designs & Decors, your trusted partner in the world of wholesale imitation jewellery. As an internationally acclaimed manufacturer and supplier, we pride ourselves on delivering exquisite craftsmanship and designer pieces that captivate global clientele. Our expertise lies in creating an exceptional range of imitation Silver Replica and Golden Brass Stone Jewellery, crafted to perfection by skilled artisans. With a focus on quality, partnership, and craftsmanship that formed a strong foundation in the international fashion jewelry market, Temishaa thrives as an innovative, leading Indian brand, providing a seamless experience to clients around the world.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section" id="offerings">
        <div class="container">
            <h2 class="section-title">What We Offer: Silver Replica and Golden Brass Stone Jewellery</h2>
            <div class="row">
                <div class="col-md-12">
                    <p>At Temishaa, we deliver unbeatable choices of imitation craftsmanship with superior quality and intricate design trends. Our niche product lines create distinctiveness in modern and contemporary designs.</p>
                    
                    <h3 class="mt-4">1. Silver Replica Jewellery</h3>
                    <p>Our Silver Replica collection features stunning designs in Silver Tone and Dual-tone of traditional Indian Jewellery made using high-quality materials and craftsmanship. These pieces are meticulously designed to represent authentic silver jewellery, offering a luxurious and elegant look without the high costs associated with precious metals. From Necklace, Jewelry Pendant, Earrings, Armlets, Bangles, and Headpieces, our Silver Replica is carefully designed to enhance any outfit, making it perfect for both everyday wear and special occasions.</p>
                    
                    <h3 class="mt-4">2. Golden Brass Stone Jewellery</h3>
                    <p>Immerse yourself in the allure of our Golden Brass Stone Jewellery collection, where tradition meets contemporary elegance. Each piece is carefully crafted out of premium materials like brass and stone, adorable polki stones and meenakari work. This Golden Brass Collection with stones is used to create ethnic fashion pieces, perfect for those who want a touch of traditional glory with modern aesthetics. With intricate designs and precise craftsmanship, our Golden Brass Stone pieces are sure to be the focal point of any attire.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="why-choose-us" id="whyChooseUs">
        <div class="container">
            <div class="row">
                <img src="assets\images\why-choose-temishaa.jpeg" alt="">
                </div>
               
        </div>
    </section>
    
    <section class="section" id="sustainability">
        <div class="container">
            <h2 class="section-title">Our Commitment to Sustainability</h2>
            <div class="row">
                <div class="col-md-12">
                    <p>Temishaa is proud to embrace sustainable practices throughout our supply chain. Our mission is made with eco-friendly materials and techniques that our artisans use innovative new designs and recycling. By creating Temishaa brand jewelry with eco-friendly production methods, we are actively contributing to making the world a better place. We pride ourselves on using sustainable packaging for shipping our products as well.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section" id="steps" style="background-color: var(--light-brown);">
        <div class="container">
           <img src="assets\images\Wholesale-Partnership.jpeg" alt="">
        </div>
    </section>
    
    <section class="section" id="conclusion">
        <div class="container">
            <h2 class="section-title">Conclusion</h2>
            <div class="row">
                <div class="col-md-12">
                    <p>With a clientele spanning multiple countries, Temishaa designs is much more than just a wholesaler, offering premium quality, competitive cost, and a wide range of designs with our specialization in Silver Replica and Golden Brass Stone Jewellery, global delivery, and commitment to sustainability, Temishaa is positioned as your perfect partner for growing your jewelry business. Let us know how we can create stunning, one-of-a-kind pieces that resonate with your brand.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section" id="enquiryForm">
        <div class="container">
            <h2 class="section-title">Wholesale Enquiry Form (for Retailers only)</h2>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="form-container">
                      
                            <div style="display: none;">
                                <input type="hidden" name="_wpcf7" value="994055" />
                                <input type="hidden" name="_wpcf7_version" value="5.9.8" />
                                <input type="hidden" name="_wpcf7_locale" value="en_US" />
                                <input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f994055-p993960-o1" />
                                <input type="hidden" name="_wpcf7_container_post" value="993960" />
                                <input type="hidden" name="_wpcf7_posted_data_hash" value="" />
                            </div>
                            
                            <!-- Company Name Section -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label>Company Name</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-41">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Company Name" value="" type="text" name="text-41" />
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <label>First Name:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-42">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="First Name" value="" type="text" name="text-42" />
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <label>Last Name:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-43">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Last Name" value="" type="text" name="text-43" />
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Contact Information Section -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="email-524">E-Mail:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="email-524">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Email" value="" type="email" name="email-524" />
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <label for="tel-401">Phone Number:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="phonetext-349">
                                        <input size="40" class="form-control wpcf7-form-control wpcf7-phonetext wpcf7-text wpcf7-validates-as-phonetext" aria-invalid="false" placeholder="Contact-number" value="" type="text" name="phonetext-349" />
                                        <input type="hidden" name="phonetext-349-country-code" class="wpcf7-phonetext-country-code" />
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <label for="tel-402">Website Url (if Applicable):</label>
                                    <span class="wpcf7-form-control-wrap" data-name="url-290">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-url wpcf7-text wpcf7-validates-as-url" aria-invalid="false" value="" type="url" name="url-290" />
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Address Section -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Address:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-440">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Address" value="" type="text" name="text-440" />
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <label>City:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-441">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="City" value="" type="text" name="text-441" />
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <label>State:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-442">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="State" value="" type="text" name="text-442" />
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <label>Country:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="countrytext-482">
                                        <input size="40" class="form-control wpcf7-form-control wpcf7-countrytext wpcf7-text wpcf7-validates-as-countrytext" aria-invalid="false" value="" type="text" name="countrytext-482" />
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label>Postal Code:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-809">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Postal code" value="" type="text" name="text-809" />
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Business Type Section -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h5 class="mb-2" style="color: var(--yellow); font-weight: 600;">Types Buisness</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check form-check-inline">
                                        <span class="wpcf7-form-control-wrap" data-name="radio-764">
                                            <span class="wpcf7-form-control wpcf7-radio">
                                                <span class="wpcf7-list-item first">
                                                    <label class="me-3"><input type="radio" name="radio-764" value="Retailer" checked="checked" /><span class="wpcf7-list-item-label">Retailer</span></label>
                                                </span>
                                                <span class="wpcf7-list-item">
                                                    <label class="me-3"><input type="radio" name="radio-764" value="Online Store" /><span class="wpcf7-list-item-label">Online Store</span></label>
                                                </span>
                                                <span class="wpcf7-list-item">
                                                    <label class="me-3"><input type="radio" name="radio-764" value="WholeSeller" /><span class="wpcf7-list-item-label">WholeSeller</span></label>
                                                </span>
                                                <span class="wpcf7-list-item last">
                                                    <label><input type="radio" name="radio-764" value="Other" /><span class="wpcf7-list-item-label">Other</span></label>
                                                </span>
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h5 class="mb-2" style="color: var(--yellow); font-weight: 600;">Oreder Detailes</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check form-check-inline">
                                        <span class="wpcf7-form-control-wrap" data-name="radio-765">
                                            <span class="wpcf7-form-control wpcf7-radio">
                                                <span class="wpcf7-list-item first">
                                                    <label class="me-3"><input type="radio" name="radio-765" value="Silver Replica Jewellery" checked="checked" /><span class="wpcf7-list-item-label">Silver Replica Jewellery</span></label>
                                                </span>
                                                <span class="wpcf7-list-item">
                                                    <label class="me-3"><input type="radio" name="radio-765" value="Golden Brass Stone Jewellery" /><span class="wpcf7-list-item-label">Golden Brass Stone Jewellery</span></label>
                                                </span>
                                                <span class="wpcf7-list-item last">
                                                    <label><input type="radio" name="radio-765" value="Both" /><span class="wpcf7-list-item-label">Both</span></label>
                                                </span>
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quantity Section -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label>Estimated Order Quantity (per month):</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-437">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" value="" type="text" name="text-437" />
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <label>GST Number:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-439">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" value="" type="text" name="text-439" />
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <label>Budget Range:</label>
                                    <span class="wpcf7-form-control-wrap" data-name="text-438">
                                        <input size="40" maxlength="400" class="form-control wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" value="" type="text" name="text-438" />
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Customization Section -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h5 class="mb-2">Interested in Customization?</h5>
                                    <div class="form-check form-check-inline">
                                        <span class="wpcf7-form-control-wrap" data-name="radio-766">
                                            <span class="wpcf7-form-control wpcf7-radio">
                                                <span class="wpcf7-list-item first">
                                                    <label class="me-4"><input type="radio" name="radio-766" value="Yes" checked="checked" /><span class="wpcf7-list-item-label">Yes</span></label>
                                                </span>
                                                <span class="wpcf7-list-item last">
                                                    <label><input type="radio" name="radio-766" value="No" /><span class="wpcf7-list-item-label">No</span></label>
                                                </span>
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5 class="mb-2">How did you hear about us?</h5>
                                    <div class="form-check form-check-inline">
                                        <span class="wpcf7-form-control-wrap" data-name="checkbox-742">
                                            <span class="wpcf7-form-control wpcf7-checkbox">
                                                <span class="wpcf7-list-item first">
                                                    <label class="me-2"><input type="checkbox" name="checkbox-742[]" value="Google Search" /><span class="wpcf7-list-item-label">Google Search</span></label>
                                                </span>
                                                <span class="wpcf7-list-item">
                                                    <label class="me-2"><input type="checkbox" name="checkbox-742[]" value="Social Media" /><span class="wpcf7-list-item-label">Social Media</span></label>
                                                </span>
                                                <span class="wpcf7-list-item">
                                                    <label class="me-2"><input type="checkbox" name="checkbox-742[]" value="Referral" /><span class="wpcf7-list-item-label">Referral</span></label>
                                                </span>
                                                <span class="wpcf7-list-item last">
                                                    <label><input type="checkbox" name="checkbox-742[]" value="Other" /><span class="wpcf7-list-item-label">Other</span></label>
                                                </span>
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Additional Information -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h5 class="mb-2">Additional Information</h5>
                                    <span class="wpcf7-form-control-wrap" data-name="textarea-424">
                                        <textarea cols="40" rows="6" maxlength="2000" class="form-control wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Please include any other information or questions regarding your order" name="textarea-424"></textarea>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="row mt-4">
                                <div class="col-12 text-center">
                                    <input class="btn btn-primary wpcf7-form-control wpcf7-submit has-spinner" type="submit" value="Submit" />
                                </div>
                            </div>
                            
                            <div class="wpcf7-response-output mt-3" aria-hidden="true"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

<?php include('include/footer.php'); ?>