<div class="ul-sidebar">
    <div class="ul-sidebar-header">
        <div class="ul-sidebar-header-logo">
            <a href="javascript:void(0)">
                <img src="<?= base_url('public/assets/img/logoartiq.svg') ?>" alt="logo" class="logo">
            </a>
        </div>
        <button class="ul-sidebar-closer"><i class="flaticon-close-1"></i></button>
    </div>

    <div class="ul-sidebar-header-nav-wrapper d-block d-lg-none"></div>

    <div class="ul-sidebar-footer">
        <span class="ul-sidebar-footer-title">Follow us</span>
        <div class="ul-sidebar-footer-social">
            <a href="https://www.facebook.com/profile.php?id=61577769332976"><i class="flaticon-facebook"></i></a>
            <a href="https://x.com/artiqstudio_"><i class="flaticon-twitter"></i></a>
            <a href="https://www.instagram.com/artiqstudio.official?igsh=eWhpcmd6a3RyZ2Y0"><i class="flaticon-instagram"></i></a>
            <a href="https://www.tiktok.com/@artiqstudio.official?_t=zs-8wysbc8yk5f&_r=1" target="_blank" aria-label="TikTok">
                <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#000" d="M34 5c2 3.3 4.7 5.3 9 5.6v8c-3.4-.1-6.3-1.1-9-3V30c0 8-6 14-14 14s-14-6-14-14 6-14 14-14c1.4 0 2.8.2 4 .7v8.3a6 6 0 1 0 4 5.7V5h6Z"/>
                </svg>
            </a>
            <a href="https://www.youtube.com/@ArtiqStudio" target="_blank" aria-label="YouTube">
                <svg width="20" height="20" viewBox="0 0 576 512" fill="#FF0000" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#000" d="M549.7 124.1c-6.3-23.8-24.9-42.5-48.6-48.9C455.5 64 288 64 288 64s-167.5 0-213.1 11.2c-23.8 6.3-42.5 25.1-48.8 48.9C16.1 168.7 16 256 16 256s0 87.3 10.1 131.9c6.3 23.8 24.9 42.5 48.8 48.9C120.5 448 288 448 288 448s167.5 0 213.1-11.2c23.8-6.3 42.5-25.1 48.6-48.9C560 343.3 560 256 560 256s0-87.3-10.3-131.9zM232 334V178l142 78-142 78z"/>
                </svg>
            </a>
        </div>
    </div>
</div>

<div class="ul-search-form-wrapper flex-grow-1 flex-shrink-0">
    <button class="ul-search-closer"><i class="flaticon-close-1"></i></button>
    <form action="#" class="ul-search-form">
        <div class="ul-search-form-right">
            <input type="search" name="search" id="ul-search" placeholder="Search Here">
            <button type="submit"><span class="icon"><i class="flaticon-search"></i></span></button>
        </div>
    </form>
</div>

<header class="ul-header">
    <div class="ul-header-bottom to-be-sticky wow animate__slideInDown">
        <div class="ul-header-bottom-wrapper ul-header-container">
            <div class="logo-container">
                <a href="javascript:void(0)" class="d-inline-block">
                    <img src="<?= base_url('public/assets/img/logoartiq.svg') ?>" alt="logo" class="logo">
                </a>
            </div>

            <div class="ul-header-bottom-right">
                <div class="ul-header-nav-wrapper">
                    <div class="to-go-to-sidebar-in-mobile">
                        <?php $currentPath = '/' . uri_string(); ?>

<nav class="ul-header-nav">
    <a href="/" class="<?= $currentPath == '/' ? 'active' : '' ?>"><?= get_lang("home"); ?></a>
    <a href="/about" class="<?= $currentPath == '/about' ? 'active' : '' ?>"><?= get_lang("about"); ?></a>

    <div class="has-sub-menu <?= str_starts_with($currentPath, '/webandapps') || str_starts_with($currentPath, '/mobileapps') || str_starts_with($currentPath, '/services') || str_starts_with($currentPath, '/socialmediamanajemen') || str_starts_with($currentPath, '/digitalads') || str_starts_with($currentPath, '/kontenkreator') || str_starts_with($currentPath, '/brand') || str_starts_with($currentPath, '/influencer') || str_starts_with($currentPath, '/fotoproduk') || str_starts_with($currentPath, '/uiux') || str_starts_with($currentPath, '/chatbot') || str_starts_with($currentPath, '/produkdigital') ? 'active' : '' ?>">
        <a role="button"><?= get_lang("services"); ?></a>
        <div class="ul-header-submenu">
            <ul>
                <li><a href="/services" class="<?= $currentPath == '/services' ? 'active' : '' ?>"><?= get_lang('all_services') ?></a></li>
                <li><a href="/webandapps" class="<?= $currentPath == '/webandapps' ? 'active' : '' ?>"><?= get_lang('subject_web_dev') ?></a></li>
                <li><a href="/mobileapps" class="<?= $currentPath == '/mobileapps' ? 'active' : '' ?>"><?= get_lang('subject_mobile_apps') ?></a></li>
                <li><a href="/socialmediamanajemen" class="<?= $currentPath == '/socialmediamanajemen' ? 'active' : '' ?>"><?= get_lang('subject_social_media') ?></a></li>
                <li><a href="/digitalads" class="<?= $currentPath == '/digitalads' ? 'active' : '' ?>"><?= get_lang('subject_ads') ?></a></li>
                <li><a href="/kontenkreator" class="<?= $currentPath == '/kontenkreator' ? 'active' : '' ?>"><?= get_lang('subject_content_creator') ?></a></li>
                <li><a href="/brand" class="<?= $currentPath == '/brand' ? 'active' : '' ?>"><?= get_lang('subject_branding') ?></a></li>
                <li><a href="/influencer" class="<?= $currentPath == '/influencer' ? 'active' : '' ?>"><?= get_lang('subject_influencer') ?></a></li>
                <li><a href="/fotoproduk" class="<?= $currentPath == '/fotoproduk' ? 'active' : '' ?>"><?= get_lang('subject_photography') ?></a></li>
                <li><a href="/uiux" class="<?= $currentPath == '/uiux' ? 'active' : '' ?>"><?= get_lang('subject_uiux') ?></a></li>
                <li><a href="/chatbot" class="<?= $currentPath == '/chatbot' ? 'active' : '' ?>"><?= get_lang('subject_chatbot') ?></a></li>
                <li><a href="/produkdigital" class="<?= $currentPath == '/produkdigital' ? 'active' : '' ?>"><?= get_lang('subject_digital_product') ?></a></li>
            </ul>
        </div>
    </div>

    <a href="/contact" class="<?= $currentPath == '/contact' ? 'active' : '' ?>"><?= get_lang("contact"); ?></a>
</nav>

                    </div>
                </div>
                
                <div class="language-switcher-dropdown" style="margin-left: 15px; position: relative;">
                    <button class="lang-toggle" style="display: flex; align-items: center; gap: 6px;">
                        <?php
                            $lang = session('lang') ?? 'english';
                            $flagCode = $lang === 'english' ? 'gb' : ($lang === 'zh' ? 'cn' : 'id');
                        ?>
                        <img src="https://flagcdn.com/w40/<?= $flagCode ?>.png" alt="Flag" width="24" height="16">
                        <i class="fas fa-chevron-down" style="width: 8px;"></i> 
                    </button>
                    <div class="lang-dropdown">
                        <a href="<?= base_url('/language/english') ?>">
                            <img src="https://flagcdn.com/w40/gb.png" alt="EN"> English
                        </a>
                        <a href="<?= base_url('/language/indonesia') ?>">
                            <img src="https://flagcdn.com/w40/id.png" alt="ID"> Indonesia
                        </a>
                        <a href="<?= base_url('/language/zh') ?>">
                            <img src="https://flagcdn.com/w40/cn.png" alt="ZH"> 中文
                        </a>
                    </div>
                </div>


                <a href="https://wa.me/+6281901808071" class="ul-btn d-sm-inline-flex d-xxs-none"><span><?= get_lang("contact") ?><i class="flaticon-top-right"></i></span></a>
                <button class="ul-header-sidebar-opener d-lg-none d-inline-flex"><i class="flaticon-right-arrow"></i></button>
            </div>
        </div>
    </div>
</header>
