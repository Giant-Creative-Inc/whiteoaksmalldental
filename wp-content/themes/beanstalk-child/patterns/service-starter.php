<?php
/**
 * Title: Standard Service
 * Slug: beanstalk-child/service-starter
 * Categories: text
 * Post Types: service
 * Description: Approved treatment layout (Dental Cleaning). Replace the Lorem ipsum copy, hero image, pricing, FAQs and related services before publishing. Shared sections (reasons, coverage, reviews, clinics) are ready as-is.
 * Viewport Width: 1440
 *
 * @package BeanstalkChild
 */

// Keep site URLs current when the theme moves from Local to staging/production.
$service_site_url = untrailingslashit( esc_url( home_url( '/' ) ) );
$service_content  = <<<'SERVICE_BLOCKS'
<!-- wp:columns {"verticalAlignment":"center","className":"invisalign-hero","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|24","left":"var:preset|spacing|48"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center invisalign-hero"><!-- wp:column {"verticalAlignment":"center","width":"53.4%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:53.4%"><!-- wp:beanstalk/breadcrumbs /-->

<!-- wp:heading {"level":1,"textColor":"primary-shade-600","fontSize":"hero-heading"} -->
<h1 class="wp-block-heading has-primary-shade-600-color has-text-color has-hero-heading-font-size">Lorem ipsum dolor sit amet</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"primary-shade-600","fontSize":"hero-lead"} -->
<p class="has-primary-shade-600-color has-text-color has-hero-lead-font-size">Consectetur adipiscing elit sed do eiusmod tempor incididunt.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book Appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"46.6%","className":"invisalign-hero__media"} -->
<div class="wp-block-column invisalign-hero__media" style="flex-basis:46.6%"><!-- wp:image {"id":1294,"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/dental-cleaning.jpg" alt="Dental hygienist cleaning a smiling patient’s teeth" class="wp-image-1294" style="aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"full","className":"service-section service-overview","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull service-section service-overview"><!-- wp:group {"align":"wide","className":"service-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide service-section__inner"><!-- wp:group {"className":"service-overview__grid","layout":{"type":"default"}} -->
<div class="wp-block-group service-overview__grid"><!-- wp:group {"className":"service-overview__intro","layout":{"type":"default"}} -->
<div class="wp-block-group service-overview__intro"><!-- wp:group {"className":"service-section__header-main","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header-main"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">Ut labore</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"service-section__heading"} -->
<h2 class="wp-block-heading service-section__heading">Et dolore magna aliqua ut <em>enim</em> ad.</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"service-section__lead"} -->
<p class="service-section__lead">Minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-overview__card","layout":{"type":"default"}} -->
<div class="wp-block-group service-overview__card"><!-- wp:heading {"level":3,"className":"service-overview__card-heading"} -->
<h3 class="wp-block-heading service-overview__card-heading">Enim ad minim veniam quis nostrud:</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"service-list"} -->
<ul class="wp-block-list service-list"><!-- wp:list-item -->
<li>Exercitation ullamco laboris nisi ut aliquip ex ea</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Commodo consequat duis aute irure dolor</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>In reprehenderit in voluptate velit esse</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Lorem ipsum dolor sit amet consectetur adipiscing elit</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"service-overview__note"} -->
<p class="service-overview__note">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book an appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"service-section service-reasons","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull service-section service-reasons"><!-- wp:group {"align":"wide","className":"service-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide service-section__inner"><!-- wp:heading {"className":"service-section__heading service-reasons__heading"} -->
<h2 class="wp-block-heading service-section__heading service-reasons__heading">Why patients <em>choose</em> White Oaks Dental.</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"service-reasons__list","layout":{"type":"default"}} -->
<div class="wp-block-group service-reasons__list"><!-- wp:group {"className":"service-reasons__item","layout":{"type":"default"}} -->
<div class="wp-block-group service-reasons__item"><!-- wp:image {"id":182,"sizeSlug":"full","linkDestination":"none","className":"service-reasons__icon"} -->
<figure class="wp-block-image size-full service-reasons__icon"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/Direct-insurance-billing-icon.svg" alt="" class="wp-image-182"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"service-reasons__title"} -->
<h3 class="wp-block-heading service-reasons__title">Direct insurance billing</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-reasons__copy"} -->
<p class="service-reasons__copy">We bill eligible claims straight to your insurer, so there's less paperwork for you.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-reasons__item","layout":{"type":"default"}} -->
<div class="wp-block-group service-reasons__item"><!-- wp:image {"id":181,"sizeSlug":"full","linkDestination":"none","className":"service-reasons__icon"} -->
<figure class="wp-block-image size-full service-reasons__icon"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/Flexible-payment-options-icon.svg" alt="" class="wp-image-181"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"service-reasons__title"} -->
<h3 class="wp-block-heading service-reasons__title">Flexible payment options</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-reasons__copy"} -->
<p class="service-reasons__copy">Payment plans help you move forward while keeping your monthly budget manageable.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-reasons__item","layout":{"type":"default"}} -->
<div class="wp-block-group service-reasons__item"><!-- wp:image {"id":180,"sizeSlug":"full","linkDestination":"none","className":"service-reasons__icon"} -->
<figure class="wp-block-image size-full service-reasons__icon"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/Transparent-fee-information-icon.svg" alt="" class="wp-image-180"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"service-reasons__title"} -->
<h3 class="wp-block-heading service-reasons__title">Transparent fees</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-reasons__copy"} -->
<p class="service-reasons__copy">You get a clear, itemized estimate before any treatment begins.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-reasons__item","layout":{"type":"default"}} -->
<div class="wp-block-group service-reasons__item"><!-- wp:image {"id":179,"sizeSlug":"full","linkDestination":"none","className":"service-reasons__icon"} -->
<figure class="wp-block-image size-full service-reasons__icon"><img src="https://whiteoaksmalldental.local/wp-content/uploads/2026/08/Dentist-guided-care-icon.svg" alt="" class="wp-image-179"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"service-reasons__title"} -->
<h3 class="wp-block-heading service-reasons__title">Comfort-focused care</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-reasons__copy"} -->
<p class="service-reasons__copy">We explain each step and offer sedation if you'd like extra comfort.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"service-section service-process","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull service-section service-process"><!-- wp:group {"align":"wide","className":"service-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide service-section__inner"><!-- wp:group {"className":"service-section__header","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header"><!-- wp:group {"className":"service-section__header-main","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header-main"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">How it works</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"service-section__heading"} -->
<h2 class="wp-block-heading service-section__heading">Exercitation ullamco laboris <em>nisi</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-process__aside","layout":{"type":"default"}} -->
<div class="wp-block-group service-process__aside"><!-- wp:paragraph {"className":"service-section__lead"} -->
<p class="service-section__lead">Ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text service-process__link"} -->
<div class="wp-block-button is-style-text service-process__link"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book your consultation ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-process__steps","layout":{"type":"default"}} -->
<div class="wp-block-group service-process__steps"><!-- wp:group {"className":"service-process__step","layout":{"type":"default"}} -->
<div class="wp-block-group service-process__step"><!-- wp:paragraph {"className":"service-process__number"} -->
<p class="service-process__number">01</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-process__label"} -->
<p class="service-process__label">Sit</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-process__title"} -->
<h3 class="wp-block-heading service-process__title">Amet consectetur adipiscing elit.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-process__copy"} -->
<p class="service-process__copy">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-process__step","layout":{"type":"default"}} -->
<div class="wp-block-group service-process__step"><!-- wp:paragraph {"className":"service-process__number"} -->
<p class="service-process__number">02</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-process__label"} -->
<p class="service-process__label">Quis</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-process__title"} -->
<h3 class="wp-block-heading service-process__title">Nostrud exercitation ullamco laboris nisi ut.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-process__copy"} -->
<p class="service-process__copy">Aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-process__step","layout":{"type":"default"}} -->
<div class="wp-block-group service-process__step"><!-- wp:paragraph {"className":"service-process__number"} -->
<p class="service-process__number">03</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-process__label"} -->
<p class="service-process__label">Lorem</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-process__title"} -->
<h3 class="wp-block-heading service-process__title">Ipsum dolor sit amet consectetur.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-process__copy"} -->
<p class="service-process__copy">Adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-process__step","layout":{"type":"default"}} -->
<div class="wp-block-group service-process__step"><!-- wp:paragraph {"className":"service-process__number"} -->
<p class="service-process__number">04</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-process__label"} -->
<p class="service-process__label">Minim veniam quis</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-process__title"} -->
<h3 class="wp-block-heading service-process__title">Nostrud exercitation ullamco laboris nisi.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-process__copy"} -->
<p class="service-process__copy">Ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"service-section service-pricing","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull service-section service-pricing"><!-- wp:group {"align":"wide","className":"service-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide service-section__inner"><!-- wp:group {"className":"service-section__header","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header"><!-- wp:group {"className":"service-section__header-main","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header-main"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">Sit amet consectetur adipiscing elit</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"service-section__heading"} -->
<h2 class="wp-block-heading service-section__heading">Sed do,<br><em>eiusmod tempor.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"service-section__lead"} -->
<p class="service-section__lead">Incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-pricing__cards","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__cards"><!-- wp:group {"className":"service-pricing__card","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__card"><!-- wp:group {"className":"service-pricing__top","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__top"><!-- wp:paragraph {"className":"service-pricing__number"} -->
<p class="service-pricing__number">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-pricing__title"} -->
<h3 class="wp-block-heading service-pricing__title">Elit sed</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-pricing__summary"} -->
<p class="service-pricing__summary">Do eiusmod tempor incididunt ut labore et dolore magna aliqua ut.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-pricing__price","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__price"><!-- wp:paragraph {"className":"service-pricing__from"} -->
<p class="service-pricing__from">From</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-pricing__amount"} -->
<p class="service-pricing__amount">$215 <span>/visit</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"service-list service-list\u002d\u002dstrong"} -->
<ul class="wp-block-list service-list service-list--strong"><!-- wp:list-item -->
<li>Enim ad minim</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Veniam quis nostrud exercitation</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Ullamco laboris nisi ut aliquip</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book an appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-pricing__card service-pricing__card\u002d\u002dfeatured","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__card service-pricing__card--featured"><!-- wp:paragraph {"className":"service-pricing__tab"} -->
<p class="service-pricing__tab">Recommended</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"service-pricing__top","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__top"><!-- wp:paragraph {"className":"service-pricing__number"} -->
<p class="service-pricing__number">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-pricing__title"} -->
<h3 class="wp-block-heading service-pricing__title">Ex ea commodo</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-pricing__summary"} -->
<p class="service-pricing__summary">Consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-pricing__price","layout":{"type":"default"}} -->
<div class="wp-block-group service-pricing__price"><!-- wp:paragraph {"className":"service-pricing__from"} -->
<p class="service-pricing__from">From</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-pricing__amount"} -->
<p class="service-pricing__amount">$355 <span>/visit</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"service-list service-list\u002d\u002dinverse"} -->
<ul class="wp-block-list service-list service-list--inverse"><!-- wp:list-item -->
<li>Sit amet consectetur adipiscing elit sed</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Do eiusmod tempor incididunt ut</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Labore et dolore magna</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book an appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"service-section service-coverage","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull service-section service-coverage"><!-- wp:group {"align":"wide","className":"service-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide service-section__inner"><!-- wp:group {"className":"service-section__header","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header"><!-- wp:group {"className":"service-section__header-main","layout":{"type":"default"}} -->
<div class="wp-block-group service-section__header-main"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">Cost and coverage</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"service-section__heading"} -->
<h2 class="wp-block-heading service-section__heading">Use your coverage, <em>understand your costs.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"service-section__lead"} -->
<p class="service-section__lead">We offer direct billing for eligible dental insurance plans to make managing treatment costs easier. Our team will help you understand what's covered and explain any remaining costs before you move forward.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__panels","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__panels"><!-- wp:group {"className":"service-coverage__panel","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__panel"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">Direct billing</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-coverage__title"} -->
<h3 class="wp-block-heading service-coverage__title">Private dental insurance</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-coverage__copy"} -->
<p class="service-coverage__copy">We can submit eligible claims directly to your insurance provider, helping reduce paperwork and upfront costs. Our team will explain any remaining balance before treatment begins.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-coverage__bring"} -->
<p class="service-coverage__bring">What to bring</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"service-list service-list\u002d\u002dsoft"} -->
<ul class="wp-block-list service-list service-list--soft"><!-- wp:list-item -->
<li>Your insurance card or plan details</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>The policyholder's information, if different from your own</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__panel service-coverage__panel\u002d\u002dtinted","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__panel service-coverage__panel--tinted"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">CDCP</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-coverage__title"} -->
<h3 class="wp-block-heading service-coverage__title">Canadian Dental Care Plan</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"service-coverage__copy"} -->
<p class="service-coverage__copy">If you're covered by the Canadian Dental Care Plan, our team can help you understand your eligible benefits and any remaining treatment costs. We'll explain your coverage before moving forward.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-coverage__bring"} -->
<p class="service-coverage__bring">What to bring</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"service-list service-list\u002d\u002dsoft"} -->
<ul class="wp-block-list service-list service-list--soft"><!-- wp:list-item -->
<li>Your CDCP membership information</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>A piece of identification</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Your coverage start date</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__programs","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__programs"><!-- wp:group {"className":"service-coverage__programs-lead","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__programs-lead"><!-- wp:paragraph {"className":"service-section__eyebrow"} -->
<p class="service-section__eyebrow">Also accepted</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"service-coverage__programs-heading"} -->
<h3 class="wp-block-heading service-coverage__programs-heading">We also accept these government dental programs</h3>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primary"} -->
<div class="wp-block-button is-style-primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book Appointment ↗</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__program-list","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__program-list"><!-- wp:group {"className":"service-coverage__program","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__program"><!-- wp:paragraph {"className":"service-coverage__program-name"} -->
<p class="service-coverage__program-name">ODSP</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-coverage__program-copy"} -->
<p class="service-coverage__program-copy">Ontario Disability Support Program</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__program","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__program"><!-- wp:paragraph {"className":"service-coverage__program-name"} -->
<p class="service-coverage__program-name">Ontario Works</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-coverage__program-copy"} -->
<p class="service-coverage__program-copy">Ontario social assistance dental coverage</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__program","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__program"><!-- wp:paragraph {"className":"service-coverage__program-name"} -->
<p class="service-coverage__program-name">NIHB</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-coverage__program-copy"} -->
<p class="service-coverage__program-copy">Non-Insured Health Benefits for First Nations and Inuit</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-coverage__program","layout":{"type":"default"}} -->
<div class="wp-block-group service-coverage__program"><!-- wp:paragraph {"className":"service-coverage__program-name"} -->
<p class="service-coverage__program-name">Health Services Offices</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"service-coverage__program-copy"} -->
<p class="service-coverage__program-copy">Coverage through your local Health Services Office</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"home-faqs","backgroundColor":"experience-background","layout":{"type":"constrained"},"anchor":"dental-cleaning-faqs"} -->
<div class="wp-block-group alignfull home-faqs has-experience-background-background-color has-background" id="dental-cleaning-faqs"><!-- wp:group {"align":"wide","className":"home-faqs__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide home-faqs__inner"><!-- wp:group {"className":"home-faqs__intro","layout":{"type":"default"}} -->
<div class="wp-block-group home-faqs__intro"><!-- wp:paragraph {"className":"is-style-eyebrow home-faqs__eyebrow","textColor":"primary","fontSize":"b-6","fontFamily":"button"} -->
<p class="is-style-eyebrow home-faqs__eyebrow has-primary-color has-text-color has-button-font-family has-b-6-font-size"><strong>FAQ</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"home-faqs__heading","textColor":"primary-shade-600","fontSize":"h-2","fontFamily":"heading"} -->
<h2 class="wp-block-heading home-faqs__heading has-primary-shade-600-color has-text-color has-heading-font-family has-h-2-font-size">Aliqua ut,<br><em class="has-primary-color">enim ad.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"home-faqs__copy","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"body"} -->
<p class="home-faqs__copy has-primary-shade-600-color has-text-color has-body-font-family has-b-5-font-size">Minim veniam quis nostrud exercitation ullamco laboris nisi ut <a href="tel:+15196866200"><strong>(519) 686-6200</strong></a>aliquip.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"home-faqs__list","layout":{"type":"default"}} -->
<div class="wp-block-group home-faqs__list"><!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>01</em><span>Ex ea commodo consequat duis aute irure dolor in?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>02</em><span>Minim veniam quis nostrud exercitation ullamco laboris nisi?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>03</em><span>Sed do eiusmod tempor incididunt ut labore et?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>04</em><span>Reprehenderit in voluptate velit esse lorem ipsum?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>05</em><span>Nisi ut aliquip ex ea?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"home-faqs__item"} -->
<details class="wp-block-details home-faqs__item"><summary><em>06</em><span>Magna aliqua ut enim ad minim veniam quis nostrud exercitation?</span><strong aria-hidden="true">+</strong></summary><!-- wp:paragraph {"className":"home-faqs__answer","textColor":"primary-shade-600","fontSize":"b-5","fontFamily":"button"} -->
<p class="home-faqs__answer has-primary-shade-600-color has-text-color has-button-font-family has-b-5-font-size">Ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"location-reviews","backgroundColor":"experience-background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull location-reviews has-experience-background-background-color has-background"><!-- wp:group {"className":"location-reviews__inner","layout":{"type":"default"}} -->
<div class="wp-block-group location-reviews__inner"><!-- wp:group {"className":"location-reviews__header","layout":{"type":"default"}} -->
<div class="wp-block-group location-reviews__header"><!-- wp:group {"className":"location-reviews__heading-group","layout":{"type":"default"}} -->
<div class="wp-block-group location-reviews__heading-group"><!-- wp:paragraph {"className":"location-reviews__eyebrow is-style-eyebrow","textColor":"primary","fontSize":"b-5","fontFamily":"button"} -->
<p class="location-reviews__eyebrow is-style-eyebrow has-primary-color has-text-color has-button-font-family has-b-5-font-size"><strong>Patient stories</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"location-reviews__heading","textColor":"primary-shade-600","fontSize":"location-reviews-heading","fontFamily":"heading"} -->
<h2 class="wp-block-heading location-reviews__heading has-primary-shade-600-color has-text-color has-heading-font-family has-location-reviews-heading-font-size">Trusted by generations of <em>smiles.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"location-reviews__intro","textColor":"primary-shade-600","fontFamily":"body"} -->
<p class="location-reviews__intro has-primary-shade-600-color has-text-color has-body-font-family">Read what our patients say about the caring, comfortable dental experience they receive from a team that takes time to listen and support them.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"location-reviews__widget","layout":{"type":"default"}} -->
<div class="wp-block-group location-reviews__widget"><!-- wp:shortcode -->
[trustindex no-registration=google]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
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

<!-- wp:group {"align":"full","className":"is-style-section service-related-section related-services","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section service-related-section related-services"><!-- wp:group {"className":"is-style-container related-services__container","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-container related-services__container"><!-- wp:group {"className":"related-services__header","layout":{"type":"default"}} -->
<div class="wp-block-group related-services__header"><!-- wp:group {"className":"is-style-content-stack related-services__heading-stack","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-content-stack related-services__heading-stack"><!-- wp:paragraph {"className":"related-services__eyebrow","textColor":"primary"} -->
<p class="related-services__eyebrow has-primary-color has-text-color">Related services</p>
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

<!-- wp:query {"queryId":23,"query":{"perPage":3,"pages":0,"offset":0,"postType":"service","order":"asc","orderBy":"menu_order","inherit":false,"whiteOaksContext":"white-oaks/related-services"},"namespace":"white-oaks/related-services","className":"related-services__query"} -->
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

<!-- wp:cover {"url":"https://whiteoaksmalldental.local/wp-content/uploads/2026/12/service-cta-sky.jpg","id":1305,"dimRatio":0,"isUserOverlayColor":true,"lock":{"move":false,"remove":false},"align":"full","className":"is-style-content-height footer-cta","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-style-content-height footer-cta"><img class="wp-block-cover__image-background wp-image-1305" alt="" src="https://whiteoaksmalldental.local/wp-content/uploads/2026/12/service-cta-sky.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"footer-cta__content is-layout-flex wp-block-group-is-layout-flex","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group footer-cta__content is-layout-flex wp-block-group-is-layout-flex"><!-- wp:heading {"className":"footer-cta__heading","textColor":"primary-shade-600","fontSize":"hero-heading","fontFamily":"heading"} -->
<h2 class="wp-block-heading footer-cta__heading has-primary-shade-600-color has-text-color has-heading-font-family has-hero-heading-font-size">Tempor incididunt ut labore et dolore magna?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"footer-cta__copy","textColor":"primary-shade-600","fontSize":"emergency-copy","fontFamily":"body"} -->
<p class="footer-cta__copy has-primary-shade-600-color has-text-color has-body-font-family has-emergency-copy-font-size">Book a consultation to discuss your goals, learn whether a dental cleaning may be right for you, and understand your next steps.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"footer-cta__buttons is-layout-flex wp-block-buttons-is-layout-flex","layout":{"type":"flex","justifyContent":"left","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-buttons footer-cta__buttons is-layout-flex wp-block-buttons-is-layout-flex"><!-- wp:button {"className":"is-style-primary footer-cta__primary"} -->
<div class="wp-block-button is-style-primary footer-cta__primary"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Book Appointment ↗</a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"button-text","className":"is-style-text footer-cta__phone"} -->
<div class="wp-block-button is-style-text footer-cta__phone"><a class="wp-block-button__link has-button-text-color has-text-color wp-element-button" href="tel:+15196866200">Call (519) 686-6200 ↓</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
SERVICE_BLOCKS;

echo str_replace(
	array( 'https://whiteoaksmalldental.local', 'https:\/\/whiteoaksmalldental.local' ),
	array( $service_site_url, str_replace( '/', '\/', $service_site_url ) ),
	$service_content
);
