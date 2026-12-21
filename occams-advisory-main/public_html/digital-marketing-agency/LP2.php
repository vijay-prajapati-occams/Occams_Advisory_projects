<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All-in-One Digital Marketing Solution</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        /* General Styles & Font Import */
        :root {
            --primary-blue: rgb(0, 134, 188); /* #0086BC */
            --primary-orange: rgb(240, 107, 33); /* #F06B21 */
            --dark-blue: #0C84BC;
            --bright-orange: #EF6A24;
            --black: #000000;
            --white: #FFFFFF;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            line-height: 1.6;
            color: var(--black);
            background-color: var(--white);
        }

        /* Header & Logo */
        .header {
            background-color: var(--white);
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Aligns logo to the left */
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000; /* Ensures header is on top */
            box-sizing: border-box;
        }

        .header .logo {
            height: 45px; /* Adjust logo height as needed */
            width: auto;
            max-width: 200px; /* Prevent logo from getting too wide */
        }

        /* Typography */
        h1 {
            font-family: 'Inter', sans-serif;
            font-weight: 500; /* Inter_Medium */
            font-size: 75px;
            color: var(--primary-blue);
            line-height: 1.1;
            margin-bottom: 30px;
        }

        h2 {
            font-family: 'Inter', sans-serif;
            font-weight: 700; /* Inter_Bold */
            font-size: 40px;
            color: var(--primary-orange);
            margin-bottom: 20px;
        }

        h3 {
            font-family: 'Inter', sans-serif;
            font-weight: 700; /* Inter_Bold */
            font-size: 26px;
            color: var(--dark-blue);
            margin-bottom: 15px;
        }

        h4 {
            font-family: 'Inter', sans-serif;
            font-weight: 500; /* Inter_Medium */
            font-size: 20px;
            color: var(--black);
            margin-bottom: 10px;
        }

        p, label, input, textarea, button {
            font-family: 'Inter', sans-serif;
            font-size: 18px;
        }

        /* Layout & Responsiveness */
        .container {
            display: flex;
            flex-direction: column; /* Default for mobile */
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            gap: 40px; /* Space between content and form */
        }

        .content-section {
            flex: 2; /* Takes more space on larger screens */
            padding-right: 20px; /* Add some padding for visual separation */
        }

        .form-section {
            flex: 1; /* Takes less space on larger screens */
            position: sticky; /* Makes it stick when scrolling, if content is long */
            top: 100px; /* Adjusted to account for fixed header height + margin */
            align-self: flex-start; /* Aligns to the top */
        }

        @media (min-width: 992px) { /* Desktop layout */
            .container {
                flex-direction: row;
                justify-content: space-between;
                align-items: flex-start; /* Align items to the top */
            }
            .content-section {
                padding-right: 0; /* Reset padding */
            }
        }

        /* Contact Form Styles */
        .contact-form-container {
            background-color: var(--white);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px; /* Limit form width */
            box-sizing: border-box; /* Include padding in width */
            margin-left: auto; /* Push to the right on large screens */
        }
        @media (max-width: 991px) { /* Center form on smaller screens */
            .contact-form-container {
                margin-left: auto;
                margin-right: auto;
            }
            .form-section {
                position: static; /* Remove sticky on smaller screens */
                margin-top: 20px; /* Add some space if it was sticky */
            }
        }

        .contact-form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--primary-blue);
            font-size: 30px; /* Slightly smaller for form title */
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--black);
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 18px;
            box-sizing: border-box; /* Ensures padding doesn't increase width */
            transition: border-color 0.3s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #aaa; /* Faded message color */
            font-style: italic;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-orange);
            outline: none;
            box-shadow: 0 0 0 3px rgba(240, 107, 33, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-button {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: var(--primary-orange);
            color: var(--white);
            border: none;
            border-radius: 5px;
            font-size: 20px;
            font-weight: 700; /* Inter_Bold */
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .submit-button:hover {
            background-color: var(--bright-orange);
            transform: translateY(-2px);
        }

        /* Responsive Adjustments for Typography */
        @media (max-width: 768px) {
            h1 {
                font-size: 55px;
            }
            h2 {
                font-size: 32px;
            }
            h3 {
                font-size: 22px;
            }
            h4 {
                font-size: 18px;
            }
            p, label, input, textarea, button {
                font-size: 16px;
            }
            .header .logo {
                height: 35px; /* Smaller logo on mobile */
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 40px;
            }
            h2 {
                font-size: 28px;
            }
            .container {
                margin: 20px auto;
                padding: 15px;
            }
            .contact-form-container {
                padding: 20px;
            }
        }
    </style>
    
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<?php
include "tag_manager.php";
?>
<!-- Google Tag Manager (noscript) -->

<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TSGSQHP" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<meta name="google-site-verification" content="atbu8KlkNTFRr8TX0HshA5dp9uhWSo_lFEAbXIosu04">

<!-- Hotjar Tracking Code for ERC Landing Page 2 --> <script> (function(h,o,t,j,a,r){ h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)}; h._hjSettings={hjid:2830174,hjsv:6}; a=o.getElementsByTagName('head')[0]; r=o.createElement('script');r.async=1; r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv; a.appendChild(r); })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
    </script>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TSGSQHP');</script>
<!-- End Google Tag Manager -->
<meta name="google-site-verification" content="CatU_r5mh1OZfYIe-1sfUxg4p9DknZ2NkQ0CxXe_PDw" />
<script>function loadScript(a){var b=document.getElementsByTagName("head")[0],c=document.createElement("script");c.type="text/javascript",c.src="https://tracker.metricool.com/resources/be.js",c.onreadystatechange=a,c.onload=a,b.appendChild(c)}loadScript(function(){beTracker.t({hash:"2cb5f48c22cc9fecddd077c973920421"})});</script>

</head>
<body>

    <header class="header">
        <img src="logo_email.png" alt="Occams Digital Logo" class="logo">
    </header>

    <div class="container">
        <div class="content-section">
            <h1>Are You Tired of Juggling Your Digital Marketing?</h1>
            <p>Running a business is tough enough without the added stress of managing multiple digital marketing vendors, unclear results, and an ever-growing list of online tasks. Many business owners like you face these frustrating challenges every day.</p>
            <p>We've designed a single subscription model to tackle these exact pain points. Imagine having a dedicated creative, marketing, and web team at your fingertips, all without the overhead of in-house staff.</p>
            <p>To see if our solution is the right fit for your business, consider these questions. If you find yourself nodding along, you're not alone, and we can help:</p>

            <h2>Do you resonate with these pain points?</h2>
            <ul>
                <li><p><strong>Are you overwhelmed by managing multiple agencies or freelancers for your website, social media, SEO, and PPC?</strong></p></li>
                <li><p><strong>Do you struggle to get clear, cohesive results across all your digital marketing efforts?</strong></p></li>
                <li><p><strong>Are you spending too much time on digital tasks instead of focusing on your core business?</strong></p></li>
                <li><p><strong>Do you lack a clear strategy for your online presence and feel like you're just reacting to trends?</strong></p></li>
                <li><p><strong>Is your current digital marketing delivering the consistent leads and sales you need to grow?</strong></p></li>
                <li><p><strong>Are you frustrated by unexpected costs and hidden fees from your current marketing providers?</strong></p></li>
                <li><p><strong>Do you wish you had a dedicated team handling all your digital needs, from content creation to website updates, without the hiring hassle?</strong></p></li>
            </ul>
            <p>If these questions resonate with you, it sounds like you're experiencing the common frustrations of fragmented digital marketing. Our all-in-one subscription is designed to simplify your life, streamline your efforts, and deliver measurable results, giving you back time and peace of mind.</p>
        </div>

        <div class="form-section">
            <div class="contact-form-container">
                <h2>CONTACT US</h2>
                    <form class="contact-form" method="POST" action="send-mail.php">
                    <div class="form-group">
                        <label for="name">NAME</label>
                        <input type="text" id="name" name="name" placeholder="How should we address you?" required>
                    </div>
                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <input type="email" id="email" name="email" placeholder="Let's start a chain." required>
                    </div>
                    <div class="form-group">
                        <label for="phone">PHONE</label>
                        <input type="tel" id="phone" name="phone" placeholder="So nothing gets lost in translation.">
                    </div>
                    <div class="form-group">
                        <label for="company">COMPANY</label>
                        <input type="text" id="company" name="company" placeholder="Who are we working for?">
                    </div>
                    <div class="form-group">
                        <label for="comment">COMMENT</label>
                        <textarea id="comment" name="comment" placeholder="Disruption starts here. How can we help?"></textarea>
                    </div>
                    <button type="submit" class="submit-button">GET OUR ATTENTION</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>