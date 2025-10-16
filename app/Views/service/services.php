<?= view("layouts/head", ["title" => "Artiqstudio"]) ?>


<?= view("layouts/header") ?>


    <main>
        <!-- BREADCRUMBS SECTION START -->
        <section class="ul-breadcrumb ul-section-spacing">
            <div class="ul-container">
                <ul class="ul-breadcrumb-nav">
                    <li><a href="/"><?= get_lang("home") ?></a></li>
                    <li><span class="separator"><i class="flaticon-right"></i></span></li>
                    <li><?= get_lang("our_services") ?></li>
                </ul>
                <h2 class="ul-breadcrumb-title"><?= get_lang("our_services") ?></h2>
            </div>
        </section>
        <!-- BREADCRUMBS SECTION END -->

        <!-- SERVICES SECTION START -->
        <section class="ul-inner-services ul-section-spacing overflow-hidden">
          <div class="ul-inner-services-container">
            <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
        
              <!-- Social Media Management -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/content management.png') ?>" alt="UI/UX Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/socialmediamanajemen/"><?= get_lang('service_social_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_social_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/sosialmedia.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Branding -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/layout.png') ?>" alt="Branding Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/brand/"><?= get_lang('service_branding_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_branding_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/branding.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Influencer Management -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/influencer.png') ?>" alt="Influencer Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/influencer/"><?= get_lang('service_influencer_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_influencer_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/influencer.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Digital Ads -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/advertising.png') ?>" alt="Digital Ads Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/digitalads/"><?= get_lang('service_ads_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_ads_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/ads.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Web Development -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/development.png') ?>" alt="Development Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/webandapps/"><?= get_lang('service_web_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_web_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/webapps.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Mobile Apps -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/development.png') ?>" alt="Development Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/mobileapps/"><?= get_lang('service_mobile_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_mobile_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/mobile.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Chatbot -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/chatbot.png') ?>" alt="Chatbot Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/chatbot/"><?= get_lang('service_chatbot_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_chatbot_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/chatbot.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- UI/UX -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/ui design.png') ?>" alt="UI/UX Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/uiux/"><?= get_lang('service_uiux_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_uiux_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/UIUX.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Foto Produk -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/camera.png') ?>" alt="Camera Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/fotoproduk/"><?= get_lang('service_foto_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_foto_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/fotoproduk.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Konten Kreator -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/video camera.png') ?>" alt="Konten Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/kontenkreator/"><?= get_lang('service_konten_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_konten_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/kontenkreator.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
              <!-- Produk Digital -->
              <div class="col wow animate__fadeInUp">
                <div class="ul-inner-service">
                  <div class="ul-inner-service-txt">
                    <div class="ul-inner-service-icon">
                      <img src="<?= base_url('public/assets/img/icon/graphic editor.png') ?>" alt="Graphic Icon">
                    </div>
                    <div class="ul-inner-service-content">
                      <h3 class="ul-inner-service-title">
                        <a href="/produkdigital/"><?= get_lang('service_produk_title') ?></a>
                      </h3>
                      <p class="ul-inner-service-descr"><?= get_lang('service_produk_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-service-img">
                    <img src="<?= base_url('public/assets/img/photo services/digitalproduk.png') ?>" alt="Image">
                  </div>
                </div>
              </div>
        
            </div>
          </div>
        </section>
        <!-- SERVICES SECTION END -->


        <!-- FAQ SECTION START -->
         <section class="ul-faq">
            <div class="ul-container">
                <div class="row ul-bs-row ul-faq-row">
                    <!-- img -->
                    <div class="col-md-5">
                        <div class="ul-faq-img d-flex justify-content-end">
                            <img src="<?= base_url("public/assets/img/faq.png") ?>" alt="FAQ Image">
                        </div>
                    </div>
        
                    <!-- txt -->
                    <div class="col-md-7">
                        <div class="ul-faq-txt ul-section-spacing">
                            <div>
                                <span class="ul-section-sub-title"><?= get_lang('faq_sub_title') ?></span>
                                <h2 class="ul-section-title"><?= get_lang('faq_heading') ?></h2>
                            </div>
        
                            <div class="ul-faq-accordion ul-accordion">
                                <div class="ul-single-accordion-item open">
                                    <div class="ul-single-accordion-item__header">
                                        <div class="left">
                                            <h3 class="ul-single-accordion-item__title"><?= get_lang('faq_project_duration') ?></h3>
                                        </div>
                                        <span class="icon"><i class="flaticon-right"></i></span>
                                    </div>
        
                                    <div class="ul-single-accordion-item__body">
                                        <p><?= get_lang('faq_project_duration_answer') ?></p>
                                    </div>
                                </div>
        
                                <div class="ul-single-accordion-item">
                                    <div class="ul-single-accordion-item__header">
                                        <div class="left">
                                            <h3 class="ul-single-accordion-item__title"><?= get_lang('faq_design_revision') ?></h3>
                                        </div>
                                        <span class="icon"><i class="flaticon-right"></i></span>
                                    </div>
        
                                    <div class="ul-single-accordion-item__body">
                                        <p><?= get_lang('faq_design_revision_answer') ?></p>
                                    </div>
                                </div>
        
                                <div class="ul-single-accordion-item">
                                    <div class="ul-single-accordion-item__header">
                                        <div class="left">
                                            <h3 class="ul-single-accordion-item__title"><?= get_lang('faq_main_services') ?></h3>
                                        </div>
                                        <span class="icon"><i class="flaticon-right"></i></span>
                                    </div>
        
                                    <div class="ul-single-accordion-item__body">
                                        <p><?= get_lang('faq_main_services_answer') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="ul-faq-vector">
                <div class="ul-faq-vector-inner"></div>
            </div>
        </section>
        <!-- FAQ SECTION END -->


        <!-- TESTIMONIAL SECTION START -->
        <section class="ul-inner-testimonial ul-section-spacing wow animate__fadeInUp">
            <div class="ul-container">
                <div class="ul-section-heading justify-content-center text-center">
                    <div class="left">
                        <span class="ul-section-sub-title">Our TESTIMONIALs</span>
                        <h2 class="ul-section-title">Satisfied Clients Worldwide</h2>
                    </div>
                </div>
        
                <div class="ul-inner-testimonial-slider swiper">
                    <div class="swiper-wrapper">
                        <!-- single testimony -->
                        <div class="swiper-slide">
                            <div class="ul-inner-testimony">
                                <div class="ul-inner-testimony-reviewer-img">
                                    <img src="<?= base_url('public/assets/img/fadil.png') ?>" alt="Reviewer Image">
                                </div>
                                <div class="ul-inner-testimony-txt">
                                    <div class="ul-inner-testimony-heading">
                                        <div class="ul-inner-testimony-icon">
                                            <i class="flaticon-bubble-chat"></i>
                                        </div>
                                        <div class="ul-inner-testimony-star">
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                        </div>
                                    </div>
                                    <p class="ul-inner-testimony-descr">ARTIQ Studio membantu kami membangun UI/UX baru yang lebih modern dan user-friendly. Timnya responsif, kreatif, dan cepat dalam mengeksekusi revisi. Sangat direkomendasikan!</p>
                                    <div class="ul-inner-testimony-reviewer-info">
                                        <span class="ul-inner-testimony-reviewer-name">Fadil</span>
                                        <span>/</span>
                                        <span class="ul-inner-testimony-reviewer-designation">Product Manager at DSI</span>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- single testimony -->
                        <div class="swiper-slide">
                            <div class="ul-inner-testimony">
                                <div class="ul-inner-testimony-reviewer-img">
                                    <img src="<?= base_url('public/assets/img/kolonel.png') ?>" alt="Reviewer Image">
                                </div>
                                <div class="ul-inner-testimony-txt">
                                    <div class="ul-inner-testimony-heading">
                                        <div class="ul-inner-testimony-icon">
                                            <i class="flaticon-bubble-chat"></i>
                                        </div>
                                        <div class="ul-inner-testimony-star">
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                        </div>
                                    </div>
                                    <p class="ul-inner-testimony-descr">Tim ARTIQ sangat profesional dan detail. Aplikasi Fotopedia yang mereka desain dengan AI-integrated face recognition sangat memudahkan anggota dalam mengakses dokumentasi foto. Kinerja luar biasa!</p>
                                    <div class="ul-inner-testimony-reviewer-info">
                                        <span class="ul-inner-testimony-reviewer-name">Kolonel Dedi Prasetyo</span>
                                        <span>/</span>
                                        <span class="ul-inner-testimony-reviewer-designation">Kadispenad</span>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- single testimony -->
                        <div class="swiper-slide">
                            <div class="ul-inner-testimony">
                                <div class="ul-inner-testimony-reviewer-img">
                                    <img src="<?= base_url('public/assets/img/pakmirza.png') ?>" alt="Reviewer Image">
                                </div>
                                <div class="ul-inner-testimony-txt">
                                    <div class="ul-inner-testimony-heading">
                                        <div class="ul-inner-testimony-icon">
                                            <i class="flaticon-bubble-chat"></i>
                                        </div>
                                        <div class="ul-inner-testimony-star">
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                        </div>
                                    </div>
                                    <p class="ul-inner-testimony-descr">ARTIQ bantu kami dari nol—mulai dari Sosial media manajemen, konsep visual branding, hingga strategi digital marketing. Hasilnya, Pinewood terlihat profesional dan menarik di mata target pasar keluarga muda dan berhassil membantu penjualan rumah.</p>
                                    <div class="ul-inner-testimony-reviewer-info">
                                        <span class="ul-inner-testimony-reviewer-name">Mirza Manthovani</span>
                                        <span>/</span>
                                        <span class="ul-inner-testimony-reviewer-designation">Owner Pinewood PWK Residence</span>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- single testimony -->
                        <div class="swiper-slide">
                            <div class="ul-inner-testimony">
                                <div class="ul-inner-testimony-reviewer-img">
                                    <img src="<?= base_url('public/assets/img/bunovi.png') ?>" alt="Reviewer Image">
                                </div>
                                <div class="ul-inner-testimony-txt">
                                    <div class="ul-inner-testimony-heading">
                                        <div class="ul-inner-testimony-icon">
                                            <i class="flaticon-bubble-chat"></i>
                                        </div>
                                        <div class="ul-inner-testimony-star">
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                            <i class="flaticon-star"></i>
                                        </div>
                                    </div>
                                    <p class="ul-inner-testimony-descr">ARTIQ membantu kami dalam hal sosial media manajemen, branding dan ads manajemen, mereka tahu cara menarik calon pembeli yang tepat.</p>
                                    <div class="ul-inner-testimony-reviewer-info">
                                        <span class="ul-inner-testimony-reviewer-name">Noviantika Nasution</span>
                                        <span>/</span>
                                        <span class="ul-inner-testimony-reviewer-designation">Owner Sanara Cluster</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        <!-- TESTIMONIAL SECTION END -->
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