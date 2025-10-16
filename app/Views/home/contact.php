<?= view("layouts/head", ["title" => "Artiqstudio"]) ?>


<?= view("layouts/header") ?>

    <main>
        <!-- BREADCRUMBS SECTION START -->
        <section class="ul-breadcrumb ul-section-spacing">
            <div class="ul-container">
                <ul class="ul-breadcrumb-nav">
                    <li><a href="/"><?= get_lang("home") ?></a></li>
                    <li><span class="separator"><i class="flaticon-right"></i></span></li>
                    <li><?= get_lang("contact") ?></li>
                </ul>
                <h2 class="ul-breadcrumb-title"><?= get_lang("contact") ?></h2>
            </div>
        </section>
        <!-- BREADCRUMBS SECTION END -->


        <!-- CONTACT INFO SECTION START -->
        <div class="ul-section-spacing ul-container">
            <div class="ul-contact-infos">
                <!-- single contact info -->
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-location"></i></div>
                    <div class="txt">
                        <h6 class="title"><?= get_lang("our_address") ?></h6>
                        <p class="descr mb-0">Apartemen Puri Orchard blok U-01-06</p>
                    </div>
                </div>

                <!-- single contact info -->
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-email"></i></div>
                    <div class="txt">
                        <h6 class="title"><?= get_lang("email_address") ?></h6>
                        <p class="descr mb-0">
                            <a href="mailto:info@ticstube.com">cs@artiqstudio.id</a>
                        </p>
                    </div>
                </div>

                <!-- single contact info -->
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-customer-support"></i></div>
                    <div class="txt">
                        <h6 class="title"><?= get_lang("hours_of_operation") ?></h6>
                        <p class="descr mb-0">
                            <span><?= get_lang("work_hours_1") ?></span><br>
                            <span><?= get_lang("work_hours_2") ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- CONTACT INFO SECTION END -->


        <!-- CONTACT MAP -->
       <div class="ul-contact-map">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.741750731694!2d106.72895489999999!3d-6.1653288!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f79197e2c4fb%3A0xd797787cc64542d8!2sViniela%20Design%20Interior!5e0!3m2!1sen!2sid!4v1749962095910!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>



        <!-- CONTACT FORM -->
        <div class="ul-contact-from-section">
            <div class="ul-contact-form-2-container">
                <h3 class="ul-contact-form-2-container__title"><?= get_lang("get_in_touch") ?></h3>
                <form action="#" class="ul-contact-form-2">
                    <div class="grid">
                        <!-- firstname -->
                        <div class="form-group">
                            <div class="position-relative">
                                <input type="text" name="firstname" id="firstname" placeholder="First Name">
                                <span class="field-icon"><i class="flaticon-user"></i></span>
                            </div>
                        </div>

                        <!-- lastname -->
                        <div class="form-group">
                            <div class="position-relative">
                                <input type="text" name="lastname" id="lastname" placeholder="Last Name">
                                <span class="field-icon"><i class="flaticon-user"></i></span>
                            </div>
                        </div>

                        <!-- phone -->
                        <div class="form-group">
                            <div class="position-relative">
                                <input type="tel" name="phone-number" id="phone-number" placeholder="Phone Number">
                                <span class="field-icon"><i class="flaticon-telephone-1"></i></span>
                            </div>
                        </div>
                        <!-- email -->
                        <div class="form-group">
                            <div class="position-relative">
                                <input type="email" name="email" id="email" placeholder="Enter Email Address">
                                <span class="field-icon"><i class="flaticon-email"></i></span>
                            </div>
                        </div>
                        <!-- message -->
                        <div class="form-group">
                            <div class="position-relative">
                                <textarea name="message" id="message" placeholder="Write Message..."></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- submit btn -->
                    <button type="submit"><?= get_lang("send_message") ?></button>
                </form>
            </div>
        </div>
    </main>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-70BBHEQYBN"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-70BBHEQYBN');
</script>

<?= view("layouts/footer") ?>

<?= view("layouts/script") ?>