<?= view("layouts/head", ["title" => "Artiqstudio"]) ?>


<?= view("layouts/header") ?>

<main>
    <!-- BANNER SECTION START -->
    <section class="ul-banner">
        <div class="ul-banner-container">
            <div class="ul-banner-txt">
                <span class="ul-banner-sub-title">ARTIQ STUDIO</span>
                <h1 class="ul-banner-title"><?= get_lang("creative_digital_agency"); ?></h1>
                <a href="javascript:void(0)" class="ul-banner-btn"><?= get_lang("our_services"); ?> <i class="flaticon-top-right"></i> </a>
            </div>

            <!-- vectors -->
            <div class="ul-banner-vectors">
                <img src="<?= base_url('public/assets/img/banner-vector-2.svg') ?>" alt="Vector" class="vector-1">
                <img src="<?= base_url('public/assets/img/banner-vector-3.svg') ?>" alt="Vector" class="vector-2">
            </div>

            <!-- imgs -->
            <div class="ul-banner-slider-wrapper">
                <!-- img slider 1 -->
                <div class="ul-banner-slider swiper" id="ul-banner-slider-1" aria-label="Banner Slider">
                    <div class="swiper-wrapper">
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner1.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner2.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner3.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner4.png') ?>" alt="Image">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- img slider 2 -->
               <div class="ul-banner-slider swiper" id="ul-banner-slider-2" aria-label="Banner Slider">
                    <div class="swiper-wrapper">
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner1.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner2.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner3.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner4.png') ?>" alt="Image">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- img slider 3 -->
                <div class="ul-banner-slider swiper" id="ul-banner-slider-3" aria-label="Banner Slider">
                    <div class="swiper-wrapper">
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner1.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner2.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner3.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner4.png') ?>" alt="Image">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- img slider 4 -->
               <div class="ul-banner-slider swiper" id="ul-banner-slider-4" aria-label="Banner Slider">
                    <div class="swiper-wrapper">
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner1.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner2.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner3.png') ?>" alt="Image">
                            </div>
                        </div>
                        <!-- single img -->
                        <div class="swiper-slide">
                            <div class="ul-banner-img-slide">
                                <img src="<?= base_url('public/assets/img/banner4.png') ?>" alt="Image">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
                <!-- stats -->
            <div class="ul-banner-stats">
                <!-- single stat -->
                <div class="ul-banner-stat">
                    <span class="ul-banner-stat-number">50+</span>
                    <span class="ul-banner-stat-text"><?= get_lang('project_done') ?></span>
                </div>
                <!-- single stat -->
                <div class="ul-banner-stat">
                    <span class="ul-banner-stat-number">50+</span>
                    <span class="ul-banner-stat-text"><?= get_lang('happy_client') ?></span>
                </div>
                <!-- single stat -->
                <div class="ul-banner-stat">
                    <span class="ul-banner-stat-number">50+</span>
                    <span class="ul-banner-stat-text"><?= get_lang('team_member') ?></span>
                </div>
                <!-- single stat -->
                <div class="ul-banner-stat">
                    <a href="https://youtu.be/Xw8x02UXEcA?si=XkDkN9MFYG1zstOE" data-fslightbox="banner-video" class="ul-banner-stat-btn">
                        <span class="btn-txt"><?= get_lang("play_reel") ?></span>
                        <i class="flaticon-play-button-arrowhead"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- BANNER SECTION END -->


    <!-- ABOUT SECTION START -->
    <section class="ul-about ul-section-spacing">
        <div class="ul-about-container">
            <div class="ul-about-content-wrapper">
                <div class="ul-about-content-nav ul-about-sticky d-none">
                    <a href="#about-tab-1"><?= get_lang('problem_solving') ?> <i class="flaticon-top-right"></i></a>
                    <a href="#about-tab-2"><?= get_lang('our_mission') ?> <i class="flaticon-top-right"></i></a>
                    <a href="#about-tab-3"><?= get_lang('our_vision') ?> <i class="flaticon-top-right"></i></a>
                </div>
    
                <div class="ul-about-content-tabs">
                    <!-- PROBLEM SOLVING -->
                    <div class="ul-about-content-tab tab ul-about-sticky" id="about-tab-1">
                        <a href="#about-tab-1" class="tab-sticky-nav"><?= get_lang('problem_solving') ?> <i class="flaticon-top-right"></i></a>
                        <div class="row row-cols-md-2 row-cols-1 align-items-center">
                            <div class="col">
                                <div class="ul-about-content-tab-img">
                                    <img src="<?= base_url('public/assets/img/problemsolving.png') ?>" alt="<?= get_lang('problem_solving') ?>">
                                </div>
                            </div>
                            <div class="col">
                                <div class="ul-about-content-tab-txt">
                                    <span class="ul-section-sub-title"><?= get_lang('about') ?></span>
                                    <h2 class="ul-section-title"><?= get_lang('about_heading') ?></h2>
                                    <p class="ul-about-content-tab-descr">
                                        <?= get_lang('about_paragraph') ?>
                                    </p>
    
                                    <ul class="ul-about-content-tab-list">
                                        <li><?= get_lang('about_list_1') ?></li>
                                        <li><?= get_lang('about_list_2') ?></li>
                                        <li><?= get_lang('about_list_3') ?></li>
                                        <li><?= get_lang('about_list_4') ?></li>
                                    </ul>
                                    <a href="<?= base_url('about') ?>" class="ul-btn ul-btn--2">
                                        <span><?= get_lang('learn_more') ?></span>
                                        <i class="flaticon-up-right-arrow"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- OUR MISSION -->
                    <div class="ul-about-content-tab tab ul-about-sticky" id="about-tab-2">
                        <a href="#about-tab-2" class="tab-sticky-nav"><?= get_lang('our_mission') ?> <i class="flaticon-top-right"></i></a>
                        <div class="row row-cols-md-2 row-cols-1 align-items-center">
                            <div class="col">
                                <div class="ul-about-content-tab-img">
                                    <img src="<?= base_url('public/assets/img/misi.png') ?>" alt="<?= get_lang('our_mission') ?>">
                                </div>
                            </div>
                            <div class="col">
                                <div class="ul-about-content-tab-txt">
                                    <span class="ul-section-sub-title"><?= get_lang('our_mission') ?></span>
                                    <h2 class="ul-section-title"><?= get_lang('mission_heading') ?></h2>
                                    <p class="ul-about-content-tab-descr">
                                        <?= get_lang('mission_paragraph') ?>
                                    </p>
    
                                    <ul class="ul-about-content-tab-list">
                                        <li><?= get_lang('mission_list_1') ?></li>
                                        <li><?= get_lang('mission_list_2') ?></li>
                                        <li><?= get_lang('mission_list_3') ?></li>
                                    </ul>
                                    <a href="<?= base_url('about') ?>" class="ul-btn ul-btn--2">
                                        <span><?= get_lang('learn_more') ?></span>
                                        <i class="flaticon-up-right-arrow"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- OUR VISION -->
                    <div class="ul-about-content-tab tab ul-about-sticky" id="about-tab-3">
                        <a href="#about-tab-3" class="tab-sticky-nav"><?= get_lang('our_vision') ?> <i class="flaticon-top-right"></i></a>
                        <div class="row row-cols-md-2 row-cols-1 align-items-center">
                            <div class="col">
                                <div class="ul-about-content-tab-img">
                                    <img src="<?= base_url('public/assets/img/visi.png') ?>" alt="<?= get_lang('our_vision') ?>">
                                </div>
                            </div>
                            <div class="col">
                                <div class="ul-about-content-tab-txt">
                                    <span class="ul-section-sub-title"><?= get_lang('our_vision') ?></span>
                                    <h2 class="ul-section-title"><?= get_lang('vision_heading') ?></h2>
                                    <p class="ul-about-content-tab-descr">
                                        <?= get_lang('vision_paragraph') ?>
                                    </p>
    
                                    <ul class="ul-about-content-tab-list">
                                        <li><?= get_lang('vision_list_1') ?></li>
                                        <li><?= get_lang('vision_list_2') ?></li>
                                        <li><?= get_lang('vision_list_3') ?></li>
                                    </ul>
                                    <a href="<?= base_url('about') ?>" class="ul-btn ul-btn--2">
                                        <span><?= get_lang('learn_more') ?></span>
                                        <i class="flaticon-up-right-arrow"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="ul-about-vectors">
            <img src="<?= base_url('public/assets/img/about-vector-1.svg') ?>" alt="" class="vector-1">
            <img src="<?= base_url('public/assets/img/about-vector-2.png') ?>" alt="" class="vector-2">
        </div>
    </section>


    <!-- ABOUT SECTION END -->


    <!-- TICKER TEXT AREA START -->
    <div class="ul-ticker">
        <div class="splide ul-ticker-slider" aria-label="Ticker Slider">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide"><p><?= get_lang('social_media_management') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('branding') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('influencer_management') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('digital_ads_management') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('web_development') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('apps_development') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('chatbot') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('uiux_design') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('product_photography') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('content_creator') ?></p></li>
                    <li class="splide__slide"><p><?= get_lang('digital_products') ?></p></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- TICKER TEXT AREA END -->


    <!-- SERVICES SECTION START -->
   <section class="ul-services ul-section-spacing">
        <div class="ul-container">
            <!-- section heading -->
            <div class="ul-section-heading">
                <div class="left">
                    <span class="ul-section-sub-title"><?= get_lang("our_services") ?></span>
                    <h2 class="ul-section-title"><?= get_lang("services_heading") ?></h2>
                </div>
                <div class="ul-slider-nav ul-services-slider-nav">
                    <button class="prev"><i class="flaticon-back"></i></button>
                    <button class="next"><i class="flaticon-next-1"></i></button>
                </div>
            </div>

            <!-- services slider -->
            <div class="ul-services-slider swiper overflow-visible">
                <div class="swiper-wrapper">

                    <?php
                    $services = [
                        ['title' => 'web_development', 'subtitle' => 'web_development', 'desc' => 'web_dev_content', 'img' => 'webapps.png', 'video' => 'TQiS6_vW6TE'],
                        ['title' => 'apps_development', 'subtitle' => 'apps_development', 'desc' => 'apps_dev_content', 'img' => 'mobile.png', 'video' => 'WHfJ4r2n-5k'],
                        ['title' => 'social_media_management', 'subtitle' => 'social_media_management', 'desc' => 'social_media_content', 'img' => 'sosialmedia.png', 'video' => 'pSHMzV5gcZQ'],
                        ['title' => 'digital_ads_management', 'subtitle' => 'digital_ads_management', 'desc' => 'digital_ads_management_content', 'img' => 'ads.png', 'video' => 'thA-sL0QSko'],
                        ['title' => 'content_creator', 'subtitle' => 'content_creator', 'desc' => 'content_creator_content', 'img' => 'kontenkreator.png', 'video' => '6VAHqveiOYs'],
                        ['title' => 'branding', 'subtitle' => 'branding', 'desc' => 'branding_content', 'img' => 'branding.png', 'video' => '3kQS48FG2i0'],
                        ['title' => 'influencer_management', 'subtitle' => 'influencer_management', 'desc' => 'influencer_management_content', 'img' => 'influencer.png', 'video' => 'yJmfu9OJa6U'],
                        ['title' => 'product_photography', 'subtitle' => 'product_photography', 'desc' => 'product_photography_content', 'img' => 'fotoproduk.png', 'video' => 'PRjp8_eaAsE'],
                        ['title' => 'uiux_design', 'subtitle' => 'uiux_design', 'desc' => 'ui/ux_design_content', 'img' => 'uiux.png', 'video' => 'Tn33SS2nZOo'],
                        ['title' => 'chatbot', 'subtitle' => 'chatbot', 'desc' => 'chatbot_content', 'img' => 'chatbot.png', 'video' => 'un8vvIZturA'],
                        ['title' => 'digital_products', 'subtitle' => 'digital_products', 'desc' => 'digital_products_content', 'img' => 'digitalproduk.png', 'video' => 'Xw8x02UXEcA']
                    ];

                    foreach ($services as $service):
                    ?>
                    <div class="swiper-slide">
                        <div class="ul-service">
                            <div class="ul-service-txt">
                                <span class="ul-service-sub-title"><?= get_lang($service['subtitle']) ?></span>
                                <h3 class="ul-service-title"><?= get_lang($service['title']) ?></h3>
                                <p class="ul-service-descr"><?= get_lang($service['desc']) ?></p>
                            </div>
                            <div class="ul-service-img" style="position: relative;">
                                <a href="https://youtu.be/<?= $service['video'] ?>" data-fslightbox="banner-video">
                                    <img src="<?= base_url('public/assets/img/homeservice/' . $service['img']) ?>" alt="<?= $service['title'] ?>">
                                    <span style="
                                        position: absolute;
                                        top: 50%;
                                        left: 50%;
                                        transform: translate(-50%, -50%);
                                        background-color: rgba(0, 0, 0, 0.6);
                                        color: #fff;
                                        padding: 12px 16px;
                                        border-radius: 50%;
                                        font-size: 20px;">
                                        <i class="flaticon-play-button-arrowhead"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                </div>
            </div>
        </div>

        <div>
            <div class="ul-services-vector"></div>
            <div class="ul-services-vector vector-2"></div>
        </div>
    </section>

    <!-- SERVICES SECTION END -->


    <!-- WHY CHOOSE US SECTION START -->
    <section class="ul-why-choose-us ul-section-spacing">
        <div class="ul-container">
            <div class="row row-cols-md-2 row-cols-1 gy-5 align-items-center">
                <!-- img -->
                <div class="col">
                    <div class="ul-why-choose-us-img">
                        <img src="<?= base_url('public/assets/img/whay.png') ?>" alt="<?= get_lang('why_choose_us') ?>" class="main-img">
    
                        <!-- video btn -->
                        <div class="ul-why-choose-us-video-btn-wrapper">
                            <a href="https://youtu.be/Xw8x02UXEcA?si=XkDkN9MFYG1zstOE" data-fslightbox class="ul-why-choose-us-video-btn">
                                <i class="flaticon-play-button-arrowhead"></i>
                            </a>
                        </div>
    
                        <!-- vectors -->
                        <div class="ul-why-choose-us-vectors">
                            <img src="<?= base_url('public/assets/img/why-choose-us-vector.png') ?>" alt="vector" class="vector-1">
                            <img src="<?= base_url('public/assets/img/why-choose-us-vector-2.png') ?>" alt="vector" class="vector-2">
                        </div>
                    </div>
                </div>
    
                <!-- txt -->
                <div class="col">
                    <div class="ul-why-choose-us-txt">
                        <div class="ul-section-heading">
                            <div class="left">
                                <span class="ul-section-sub-title"><?= get_lang('why_choose_us') ?></span>
                                <h2 class="ul-section-title"><?= get_lang('why_heading') ?></h2>
                            </div>
                        </div>
                        <div class="ul-why-choose-us-points">
                            <!-- single point -->
                            <div class="ul-why-choose-us-point">
                                <div class="ul-why-choose-us-point-icon">
                                    <i class="flaticon-satisfaction"></i>
                                </div>
                                <div class="ul-why-choose-us-point-txt">
                                    <h3 class="ul-why-choose-us-point-title"><?= get_lang('why_point_1_title') ?></h3>
                                    <p class="ul-why-choose-us-point-descr"><?= get_lang('why_point_1_descr') ?></p>
                                </div>
                            </div>
    
                            <!-- single point -->
                            <div class="ul-why-choose-us-point">
                                <div class="ul-why-choose-us-point-icon">
                                    <i class="flaticon-teamwork"></i>
                                </div>
                                <div class="ul-why-choose-us-point-txt">
                                    <h3 class="ul-why-choose-us-point-title"><?= get_lang('why_point_2_title') ?></h3>
                                    <p class="ul-why-choose-us-point-descr"><?= get_lang('why_point_2_descr') ?></p>
                                </div>
                            </div>
    
                            <!-- single point -->
                            <div class="ul-why-choose-us-point">
                                <div class="ul-why-choose-us-point-icon">
                                    <i class="flaticon-targeted"></i>
                                </div>
                                <div class="ul-why-choose-us-point-txt">
                                    <h3 class="ul-why-choose-us-point-title"><?= get_lang('why_point_3_title') ?></h3>
                                    <p class="ul-why-choose-us-point-descr"><?= get_lang('why_point_3_descr') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- WHY CHOOSE US SECTION END -->


    <!-- WORK PROCESS SECTION START -->
    <section class="ul-work-process ul-section-spacing overflow-hidden">
        <div class="ul-container">
            <div class="ul-section-heading text-center justify-content-center">
                <div class="left">
                    <span class="ul-section-sub-title"><?= get_lang('work_process') ?></span>
                    <h2 class="ul-section-title"><?= get_lang('work_process_heading') ?></h2>
                </div>
            </div>
    
            <div class="row ul-bs-row row-cols-md-4 row-cols-2 row-cols-xxs-1 ul-work-process-row">
                <!-- Point 1 -->
                <div class="col">
                    <div class="ul-work-process-single">
                        <div class="ul-work-process-single-img">
                            <img src="<?= base_url('public/assets/img/porses1.png') ?>" alt="Process Step 1">
                            <div class="ul-work-process-single-index"><span>1</span></div>
                        </div>
                        <div class="ul-work-process-single-txt">
                            <h3 class="ul-work-process-single-title"><?= get_lang('work_point_1_title') ?></h3>
                            <p class="ul-work-process-single-descr"><?= get_lang('work_point_1_descr') ?></p>
                        </div>
                    </div>
                </div>
    
                <!-- Point 2 -->
                <div class="col">
                    <div class="ul-work-process-single">
                        <div class="ul-work-process-single-img">
                            <img src="<?= base_url('public/assets/img/proses2.png') ?>" alt="Process Step 2">
                            <div class="ul-work-process-single-index"><span>2</span></div>
                        </div>
                        <div class="ul-work-process-single-txt">
                            <h3 class="ul-work-process-single-title"><?= get_lang('work_point_2_title') ?></h3>
                            <p class="ul-work-process-single-descr"><?= get_lang('work_point_2_descr') ?></p>
                        </div>
                    </div>
                </div>
    
                <!-- Point 3 -->
                <div class="col">
                    <div class="ul-work-process-single">
                        <div class="ul-work-process-single-img">
                            <img src="<?= base_url('public/assets/img/porses3.png') ?>" alt="Process Step 3">
                            <div class="ul-work-process-single-index"><span>3</span></div>
                        </div>
                        <div class="ul-work-process-single-txt">
                            <h3 class="ul-work-process-single-title"><?= get_lang('work_point_3_title') ?></h3>
                            <p class="ul-work-process-single-descr"><?= get_lang('work_point_3_descr') ?></p>
                        </div>
                    </div>
                </div>
    
                <!-- Point 4 -->
                <div class="col">
                    <div class="ul-work-process-single">
                        <div class="ul-work-process-single-img">
                            <img src="<?= base_url('public/assets/img/proses4.png') ?>" alt="Process Step 4">
                            <div class="ul-work-process-single-index"><span>4</span></div>
                        </div>
                        <div class="ul-work-process-single-txt">
                            <h3 class="ul-work-process-single-title"><?= get_lang('work_point_4_title') ?></h3>
                            <p class="ul-work-process-single-descr"><?= get_lang('work_point_4_descr') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- WORK PROCESS SECTION END -->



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

    <!-- CASE STUDY SECTION START -->
    <section class="ul-case-study ul-section-spacing">
        <div class="ul-case-study-container">
            <!-- section heading -->
         <div class="ul-section-heading justify-content-between align-items-center align-items-sm-end">
            <!-- Slider nav left -->
            <div class="ul-slider-nav d-none d-sm-flex order-2 order-sm-1">
                <button class="ul-case-study-slider-prev"><i class="flaticon-back"></i></button>
            </div>
        
            <!-- Heading -->
            <div class="left text-center order-1 order-sm-2">
                <span class="ul-section-sub-title"><?= get_lang('project_sub_title') ?></span>
                <h2 class="ul-section-title"><?= get_lang('project_title') ?></h2>
            </div>
        
            <!-- Slider nav right -->
            <div class="ul-slider-nav d-none d-sm-flex order-3">
                <button class="ul-case-study-slider-next"><i class="flaticon-next-1"></i></button>
            </div>
        </div>


            <div class="swiper ul-case-study-slider">
                <div class="swiper-wrapper">

                    <!-- <div class="swiper-slide">
                        <div class="ul-case-study-item">
                            <div class="img">
                                <img src="<?= base_url('public/assets/img/mdsi.png') ?>" alt="Aplikasi Danasyariah">
                            </div>
                            <div class="txt">
                                <span class="ul-case-study-item-category">Mobile App</span>
                                <h3 class="ul-case-study-item-title">Aplikasi Danasyariah</h3>
                            </div>
                            <div class="ul-case-study-item-bottom">
                                <span class="ul-case-study-item-index">01</span>
                                <a href="#" class="ul-case-study-item-btn"><i class="flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div> -->

                    <!-- <div class="swiper-slide">
                        <div class="ul-case-study-item">
                            <div class="img">
                                <img src="<?= base_url('public/assets/img/wdsi.png') ?>" alt="Web Danasyariah">
                            </div>
                            <div class="txt">
                                <span class="ul-case-study-item-category">Web App</span>
                                <h3 class="ul-case-study-item-title">Web Danasyariah</h3>
                            </div>
                            <div class="ul-case-study-item-bottom">
                                <span class="ul-case-study-item-index">02</span>
                                <a href="#" class="ul-case-study-item-btn"><i class="flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div> -->

                    <div class="swiper-slide">
                        <div class="ul-case-study-item">
                            <div class="img">
                                <img src="<?= base_url('public/assets/img/mwow.png') ?>" alt="Aplikasi RumahWow">
                            </div>
                            <div class="txt">
                                <span class="ul-case-study-item-category">Mobile App</span>
                                <h3 class="ul-case-study-item-title">Aplikasi Rumah WOW</h3>
                            </div>
                            <div class="ul-case-study-item-bottom">
                                <span class="ul-case-study-item-index">03</span>
                                <a href="#" class="ul-case-study-item-btn"><i class="flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="ul-case-study-item">
                            <div class="img">
                                <img src="<?= base_url('public/assets/img/mpedia.png') ?>" alt="Aplikasi Fotofedia">
                            </div>
                            <div class="txt">
                                <span class="ul-case-study-item-category">Mobile App</span>
                                <h3 class="ul-case-study-item-title">Aplikasi Fotofedia</h3>
                            </div>
                            <div class="ul-case-study-item-bottom">
                                <span class="ul-case-study-item-index">04</span>
                                <a href="#" class="ul-case-study-item-btn"><i class="flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="swiper-slide">
                        <div class="ul-case-study-item">
                            <div class="img">
                                <img src="<?= base_url('public/assets/img/mobile-apps/marlinda/marlinda.jpg') ?>" alt="Aplikasi Marlinda">
                            </div>
                            <div class="txt">
                                <span class="ul-case-study-item-category">Mobile App</span>
                                <h3 class="ul-case-study-item-title">Aplikasi  Marlinda</h3>
                            </div>
                            <div class="ul-case-study-item-bottom">
                                <span class="ul-case-study-item-index">05</span>
                                <a href="#" class="ul-case-study-item-btn"><i class="flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div> -->

                </div>
            </div>
        </div>
    </section>
    <!-- CASE STUDY SECTION END -->

    <!-- REVIEW-CONTACT SECTION START -->
    <section class="ul-review-contact ul-section-spacing">
        <!-- bg left image -->
        <div class="bg-img">
            <img src="<?= base_url('public/assets/img/contactbg.jpg') ?>" alt="Contact Background">
        </div>
    
        <div class="ul-container">
            <div class="row ul-review-contact-row row-cols-md-2 row-cols-1 align-items-center">
                <!-- contact -->
                <div class="col">
                    <div class="ul-contact-form-wrapper">
                        <div>
                            <span class="ul-section-sub-title"><?= get_lang('contact_sub_title') ?></span>
                            <h2 class="ul-section-title"><?= get_lang('help_heading') ?></h2>
    
                            <form action="#" class="ul-contact-form">
                                <div class="row ul-bs-row row-cols-2 row-cols-xxs-1">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="ul-contact-name"><?= get_lang('contact_name_label') ?></label>
                                            <input type="text" name="name" id="ul-contact-name" placeholder="<?= get_lang('contact_name_placeholder') ?>">
                                        </div>
                                    </div>
    
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="ul-contact-email"><?= get_lang('contact_email_label') ?></label>
                                            <input type="email" name="email" id="ul-contact-email" placeholder="<?= get_lang('contact_email_placeholder') ?>">
                                        </div>
                                    </div>
    
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="ul-contact-subject"><?= get_lang('contact_subject_label') ?></label>
                                            <select name="subject" id="ul-contact-subject" style="background-color: var(--white); height: clamp(46px, 2.94vw, 56px); border-radius: 6px; border: none; padding: 0 clamp(14px, 1.05vw, 20px); font-size: clamp(13px, 0.84vw, 16px); width: 100%; color: #000;">
                                                <option value="" disabled selected><?= get_lang('contact_subject_placeholder') ?></option>
                                                <option value="Web Development"><?= get_lang('subject_web_dev') ?></option>
                                                <option value="Mobile Apps Development"><?= get_lang('subject_mobile_apps') ?></option>
                                                <option value="Sosial Media Manajemen"><?= get_lang('subject_social_media') ?></option>
                                                <option value="Ads Manajemen"><?= get_lang('subject_ads') ?></option>
                                                <option value="Konten Kreator"><?= get_lang('subject_content_creator') ?></option>
                                                <option value="Branding"><?= get_lang('subject_branding') ?></option>
                                                <option value="Influencer Manajemen"><?= get_lang('subject_influencer') ?></option>
                                                <option value="Foto Produk"><?= get_lang('subject_photography') ?></option>
                                                <option value="UI/UX Design"><?= get_lang('subject_uiux') ?></option>
                                                <option value="Chatbot"><?= get_lang('subject_chatbot') ?></option>
                                                <option value="Produk Jasa Digital"><?= get_lang('subject_digital_product') ?></option>
                                            </select>
                                        </div>
                                    </div>
    
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="ul-contact-phone"><?= get_lang('contact_phone_label') ?></label>
                                            <input type="tel" name="phone" id="ul-contact-phone" placeholder="<?= get_lang('contact_phone_placeholder') ?>">
                                        </div>
                                    </div>
    
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="ul-contact-message"><?= get_lang('contact_message_label') ?></label>
                                            <textarea name="message" id="ul-contact-message" placeholder="<?= get_lang('contact_message_placeholder') ?>"></textarea>
                                        </div>
                                    </div>
    
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button type="submit"><?= get_lang('contact_button') ?></button>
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
                            <span class="ul-section-sub-title"><?= get_lang('testimonial_sub_title') ?></span>
                            <h2 class="ul-section-title"><?= get_lang('testimonial_heading') ?></h2>
                            <p class="ul-reviews-heading-descr"><?= get_lang('testimonial_intro') ?></p>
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
        </div>
    </section>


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