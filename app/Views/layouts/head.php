<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARTIQ STUDIO</title>
    <link rel="icon" href="<?= base_url('public/assets/img/iconlogoartiq.png') ?>" type="image/x-icon">
    
    <!-- libraries CSS -->
    <link rel="stylesheet" href="<?= base_url('public/assets/icon/flaticon_digicom.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendor/splide/splide.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendor/swiper/swiper-bundle.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/vendor/animate-wow/animate.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- custom CSS -->
    <link rel="stylesheet" href="<?= base_url('public/assets/css/style.css') ?>">
    
    <!-- META TAG STANDAR -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Artiq Studio | Digital Agency Kreatif untuk Branding, Desain dan Teknologi</title>
    <meta name="description" content="Artiq Studio adalah digital agency kreatif yang menyediakan solusi branding, desain UI/UX, pengembangan web & aplikasi, serta strategi digital yang efektif untuk bisnis Anda." />
    <meta name="keywords" content="digital agency Indonesia, desain UI/UX, branding, web development, pengembangan aplikasi, strategi digital, Artiq Studio, jasa desain kreatif, marketing digital" />
    <link rel="canonical" href="https://www.artiqstudio.id/" />
    
    <!-- OPEN GRAPH UNTUK SOSIAL MEDIA -->
    <meta property="og:title" content="Artiq Studio | Digital Agency Kreatif & Solutif untuk Branding dan Teknologi" />
    <meta property="og:description" content="Artiq Studio menawarkan solusi kreatif untuk branding, desain UI/UX, pengembangan website & aplikasi, serta strategi digital yang mendalam untuk membantu bisnis tumbuh." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://www.artiqstudio.id/" />
    <meta property="og:image" content="https://www.artiqstudio.id/assets/images/og-image.jpg" />
    <meta property="og:site_name" content="Artiq Studio" />
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1330665052085477');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1330665052085477&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    
    <!-- SOCIAL MEDIA LINKS (IG & TikTok) -->
    <meta name="tiktok" content="https://www.tiktok.com/@artiqstudio.official" />
    <meta name="instagram" content="https://www.instagram.com/artiqstudio.official" />
    
    <!-- SCHEMA MARKUP UNTUK SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Artiq Studio",
      "url": "https://www.artiqstudio.id/",
      "logo": "https://www.artiqstudio.id/assets/images/logo.png",
      "description": "Artiq Studio adalah digital agency kreatif yang menyediakan solusi branding, desain UI/UX, pengembangan web & aplikasi, serta strategi digital yang efektif untuk bisnis Anda.",
      "sameAs": [
        "https://www.instagram.com/artiqstudio.official",
        "https://www.tiktok.com/@artiqstudio.official"
      ],
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Puri Orchard Apartment OG/A, Lt 7, No. 12",
        "addressLocality": "Rw. Buaya, Kecamatan Cengkareng",
        "addressRegion": "Jakarta Barat",
        "postalCode": "11740",
        "addressCountry": "ID"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+62 21 1234 5678",
        "contactType": "customer service"
      }
    }
    </script>
    
    <!-- FAVICON -->
    <link rel="icon" href="https://www.artiqstudio.id/assets/images/favicon.ico" />
    
    <style>
        .chat-container-wrapper {
            position: fixed;
            bottom: 90px; /* dinaikkan sedikit agar tidak bertabrakan dengan WA */
            right: 20px;
            z-index: 1000;
        }
    
        #chat-toggle-button {
            background: linear-gradient(135deg, #6e45e2, #88d3ce);
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
            animation: float 3s ease-in-out infinite;
        }
    
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    
        #chat-toggle-button:hover {
            transform: scale(1.1) translateY(-5px);
        }
    
        #chat-toggle-button svg {
            width: 32px;
            height: 32px;
        }
    
        #chat-window {
            width: 350px;
            max-width: calc(100vw - 40px);
            height: 70vh;
            max-height: 500px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: absolute;
            bottom: 80px;
            right: 0;
            transform-origin: bottom right;
            transition: transform 0.3s ease-out, opacity 0.3s ease-out;
            opacity: 0;
            transform: translateY(20px);
            pointer-events: none;
        }
    
        #chat-window.active {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    
        .chat-header {
            background: linear-gradient(135deg, #6e45e2, #88d3ce);
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
    
        .chat-header h3 { margin: 0; font-size: 16px; font-weight: 600; }
        .chat-header .close-button { background: none; border: none; color: white; font-size: 20px; cursor: pointer; }
    
        .chat-messages {
            flex-grow: 1;
            padding: 15px;
            overflow-y: auto;
            background-color: #f8f9fa;
        }
    
        .message {
            display: flex;
            margin-bottom: 15px;
            max-width: 85%;
            line-height: 1.4;
            animation: fadeIn 0.3s ease-out;
        }
    
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    
        .message span {
            padding: 10px 15px;
            border-radius: 18px;
            font-size: 14px;
            white-space: pre-wrap;
        }
    
        .user-message {
            margin-left: auto;
            flex-direction: row-reverse;
        }
    
        .user-message span {
            background: linear-gradient(135deg, #6e45e2, #88d3ce);
            color: white;
            border-bottom-right-radius: 5px;
        }
    
        .bot-message {
            margin-right: auto;
        }
    
        .bot-message span {
            background-color: #e9e9eb;
            color: #333;
            border-bottom-left-radius: 5px;
        }
    
        .chat-input-area {
            display: flex;
            padding: 15px;
            border-top: 1px solid #e0e0e0;
            background-color: #ffffff;
            flex-shrink: 0;
        }
    
        #chat-input {
            flex-grow: 1; border: 1px solid #ddd; border-radius: 30px;
            padding: 12px 15px; font-size: 14px; margin-right: 10px;
            outline: none;
        }
    
        #chat-send-button {
            background: linear-gradient(135deg, #6e45e2, #88d3ce);
            border: none; border-radius: 50%; color: white;
            width: 45px; height: 45px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
    
        #chat-send-button svg { width: 20px; height: 20px; }
    
        .loading-indicator {
            display: flex; align-items: center; padding: 10px 15px;
        }
        .loading-indicator .dot {
            height: 8px; width: 8px; border-radius: 50%;
            background-color: #888; margin: 0 3px;
            animation: typingAnimation 1.4s infinite ease-in-out;
        }
    
        @keyframes typingAnimation {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }
    
        /* WhatsApp Floating Button */
        .floating-wa {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
            background-color: #25D366;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            padding: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease;
        }
    
        .floating-wa:hover {
            transform: scale(1.1);
        }
    </style>
    </head>
    
    <body>
    
    <div class="preloader" id="preloader">
        <!--<div class="loader"></div>-->
    </div>
    
    <!-- Struktur HTML untuk Chat -->
    <div class="chat-container-wrapper">
        <button id="chat-toggle-button">
            <!-- SVG Icon Open -->
            <svg class="chat-icon-open" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width:32px; height:32px;">
            <path fill="white" d="M12 2C6.48 2 2 5.94 2 10.5c0 2.28 1.23 4.33 3.22 5.74L4 21l4.51-2.38c1 .3 2.07.47 3.49.47 5.52 0 10-3.94 10-8.5S17.52 2 12 2z"/>
            <circle cx="8" cy="11" r="1.5" fill="#ccc"/>
            <circle cx="12" cy="11" r="1.5" fill="#ccc"/>
            <circle cx="16" cy="11" r="1.5" fill="#ccc"/>
            </svg>
    
            <!-- SVG Icon Close -->
            <svg class="chat-icon-close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:32px; height:32px; display: none;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    
        <div id="chat-window">
            <div class="chat-header">
                <h3>Artiq Studio</h3>
                <button class="close-button">&times;</button>
            </div>
            <div id="chat-messages" class="chat-messages">
                <div class="message bot-message">
                    <span>Halo! Saya asisten AI Anda. Apa yang bisa saya bantu hari ini?</span>
                </div>
            </div>
            <div class="chat-input-area">
                <input type="text" id="chat-input" placeholder="Type your message...">
                <button id="chat-send-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" style="width:20px; height:20px;">
                    <path d="M9.15 16.86l-.37 4.18c.53 0 .76-.23 1.04-.51l2.5-2.38 5.19 3.79c.95.53 1.63.25 1.87-.88l3.4-15.99c.31-1.44-.53-2-1.46-1.64L1.64 10.27c-1.4.55-1.39 1.33-.24 1.67l4.19 1.3 9.72-6.12c.46-.29.88-.13.54.18L9.15 16.86z"/>
                </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- ✅ WhatsApp Button -->
    <a
      href="https://wa.me/6281901808071"
      target="_blank"
      class="floating-wa"
      title="Chat via WhatsApp"
    >
      <img
        src="https://img.icons8.com/color/48/000000/whatsapp--v1.png"
        alt="WhatsApp"
        width="40"
      />
    </a>

    </div>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PMQTCT9J"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const langToggle = document.querySelector(".lang-toggle");
    const langDropdown = document.querySelector(".lang-dropdown");

    if (!langToggle || !langDropdown) return;

    langToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      langDropdown.style.display = langDropdown.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function () {
      langDropdown.style.display = "none";
    });
  });
</script>

