<?php
    $uri = service('uri');
    $currentPath = '/' . $uri->getSegment(1); 
?>

<div class="col-md-4 wow animate__fadeInUp">
    <div class="ul-service-details-sidebar">
        <ul class="ul-service-details-sidebar-links">
            <li>
                <a href="/socialmediamanajemen/" class="<?= ($currentPath == '/socialmediamanajemen') ? 'active' : '' ?>"> <?= get_lang("social_media_management") ?> <i class="flaticon-top-right"></i>
                </a>
            </li>
            <li><a href="/brand/" class="<?= ($currentPath == '/brand') ? 'active' : '' ?>"> <?= get_lang("branding") ?><i class="flaticon-top-right"></i></a></li>
            <li><a href="/influencer/" class="<?= ($currentPath == '/influencer') ? 'active' : '' ?>"><?= get_lang("influencer_management") ?> <i class="flaticon-top-right"></i></a>
            </li>
            <li><a href="/digitalads/" class="<?= ($currentPath == '/digitalads') ? 'active' : '' ?>"><?= get_lang("digital_ads_management") ?> <i class="flaticon-top-right"></i></a></li>
            <li><a href="/webandapps/" class="<?= ($currentPath == '/webandapps') ? 'active' : '' ?>"><?= get_lang("web_development") ?><i class="flaticon-top-right"></i></a></li>
            <li><a href="/mobileapps/" class="<?= ($currentPath == '/mobileapps') ? 'active' : '' ?>"><?= get_lang("apps_development") ?><i class="flaticon-top-right"></i></a></li>
            <li><a href="/chatbot/" class="<?= ($currentPath == '/chatbot') ? 'active' : '' ?>"><?= get_lang("chatbot") ?><i class="flaticon-top-right"></i></a></li>
            <li><a href="/uiux/" class="<?= ($currentPath == '/uiux') ? 'active' : '' ?>"><?= get_lang("uiux_design") ?><i class="flaticon-top-right"></i></a></li>
            <li><a href="/fotoproduk/" class="<?= ($currentPath == '/fotoproduk') ? 'active' : '' ?>"><?= get_lang("product_photography") ?> <i class="flaticon-top-right"></i></a></li>
            <li><a href="/kontenkreator/" class="<?= ($currentPath == '/kontenkreator') ? 'active' : '' ?>"><?= get_lang("content_creator") ?><i class="flaticon-top-right"></i></a></li>
            <li><a href="/produkdigital/" class="<?= ($currentPath == '/produkdigital') ? 'active' : '' ?>"><?= get_lang("digital_products") ?><i class="flaticon-top-right"></i></a></li>
        </ul>

        <div class="ul-service-details-sidebar-cta">
            <div class="ul-service-details-sidebar-cta-icon">
                <i class="fas fa-video"></i>
            </div>
            <h2 class="ul-service-details-sidebar-cta-title"><?= get_lang("see_product_video") ?></h2>
            <p class="ul-service-details-sidebar-cta-descr">
                <?= get_lang("service_video_description") ?>
            </p>
            <a href="https://youtu.be/TQiS6_vW6TE?si=zg8ZDuVGyq61q8Ah" data-fslightbox="banner-video" class="ul-service-details-sidebar-cta-btn">
                <?= get_lang("watch_now") ?> <i class="flaticon-video-camera"></i>
            </a>
        </div>
    </div>
</div>