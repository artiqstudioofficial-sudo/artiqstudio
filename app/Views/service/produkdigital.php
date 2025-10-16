<?= view("layouts/head", ["title" => "Artiqstudio"]) ?>


<?= view("layouts/header") ?>

    <main>
        <!-- BREADCRUMBS SECTION START -->
        <section class="ul-breadcrumb ul-section-spacing">
            <div class="ul-container">
                <ul class="ul-breadcrumb-nav">
                    <li><a href="/"><?= get_lang("home") ?></a></li>
                    <li><span class="separator"><i class="flaticon-right"></i></span></li>
                    <li>Service</li>
                </ul>
                <h2 class="ul-breadcrumb-title"><?= get_lang("digital_products") ?></h2>
            </div>
        </section>
        <!-- BREADCRUMBS SECTION END -->


        <section class="ul-service-details ul-section-spacing">
            <div class="ul-container">
                <div class="row ul-bs-row flex-column-reverse flex-md-row">
                   
                   <?= view("layouts/sidebar") ?>

                    <div class="col-md-8 wow animate__fadeInUp">
                        <div>
                            <div class="ul-service-details-img">
                                <img src="<?= base_url("public/assets/img/detilservice/digitalproduk.png") ?>" alt="Image">
                            </div>
                            <div class="ul-service-details-txt">
                                <h2 class="ul-service-details-title"><?= get_lang("overview") ?></h2>
                                <p class="ul-service-details-descr"><?= get_lang("digitalproduct_overview_paragraph_1") ?></p>
                                <p class="ul-service-details-descr"><?= get_lang("digitalproduct_overview_paragraph_2") ?></p>
                            
                                <div class="ul-service-details-inner-block">
                                    <h3 class="ul-service-details-inner-title"><?= get_lang("features") ?></h3>
                                    <p class="ul-service-details-descr"><?= get_lang("digitalproduct_features_intro") ?></p>
                                    <ul>
                                        <li><?= get_lang("digitalproduct_feature_1") ?></li>
                                        <li><?= get_lang("digitalproduct_feature_2") ?></li>
                                        <li><?= get_lang("digitalproduct_feature_3") ?></li>
                                        <li><?= get_lang("digitalproduct_feature_4") ?></li>
                                        <li><?= get_lang("digitalproduct_feature_5") ?></li>
                                    </ul>
                                </div>
                            
                                <div class="ul-service-details-inner-block">
                                    <h3 class="ul-service-details-inner-title"><?= get_lang("goal") ?></h3>
                                    <p class="ul-service-details-descr"><?= get_lang("digitalproduct_goal_paragraph") ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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