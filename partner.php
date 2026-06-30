<?php include 'include/header.php' ?>

<!-- Partner Hero Section Start -->
<div class="partner-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="partner-hero-content wow fadeInUp">
                    <h3 class="section-label">Join Our Network</h3>
                    <h1 class="hero-title">Partner With Eagles Platinum Brew</h1>
                    <p class="hero-subtitle">Build a profitable business with India's finest premium tea brand. Become a distributor, reseller, or bulk order partner today.</p>
                    <div class="hero-buttons">
                        <a href="#partnership-form" class="btn-default">Get Started</a>
                        <a href="contact.php" class="btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Partner Hero Section End -->



<!-- Benefits Section Start -->
<div class="partnership-benefits light-bg-section">
    <div class="container">
        <div class="section-title text-center" style="margin-bottom: 60px;">
            <h3 class="wow fadeInUp">Why Partner With Us?</h3>
            <h2 class="text-anime-style-3" data-cursor="-opaque">Exclusive Benefits for Our Partners</h2>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="benefit-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div class="benefit-content">
                        <h4>Premium Quality Products</h4>
                        <p>100% Assam tea with guaranteed quality standards. Every batch undergoes strict quality checks.</p>
                    </div>
                </div>

                <div class="benefit-item wow fadeInUp" data-wow-delay="0.3s">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="benefit-content">
                        <h4>Growing Market Demand</h4>
                        <p>Proven brand with strong customer loyalty. Increasing demand across India and international markets.</p>
                    </div>
                </div>

                <div class="benefit-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <div class="benefit-content">
                        <h4>Dedicated Support</h4>
                        <p>Our team provides regular support, training, and guidance to help you succeed.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="benefit-item wow fadeInUp" data-wow-delay="0.5s">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div class="benefit-content">
                        <h4>Marketing Assistance</h4>
                        <p>Access to promotional materials, social media content, and co-marketing opportunities.</p>
                    </div>
                </div>

                <div class="benefit-item wow fadeInUp" data-wow-delay="0.6s">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-truck"></i>
                    </div>
                    <div class="benefit-content">
                        <h4>Reliable Supply Chain</h4>
                        <p>Consistent stock availability, on-time delivery, and efficient logistics network.</p>
                    </div>
                </div>

                <div class="benefit-item wow fadeInUp" data-wow-delay="0.7s">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <div class="benefit-content">
                        <h4>Social Impact</h4>
                        <p>Be part of our social initiative supporting communities and orphanage welfare programs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Benefits Section End -->



<!-- Partnership Form Section Start -->
<div class="partnership-form-section light-bg-section" id="partnership-form">
    <div class="container">
        <div class="section-title text-center" style="margin-bottom: 50px;">
            <h3 class="wow fadeInUp">Join Us Today</h3>
            <h2 class="text-anime-style-3" data-cursor="-opaque">Apply for Partnership</h2>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="partnership-form-wrapper wow fadeInUp">
                    <form id="partnershipForm" class="partnership-form">
                        <div class="form-row-2col">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="company">Company Name *</label>
                                <input type="text" id="company" name="company" required>
                            </div>
                        </div>

                        <div class="form-row-2col">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>

                       

                       

                        

                     

                        <div class="form-group">
                            <label for="business-description">Tell us about your business *</label>
                            <textarea id="business-description" name="business_description" rows="5" placeholder="Describe your business model, target market, and why you want to partner with us..." required></textarea>
                        </div>

                    

                        <button type="submit" class="btn-submit">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Partnership Form Section End -->



<style>
    /* Hero Section */
    .partner-hero {
        padding: 100px 0;
        background: linear-gradient(135deg, #8B5A2B 0%, #6d4620 100%);
        color: white;
    }

    .section-label {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #FFD700;
        margin-bottom: 15px;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .hero-subtitle {
        font-size: 18px;
        margin-bottom: 30px;
        line-height: 1.8;
        opacity: 0.95;
    }

    .hero-buttons {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .hero-buttons .btn-default,
    .hero-buttons .btn-secondary {
        padding: 14px 40px;
        border-radius: 6px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        font-size: 16px;
    }

    .hero-buttons .btn-default {
        background: white;
        color: #8B5A2B;
        border: 2px solid white;
    }

    .hero-buttons .btn-default:hover {
        background: transparent;
        color: white;
    }

    .hero-buttons .btn-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .hero-buttons .btn-secondary:hover {
        background: white;
        color: #8B5A2B;
    }

    /* Partnership Tiers */
    .partnership-tiers {
        padding: 80px 0;
    }

    .tier-card {
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .tier-card:hover {
        transform: translateY(-10px);
        border-color: #8B5A2B;
        box-shadow: 0 12px 40px rgba(139, 90, 43, 0.15);
    }

    .tier-card.featured {
        border-color: #8B5A2B;
        background: white;
        transform: scale(1.05);
    }

    .tier-header h3 {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 8px 0;
        color: #1a1a1a;
    }

    .tier-subtitle {
        color: #0e0c0c;
        font-size: 14px;
        margin: 0;
    }

    .tier-badge {
        display: inline-block;
        background: #f0e8e0;
        color: #8B5A2B;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin: 15px 0;
    }

    .tier-badge.featured-badge {
        background: #FFD700;
        color: #8B5A2B;
    }

    .tier-features {
        text-align: left;
        margin: 25px 0;
        flex-grow: 1;
    }

    .tier-features ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tier-features li {
        padding: 8px 0;
        color: #333;
        font-size: 19px;
        line-height: 1.6;
    }

    .tier-price {
        padding: 20px 0;
        border-top: 2px solid #e0e0e0;
        border-bottom: 2px solid #e0e0e0;
        margin: 20px 0;
        font-weight: 700;
        color: #8B5A2B;
        font-size: 16px;
    }

    .btn-tier {
        display: inline-block;
        padding: 12px 30px;
        background: #8B5A2B;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        width: 100%;
        text-align: center;
    }

    .btn-tier:hover {
        background: #6d4620;
        transform: translateY(-2px);
    }

    .btn-featured {
        background: #FFD700 !important;
        color: #8B5A2B !important;
    }

    .btn-featured:hover {
        background: #E6C200 !important;
    }

    /* Benefits Section */
    .partnership-benefits {
        padding: 80px 0;
    }

    .benefit-item {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }

    .benefit-icon {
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

    .benefit-content h4 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 10px 0;
        color: #ffffff;
    }

    .benefit-content p {
        color: #ffffff;
        font-size: 17px;
        line-height: 1.2;
        margin: 0;
    }

    /* Partner Products */
    .partner-products {
        padding: 80px 0;
    }

    .product-card-partner {
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .product-card-partner:hover {
        transform: translateY(-5px);
        border-color: #8B5A2B;
        box-shadow: 0 8px 24px rgba(255, 255, 255, 0.1);
    }

    .product-image-partner {
        background: #f9f9f9;
        padding: 30px;
        text-align: center;
        min-height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image-partner img {
        max-width: 100%;
        height: auto;
        max-height: 200px;
    }

    .product-info-partner {
        padding: 25px;
    }

    .product-info-partner h4 {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 10px 0;
        color: #1a1a1a;
    }

    .product-info-partner>p {
        color: #666;
        font-size: 14px;
        margin: 0 0 15px 0;
    }

    .product-specs {
        background: #f9f9f9;
        padding: 12px;
        border-radius: 6px;
        margin: 15px 0;
        font-size: 13px;
    }

    .product-specs span {
        display: block;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .product-specs ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .product-specs li {
        padding: 4px 0;
        color: #555;
    }

    .product-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        margin-top: 15px;
        padding: 10px;
        background: #f0e8e0;
        border-radius: 6px;
    }

    .product-checkbox input {
        cursor: pointer;
        accent-color: #8B5A2B;
    }

    .product-checkbox span {
        font-weight: 600;
        color: #1a1a1a;
        font-size: 14px;
    }

    /* Form Section */
    .partnership-form-section {
        padding: 80px 0;
    }

    .partnership-form-wrapper {
        background: white;
        padding: 50px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .form-row-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 20px;
    }

    .partnership-form .form-group {
        margin-bottom: 25px;
    }

    .partnership-form label {
        display: block;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 8px;
        font-size: 18px;
    }

    .partnership-form input,
    .partnership-form textarea,
    .partnership-form select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f9f9f9;
    }

    .partnership-form input:focus,
    .partnership-form textarea:focus,
    .partnership-form select:focus {
        outline: none;
        border-color: #8B5A2B;
        background: white;
        box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.1);
    }

    .partnership-form textarea {
        resize: vertical;
        min-height: 140px;
    }

    .products-selection {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        padding: 12px;
        background: #f9f9f9;
        border-radius: 6px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .checkbox-item:hover {
        border-color: #8B5A2B;
        background: #f0e8e0;
    }

    .checkbox-item input {
        cursor: pointer;
        accent-color: #8B5A2B;
        width: 20px;
        height: 20px;

        align-items: center;

    }

    .checkbox-item span {
        font-weight: 500;
        color: #333;
    }

    .form-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 25px 0;
        font-size: 14px;
    }

   .form-checkbox input {
    cursor: pointer;
    accent-color: #8B5A2B;
    height: 20px;
    width: 20px;
    display: flex;
    align-items: center;
}

    .form-checkbox label {
        margin: 0;
        cursor: pointer;
        color: #555;
    }

    .btn-submit {
        padding: 14px 50px;
        background: #8B5A2B;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn-submit:hover {
        background: #6d4620;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 90, 43, 0.3);
    }

    /* FAQ Section */
    .partnership-faq {
        padding: 80px 0;
    }

    .faq-item {
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .faq-question {
        padding: 20px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f9f9f9;
        transition: all 0.3s ease;
        user-select: none;
    }

    .faq-item:hover .faq-question {
        background: #f0e8e0;
    }

    .faq-question h4 {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    .faq-question i {
        color: #8B5A2B;
        font-size: 14px;
        transition: transform 0.3s ease;
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 25px;
        display: none;
        color: #555;
        line-height: 1.8;
    }

    .faq-item.active .faq-answer {
        display: block;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .tier-card.featured {
            transform: scale(1);
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 36px;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .hero-buttons .btn-default,
        .hero-buttons .btn-secondary {
            width: 100%;
            text-align: center;
        }

        .form-row-2col {
            grid-template-columns: 1fr;
        }

        .products-selection {
            grid-template-columns: 1fr;
        }

        .partnership-form-wrapper {
            padding: 30px 20px;
        }

        .tier-card {
            padding: 30px 20px;
        }
    }
</style>

<script>
    // FAQ Accordion
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            item.classList.toggle('active');
        });
    });

    // Form Submission
    document.getElementById('partnershipForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Thank you for your application! We will review it and contact you within 5-7 business days.');
        this.reset();
    });
</script>

<?php include 'include/footer.php' ?>