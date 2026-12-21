<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
<script src="https://www.google.com/recaptcha/api.js?render=6LfPE2gsAAAAAEXJZzFS1RMRdzslItXv6cZTl9gi"></script>

<div class="form-card">
    <h2 class="form-title">CONTACT US</h2>
    <?php
        $pageSlug = basename($_SERVER['PHP_SELF'], '.php');
        $pageLabel = ucwords(str_replace('-', ' ', $pageSlug));
    ?>
    <form class="contact-form" method="POST" action="send-mail.php" id="contactForm">
        <div class="form-field">
            <label for="name">NAME</label>
            <input type="text" id="name" required name="name" placeholder="How should we address you?">
        </div>
        <div class="form-field">
            <label for="email">EMAIL</label>
            <input type="email" id="email" required name="email" placeholder="Let's start a chain.">
        </div>
        <div class="form-field">
            <label for="phone">PHONE</label>
            <input type="tel" id="phone" required name="phone" placeholder="So nothing gets lost in translation.">
        </div>
        <div class="form-field">
            <label for="company">COMPANY</label>
            <input type="text" id="company" required name="company" placeholder="Who are we working for?">
        </div>
        <div class="form-field">
            <label for="comment">COMMENT</label>
            <textarea id="comment" name="comment" placeholder="Disruption starts here. How can we help?"></textarea>
        </div>
        <!-- <div style="margin-bottom: 10px;" class="g-recaptcha" data-sitekey="6LdskGAsAAAAAIfJBD9TwfFStPBZ5pnfFC4FnwCs"></div> -->
        <input type="hidden" name="recaptcha_response" id="recaptchaResponse">
        <input type="hidden" name="page_slug" value="<?php echo htmlspecialchars($pageSlug, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="page_label" value="<?php echo htmlspecialchars($pageLabel, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="page_url" value="<?php echo htmlspecialchars(((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8'); ?>">
        <button id="form-submit" type="submit" class="submit-button">GET OUR ATTENTION </button>
    </form>
</div>


<script>
    grecaptcha.ready(function () {

        document.getElementById('contactForm').addEventListener('submit', function (e) {

            e.preventDefault();

            grecaptcha.execute('6LfPE2gsAAAAAEXJZzFS1RMRdzslItXv6cZTl9gi', { action: 'contact' }).then(function (token) {

                document.getElementById('recaptchaResponse').value = token;

                document.getElementById('contactForm').submit();
            });

        });

    });
</script>
