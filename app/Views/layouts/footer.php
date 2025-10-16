<!-- FOOTER SECTION START -->
<footer class="ul-footer">
    <!-- footer top -->
    <div class="ul-footer-top">
        <div class="ul-container">
            <div class="ul-footer-top-contact-infos">
                <!-- logo + social -->
                <div class="ul-footer-top-logo">
                    <a href="/">
                        <img src="<?= base_url('public/assets/img/logoartiq.svg') ?>" alt="logo">
                    </a>
                    <div class="ul-footer-socials">
                        <a href="https://www.facebook.com/profile.php?id=61577769332976"><i class="flaticon-facebook-app-symbol"></i></a>
                        <a href="https://x.com/artiqstudio_"><i class="flaticon-twitter"></i></a>
                        <a href="https://www.instagram.com/artiqstudio.official?igsh=eWhpcmd6a3RyZ2Y0"><i class="flaticon-instagram"></i></a>
                        <a href="https://www.tiktok.com/@artiqstudio.official?_t=zs-8wysbc8yk5f&_r=1" target="_blank" aria-label="TikTok">
                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill="#ffff" d="M34 5c2 3.3 4.7 5.3 9 5.6v8c-3.4-.1-6.3-1.1-9-3V30c0 8-6 14-14 14s-14-6-14-14 6-14 14-14c1.4 0 2.8.2 4 .7v8.3a6 6 0 1 0 4 5.7V5h6Z"/>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com/@ArtiqStudio" target="_blank" aria-label="YouTube">
                            <svg width="20" height="20" viewBox="0 0 576 512" fill="#FF0000" xmlns="http://www.w3.org/2000/svg">
                                <path fill="#ffff" d="M549.7 124.1c-6.3-23.8-24.9-42.5-48.6-48.9C455.5 64 288 64 288 64s-167.5 0-213.1 11.2c-23.8 6.3-42.5 25.1-48.8 48.9C16.1 168.7 16 256 16 256s0 87.3 10.1 131.9c6.3 23.8 24.9 42.5 48.8 48.9C120.5 448 288 448 288 448s167.5 0 213.1-11.2c23.8-6.3 42.5-25.1 48.6-48.9C560 343.3 560 256 560 256s0-87.3-10.3-131.9zM232 334V178l142 78-142 78z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- contact phone -->
                <div class="ul-footer-top-contact-info">
                    <div class="ul-footer-top-contact-info-icon"><i class="flaticon-telephone"></i></div>
                    <div class="ul-footer-top-contact-info-txt">
                        <span class="ul-footer-top-contact-info-label"><?= get_lang("call_now") ?></span>
                        <h5 class="ul-footer-top-contact-info-address"><a href="https://wa.me/+6281901808071">+62819-0180-8071</a></h5>
                    </div>
                </div>

                <!-- contact email -->
                <div class="ul-footer-top-contact-info">
                    <div class="ul-footer-top-contact-info-icon"><i class="flaticon-mail"></i></div>
                    <div class="ul-footer-top-contact-info-txt">
                        <span class="ul-footer-top-contact-info-label"><?= get_lang("email_us") ?></span>
                        <h5 class="ul-footer-top-contact-info-address"><a href="mailto:cs@artiqstudio.id">cs@artiqstudio.id</a></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer middle -->
    <div class="ul-footer-middle">
        <div class="ul-container">
            <div class="ul-footer-middle-wrapper wow animate__fadeInUp">
                <div class="ul-footer-about">
                    <h3 class="ul-footer-widget-title"><?= get_Lang("about") ?></h3>
                    <p class="ul-footer-about-txt"><?= get_lang("footer_about_content") ?></p>
                    <a href="/contact" class="ul-footer-about-btn"><?= get_lang("contact") ?> <i class="flaticon-top-right"></i></a>
                </div>

                <div class="ul-footer-widget">
                    <h3 class="ul-footer-widget-title"><?= get_lang("our_services") ?></h3>
                    <div class="ul-footer-widget-links">
                        <a href="/webandapps"><?= get_lang("web_development") ?></a>
                        <a href="/mobileapps"><?= get_Lang("apps_development") ?></a>
                        <a href="/socialmediamanajemen"><?= get_lang("social_media_management") ?></a>
                        <a href="/digitalads"><?= get_lang("digital_ads_management") ?></a>
                        <a href="/kontenkreator"><?= get_lang("content_creator") ?></a>
                        <a href="/brand"><?= get_lang("branding") ?></a>
                        <a href="/influencer"><?= get_lang("influencer_management") ?></a>
                        <a href="/fotoproduk"><?= get_lang("product_photography") ?></a>
                        <a href="/uiux"><?= get_lang("uiux_design") ?></a>
                        <a href="/chatbot"><?= get_lang("chatbot") ?></a>
                        <a href="/produkdigital"><?= get_lang("digital_products") ?></a>                       
                    </div>
                </div>

                <div class="ul-footer-widget ul-footer-recent-posts">
                    <h3 class="ul-footer-widget-title"><?= get_lang("important_quick_link") ?></h3>
                    <div class="ul-footer-widget-links">
                        <a href="/about"><?= get_lang("about") ?></a>
                        <a href="/services"><?= get_lang("our_services") ?></a>
                        <a href="/faq"><?= get_lang("faq_sub_title") ?></a>
                        <a href="/contact"><?= get_lang("contact") ?></a>
                    </div>
                </div>

                <div class="ul-footer-widget ul-nwsltr-widget">
                    <h3 class="ul-footer-widget-title"><?= get_lang("contact") ?></h3>
                    <div class="ul-footer-widget-links">
                        <span><?= get_lang("work_hours_1") ?></span></span>
                        <span><?= get_lang("work_hours_2") ?></span></span>
                    </div>
                    <form action="#" class="ul-nwsltr-form">
                        <div class="top">
                            <input type="email" name="email" id="nwsltr-email" placeholder="Your Email Address" class="ul-nwsltr-input">
                            <button type="submit"><i class="flaticon-next-1"></i></button>
                        </div>
                        <div class="agreement">
                            <label for="nwsltr-agreement" class="ul-checkbox-wrapper">
                                <input type="checkbox" name="agreement" id="nwsltr-agreement" hidden>
                                <span class="ul-checkbox"><i class="flaticon-check-1"></i></span>
                                <span class="ul-checkbox-txt"><?= get_lang("i_agree_with_the") ?> <a href="#"><?= get_Lang("privacy_policy") ?></a></span>
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- footer bottom -->
    <div class="ul-container">
        <div class="ul-footer-bottom">
            <div class="ul-footer-bottom-wrapper justify-content-center">
                <p class="copyright-txt">Kreasis Digital Media | ARTIQ STUDIO Copyright &copy;
                    <script>document.write(new Date().getFullYear())</script> All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <!-- vector background -->
    <div class="ul-footer-vectors">
        <img src="<?= base_url('public/assets/img/footer-vector-1.svg') ?>" alt="Footer Image" class="ul-footer-vector-1">
        <img src="<?= base_url('public/assets/img/footer-vector-2.svg') ?>" alt="Footer Image" class="ul-footer-vector-2">
    </div>
</footer>
<!-- FOOTER SECTION END -->
