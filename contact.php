<?php include 'include/header.php'?>

    <!-- Contact Section Start -->
    <div class="contact-section">
        <div class="container">
            <!-- Section Title Start -->
            <div class="section-title text-center" style="margin-bottom: 60px;">
                <h3 class="wow fadeInUp">get in touch</h3>
                <h2 class="text-anime-style-3" data-cursor="-opaque">Contact Eagles Platinum Brew</h2>
                <p class="wow fadeInUp" data-wow-delay="0.2s">We'd love to hear from you. Reach out with any questions about our premium teas or partnership opportunities.</p>
            </div>
            <!-- Section Title End -->

            <div class="row">
                <!-- Contact Info Column -->
                <div class="col-lg-5">
                    <!-- Contact Info Cards -->
                    <div class="contact-info-container">
                        <!-- Phone Card -->
                        <div class="contact-info-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="contact-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Phone Number</h4>
                                <p><a href="tel:+919876543210">+91 70990 36449</a></p>
                                <p style="font-size: 17px; color: #666;">Available Monday to Saturday, 9:00 AM - 6:00 PM</p>
                            </div>
                        </div>

                        <!-- Email Card -->
                        <div class="contact-info-card wow fadeInUp" data-wow-delay="0.4s">
                            <div class="contact-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Email Address</h4>
                                <p><a href="mailto:eaglesplatinumbrew@gmail.com">eaglesplatinumbrew@gmail.com</a></p>
                                <p style="font-size: 17px; color: #666;">We'll respond within 24 hours</p>
                            </div>
                        </div>

                        <!-- Address Card -->
                        <div class="contact-info-card wow fadeInUp" data-wow-delay="0.6s">
                            <div class="contact-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Address</h4>
                                <p>Noragaon<br>Behind Urban Water Supply, <br>Golaghat , Assam - 781006</p>
                            </div>
                        </div>

                        <!-- Distributor Inquiry -->
                        <div class="contact-info-card distributor-card wow fadeInUp" data-wow-delay="0.8s">
                            <div class="contact-icon">
                                <i class="fa-solid fa-handshake"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Distributor Inquiries</h4>
                                <p><a href="mailto:eaglesplatinumbrew@gmail.com">eaglesplatinumbrew@gmail.com</a></p>
                                <p style="font-size: 17px; color: #ffffff;">Looking to stock our products?</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Column -->
                <div class="col-lg-7">
                    <div class="contact-form-container wow fadeInUp" data-wow-delay="0.3s">
                        <h3 class="form-title">Send us a Message</h3>
                        <form id="contactForm" class="contact-form">
                            <div class="form-group">
                                <input type="text" id="name" name="name" placeholder="Your Full Name" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <input type="email" id="email" name="email" placeholder="Your Email" required>
                                </div>
                                <div class="form-group">
                                    <input type="tel" id="phone" name="phone" placeholder="Phone Number">
                                </div>
                            </div>

                            <div class="form-group">
                                <input type="text" id="subject" name="subject" placeholder="Subject" required>
                            </div>

                            <div class="form-group">
                                <select id="inquiry-type" name="inquiry_type" required>
                                    <option value="">-- Select Inquiry Type --</option>
                                    <option value="product">Product Information</option>
                                    <option value="distributor">Distributor Partnership</option>
                                    <option value="bulk-order">Bulk Order</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <textarea id="message" name="message" rows="6" placeholder="Your Message..." required></textarea>
                            </div>

                            <div class="form-checkbox">
                                <input type="checkbox" id="terms" name="terms" required>
                                <label for="terms">I agree to the privacy policy and terms of service</label>
                            </div>

                            <button type="submit" class="btn-submit">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Map Section Start -->
            <div class="map-section wow fadeInUp" data-wow-delay="0.5s" style="margin-top: 80px;">
                <h3 style="text-align: center; margin-bottom: 30px; font-size: 24px; font-weight: 700;">Find Us On The Map</h3>
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28561.44237262561!2d93.94527173645535!3d26.514325270729103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x37468e60f884e663%3A0xcf43f3969cfd3486!2sGolaghat%2C%20Assam!5e0!3m2!1sen!2sin!4v1782284107142!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
            <!-- Map Section End -->

        </div>
    </div>
    <!-- Contact Section End -->

    <style>
        .contact-section {
            padding: 80px 0;
    
        }

        .contact-info-container {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .contact-info-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            display: flex;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .contact-info-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .contact-info-card.distributor-card {
            background: linear-gradient(135deg, #8B5A2B 0%, #6d4620 100%);
            color: white;
        }

        .contact-info-card.distributor-card a {
            color: #fff;
            font-weight: 600;
        }

        .contact-icon {
            font-size: 32px;
            color: #8B5A2B;
            flex-shrink: 0;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0e8e0;
            border-radius: 10px;
        }

        .contact-info-card.distributor-card .contact-icon {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .contact-info-content h4 {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 10px 0;
            color: #1a1a1a;
        }

        .contact-info-card.distributor-card h4 {
            color: white;
        }

        .contact-info-content p {
            margin: 6px 0;
            color: #555;
            font-size: 14px;
            line-height: 1.6;
        }

        .contact-info-card.distributor-card p {
            color: rgba(255, 255, 255, 0.95);
        }

        .contact-info-content a {
            color: #8B5A2B;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .contact-info-content a:hover {
            color: #6d4620;
            text-decoration: underline;
        }

        .contact-form-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .form-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 30px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 0;
        }

        .form-row .form-group {
            margin-bottom: 27px;
        }

        .contact-form input,
        .contact-form textarea,
        .contact-form select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        .contact-form input:focus,
        .contact-form textarea:focus,
        .contact-form select:focus {
            outline: none;
            border-color: #8B5A2B;
            background: white;
            box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.1);
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 140px;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 25px 0;
            font-size: 13px;
        }

        .form-checkbox input[type="checkbox"] {
            width: auto;
            cursor: pointer;
            accent-color: #8B5A2B;
        }

        .form-checkbox label {
            cursor: pointer;
            color: #555;
        }

        .btn-submit {
            padding: 14px 40px;
            background: #8B5A2B;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            align-self: flex-start;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #6d4620;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 90, 43, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .contact-map {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .contact-section {
                padding: 50px 0;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .contact-form-container {
                padding: 30px 20px;
                margin-top: 30px;
            }

            .contact-info-card {
                padding: 20px;
            }

            .btn-submit {
                width: 100%;
                align-self: stretch;
            }
        }
    </style>

<?php include 'include/footer.php'?>