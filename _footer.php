<section class="footer-section" id="Contact">
    <div class="container ">
        <div class="row">
            <div class="col-lg-5">

                <div class="logo"><img src="images/logo2.png" loading="lazy" class="img-fluid"></div>
                <div class="box">
                    <h3></h3>

                </div>
                <div class="box ">
                    <h3><?php echo $footerHeading ?? "Software Innovation Powered by Unrivaled Quality"; ?></h3>
                    <br>

                    <p>
                        <?php echo $footerText ?? "We offer cutting-edge technology solutions to deliver the much-needed competitive edge to our well-esteemed clients."; ?>
                    </p>
                    <br>
                    <div class="button">
                        <a class="btn btn-main scrollto"
                           href="#Contact"><?php echo $footerButton ?? "Contact Us Today" ?></a>
                    </div>
                    <!-- <p> <b>Phone:</b> +00 000 00000</p> -->


                    <div class="social d-none1"><br>
                        <p><b>Email:</b> <a href="mailto:info@vibrantlogics.com">info@vibrantlogics.com </a></p>
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/vibrantlogics" target="_blank"> <i
                                            class="fa-brands fa-square-facebook"></i> </a>
                            </li>
                            <!-- <li>
                                                                <a href="https://twitter.com/" target="_blank"> <i class="fa-brands fa-square-x-twitter"></i></a>
                                </li> -->

                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-1">
            </div>
            <div class="col-lg-6">
                <div class="box ">
                    <div class="contact-form ">

                        <h2>Stay in Touch</h2>
                        <form class="d-nonex" id="contactForm" method="post" action="contact-form.php">

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" id="name"
                                               placeholder="Your Name" required="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" id="email"
                                               placeholder="Your Email" required="">
                                    </div>
                                </div>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" id="message" rows="3"
                                          placeholder="Message" required=""></textarea>
                            </div>
                            <button type="submit" class="btn btn-main">Send</button>
                        </form>


                        <div class="social d-none ">
                            <p><b>Email:</b> <a href="mailto:info@vibrantlogics.com">info@vibrantlogics.com </a></p>
                            <!-- <p> <b>Phone:</b> +00 000 00000</p> -->

                            <ul>
                                <li>
                                    <a href="https://www.facebook.com/vibrantlogics" target="_blank"> <i
                                                class="fa-brands fa-square-facebook"></i> </a>
                                </li>


                            </ul>

                        </div>
                    </div>
                </div>


            </div>
        </div>


</section>

<section class="copy-section">
    <div class="container ">
        <div class="text">Copyright © <?= date('Y'); ?> Vibrant Logics. All Rights Reserved.</div>


    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.20.1/dist/jquery.validate.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" defer></script>