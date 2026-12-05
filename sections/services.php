<section class="section section-alt" id="services"><div class="container">
<?php section_heading('02 / Services','What I can do for you','Web development services, from the first interface to the underlying application.'); ?>
<div class="service-grid">
<?php foreach ($services as $i=>$service): ?>
<article class="service-card reveal"><div class="service-top"><span class="feature-icon"><?= icon($service[0]) ?></span><span class="card-number" aria-hidden="true"><?= sprintf('%02d',$i+1) ?></span></div><h3><?= e(service_text($service,1)) ?></h3><p><?= e(service_text($service,2)) ?></p></article>
<?php endforeach; ?>
</div></div></section>
