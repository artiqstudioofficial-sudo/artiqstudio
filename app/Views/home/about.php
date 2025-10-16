<?= view("layouts/head", ["title" => "Artiqstudio"]) ?>


<?= view("layouts/header") ?>

    <main>
        
        <!-- BREADCRUMBS SECTION START -->
        <section class="ul-breadcrumb ul-section-spacing">
          <div class="ul-container">
            <ul class="ul-breadcrumb-nav">
              <li><a href="<?= base_url('/') ?>"><?= get_lang('breadcrumb_home') ?></a></li>
              <li><span class="separator"><i class="flaticon-right"></i></span></li>
              <li><?= get_lang('breadcrumb_about') ?></li>
            </ul>
            <h2 class="ul-breadcrumb-title"><?= get_lang('breadcrumb_about') ?></h2>
          </div>
        </section>
        <!-- BREADCRUMBS SECTION END -->
        
        <!-- ABOUT SECTION START -->
        <section class="ul-inner-about ul-section-spacing pb-0 wow animate__fadeInUp">
          <div class="ul-container">
            <!-- txt -->
            <div class="row row-cols-md-2 row-cols-1 align-items-start gy-4 ul-inner-about-row">
              <div class="col">
                <div class="ul-inner-about-txt-left">
                  <span class="ul-section-sub-title"><?= get_lang('about_sub_title') ?></span>
                  <h2 class="ul-section-title"><?= get_lang('about_heading') ?></h2>
        
                  <div class="ul-inner-about-stats">
                    <div class="ul-inner-about-stat">
                      <h3 class="stat-number">+98%</h3>
                      <p class="stat-text"><?= get_lang('about_stat_1') ?></p>
                    </div>
                    <div class="ul-inner-about-stat">
                      <h3 class="stat-number">+98%</h3>
                      <p class="stat-text"><?= get_lang('about_stat_2') ?></p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="ul-inner-about-points">
                  <div class="ul-inner-about-point">
                    <img src="<?= base_url('public/assets/img/about-point-icon-1.png') ?>" alt="Icon" class="ul-inner-about-point-icon">
                    <div>
                      <h4 class="ul-inner-about-point-title"><?= get_lang('about_point_1_title') ?></h4>
                      <p class="ul-inner-about-point-descr"><?= get_lang('about_point_1_desc') ?></p>
                    </div>
                  </div>
                  <div class="ul-inner-about-point">
                    <img src="<?= base_url('public/assets/img/about-point-icon-2.png') ?>" alt="Icon" class="ul-inner-about-point-icon">
                    <div>
                      <h4 class="ul-inner-about-point-title"><?= get_lang('about_point_2_title') ?></h4>
                      <p class="ul-inner-about-point-descr"><?= get_lang('about_point_2_desc') ?></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="ul-inner-about-img">
              <img src="<?= base_url('public/assets/img/aboutimg.png') ?>" alt="About Image">
            </div>
          </div>
        </section>
        <!-- ABOUT SECTION END -->
        
        <!-- WORK PROCESS SECTION START -->
        <section class="ul-work-process ul-section-spacing overflow-hidden">
          <div class="ul-container">
            <div class="ul-section-heading text-center justify-content-center">
              <div class="left">
                <span class="ul-section-sub-title"><?= get_lang('work_process_sub_title') ?></span>
                <h2 class="ul-section-title"><?= get_lang('work_process_heading') ?></h2>
              </div>
            </div>
        
            <div class="row ul-bs-row row-cols-md-4 row-cols-2 row-cols-xxs-1 ul-work-process-row">
              <!-- Point 1 -->
              <div class="col">
                <div class="ul-work-process-single">
                  <div class="ul-work-process-single-img">
                    <img src="<?= base_url('public/assets/img/porses1.png') ?>" alt="Image">
                    <div class="ul-work-process-single-index"><span>1</span></div>
                  </div>
                  <div class="ul-work-process-single-txt">
                    <h3 class="ul-work-process-single-title"><?= get_lang('work_process_1_title') ?></h3>
                    <p class="ul-work-process-single-descr"><?= get_lang('work_process_1_desc') ?></p>
                  </div>
                </div>
              </div>
        
              <!-- Point 2 -->
              <div class="col">
                <div class="ul-work-process-single">
                  <div class="ul-work-process-single-img">
                    <img src="<?= base_url('public/assets/img/proses2.png') ?>" alt="Image">
                    <div class="ul-work-process-single-index"><span>2</span></div>
                  </div>
                  <div class="ul-work-process-single-txt">
                    <h3 class="ul-work-process-single-title"><?= get_lang('work_process_2_title') ?></h3>
                    <p class="ul-work-process-single-descr"><?= get_lang('work_process_2_desc') ?></p>
                  </div>
                </div>
              </div>
        
              <!-- Point 3 -->
              <div class="col">
                <div class="ul-work-process-single">
                  <div class="ul-work-process-single-img">
                    <img src="<?= base_url('public/assets/img/porses3.png') ?>" alt="Image">
                    <div class="ul-work-process-single-index"><span>3</span></div>
                  </div>
                  <div class="ul-work-process-single-txt">
                    <h3 class="ul-work-process-single-title"><?= get_lang('work_process_3_title') ?></h3>
                    <p class="ul-work-process-single-descr"><?= get_lang('work_process_3_desc') ?></p>
                  </div>
                </div>
              </div>
        
              <!-- Point 4 -->
              <div class="col">
                <div class="ul-work-process-single">
                  <div class="ul-work-process-single-img">
                    <img src="<?= base_url('public/assets/img/proses4.png') ?>" alt="Image">
                    <div class="ul-work-process-single-index"><span>4</span></div>
                  </div>
                  <div class="ul-work-process-single-txt">
                    <h3 class="ul-work-process-single-title"><?= get_lang('work_process_4_title') ?></h3>
                    <p class="ul-work-process-single-descr"><?= get_lang('work_process_4_desc') ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- WORK PROCESS SECTION END -->


       <!-- STATS SECTION START -->
        <div class="ul-stats wow animate__fadeInUp">
          <div class="ul-container">
            <div class="ul-stats-wrapper wow animate__fadeInUp">
              <div class="ul-stats-items">
                <div class="ul-stats-item">
                  <i class="flaticon-completed-task"></i>
                  <span class="number">100+</span>
                  <span class="txt"><?= get_lang('stats_clients') ?></span>
                </div>
        
                <div class="ul-stats-item">
                  <i class="flaticon-idea"></i>
                  <span class="number">50+</span>
                  <span class="txt"><?= get_lang('stats_projects') ?></span>
                </div>
        
                <div class="ul-stats-item">
                  <i class="flaticon-expert"></i>
                  <span class="number">8+</span>
                  <span class="txt"><?= get_lang('stats_creators') ?></span>
                </div>
        
                <div class="ul-stats-item">
                  <i class="flaticon-adversting"></i>
                  <span class="number">5,980+</span>
                  <span class="txt"><?= get_lang('stats_content') ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- STATS SECTION END -->
        
        <!-- HISTORY SECTION START -->
        <section class="ul-history ul-section-spacing wow animate__fadeInUp">
          <div class="ul-container">
            <div class="row row-cols-md-2 row-cols-1 gy-4 ul-history-row align-items-center">
              <!-- txt -->
              <div class="col">
                <div class="ul-history-txt">
                  <div class="ul-section-heading">
                    <div class="left">
                      <span class="ul-section-sub-title"><?= get_lang('history_sub_title') ?></span>
                      <h2 class="ul-section-title"><?= get_lang('history_title') ?></h2>
                    </div>
                  </div>
        
                  <div class="ul-history-milestones">
                    <!-- single milestone -->
                    <div class="ul-history-milestone">
                      <h3 class="ul-history-milestone-title"><?= get_lang('history_milestone_1_title') ?></h3>
                      <p class="ul-history-milestone-descr"><?= get_lang('history_milestone_1_desc') ?></p>
                    </div>
                    <!-- single milestone -->
                    <div class="ul-history-milestone">
                      <h3 class="ul-history-milestone-title"><?= get_lang('history_milestone_2_title') ?></h3>
                      <p class="ul-history-milestone-descr"><?= get_lang('history_milestone_2_desc') ?></p>
                    </div>
                    <!-- single milestone -->
                    <div class="ul-history-milestone">
                      <h3 class="ul-history-milestone-title"><?= get_lang('history_milestone_3_title') ?></h3>
                      <p class="ul-history-milestone-descr"><?= get_lang('history_milestone_3_desc') ?></p>
                    </div>
                  </div>
                </div>
              </div>
        
              <!-- img -->
              <div class="col">
                <div class="ul-history-img">
                  <img src="<?= base_url('public/assets/img/aboutus.png') ?>" alt="Company History">
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- HISTORY SECTION END -->



        <!-- REVIEW-CONTACT SECTION START -->
        <section class="ul-review-contact ul-section-spacing">
            <!-- bg left image -->
            <div class="bg-img">
                <img src="<?= base_url('public/assets/img/contactbg.jpg') ?>" alt="Image">
            </div>
    
            <div class="ul-container">
                <div class="row ul-review-contact-row row-cols-md-2 row-cols-1 align-items-center">
                    <!-- contact -->
                    <div class="col">
                        <div class="ul-contact-form-wrapper">
                          <div>
                            <span class="ul-section-sub-title"><?= get_lang('contact_sub_title') ?></span>
                            <h2 class="ul-section-title"><?= get_lang('contact_title') ?></h2>
                
                            <form action="#" class="ul-contact-form">
                              <div class="row ul-bs-row row-cols-2 row-cols-xxs-1">
                                <div class="col">
                                  <div class="form-group">
                                    <label for="ul-contact-name"><?= get_lang('contact_label_name') ?></label>
                                    <input type="text" name="name" id="ul-contact-name" placeholder="<?= get_lang('contact_placeholder_name') ?>">
                                  </div>
                                </div>
                
                                <div class="col">
                                  <div class="form-group">
                                    <label for="ul-contact-email"><?= get_lang('contact_label_email') ?></label>
                                    <input type="email" name="email" id="ul-contact-email" placeholder="<?= get_lang('contact_placeholder_email') ?>">
                                  </div>
                                </div>
                
                                <div class="col">
                                  <div class="form-group">
                                    <label for="ul-contact-subject"><?= get_lang('contact_label_subject') ?></label>
                                    <select name="subject" id="ul-contact-subject">
                                      <option value="" disabled selected><?= get_lang('contact_select_choose') ?></option>
                                      <option value="Web Development"><?= get_lang('contact_select_web_dev') ?></option>
                                      <option value="Mobile Apps Development"><?= get_lang('contact_select_mobile_dev') ?></option>
                                      <option value="Sosial Media Manajemen"><?= get_lang('contact_select_social_media') ?></option>
                                      <option value="Ads Manajemen"><?= get_lang('contact_select_ads') ?></option>
                                      <option value="Konten Kreator"><?= get_lang('contact_select_creator') ?></option>
                                      <option value="Branding"><?= get_lang('contact_select_branding') ?></option>
                                      <option value="Influencer Manajemen"><?= get_lang('contact_select_influencer') ?></option>
                                      <option value="Foto Produk"><?= get_lang('contact_select_product_photo') ?></option>
                                      <option value="UI/UX Design"><?= get_lang('contact_select_uiux') ?></option>
                                      <option value="Chatbot"><?= get_lang('contact_select_chatbot') ?></option>
                                      <option value="Produk Jasa Digital"><?= get_lang('contact_select_digital') ?></option>
                                    </select>
                                  </div>
                                </div>
                
                                <div class="col">
                                  <div class="form-group">
                                    <label for="ul-contact-phone"><?= get_lang('contact_label_phone') ?></label>
                                    <input type="tel" name="phone" id="ul-contact-phone" placeholder="<?= get_lang('contact_placeholder_phone') ?>">
                                  </div>
                                </div>
                
                                <div class="col-12">
                                  <div class="form-group">
                                    <label for="ul-contact-message"><?= get_lang('contact_label_message') ?></label>
                                    <textarea name="message" id="ul-contact-message" placeholder="<?= get_lang('contact_placeholder_message') ?>"></textarea>
                                  </div>
                                </div>
                
                                <div class="col-12">
                                  <div class="form-group">
                                    <button type="submit"><?= get_lang('contact_button_submit') ?></button>
                                  </div>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                    <!-- reviews -->
                    <div class="col">
                        <div class="ul-reviews">
                            <div>
                                <span class="ul-section-sub-title"><?= get_lang('review_sub_title') ?></span>
                                <h2 class="ul-section-title"><?= get_lang('review_title') ?></h2>
                                <p class="ul-reviews-heading-descr"><?= get_lang('review_description') ?></p>
                            </div>
    
                            <div class="swiper ul-reviews-slider">
                                <div class="swiper-wrapper">
                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-review">
                                            <div class="top">
                                                <div class="ul-review-reviewer-img">
                                                    <img src="<?= base_url('public/assets/img/fadil.png') ?>" alt="Reviewer Image">
                                                </div>
                                                <div class="ul-review-reviewer-info">
                                                    <h3 class="ul-review-reviewer-name">Fadil</h3>
                                                    <h4 class="ul-review-reviewer-role">Product Manager at DSI</h4>
                                                    <div class="ul-review-rating">
                                                        <i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i>
                                                    </div>
                                                </div>
                                                <div class="ul-review-quotation-icon flex-shrink-0">
                                                    <img src="<?= base_url('public/assets/img/quotation-icon.svg') ?>" alt="quotation-icon">
                                                </div>
                                            </div>
                                            <p class="ul-review-txt">ARTIQ Studio membantu kami membangun UI/UX baru yang lebih modern dan user-friendly. Timnya responsif, kreatif, dan cepat dalam mengeksekusi revisi. Sangat direkomendasikan!</p>
                                        </div>
                                    </div>
    
                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-review">
                                            <div class="top">
                                                <div class="ul-review-reviewer-img">
                                                    <img src="<?= base_url('public/assets/img/kolonel.png') ?>" alt="Reviewer Image">
                                                </div>
                                                <div class="ul-review-reviewer-info">
                                                    <h3 class="ul-review-reviewer-name">Kolonel Dedi Prasetyo</h3>
                                                    <h4 class="ul-review-reviewer-role">Kadispenad</h4>
                                                    <div class="ul-review-rating">
                                                        <i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i>
                                                    </div>
                                                </div>
                                                <div class="ul-review-quotation-icon flex-shrink-0">
                                                    <img src="<?= base_url('public/assets/img/quotation-icon.svg') ?>" alt="quotation-icon">
                                                </div>
                                            </div>
                                            <p class="ul-review-txt">Tim ARTIQ sangat profesional dan detail. Aplikasi Fotopedia yang mereka desain dengan AI-integrated face recognition sangat memudahkan anggota dalam mengakses dokumentasi foto. Kinerja luar biasa!</p>
                                        </div>
                                    </div>
    
                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-review">
                                            <div class="top">
                                                <div class="ul-review-reviewer-img">
                                                    <img src="<?= base_url('public/assets/img/pakmirza.png') ?>" alt="Reviewer Image">
                                                </div>
                                                <div class="ul-review-reviewer-info">
                                                    <h3 class="ul-review-reviewer-name">Mirza Manthovani</h3>
                                                    <h4 class="ul-review-reviewer-role">Owner Pinewood PWK Residence</h4>
                                                    <div class="ul-review-rating">
                                                        <i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i>
                                                    </div>
                                                </div>
                                                <div class="ul-review-quotation-icon flex-shrink-0">
                                                    <img src="<?= base_url('public/assets/img/quotation-icon.svg') ?>" alt="quotation-icon">
                                                </div>
                                            </div>
                                            <p class="ul-review-txt">ARTIQ bantu kami dari nol—mulai dari Sosial media manajemen, konsep visual branding, hingga strategi digital marketing. Hasilnya, Pinewood terlihat profesional dan menarik di mata target pasar keluarga muda dan berhassil membantu penjualan rumah.</p>
                                        </div>
                                    </div>
    
                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-review">
                                            <div class="top">
                                                <div class="ul-review-reviewer-img">
                                                    <img src="<?= base_url('public/assets/img/bunovi.png') ?>" alt="Reviewer Image">
                                                </div>
                                                <div class="ul-review-reviewer-info">
                                                    <h3 class="ul-review-reviewer-name">Noviantika Nasution</h3>
                                                    <h4 class="ul-review-reviewer-role">Owner Sanara Cluster</h4>
                                                    <div class="ul-review-rating">
                                                        <i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i><i class="flaticon-star"></i>
                                                    </div>
                                                </div>
                                                <div class="ul-review-quotation-icon flex-shrink-0">
                                                    <img src="<?= base_url('public/assets/img/quotation-icon.svg') ?>" alt="quotation-icon">
                                                </div>
                                            </div>
                                            <p class="ul-review-txt">ARTIQ membantu kami dalam hal sosial media manajemen, branding dan ads manajemen, mereka tahu cara menarik calon pembeli yang tepat.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
    
                            <div class="ul-reviews-slider-nav ul-slider-nav">
                                <button class="prev"><i class="flaticon-left"></i></button>
                                <button class="next"><i class="flaticon-next-2"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- REVIEW-CONTACT SECTION END -->


        <!-- CLIENTS SECTION START -->
        <div class="ul-container ul-section-spacing pt-0">
            <div class="ul-clients">
                <div class="ul-clients-slider swiper">
                    <div class="swiper-wrapper">
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/sanara.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/sandyakala.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/mona.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/dsi.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/rw.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/albarokah.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/ae.png') ?>" alt="Client Image">
                        </div>
                        <!-- single client -->
                        <div class="swiper-slide">
                            <img src="<?= base_url('public/assets/img/dpl.png') ?>" alt="Client Image">
                        </div>
                    </div>
                </div>
                <img src="<?= base_url('public/assets/img/brands-vector.png') ?>" alt="vector" class="ul-clients-vector">
            </div>
        </div>
        <!-- CLIENTS SECTION END -->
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