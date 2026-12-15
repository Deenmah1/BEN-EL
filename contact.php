<!DOCTYPE html>
<html lang='en'>

<?php include 'components/header.php'; ?>

<body>
	<?php include 'components/preloader.php'; ?>

    <!-- Header Start -->
    <header class="main-header">
        <div class="header-sticky">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <!-- Logo Start -->
                    <a class="navbar-brand" href="./">
                        <img src="assets/images/logo (3).svg" alt="Logo">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a>
                                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                                <li class="nav-item submenu"><a class="nav-link" href="#">Pages</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="projects.php">Our Projects</a></li>
                                        <li class="nav-item"><a class="nav-link" href="testimonials.php">Testimonials</a></li>
                                        <li class="nav-item"><a class="nav-link" href="faqs.php">FAQs</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                            </ul>
                        </div>
                        
                        <!-- Header Btn Start -->
                        <div class="header-btn">
                            <a href="contact.php" class="btn-default btn-highlighted">Book Now</a>
                        </div>
                        <!-- Header Btn End -->
                    </div>
                    <!-- Main Menu End -->
                    <div class="navbar-toggle"></div>
                </div>
            </nav>
            <div class="responsive-menu"></div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Contact us</h1>                
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Contact Us Contnet Start -->
                    <div class="contact-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp">Contact Us</span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Let's build your next project together</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Have a project in mind? Let's work on it together. Our experienced engineers will design and install the right solution for you. Contact us today.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Us Image Box Start -->
                        <div class="contact-us-image-box wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Contact Us Image Start -->
                            <div class="contact-us-image">
                                <figure>
                                    <img src="assets/images/Form-img.png" alt="">
                                </figure>
                            </div>
                            <!-- Contact Us Image End -->
                            
                            <!-- Contect Us Image CTA Box Start -->
                            <div class="contect-us-cta-box">
                                <!-- Contact Us Item Start -->
                                <div class="contact-us-item">
                                    <div class="icon-box">
                                        <img src="assets/images/icon-phone-primary.svg" alt="">
                                    </div>
                                    <div class="contact-us-item-content">
                                        <p>Contact Us</p>
                                        <h3><a href="tel:123456789">+234 911 780 9762</a></h3>
                                    </div>
                                </div>
                                <!-- Contact Us Item End -->

                                 <!-- Contact Us Item Start -->
                                <div class="contact-us-item">
                                    <div class="icon-box">
                                        <img src="assets/images/icon-email-primary.svg" alt="">
                                    </div>
                                    <div class="contact-us-item-content">
                                        <p>Email Address</p>
                                        <h3><a href="mailto:info@domain.com">info@domain.com</a></h3>
                                    </div>
                                </div>
                                <!-- Contact Us Item End -->
                            </div>  
                            <!-- Contect Us Image CTA Box End -->
                        </div>
                        <!-- Contact Us Image Box End -->
                    </div>
                    <!-- Contact Us Contnet End -->
                </div>

                <div class="col-lg-6">
                    <!-- Contact Us From Start -->
                    <div class="contact-us-form">
                        <!-- Contact Us From Title Start -->
                        <div class="contact-us-form-title">
                            <h2 class="wow fadeInUp">Get in touch</h2>
                        </div>
                        <!-- Contact Us From Title End -->

                        <!-- Contact Form Start -->
                        <div class="contact-form wow fadeInUp" data-wow-delay="0.2s">
                            <form id="contactForm" action="form-process.php" method="POST" data-toggle="validator">
                                <div class="row">                                
                                    <div class="form-group col-md-6">
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="First Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Last Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <input type="email" name ="email" class="form-control" id="email" placeholder="E-mail Address" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone No." required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <textarea name="message" class="form-control" id="message" rows="4" placeholder="Write Message Here......."></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-btn col-md-12">
                                        <button type="submit" class="btn-default">Send Message</button>
                                        <div id="msgSubmit" class="h5 hidden mb-0"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Contact Form End -->
                    </div>
                    <!-- Contact Us From End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    <!-- Google Map Start
    <div class="google-map">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12"> -->
                    <!-- Section Title Start -->
                    <!-- <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Visit Our Location</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Visit our office for consultation</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you're planning a residential build, commercial development, or renovation, we're here to provide expert advice and personalized solutions.</p>
                    </div> -->
                    <!-- Section Title End -->
                <!-- </div>
            </div> -->

            <!-- <div class="row">
                <div class="col-lg-12"> -->
                    <!-- Google Map Iframe Start -->
                    <!-- <div class="google-map-iframe wow fadeInUp" data-wow-delay="0.4s">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96737.10562045308!2d-74.08535042841811!3d40.739265258395164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1703158537552!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div> -->
                    <!-- Google Map Iframe End -->
                <!-- </div>
            </div>
        </div>
    </div> -->
    <!-- Google Map End -->
	
	<?php include 'components/footer.php';?>
</body>
</html>
