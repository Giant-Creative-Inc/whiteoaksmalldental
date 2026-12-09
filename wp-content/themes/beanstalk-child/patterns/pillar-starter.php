<?php
/**
 * Title: Category Page
 * Slug: beanstalk-child/pillar-starter
 * Categories: text
 * Post Types: service
 * Description: Approved category (pillar) layout. Use for top-level services only. Replace the Lorem ipsum copy, hero and photo strip images, related-care tabs and FAQs. The services grid and Explore our care list fill automatically.
 * Viewport Width: 1440
 *
 * @package BeanstalkChild
 */

// Keep site URLs current when the theme moves from Local to staging/production.
$pillar_site_url = untrailingslashit( esc_url( home_url( '/' ) ) );
$pillar_content  = <<<'PILLAR_BLOCKS'
<!-- wp:group {"align":"full","className":"is-style-section service-pillar-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section service-pillar-hero"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/12/pillar-hero-oak-mark.svg","id":1307,"dimRatio":0,"isUserOverlayColor":true,"align":"full","className":"service-pillar-hero__cover","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull service-pillar-hero__cover"><img class="wp-block-cover__image-background wp-image-1307" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/pillar-hero-oak-mark.svg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"is-style-container service-pillar-hero__container","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container service-pillar-hero__container"><!-- wp:beanstalk/breadcrumbs /-->

<!-- wp:group {"className":"is-style-content-stack service-pillar-hero__copy","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack service-pillar-hero__copy"><!-- wp:heading {"level":1,"className":"service-pillar-hero__heading","textColor":"white"} -->
<h1 class="wp-block-heading service-pillar-hero__heading has-white-color has-text-color">Amet consectetur adipiscing elit</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section comfortable-care","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section comfortable-care"><!-- wp:group {"className":"is-style-container comfortable-care__container","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container comfortable-care__container"><!-- wp:group {"className":"is-style-content-stack comfortable-care__copy","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack comfortable-care__copy"><!-- wp:heading {"className":"comfortable-care__heading"} -->
<h2 class="wp-block-heading comfortable-care__heading">Sed do eiusmod <em>tempor incididunt ut labore et.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"comfortable-care__description"} -->
<p class="comfortable-care__description">Dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"comfortable-care__viewport","layout":{"type":"default"}} -->
<div class="wp-block-group comfortable-care__viewport"><!-- wp:group {"className":"comfortable-care__track","layout":{"type":"default"}} -->
<div class="wp-block-group comfortable-care__track">
<!-- wp:image {"id":1298,"sizeSlug":"large","linkDestination":"none","className":"comfortable-care__image"} -->
<figure class="wp-block-image size-large comfortable-care__image"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/sedation-dentistry-1024x683.jpg" alt="A relaxed boy receiving nitrous oxide sedation in a dental chair" class="wp-image-1298"/></figure>
<!-- /wp:image -->

<!-- wp:image {"id":1297,"sizeSlug":"large","linkDestination":"none","className":"comfortable-care__image"} -->
<figure class="wp-block-image size-large comfortable-care__image"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/pediatric-dentistry-1024x540.jpg" alt="A smiling young girl sitting in a dental chair" class="wp-image-1297"/></figure>
<!-- /wp:image -->

<!-- wp:image {"id":1296,"sizeSlug":"large","linkDestination":"none","className":"comfortable-care__image"} -->
<figure class="wp-block-image size-large comfortable-care__image"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/night-guard-1024x683.jpg" alt="A clear custom night guard being placed into its blue storage case" class="wp-image-1296"/></figure>
<!-- /wp:image -->

<!-- wp:image {"id":1295,"sizeSlug":"large","linkDestination":"none","className":"comfortable-care__image"} -->
<figure class="wp-block-image size-large comfortable-care__image"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/dental-scaling-1024x683.jpg" alt="A smiling patient wearing protective glasses during dental scaling" class="wp-image-1295"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-container comfortable-care__container","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container comfortable-care__container"><!-- wp:buttons {"className":"is-style-actions comfortable-care__actions"} -->
<div class="wp-block-buttons is-style-actions comfortable-care__actions"><!-- wp:button {"className":"is-style-text comfortable-care__pause"} -->
<div class="wp-block-button is-style-text comfortable-care__pause"><a class="wp-block-button__link wp-element-button">Adipiscing elit</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section pillar-services","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section pillar-services"><!-- wp:group {"className":"is-style-container pillar-services__container","style":{"spacing":{"padding":{"left":"var(--wp--custom--layout--gutter)","right":"var(--wp--custom--layout--gutter)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container pillar-services__container" style="padding-right:var(--wp--custom--layout--gutter);padding-left:var(--wp--custom--layout--gutter)"><!-- wp:group {"className":"pillar-services__header","layout":{"type":"default"}} -->
<div class="wp-block-group pillar-services__header"><!-- wp:group {"className":"is-style-content-stack pillar-services__heading-stack","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack pillar-services__heading-stack"><!-- wp:paragraph {"className":"pillar-services__eyebrow"} -->
<p class="pillar-services__eyebrow">Our services</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"pillar-services__heading"} -->
<h2 class="wp-block-heading pillar-services__heading">General &amp; Family Dentistry <em>Services.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"is-style-actions pillar-services__appointment"} -->
<div class="wp-block-buttons is-style-actions pillar-services__appointment"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book Appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":21,"query":{"perPage":12,"pages":0,"offset":0,"postType":"service","order":"asc","orderBy":"menu_order","inherit":false,"whiteOaksContext":"white-oaks/pillar-services"},"namespace":"white-oaks/pillar-services","className":"pillar-services__query"} -->
<div class="wp-block-query pillar-services__query"><!-- wp:post-template {"className":"pillar-services__grid","layout":{"type":"default"}} -->
<!-- wp:group {"className":"pillar-services__card","layout":{"type":"default"}} -->
<div class="wp-block-group pillar-services__card"><!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large","className":"pillar-services__image"} /-->

<!-- wp:group {"className":"pillar-services__content","layout":{"type":"default"}} -->
<div class="wp-block-group pillar-services__content"><!-- wp:post-title {"level":3,"className":"pillar-services__title"} /-->

<!-- wp:post-excerpt {"className":"pillar-services__copy"} /-->

<!-- wp:group {"className":"pillar-services__action","layout":{"type":"default"}} -->
<div class="wp-block-group pillar-services__action"><!-- wp:read-more {"content":"Explore now","style":{"typography":{"textTransform":"uppercase","fontWeight":"700","letterSpacing":"1.44px"}},"textColor":"primary","fontSize":"b-5","fontFamily":"button"} /-->

<!-- wp:image {"id":1306,"width":"24px","height":"24px","sizeSlug":"full","linkDestination":"none","className":"pillar-services__arrow"} -->
<figure class="wp-block-image size-full is-resized pillar-services__arrow"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/explore-arrow.svg" alt="" class="wp-image-1306" style="width:24px;height:24px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section pillar-related-services","backgroundColor":"experience-background","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section pillar-related-services has-experience-background-background-color has-background"><!-- wp:group {"className":"is-style-container pillar-related-services__container","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container pillar-related-services__container"><!-- wp:columns {"className":"pillar-related-services__intro"} -->
<div class="wp-block-columns pillar-related-services__intro"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-content-stack pillar-related-services__heading-stack","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack pillar-related-services__heading-stack"><!-- wp:paragraph {"className":"pillar-related-services__eyebrow","textColor":"primary"} -->
<p class="pillar-related-services__eyebrow has-primary-color has-text-color">Related services</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"pillar-related-services__heading"} -->
<h2 class="wp-block-heading pillar-related-services__heading">Sed do eiusmod <em>tempor</em> incididunt ut labore.</h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"pillar-related-services__description"} -->
<p class="pillar-related-services__description">Et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:tabs -->
<div class="wp-block-tabs"><!-- wp:tab-list -->
<div class="wp-block-tab-list" role="tablist"><button type="button" role="tab">Aliquip ex</button><button type="button" role="tab">Ea commodo consequat</button><button type="button" role="tab">Duis aute</button></div>
<!-- /wp:tab-list -->

<!-- wp:tab-panels -->
<div class="wp-block-tab-panels">
<!-- wp:tab-panel {"label":"Lorem ipsum"} -->
<section class="wp-block-tab-panel" role="tabpanel" tabindex="0"><!-- wp:columns {"className":"pillar-related-services__panel-layout"} -->
<div class="wp-block-columns pillar-related-services__panel-layout"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-content-stack pillar-related-services__panel-copy","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack pillar-related-services__panel-copy"><!-- wp:heading {"level":3,"className":"pillar-related-services__panel-title"} -->
<h3 class="wp-block-heading pillar-related-services__panel-title">Irure dolor in</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"pillar-related-services__panel-description"} -->
<p class="pillar-related-services__panel-description">Reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"is-style-actions pillar-related-services__actions"} -->
<div class="wp-block-buttons is-style-actions pillar-related-services__actions"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="/services/cosmetic-dentistry/zoom-whitening/">Exercitation ullamco laboris</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":1299,"sizeSlug":"large","linkDestination":"none","className":"pillar-related-services__image"} -->
<figure class="wp-block-image size-large pillar-related-services__image"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/zoom-whitening-1024x520.jpg" alt="A woman smiling during a professional teeth whitening treatment with a blue light" class="wp-image-1299"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":"Dolor sit amet"} -->
<section class="wp-block-tab-panel" role="tabpanel" tabindex="0"><!-- wp:columns {"className":"pillar-related-services__panel-layout"} -->
<div class="wp-block-columns pillar-related-services__panel-layout"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-content-stack pillar-related-services__panel-copy","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack pillar-related-services__panel-copy"><!-- wp:heading {"level":3,"className":"pillar-related-services__panel-title"} -->
<h3 class="wp-block-heading pillar-related-services__panel-title">Nisi ut aliquip</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"pillar-related-services__panel-description"} -->
<p class="pillar-related-services__panel-description">Ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"is-style-actions pillar-related-services__actions"} -->
<div class="wp-block-buttons is-style-actions pillar-related-services__actions"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="/services/emergency-and-surgical-dentistry/same-day-care/">Tempor incididunt ut labore</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":1300,"sizeSlug":"large","linkDestination":"none","className":"pillar-related-services__image"} -->
<figure class="wp-block-image size-large pillar-related-services__image"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/same-day-dental-care-1024x540.jpg" alt="A smiling patient talking with her dentist in a treatment room" class="wp-image-1300"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":"Consectetur elit"} -->
<section class="wp-block-tab-panel" role="tabpanel" tabindex="0"><!-- wp:columns {"className":"pillar-related-services__panel-layout"} -->
<div class="wp-block-columns pillar-related-services__panel-layout"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-content-stack pillar-related-services__panel-copy","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack pillar-related-services__panel-copy"><!-- wp:heading {"level":3,"className":"pillar-related-services__panel-title"} -->
<h3 class="wp-block-heading pillar-related-services__panel-title">Et dolore magna</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"pillar-related-services__panel-description"} -->
<p class="pillar-related-services__panel-description">Aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"is-style-actions pillar-related-services__actions"} -->
<div class="wp-block-buttons is-style-actions pillar-related-services__actions"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="/services/emergency-and-surgical-dentistry/wisdom-teeth-removal/">Commodo consequat duis aute</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="/services/emergency-and-surgical-dentistry/surgical-extractions/">Irure dolor in</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":1301,"sizeSlug":"large","linkDestination":"none","className":"pillar-related-services__image pillar-related-services__image--xray"} -->
<figure class="wp-block-image size-large pillar-related-services__image pillar-related-services__image--xray"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/wisdom-teeth-x-ray-1024x525.jpg" alt="A panoramic dental x-ray highlighting an impacted wisdom tooth" class="wp-image-1301"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:tab-panel -->
</div>
<!-- /wp:tab-panels --></div>
<!-- /wp:tabs --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"meet-dentists","layout":{"type":"constrained","justifyContent":"center"}} -->
<div class="wp-block-group alignfull meet-dentists"><!-- wp:group {"align":"wide","className":"meet-dentists__header","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide meet-dentists__header"><!-- wp:group {"className":"meet-dentists__heading-group","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__heading-group"><!-- wp:paragraph {"className":"is-style-eyebrow meet-dentists__eyebrow","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow meet-dentists__eyebrow has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>Meet our team</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"meet-dentists__title","textColor":"primary-shade-600","fontSize":"team-heading","fontFamily":"heading"} -->
<h2 class="wp-block-heading meet-dentists__title has-primary-shade-600-color has-text-color has-heading-font-family has-team-heading-font-size">Meet Our Dentists.</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"meet-dentists__intro","textColor":"primary-shade-600","fontSize":"b-3","fontFamily":"body"} -->
<p class="meet-dentists__intro has-primary-shade-600-color has-text-color has-body-font-family has-b-3-font-size">Get to know our experienced dental team dedicated to helping patients feel comfortable, informed, and confident in their care.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"meet-dentists__grid","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide meet-dentists__grid"><!-- wp:group {"className":"meet-dentists__card","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-lalit-kapoor-1-1.jpg","id":92,"dimRatio":0,"isUserOverlayColor":true,"sizeSlug":"full","className":"meet-dentists__media","layout":{"type":"default"}} -->
<div class="wp-block-cover meet-dentists__media"><img class="wp-block-cover__image-background wp-image-92 size-full" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-lalit-kapoor-1-1.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"meet-dentists__number","textColor":"primary-tint-600","fontSize":"h-6","fontFamily":"heading"} -->
<p class="meet-dentists__number has-primary-tint-600-color has-text-color has-heading-font-family has-h-6-font-size"><em>01</em></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"meet-dentists__card-content","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card-content"><!-- wp:paragraph {"className":"is-style-eyebrow meet-dentists__role","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow meet-dentists__role has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>DDS</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"meet-dentists__name","textColor":"primary-shade-600","fontSize":"team-card-heading","fontFamily":"heading"} -->
<h3 class="wp-block-heading meet-dentists__name has-primary-shade-600-color has-text-color has-heading-font-family has-team-card-heading-font-size">Dr. Lalit Kapoor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"meet-dentists__specialty","textColor":"primary-shade-600","fontSize":"b-6","fontFamily":"button"} -->
<p class="meet-dentists__specialty has-primary-shade-600-color has-text-color has-button-font-family has-b-6-font-size"><strong>Geriatric and pediatric care</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"meet-dentists__card meet-dentists__card\u002d\u002dstaggered","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card meet-dentists__card--staggered"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-anu-kapoor-1-1.jpg","id":97,"dimRatio":0,"isUserOverlayColor":true,"sizeSlug":"full","className":"meet-dentists__media","layout":{"type":"default"}} -->
<div class="wp-block-cover meet-dentists__media"><img class="wp-block-cover__image-background wp-image-97 size-full" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-anu-kapoor-1-1.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"meet-dentists__number","textColor":"primary-tint-600","fontSize":"h-6","fontFamily":"heading"} -->
<p class="meet-dentists__number has-primary-tint-600-color has-text-color has-heading-font-family has-h-6-font-size"><em>02</em></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"meet-dentists__card-content","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card-content"><!-- wp:paragraph {"className":"is-style-eyebrow meet-dentists__role","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow meet-dentists__role has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>DDS</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"meet-dentists__name","textColor":"primary-shade-600","fontSize":"team-card-heading","fontFamily":"heading"} -->
<h3 class="wp-block-heading meet-dentists__name has-primary-shade-600-color has-text-color has-heading-font-family has-team-card-heading-font-size">Dr. Anu Kapoor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"meet-dentists__specialty","textColor":"primary-shade-600","fontSize":"b-6","fontFamily":"button"} -->
<p class="meet-dentists__specialty has-primary-shade-600-color has-text-color has-button-font-family has-b-6-font-size"><strong>Family and general dentistry</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"meet-dentists__card","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-reetish-kapoor-1.jpg","id":90,"dimRatio":0,"isUserOverlayColor":true,"isDark":false,"sizeSlug":"full","className":"meet-dentists__media","layout":{"type":"default"}} -->
<div class="wp-block-cover is-light meet-dentists__media"><img class="wp-block-cover__image-background wp-image-90 size-full" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-reetish-kapoor-1.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"meet-dentists__number","textColor":"primary-tint-600","fontSize":"h-6","fontFamily":"heading"} -->
<p class="meet-dentists__number has-primary-tint-600-color has-text-color has-heading-font-family has-h-6-font-size"><em>03</em></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"meet-dentists__card-content","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card-content"><!-- wp:paragraph {"className":"is-style-eyebrow meet-dentists__role","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow meet-dentists__role has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>DDS</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"meet-dentists__name","textColor":"primary-shade-600","fontSize":"team-card-heading","fontFamily":"heading"} -->
<h3 class="wp-block-heading meet-dentists__name has-primary-shade-600-color has-text-color has-heading-font-family has-team-card-heading-font-size">Dr. Reetish Kapoor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"meet-dentists__specialty","textColor":"primary-shade-600","fontSize":"b-6","fontFamily":"button"} -->
<p class="meet-dentists__specialty has-primary-shade-600-color has-text-color has-button-font-family has-b-6-font-size"><strong>Surgical &amp; sedation dentistry, root canals, veneers, implants &amp; complex care</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"meet-dentists__card meet-dentists__card\u002d\u002dstaggered","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card meet-dentists__card--staggered"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-jack-bottner-1.jpg","id":88,"dimRatio":0,"isUserOverlayColor":true,"isDark":false,"sizeSlug":"full","className":"meet-dentists__media","layout":{"type":"default"}} -->
<div class="wp-block-cover is-light meet-dentists__media"><img class="wp-block-cover__image-background wp-image-88 size-full" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/dr-jack-bottner-1.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"meet-dentists__number","textColor":"primary-tint-600","fontSize":"h-6","fontFamily":"heading"} -->
<p class="meet-dentists__number has-primary-tint-600-color has-text-color has-heading-font-family has-h-6-font-size"><em>04</em></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"meet-dentists__card-content","layout":{"type":"default"}} -->
<div class="wp-block-group meet-dentists__card-content"><!-- wp:paragraph {"className":"is-style-eyebrow meet-dentists__role","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow meet-dentists__role has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>DDS</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"meet-dentists__name","textColor":"primary-shade-600","fontSize":"team-card-heading","fontFamily":"heading"} -->
<h3 class="wp-block-heading meet-dentists__name has-primary-shade-600-color has-text-color has-heading-font-family has-team-card-heading-font-size">Dr. Jack Bottner</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"meet-dentists__specialty","textColor":"primary-shade-600","fontSize":"b-6","fontFamily":"button"} -->
<p class="meet-dentists__specialty has-primary-shade-600-color has-text-color has-button-font-family has-b-6-font-size"><strong>Conservative, patient-focused care</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"meet-dentists__cta","layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-group alignwide meet-dentists__cta"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text meet-dentists__cta-button"} -->
<div class="wp-block-button is-style-text meet-dentists__cta-button"><a class="wp-block-button__link wp-element-button" href="https://whiteoaksmalldental.local/meet-our-doctors/"><span>Get to know our team</span><span aria-hidden="true">↗</span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"experience-section","layout":{"type":"default"},"anchor":"find-a-clinic"} -->
<div class="wp-block-group alignfull experience-section" id="find-a-clinic"><!-- wp:group {"align":"wide","className":"experience-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide experience-section__inner"><!-- wp:group {"className":"experience-section__header","layout":{"type":"default"}} -->
<div class="wp-block-group experience-section__header"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"experience-section__eyebrow"} -->
<p class="experience-section__eyebrow">Choose your experience</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"experience-section__title","fontSize":"experience-heading","fontFamily":"heading"} -->
<h2 class="wp-block-heading experience-section__title has-heading-font-family has-experience-heading-font-size">Find the clinic that's <em>right for you.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"experience-section__intro","fontSize":"b-3","fontFamily":"body"} -->
<p class="experience-section__intro has-body-font-family has-b-3-font-size">With two London clinics, you can choose the care and the setting that fit your needs.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"experience-section__cards","layout":{"type":"default"}} -->
<div class="wp-block-group experience-section__cards"><!-- wp:group {"className":"experience-card","layout":{"type":"default"}} -->
<div class="wp-block-group experience-card"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/08/White-Oaks-Mall.jpg","id":111,"dimRatio":0,"isUserOverlayColor":true,"isDark":false,"sizeSlug":"full","align":"full","className":"experience-card__media","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-light experience-card__media"><img class="wp-block-cover__image-background wp-image-111 size-full" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/White-Oaks-Mall.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"experience-card__status"} -->
<p class="experience-card__status">Accepting new patients</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"experience-card__content","layout":{"type":"default"}} -->
<div class="wp-block-group experience-card__content"><!-- wp:group {"className":"experience-card__topline","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group experience-card__topline"><!-- wp:paragraph {"className":"experience-card__eyebrow"} -->
<p class="experience-card__eyebrow">Your neighbourhood clinic</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"experience-card__number"} -->
<p class="experience-card__number">01</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"experience-card__title","fontSize":"experience-card-heading","fontFamily":"heading"} -->
<h3 class="wp-block-heading experience-card__title has-heading-font-family has-experience-card-heading-font-size">White Oaks Mall</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"experience-card__copy","fontSize":"experience-card-copy","fontFamily":"body"} -->
<p class="experience-card__copy has-body-font-family has-experience-card-copy-font-size">Complete family dental care in a warm, welcoming family practice, with convenient evening and Saturday appointments.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"experience-card__meta","layout":{"type":"default"}} -->
<div class="wp-block-group experience-card__meta"><!-- wp:paragraph {"fontSize":"b-6","fontFamily":"body"} -->
<p class="has-body-font-family has-b-6-font-size">1105 Wellington Rd<br>London, ON N6E 1V4</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"experience-card__meta-secondary","fontSize":"b-6","fontFamily":"body"} -->
<p class="experience-card__meta-secondary has-body-font-family has-b-6-font-size">Mon–Thu · 9–8 · Fri 8–3 · Sat 9–2<br>Fax: (519) 686-5031</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"experience-card__cta"} -->
<div class="wp-block-buttons experience-card__cta"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="/locations/white-oaks-mall/#view-hours"><span>Book at this clinic</span><span aria-hidden="true">↗</span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"experience-card experience-card\u002d\u002dwellness","layout":{"type":"default"}} -->
<div class="wp-block-group experience-card experience-card--wellness"><!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/08/Oaks-Dental-Wellness.jpg","id":110,"dimRatio":0,"isUserOverlayColor":true,"isDark":false,"sizeSlug":"full","align":"full","className":"experience-card__media","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-light experience-card__media"><img class="wp-block-cover__image-background wp-image-110 size-full" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/Oaks-Dental-Wellness.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"experience-card__status"} -->
<p class="experience-card__status">Opening 2026</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"experience-card__content","layout":{"type":"default"}} -->
<div class="wp-block-group experience-card__content"><!-- wp:group {"className":"experience-card__topline","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group experience-card__topline"><!-- wp:paragraph {"className":"experience-card__eyebrow"} -->
<p class="experience-card__eyebrow">A new standard of dental wellness</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"experience-card__number"} -->
<p class="experience-card__number">02</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"experience-card__title","fontSize":"experience-card-heading","fontFamily":"heading"} -->
<h3 class="wp-block-heading experience-card__title has-heading-font-family has-experience-card-heading-font-size">Oaks Dental Wellness</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"experience-card__copy","fontSize":"experience-card-copy","fontFamily":"body"} -->
<p class="experience-card__copy has-body-font-family has-experience-card-copy-font-size">A refined clinic created around privacy, unhurried appointments, and a deeply personal approach to lifelong oral health.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"experience-card__meta","layout":{"type":"default"}} -->
<div class="wp-block-group experience-card__meta"><!-- wp:paragraph {"fontSize":"b-6","fontFamily":"body"} -->
<p class="has-body-font-family has-b-6-font-size">London, Ontario<br>Location to be announced</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"experience-card__meta-secondary","fontSize":"b-6","fontFamily":"body"} -->
<p class="experience-card__meta-secondary has-body-font-family has-b-6-font-size">Founding patient<br>updates coming soon</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"experience-card__cta"} -->
<div class="wp-block-buttons experience-card__cta"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="/contact-us/"><span>Join the opening list</span><span aria-hidden="true">↗</span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"home-faqs","backgroundColor":"primary-tint-900","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull home-faqs has-primary-tint-900-background-color has-background"><!-- wp:group {"align":"wide","className":"home-faqs__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide home-faqs__inner"><!-- wp:group {"className":"home-faqs__intro","layout":{"type":"default"}} -->
<div class="wp-block-group home-faqs__intro"><!-- wp:paragraph {"className":"is-style-eyebrow home-faqs__eyebrow","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow home-faqs__eyebrow has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>FAQ</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"home-faqs__heading","textColor":"primary-shade-600","fontSize":"h-2","fontFamily":"heading"} -->
<h2 class="wp-block-heading home-faqs__heading has-primary-shade-600-color has-text-color has-heading-font-family has-h-2-font-size">Reprehenderit in,<br><em class="has-primary-color">voluptate velit.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"home-faqs__copy","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"body"} -->
<p class="home-faqs__copy has-primary-shade-600-color has-text-color has-body-font-family has-b-5-font-size">Esse lorem ipsum dolor sit amet consectetur adipiscing elit <a href="tel:+15196866200"><strong>(519) 686-6200</strong></a>sed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"home-faqs__list","layout":{"type":"default"}} -->
<div class="wp-block-group home-faqs__list"><!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>01</em><span>Do eiusmod tempor incididunt ut labore et dolore?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco <a href="/services/general-and-family-dentistry/dental-cleaning/">laboris nisi ut</a>aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>02</em><span>Ipsum dolor sit amet consectetur adipiscing elit sed do?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim <a href="/services/general-and-family-dentistry/dental-scaling/">ad</a> minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>03</em><span>Duis aute irure dolor in reprehenderit in voluptate velit esse?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>04</em><span>Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Irure dolor in reprehenderit in <a href="/services/general-and-family-dentistry/pediatric-dentistry/">voluptate velit</a> esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>05</em><span>Magna aliqua ut enim ad minim?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit <a href="/services/restorative-and-implant-dentistry/tooth-filling/">in</a>voluptate velit esse lorem ipsum dolor sit amet consectetur.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>06</em><span>Adipiscing elit sed do eiusmod tempor incididunt?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud <a href="/services/general-and-family-dentistry/sedation-dentistry/">exercitation ullamco</a>laboris nisi ut aliquip ex ea commodo consequat.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section related-services","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section related-services"><!-- wp:group {"className":"is-style-container related-services__container","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container related-services__container"><!-- wp:group {"className":"related-services__header","layout":{"type":"default"}} -->
<div class="wp-block-group related-services__header"><!-- wp:group {"className":"is-style-content-stack related-services__heading-stack","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack related-services__heading-stack"><!-- wp:paragraph {"className":"related-services__eyebrow","textColor":"primary"} -->
<p class="related-services__eyebrow has-primary-color has-text-color">Additional services</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"related-services__heading","textColor":"primary-shade-600"} -->
<h2 class="wp-block-heading related-services__heading has-primary-shade-600-color has-text-color">Explore our <em class="has-primary-color">care.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"is-style-actions"} -->
<div class="wp-block-buttons is-style-actions"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book Appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":22,"query":{"perPage":3,"pages":0,"offset":0,"postType":"service","order":"asc","orderBy":"menu_order","inherit":false,"whiteOaksContext":"white-oaks/other-pillars"},"namespace":"white-oaks/other-pillars","className":"related-services__query"} -->
<div class="wp-block-query related-services__query"><!-- wp:post-template {"className":"related-services__grid","layout":{"type":"default"}} -->
<!-- wp:group {"className":"related-services__card","backgroundColor":"service-card-background","layout":{"type":"default"}} -->
<div class="wp-block-group related-services__card has-service-card-background-background-color has-background"><!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large","className":"related-services__media"} /-->

<!-- wp:group {"className":"related-services__content","layout":{"type":"default"}} -->
<div class="wp-block-group related-services__content"><!-- wp:post-title {"level":3,"textColor":"primary-shade-600","fontSize":"service-card-heading"} /-->

<!-- wp:post-excerpt {"textColor":"primary-shade-600","fontSize":"b-5"} /-->

<!-- wp:group {"className":"related-services__link","layout":{"type":"default"}} -->
<div class="wp-block-group related-services__link"><!-- wp:read-more {"content":"Explore now"} /-->

<!-- wp:image {"id":1306,"width":"24px","height":"24px","sizeSlug":"full","linkDestination":"none","className":"related-services__arrow"} -->
<figure class="wp-block-image size-full is-resized related-services__arrow"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/explore-arrow.svg" alt="" class="wp-image-1306" style="width:24px;height:24px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/12/service-cta-sky.jpg","id":1305,"dimRatio":0,"isUserOverlayColor":true,"align":"full","className":"is-style-content-height footer-cta","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-style-content-height footer-cta"><img class="wp-block-cover__image-background wp-image-1305" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/service-cta-sky.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"footer-cta__content is-layout-flex wp-block-group-is-layout-flex","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group footer-cta__content is-layout-flex wp-block-group-is-layout-flex"><!-- wp:heading {"className":"footer-cta__heading","textColor":"primary-shade-600","fontSize":"hero-heading","fontFamily":"heading"} -->
<h2 class="wp-block-heading footer-cta__heading has-primary-shade-600-color has-text-color has-heading-font-family has-hero-heading-font-size">Duis aute irure dolor in?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"footer-cta__copy","textColor":"primary-shade-600","fontSize":"emergency-copy","fontFamily":"body"} -->
<p class="footer-cta__copy has-primary-shade-600-color has-text-color has-body-font-family has-emergency-copy-font-size">Book a consultation to discuss your goals, learn whether General &amp; Family Dentistry may be right for you, and understand your next steps.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"footer-cta__buttons is-layout-flex wp-block-buttons-is-layout-flex","layout":{"type":"flex","justifyContent":"left","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-buttons footer-cta__buttons is-layout-flex wp-block-buttons-is-layout-flex"><!-- wp:button {"className":"is-style-primary footer-cta__primary"} -->
<div class="wp-block-button is-style-primary footer-cta__primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book Appointment ↗</a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"button-text","className":"is-style-text footer-cta__phone"} -->
<div class="wp-block-button is-style-text footer-cta__phone"><a class="wp-block-button__link has-button-text-color has-text-color wp-element-button" href="tel:+15196866200">Call (519) 686-6200 ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
PILLAR_BLOCKS;

echo str_replace(
	array( 'https://whiteoaksmalldental.local', 'https:\/\/whiteoaksmalldental.local' ),
	array( $pillar_site_url, str_replace( '/', '\/', $pillar_site_url ) ),
	$pillar_content
);
