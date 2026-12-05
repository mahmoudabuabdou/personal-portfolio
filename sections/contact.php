<section class="section section-alt" id="contact"><div class="container">
<?php section_heading('06 / Contact',"Let's work together",'Have a project in mind? Get in touch to discuss your idea.'); ?>
<div class="contact-grid">
    <div class="contact-card reveal"><span class="eyebrow"><?= et('Get in touch') ?></span><h3><?= et('Tell me about your next project.') ?></h3><p><?= et('I am open to discussing web projects, creative ideas and new opportunities.') ?></p>
    <div class="contact-items">
        <div class="contact-item"><span class="feature-icon"><?= icon('mail') ?></span><div><small><?= et('Email') ?></small><?php if ($email): ?><a href="mailto:<?= e($email) ?>" dir="ltr"><?= e($email) ?></a><?php else: ?><span><?= et('Email not added yet') ?></span><?php endif; ?></div></div>
        <div class="contact-item"><span class="feature-icon"><?= icon('phone') ?></span><div><small><?= et('Phone') ?></small><?php if ($phone): ?><a href="tel:<?= e(preg_replace('/[^+0-9]/','',$phone)) ?>" dir="ltr"><?= e($phone) ?></a><?php else: ?><span><?= et('Phone not added yet') ?></span><?php endif; ?></div></div>
        <div class="contact-item"><span class="feature-icon"><?= icon('pin') ?></span><div><small><?= et('Location') ?></small><span><?= et('Palestine') ?></span></div></div>
    </div>
    <?php if ($whatsapp): ?><a class="btn btn-primary" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer"><?= icon('message') ?><?= et('Chat on WhatsApp') ?></a><?php endif; ?>
    <div class="social-links"><?php foreach ($profile['social'] as $name=>$url): if ($url = external_url($url)): ?><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($name) ?><?= icon('external') ?></a><?php endif; endforeach; ?></div>
    </div>
    <div class="contact-card reveal"><h3><?= et('Send a message') ?></h3>
    <?php $flash=$_SESSION['contact_flash']??null; $old=$_SESSION['contact_old']??[];unset($_SESSION['contact_flash'],$_SESSION['contact_old']); ?>
    <p class="form-notice" id="contact-notice"><?= et('Your information will be used only to respond to your inquiry.') ?></p>
    <div id="contact-status" class="form-status<?= $flash ? ($flash['ok']?' success':' error') : '' ?>" role="status" aria-live="polite" <?= $flash?'':'hidden' ?>><?= e($flash['message']??'') ?></div>
    <form id="contact-form" method="post" action="api/contact.php" aria-describedby="contact-notice">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="lang" value="<?= e($lang) ?>">
    <div class="contact-honey" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
    <fieldset><div class="form-row"><label><?= et('Your name') ?><input name="name" required minlength="2" maxlength="100" autocomplete="name" placeholder="<?= et('Enter your name') ?>" value="<?= e($old['name']??'') ?>"></label><label><?= et('Your email') ?><input name="email" required maxlength="254" type="email" autocomplete="email" dir="ltr" placeholder="<?= et('Enter your email') ?>" value="<?= e($old['email']??'') ?>"></label></div><label><?= et('Subject') ?><input name="subject" required minlength="2" maxlength="160" placeholder="<?= et('Enter the subject') ?>" value="<?= e($old['subject']??'') ?>"></label><label><?= et('Message') ?><textarea name="message" required minlength="10" maxlength="3000" rows="5" placeholder="<?= et('Write your message') ?>"><?= e($old['message']??'') ?></textarea></label><button class="btn btn-primary" type="submit" data-sending="<?= et('Sending...') ?>"><?= et('Send message') ?><?= icon('arrow','direction-arrow') ?></button></fieldset></form>
    </div>
</div></div></section>
