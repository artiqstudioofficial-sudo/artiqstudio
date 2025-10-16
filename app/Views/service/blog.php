<?= view("layouts/head", ["title" => "Artiqstudio"]) ?>


<?= view("layouts/header") ?>


    <main>
        <!-- BREADCRUMBS SECTION START -->
        <section class="ul-breadcrumb ul-section-spacing">
            <div class="ul-container">
                <ul class="ul-breadcrumb-nav">
                    <li><a href="/">Home</a></li>
                    <li><span class="separator"><i class="flaticon-right"></i></span></li>
                    <li>Blog</li>
                </ul>
                <h2 class="ul-breadcrumb-title">Our Blog</h2>
            </div>
        </section>
        <!-- BREADCRUMBS SECTION END -->

        <div class="ul-section-spacing">
            <div class="ul-container">
                <div class="row ul-bs-row row-cols-md-3 row-cols-2 row-cols-xxs-1">
                    <!-- single blog -->
                    <div class="col">
                        <div class="ul-inner-blog">
                            <div class="ul-inner-blog-img">
                                <img src="<?= base_url("public/assets/img/photo services/ads.png") ?>" alt="image">
                                <span class="blog-tag">Digital Marketing</span>
                            </div>
                            <div class="ul-inner-blog-txt">
                                <span class="date">12 January 2025</span>
                                <h3 class="title"><a href="#">Strategi Desain Iklan Digital yang Efektif di 2025</a></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- pagination -->
                <div class="ul-pagination">
                    <ul>
                        <li><a href="#"><i class="flaticon-back"></i></a></li>
                        <li class="pages">
                            <a href="#" class="active">1</a>
                            <a href="#">2</a>
                            <a href="#">3</a>
                        </li>
                        <li><a href="#"><i class="flaticon-next-1"></i></a></li>
                    </ul>
                </div>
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