<?php
/**
 * Template Name: Build4U About
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'about' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 4v16h16M8 15l3-4 3 2 5-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M7.2 3.5 4.8 5c-1.2.8-1.5 2.4-1 3.7 2.2 6.1 5.4 9.3 11.5 11.5 1.3.5 2.9.2 3.7-1l1.5-2.4c.3-.5.2-1.1-.3-1.4l-3.5-2c-.5-.3-1.1-.2-1.4.2l-1.2 1.5a12.2 12.2 0 0 1-5.4-5.4L9.2 8c.4-.4.5-.9.2-1.4l-2-3.5c-.3-.5-.9-.6-1.4-.3l1.2.7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     HERO: About Build4U — unique banner (centered, orbit of services)
     ========================================================================== -->
<section class="abt2-hero" aria-labelledby="abt2-title">
  <div class="container abt2-hero-inner">
    <span class="abt2-eyebrow reveal">About Build4U · by ASRSBot Technology</span>
    <h1 class="abt2-title reveal" id="abt2-title" style="--delay:60ms">Technology + Marketing +<br><span class="abt2-gradient">Business Growth.</span></h1>
    <p class="abt2-lead reveal" style="--delay:120ms">Build4U.in is owned by ASRSBot Technology. We combine technology and marketing under one roof — websites, WhatsApp Business Platform, search visibility, social presence and email marketing for Indian SMEs.</p>
    <div class="abt2-actions reveal" style="--delay:180ms">
      <a class="btn btn-primary" href="#stack-bento">Explore Our Solutions <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
    </div>

    <div class="abt2-orbit reveal" style="--delay:240ms" aria-label="Build4U · Website4U · WhatsApp4U · SEO4U · SMO4U · Marketing4U">
      <span class="abt2-orbit-core">Build4U</span>
      
      <span class="abt2-orbit-chip" style="--float:.35s"><svg aria-hidden="true"><use href="#i-web"/></svg>Website4U</span>
      <span class="abt2-orbit-chip" style="--float:.7s"><svg aria-hidden="true"><use href="#i-seo"/></svg>SEO4U</span>
      <span class="abt2-orbit-chip" style="--float:1.05s"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp4U</span>
      <span class="abt2-orbit-chip" style="--float:1.4s"><svg aria-hidden="true"><use href="#i-social"/></svg>SMO4U</span>
      <span class="abt2-orbit-chip" style="--float:1.75s"><svg aria-hidden="true"><use href="#i-mail"/></svg>Marketing4U</span>
    </div>
    <p class="abt2-illustration reveal" style="--delay:280ms"><strong>Connected Business Pipeline</strong><span>Leads · Automation · Sales Growth</span></p>

    <div class="abt2-contactbar reveal" style="--delay:320ms">
      <span><svg aria-hidden="true"><use href="#i-pin"/></svg>Kanpur, Uttar Pradesh</span>
      <a href="mailto:support@build4u.in"><svg aria-hidden="true"><use href="#i-mail"/></svg>support@build4u.in</a>
      <a href="https://wa.me/917007607191"><svg aria-hidden="true"><use href="#i-phone"/></svg>+91 70076 07191</a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION: Solutions built around business goals (#business-goals)
     ========================================================================== -->
<section class="w4u-section w4u-goals" id="business-goals" aria-labelledby="goals-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">Business Goals</span>
        <h2 class="section-title" id="goals-title">Solutions built around <span class="text-gradient">business goals</span></h2>
      </div>
      <p class="section-copy">Choose the outcome you want. We combine the right services to get there.</p>
    </header>

    <div class="w4u-goals-grid reveal" style="--delay:80ms">
      <article class="w4u-goal-card w4u-spot">
        <div class="w4u-goal-top">
          <span class="w4u-goal-ico"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
          <span class="w4u-goal-kicker">Goal 01</span>
        </div>
        <h3>Generate More Leads</h3>
        <ul class="w4u-goal-tags"><li>Website4U</li><li>SEO4U</li><li>WhatsApp4U</li></ul>
        <p>Get found in search, convert visitors on a fast website and continue the conversation instantly on WhatsApp.</p>
        <a class="w4u-goal-cta" href="/contact/?goal=generate-more-leads">Discuss this goal <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="w4u-goal-card w4u-spot">
        <div class="w4u-goal-top">
          <span class="w4u-goal-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
          <span class="w4u-goal-kicker">Goal 02</span>
        </div>
        <h3>Improve Customer Communication</h3>
        <ul class="w4u-goal-tags"><li>WhatsApp4U</li><li>Marketing4U</li></ul>
        <p>Reach customers on the channel they prefer, with timely updates and organised follow-up.</p>
        <a class="w4u-goal-cta" href="/contact/?goal=improve-customer-communication">Discuss this goal <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="w4u-goal-card w4u-spot">
        <div class="w4u-goal-top">
          <span class="w4u-goal-ico"><svg aria-hidden="true"><use href="#i-globe"/></svg></span>
          <span class="w4u-goal-kicker">Goal 03</span>
        </div>
        <h3>Build Online Presence</h3>
        <ul class="w4u-goal-tags"><li>Website4U</li><li>SEO4U</li><li>SMO4U</li></ul>
        <p>A credible website, visibility in search and a consistent social profile that reinforce each other.</p>
        <a class="w4u-goal-cta" href="/contact/?goal=build-online-presence">Discuss this goal <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="w4u-goal-card w4u-spot">
        <div class="w4u-goal-top">
          <span class="w4u-goal-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
          <span class="w4u-goal-kicker">Goal 04</span>
        </div>
        <h3>Grow B2B Sales</h3>
        <ul class="w4u-goal-tags"><li>Website4U</li><li>SMO4U</li><li>SEO4U</li><li>WhatsApp4U</li></ul>
        <p>A B2B website, LinkedIn-focused social presence, search visibility and quick WhatsApp follow-up for decision-makers.</p>
        <a class="w4u-goal-cta" href="/contact/?goal=grow-b2b-sales">Discuss this goal <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="w4u-goal-card w4u-spot">
        <div class="w4u-goal-top">
          <span class="w4u-goal-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
          <span class="w4u-goal-kicker">Goal 05</span>
        </div>
        <h3>Customer Retention</h3>
        <ul class="w4u-goal-tags"><li>WhatsApp4U</li><li>Marketing4U</li></ul>
        <p>Keep customers informed and engaged after the first sale, encouraging repeat orders.</p>
        <a class="w4u-goal-cta" href="/contact/?goal=customer-retention">Discuss this goal <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="w4u-goal-card w4u-goal-card--add w4u-spot">
        <div class="w4u-goal-top">
          <span class="w4u-goal-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
          <span class="w4u-goal-kicker">Goal 06</span>
        </div>
        <h3>Build Your Own Combination</h3>
        <ul class="w4u-goal-tags"><li>Website4U</li><li>WhatsApp4U</li><li>SEO4U</li><li>SMO4U</li><li>Marketing4U</li></ul>
        <p>Tell us the outcome your business needs. We will recommend the right combination of services and a practical plan to get there.</p>
        <a class="w4u-goal-cta" href="/contact/?goal=custom-combination">Build your own plan <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION: Industry solutions (#industry-solutions)
     ========================================================================== -->
<section class="w4u-section w4u-ind" id="industry-solutions" aria-labelledby="ind-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">Industry Solutions</span>
        <h2 class="section-title" id="ind-title">Industry <span class="text-gradient">solutions</span></h2>
      </div>
      <p class="section-copy">The challenges differ by sector. Pick your industry to see the services we would combine.</p>
    </header>

    <div class="w4u-ind-shell reveal" style="--delay:80ms">
      <div class="w4u-ind-rail" role="tablist" aria-label="Industries" aria-orientation="vertical">
      <button class="w4u-ind-tab is-active" type="button" role="tab" id="ind-tab-manufacturing" aria-controls="ind-panel-manufacturing" aria-selected="true" tabindex="0" data-ind="manufacturing">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-factory"/></svg></span>
        <span class="w4u-ind-name">Manufacturing</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-trading-and-distribution" aria-controls="ind-panel-trading-and-distribution" aria-selected="false" tabindex="-1" data-ind="trading-and-distribution">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
        <span class="w4u-ind-name">Trading & Distribution</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-export-and-import" aria-controls="ind-panel-export-and-import" aria-selected="false" tabindex="-1" data-ind="export-and-import">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-globe"/></svg></span>
        <span class="w4u-ind-name">Export & Import</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-professional-services" aria-controls="ind-panel-professional-services" aria-selected="false" tabindex="-1" data-ind="professional-services">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
        <span class="w4u-ind-name">Professional Services</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-retail" aria-controls="ind-panel-retail" aria-selected="false" tabindex="-1" data-ind="retail">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-pin"/></svg></span>
        <span class="w4u-ind-name">Retail</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-e-commerce" aria-controls="ind-panel-e-commerce" aria-selected="false" tabindex="-1" data-ind="e-commerce">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
        <span class="w4u-ind-name">E-commerce</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-real-estate" aria-controls="ind-panel-real-estate" aria-selected="false" tabindex="-1" data-ind="real-estate">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
        <span class="w4u-ind-name">Real Estate</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-education" aria-controls="ind-panel-education" aria-selected="false" tabindex="-1" data-ind="education">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-code"/></svg></span>
        <span class="w4u-ind-name">Education</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-healthcare" aria-controls="ind-panel-healthcare" aria-selected="false" tabindex="-1" data-ind="healthcare">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
        <span class="w4u-ind-name">Healthcare</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      <button class="w4u-ind-tab" type="button" role="tab" id="ind-tab-local-businesses" aria-controls="ind-panel-local-businesses" aria-selected="false" tabindex="-1" data-ind="local-businesses">
        <span class="w4u-ind-ico"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
        <span class="w4u-ind-name">Local Businesses</span>
        <span class="w4u-ind-arrow" aria-hidden="true"><svg><use href="#i-arrow-right"/></svg></span>
      </button>
      </div>

      <div class="w4u-ind-panels">
      <article class="w4u-ind-panel is-active" id="ind-panel-manufacturing" role="tabpanel" aria-labelledby="ind-tab-manufacturing">
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Manufacturing</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Buyers research suppliers online before making contact, but product capabilities are hard to find.</p>
            <ul class="w4u-ind-points">
              <li>Product catalogues sit in PDFs and spreadsheets, not on the site</li>
              <li>Technical specifications are not searchable by buyers</li>
              <li>Enquiries arrive without the details needed to quote</li>
              <li>Capacity and tolerance range are not stated anywhere public</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">A product-led website with capability pages, enquiry forms and WhatsApp follow-up.</p>
            <ul class="w4u-ind-points">
              <li>A searchable product and capability catalogue</li>
              <li>Structured enquiry forms that capture specifications</li>
              <li>WhatsApp follow-up on every new enquiry</li>
              <li>A capability page for each product family</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">Clearer product discovery and faster, better-qualified RFQs.</p>
            <ul class="w4u-ind-points">
              <li>Fewer back-and-forth questions before a quote</li>
              <li>Enquiries arrive with the details sales needs</li>
              <li>Buyers shortlist the right product family first</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/seo4u/">SEO4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=manufacturing">Talk to us about manufacturing <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-trading-and-distribution" role="tabpanel" aria-labelledby="ind-tab-trading-and-distribution" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Trading & Distribution</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Price and stock enquiries arrive across phone, email and chat, and some get missed.</p>
            <ul class="w4u-ind-points">
              <li>Dealers ask the same price and stock questions repeatedly</li>
              <li>No single record of which dealer asked what</li>
              <li>Response time slips when the team is on the road</li>
              <li>New dealers have no self-serve way to check availability</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">WhatsApp Business Platform with templates and routing, plus email updates for dealers.</p>
            <ul class="w4u-ind-points">
              <li>Template replies for price and stock questions</li>
              <li>Routing so each enquiry reaches the right desk</li>
              <li>A shared inbox the whole team can see</li>
              <li>Regular dealer updates sent by email</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">Faster responses and a shared view of enquiries.</p>
            <ul class="w4u-ind-points">
              <li>Fewer missed enquiries</li>
              <li>Less repeat work for the sales desk</li>
              <li>Dealers get answers without waiting for a callback</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li><li><a href="/services/marketing4u/">Marketing4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=trading-and-distribution">Talk to us about trading &amp; distribution <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-export-and-import" role="tabpanel" aria-labelledby="ind-tab-export-and-import" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Export & Import</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">International buyers need confidence in a supplier they have never met.</p>
            <ul class="w4u-ind-points">
              <li>Buyers compare several suppliers before replying</li>
              <li>Certifications and capacity are hard to verify from a website</li>
              <li>Time-zone gaps slow the first reply</li>
              <li>Product details are not shown in the buyer's units</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">A credible multi-market website, search visibility for target markets and a LinkedIn presence.</p>
            <ul class="w4u-ind-points">
              <li>Certification and capacity pages</li>
              <li>Market-specific landing pages</li>
              <li>A LinkedIn company presence</li>
              <li>Product details in the units buyers use</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">A stronger first impression with overseas buyers.</p>
            <ul class="w4u-ind-points">
              <li>More replies to first-contact enquiries</li>
              <li>Buyers arrive already informed</li>
              <li>Fewer basic questions before a sample request</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/seo4u/">SEO4U</a></li><li><a href="/services/smo4u/">SMO4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=export-and-import">Talk to us about export &amp; import <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-professional-services" role="tabpanel" aria-labelledby="ind-tab-professional-services" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Professional Services</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Expertise is hard to show, and prospects take time to decide.</p>
            <ul class="w4u-ind-points">
              <li>Prospects compare several firms before shortlisting</li>
              <li>Case evidence is scattered across emails and decks</li>
              <li>Follow-up stops after the first meeting</li>
              <li>The website reads like a brochure, not like the work</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">An authority-building website, helpful content and an email nurture sequence.</p>
            <ul class="w4u-ind-points">
              <li>Service pages that explain how the work is done</li>
              <li>Case studies and client evidence</li>
              <li>An email sequence that keeps the firm in mind</li>
              <li>Articles that answer the questions prospects ask</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">More trust before the first meeting and steady follow-up.</p>
            <ul class="w4u-ind-points">
              <li>Better-prepared first meetings</li>
              <li>Fewer prospects going quiet</li>
              <li>A clearer reason to choose one firm over another</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/seo4u/">SEO4U</a></li><li><a href="/services/marketing4u/">Marketing4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=professional-services">Talk to us about  Professional Services <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-retail" role="tabpanel" aria-labelledby="ind-tab-retail" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Retail</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Local shoppers compare options on their phone before visiting.</p>
            <ul class="w4u-ind-points">
              <li>Shoppers check opening hours, location and reviews first</li>
              <li>Competitors appear above you in local results</li>
              <li>Store information is inconsistent across listings</li>
              <li>Shoppers cannot see what is in stock before travelling</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">Local SEO, Google Business Profile optimisation and social content.</p>
            <ul class="w4u-ind-points">
              <li>Accurate opening hours and location everywhere</li>
              <li>Review and rating management</li>
              <li>Regular local social posts</li>
              <li>Product and offer posts that match the season</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">More visibility to nearby customers and easier contact.</p>
            <ul class="w4u-ind-points">
              <li>More walk-ins from local searches</li>
              <li>Fewer calls asking for basic information</li>
              <li>A store that looks current and open</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/seo4u/">SEO4U</a></li><li><a href="/services/smo4u/">SMO4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=retail">Talk to us about  Retail <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-e-commerce" role="tabpanel" aria-labelledby="ind-tab-e-commerce" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>E-commerce</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Traffic is costly and many shoppers buy once and never return.</p>
            <ul class="w4u-ind-points">
              <li>Cart abandonment is high on mobile</li>
              <li>Shoppers need reassurance before paying</li>
              <li>Repeat customers are not recognised on return</li>
              <li>Product pages do not answer sizing or delivery questions</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">A conversion-focused store, order updates on WhatsApp and retention emails.</p>
            <ul class="w4u-ind-points">
              <li>A checkout that works well on mobile</li>
              <li>Order and delivery updates on WhatsApp</li>
              <li>Post-purchase email sequences</li>
              <li>Product pages that answer the common questions</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">Better conversion and more repeat purchases.</p>
            <ul class="w4u-ind-points">
              <li>Fewer abandoned carts</li>
              <li>A higher share of returning customers</li>
              <li>Fewer support messages about order status</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li><li><a href="/services/marketing4u/">Marketing4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=e-commerce">Talk to us about e-commerce <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-real-estate" role="tabpanel" aria-labelledby="ind-tab-real-estate" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Real Estate</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Enquiries need fast follow-up before prospects move on.</p>
            <ul class="w4u-ind-points">
              <li>Prospects enquire on several projects at once</li>
              <li>Site-visit scheduling is done over phone calls</li>
              <li>Project details change faster than the website does</li>
              <li>Floor plans and brochures are hard to find</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">Project landing pages with instant WhatsApp enquiry and appointment reminders.</p>
            <ul class="w4u-ind-points">
              <li>A page per project with current details</li>
              <li>One-tap WhatsApp enquiry from every page</li>
              <li>Automated site-visit reminders</li>
              <li>Floor plans and brochures in one place</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">Quicker responses and more site visits scheduled.</p>
            <ul class="w4u-ind-points">
              <li>Fewer prospects lost to a slow reply</li>
              <li>Fewer missed appointments</li>
              <li>Sales can see which projects get attention</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li><li><a href="/services/smo4u/">SMO4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=real-estate">Talk to us about real estate <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-education" role="tabpanel" aria-labelledby="ind-tab-education" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Education</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Admissions depend on reaching parents and students at the right time.</p>
            <ul class="w4u-ind-points">
              <li>Parents compare several institutions before applying</li>
              <li>Key dates are missed in a busy admissions cycle</li>
              <li>Enquiries arrive from many channels at once</li>
              <li>Fee and eligibility details are hard to find</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">Programme pages, social presence and reminder messages for key dates.</p>
            <ul class="w4u-ind-points">
              <li>A page per programme with fees and dates</li>
              <li>A social presence parents actually follow</li>
              <li>Reminders before application and exam dates</li>
              <li>One place for eligibility and fee questions</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">More timely communication through the admissions cycle.</p>
            <ul class="w4u-ind-points">
              <li>Fewer missed deadlines</li>
              <li>More completed applications</li>
              <li>Fewer repeated calls to the admissions desk</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/smo4u/">SMO4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=education">Talk to us about education <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-healthcare" role="tabpanel" aria-labelledby="ind-tab-healthcare" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Healthcare</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Patients look for nearby, trustworthy providers and simple booking.</p>
            <ul class="w4u-ind-points">
              <li>Patients check reviews and timings before calling</li>
              <li>Appointment no-shows waste clinic time</li>
              <li>Patient data needs careful handling</li>
              <li>Departments and doctors are hard to find on the site</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">A clear clinic website, local SEO and appointment reminders, with care around patient data.</p>
            <ul class="w4u-ind-points">
              <li>Doctor, department and timing pages</li>
              <li>Local search visibility for the clinic</li>
              <li>Appointment reminders with consent handling</li>
              <li>A clear route to ask a question before booking</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">Easier discovery and fewer missed appointments.</p>
            <ul class="w4u-ind-points">
              <li>Fewer front-desk calls for timings</li>
              <li>Better use of appointment slots</li>
              <li>Patients arrive knowing where to go</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/seo4u/">SEO4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=healthcare">Talk to us about healthcare <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      <article class="w4u-ind-panel" id="ind-panel-local-businesses" role="tabpanel" aria-labelledby="ind-tab-local-businesses" hidden>
        <header class="w4u-ind-panel-head">
          <span class="w4u-ind-kicker">Industry Solutions</span>
          <h3>Local Businesses</h3>
        </header>
        <div class="w4u-ind-grid">
          <div class="w4u-ind-block">
            <span class="w4u-ind-label">Industry challenge</span>
            <p class="w4u-ind-lead">Customers search nearby but find competitors first.</p>
            <ul class="w4u-ind-points">
              <li>The business is missing from map and local results</li>
              <li>Opening hours and contact details are inconsistent</li>
              <li>Customers want to message, not call</li>
              <li>There is no page that says what the business does</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--solution">
            <span class="w4u-ind-label">Digital solution</span>
            <p class="w4u-ind-lead">A simple website, Google Business Profile optimisation and WhatsApp chat.</p>
            <ul class="w4u-ind-points">
              <li>A one-page site with services and timings</li>
              <li>An accurate, complete Google Business Profile</li>
              <li>WhatsApp chat for quick questions</li>
              <li>Consistent details across every listing</li>
            </ul>
          </div>
          <div class="w4u-ind-block w4u-ind-block--benefit">
            <span class="w4u-ind-label">Expected business benefit</span>
            <p class="w4u-ind-lead">Better local visibility and easier enquiries.</p>
            <ul class="w4u-ind-points">
              <li>More calls and messages from local searches</li>
              <li>Fewer basic questions taking up the day</li>
              <li>Customers can confirm details without calling</li>
            </ul>
          </div>
        </div>
        <div class="w4u-ind-services">
          <span class="w4u-ind-label">Relevant services</span>
          <ul class="w4u-ind-tags"><li><a href="/services/website4u/">Website4U</a></li><li><a href="/services/seo4u/">SEO4U</a></li><li><a href="/services/whatsapp4u/">WhatsApp4U</a></li></ul>
        </div>
        <footer class="w4u-ind-panel-foot">
          <a class="btn btn-primary w4u-ind-cta" href="/contact/?industry=local-businesses">Talk to us about local businesses <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </footer>
      </article>
      </div>

<noscript>
  <style>
    #main.b4u-final-content .w4u-ind-rail{display:none}
    #main.b4u-final-content .w4u-ind-shell{grid-template-columns:minmax(0,1fr)}
    #main.b4u-final-content .w4u-ind-panel[hidden]{display:flex!important}
  </style>
</noscript>

<script>
(function () {
  var shell = document.getElementById('industry-solutions');
  if (!shell) return;
  var tabs = Array.prototype.slice.call(shell.querySelectorAll('[data-ind]'));
  var panels = Array.prototype.slice.call(shell.querySelectorAll('.w4u-ind-panel'));
  if (!tabs.length || !panels.length) return;

  function show(slug, focus) {
    tabs.forEach(function (tab) {
      var on = tab.getAttribute('data-ind') === slug;
      tab.classList.toggle('is-active', on);
      tab.setAttribute('aria-selected', on ? 'true' : 'false');
      tab.tabIndex = on ? 0 : -1;
    });
    panels.forEach(function (panel) {
      var on = panel.id === 'ind-panel-' + slug;
      panel.classList.toggle('is-active', on);
      if (on) panel.removeAttribute('hidden');
      else panel.setAttribute('hidden', '');
    });
    if (focus) {
      var current = shell.querySelector('[data-ind="' + slug + '"]');
      if (current) current.focus({ preventScroll: true });
    }
  }

  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { show(tab.getAttribute('data-ind')); });
    tab.addEventListener('keydown', function (event) {
      var next = null;
      if (event.key === 'ArrowDown' || event.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
      else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
      else if (event.key === 'Home') next = tabs[0];
      else if (event.key === 'End') next = tabs[tabs.length - 1];
      if (next) {
        event.preventDefault();
        show(next.getAttribute('data-ind'), true);
      }
    });
  });
})();
</script>

</section>

<!-- ==========================================================================
     SECTION 01: Who we are (.w4u-split)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-craft.jpg' ) ); ?>" width="960" height="720" alt="A professional team working on connected website and marketing dashboards." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>One Digital Partner</strong><small>Website · WhatsApp · SEO · Social · Email</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · Who We Are</span>
      <h2 class="section-title" id="split-craft-title">One digital partner <span class="text-gradient">for your growth.</span></h2>
      <p class="section-copy">We build websites, set up WhatsApp Business Platform, improve search visibility, strengthen social presence and run email marketing — planned together, so your channels support each other instead of competing.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Websites Built Around Your Brand</strong><p>Your website keeps its own design, fonts and identity. Enquiry forms are built into your own theme, so visitors never leave the page.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Clean Code, Powerful Performance</strong><p>We develop lightweight, purpose-built solutions that focus on essential functionality, website performance, and long-term flexibility.</p></div>
      </div>
      <a class="btn btn-secondary" href="/contact/" style="margin-top:24px">Start a Conversation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: Six powerful services (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="stack-bento" aria-labelledby="bento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">02 · Our Professional Digital Services</span>
        <h2 class="section-title" id="bento-title">Six Powerful Services. <span class="text-gradient">One Connected Business System.</span></h2>
      </div>
      <p class="section-copy">From website development to WhatsApp, search, social and email, Build4U provides solutions that help businesses attract customers, manage enquiries and keep follow-up moving.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">01 · One Partner, Fewer Handoffs</span><span class="w4u-bento-pill">Connected</span>
          </div>
          <h3>One partner, fewer handoffs.</h3>
          <p>Website, WhatsApp, search, social and email planned together, so your channels support each other instead of competing.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Mobile-first websites</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:94%"></b></i><small>Fast, mobile-first pages that make enquiries easy.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Search visibility</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:96%"></b></i><small>Sustainable organic visibility and qualified search traffic.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Organised follow-up</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>WhatsApp and email follow-up without manual copying.</small></div></div><div class="w4u-bento-tags"><span>WhatsApp Business Platform</span><span>Plain-language reporting</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">02 · Professional Website Development</span>
          </div>
          <h3>Modern Websites Built for Better Business Growth.</h3>
          <p>Create professional, responsive, and SEO-friendly websites with advanced web development solutions designed to improve user experience and support customer enquiries.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Custom Website Development</span><strong>✓</strong></div><div><span>Professional websites built around your business requirements.</span><strong>✓</strong></div><div><span>SEO-Friendly &amp; Responsive Design</span><strong>✓</strong></div><div><span>Modern layouts optimized for different devices.</span><strong>✓</strong></div></div>
          <div class="w4u-bento-tags"><a href="/services/website4u/">Explore Website4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
            <span class="w4u-bento-kicker">03 · Search Engine Optimization</span>
          </div>
          <h3>Advanced SEO Strategies for Better Search Visibility.</h3>
          <p>Improve your website's organic search presence with professional SEO services, technical optimization, keyword research, and content strategies based on industry best practices.</p>
          <div class="w4u-bento-tags"><a href="/services/seo4u/">Explore SEO4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">04 · WhatsApp Business API</span>
          </div>
          <h3>Powerful WhatsApp Automation for Better Customer Engagement.</h3>
          <p>Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform.</p>
          <div class="w4u-bento-tags"><a href="/services/whatsapp4u/">Explore WhatsApp4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">05 · Social Media Optimization</span>
          </div>
          <h3>Professional Social Media Strategies for Stronger Branding.</h3>
          <p>Build a powerful social media presence with advanced profile optimization, engaging content strategies, and audience-focused social media solutions.</p>
          <div class="w4u-bento-tags"><a href="/services/smo4u/">Explore SMO4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-spot" style="grid-column:1 / -1">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">06 · Digital Marketing &amp; Automation</span>
          </div>
          <h3>Smarter Marketing Campaigns for Better Business Growth.</h3>
          <p>Reach relevant audiences, generate business enquiries, and improve customer engagement with professional digital marketing, lead generation, and marketing automation solutions.</p>
          <div class="w4u-bento-tags"><a href="/services/marketing4u/">Explore Marketing4U</a></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: How our services connect (.w4u-split--reverse)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · How Our Digital Solutions Work Together</span>
      <h2 class="section-title" id="split-scale-title">Discover, plan, build, <span class="text-gradient">optimise.</span></h2>
      <p class="section-copy">We start from your business, audience and growth objectives, then choose the solutions that move them — with agreed milestones and plain-language reporting.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Step 1: Website Enquiries</strong><p>Capture customer enquiries through professional website forms that match your existing design.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Step 2: WhatsApp Conversations</strong><p>Manage customer chats and supported WhatsApp Business Platform interactions through a shared workspace.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Step 3: Build &amp; Launch</strong><p>Design, develop, integrate, test and deploy the required solutions.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Step 4: Optimise &amp; Grow</strong><p>Measure results and continuously improve campaigns, content and conversion.</p></div>
      </div>
      <a class="btn btn-secondary" href="/services/marketing4u/" style="margin-top:24px">Explore Marketing4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-scale.jpg' ) ); ?>" width="960" height="720" alt="Developers reviewing a website on a large screen." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>One Ecosystem</strong><small>Website · WhatsApp · SEO · Social · Email</small></div>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ==========================================================================
     SECTION 04: Development standards (.w4u-standards)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">04 · Our Professional Development Standards</span>
        <h2 class="section-title section-title--light" id="standards-title">Built for Better Performance, Security, <span class="w4u-cyan-grad">and Business Ownership.</span></h2>
      </div>
      <p class="section-copy">We follow modern development principles and industry best practices to create professional digital solutions focused on transparency, flexibility, and long-term business value.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · Complete Business Ownership</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Your Accounts. Your Data. Your Control.</h3>
        <p class="w4u-std-summary">Your domain, hosting, website code, WhatsApp Business account and email tools remain under your ownership.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your domain and hosting remain under your ownership.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>WhatsApp Business account and email tools remain yours.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connected business platforms remain under your ownership.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · Flexible Development</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clean Code Without Vendor Lock-In.</h3>
        <p class="w4u-std-summary">We build maintainable solutions designed for future improvements, integrations, and developer handovers.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Maintainable code designed for future improvements.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Built for integrations and developer handovers.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>No vendor lock-in — clean code, open handover.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · Consent-Based Marketing</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Responsible Customer Communication.</h3>
        <p class="w4u-std-summary">We prioritize permission-based messaging, appropriate consent management, and responsible customer data handling.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Permission-based messaging only.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Appropriate consent management.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Responsible customer data handling.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">04 · Transparent Reporting</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clear Insights. Honest Performance Tracking.</h3>
        <p class="w4u-std-summary">Monitor relevant website, SEO, social and email performance indicators without unrealistic ranking or growth promises.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website, SEO, social and email indicators.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Honest performance tracking.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>No unrealistic ranking or growth promises.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">05 · Lightweight Custom Solutions</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Powerful Features Without Unnecessary Complexity.</h3>
        <p class="w4u-std-summary">We develop purpose-built integrations and plugins that focus on essential functionality and efficient performance.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Purpose-built integrations and plugins.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Focus on essential functionality.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Efficient performance, no unnecessary complexity.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">06 · Professional Documentation</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clear Handover. Better Long-Term Control.</h3>
        <p class="w4u-std-summary">We provide relevant technical documentation and implementation details to help your team manage and maintain connected systems.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Relevant technical documentation.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Implementation details for your team.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Manage and maintain connected systems long-term.</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 05: What you own (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="own-bento" aria-labelledby="own-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">05 · Your Business. Your Digital Assets.</span>
        <h2 class="section-title" id="own-title">Complete Ownership. <span class="text-gradient">Better Control. Long-Term Flexibility.</span></h2>
      </div>
      <p class="section-copy">Your website, customer information, and connected business accounts should remain under your control. Build4U focuses on transparent ownership and documented digital solutions.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">Your Website</span>
          </div>
          <h3>Domain, Hosting &amp; Website Access</h3>
          <p>Maintain control of your domain, hosting, website files, and supported payment integrations.</p>
          <div class="w4u-bento-tags"><span>Website Ownership</span><span>Hosting Access</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">Your Accounts</span>
          </div>
          <h3>Customer Data, Pipelines &amp; Automation</h3>
          <p>Your domain, hosting, WhatsApp Business account and email tools stay in your name, with access you control.</p>
          <div class="w4u-bento-tags"><span>Account Access</span><span>Data Ownership</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">Your WhatsApp Channel</span>
          </div>
          <h3>Business Number &amp; Messaging Access</h3>
          <p>Maintain control of your WhatsApp Business Account, messaging number, and supported platform settings.</p>
          <div class="w4u-bento-tags"><span>WhatsApp Business API</span><span>Team Access</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
            <span class="w4u-bento-kicker">Your SEO Data</span>
          </div>
          <h3>Search Console &amp; Website Analytics</h3>
          <p>Access your Google Search Console and Google Analytics 4 accounts to review organic search and website performance.</p>
          <div class="w4u-bento-tags"><span>SEO Analytics</span><span>Search Performance</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">Your Social Media Presence</span>
          </div>
          <h3>Social Accounts, Branding &amp; Content</h3>
          <p>Maintain ownership of your business profiles, published content, and available creative assets.</p>
          <div class="w4u-bento-tags"><span>Social Profiles</span><span>Brand Assets</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">Your Marketing Workspace</span>
          </div>
          <h3>Campaigns, Contacts &amp; Automation</h3>
          <p>Manage your marketing accounts, consent-based contact lists, campaign assets, and supported automation workflows.</p>
          <div class="w4u-bento-tags"><span>Marketing Automation</span><span>Customer Data</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 06: FAQ & Final Launchpad CTA (#faq & #launch-cta)
     ========================================================================== -->
<section class="w4u-section w4u-pfaq" id="faq" aria-labelledby="faq-title">
  <div class="container w4u-pfaq-grid">
    <aside class="w4u-pfaq-aside reveal">
      <span class="eyebrow">06 · Frequently Asked Questions</span>
      <h2 class="section-title" id="faq-title">Answers to Your Most Important Questions About <span class="text-gradient">Build4U.</span></h2>
      <p class="section-copy">Learn more about our five solutions and how we work.</p>
      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>Build4U desk online</div>
        <strong>Need Help Choosing the Right Solution?</strong>
        <p>Tell us about your business requirements. We can help you understand suitable website, WhatsApp, search, social and email solutions.<br>Kanpur, Uttar Pradesh · <a href="mailto:support@build4u.in">support@build4u.in</a> · <a href="https://wa.me/917007607191">+91 70076 07191</a></p>
      </div>
      <div class="w4u-pfaq-actions">
        <a class="btn btn-primary" href="/contact/">Ask a Question <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-ghost" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%20have%20a%20question." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </aside>
    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="abt-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">What digital services do you provide?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-1" aria-hidden="false">
          <div>
            <p>Website development (Website4U), WhatsApp Business Platform solutions (WhatsApp4U), search engine optimisation (SEO4U), social media optimisation (SMO4U) and email marketing (Marketing4U).</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">Can I choose only one service?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>Yes. Start with the service that matters most now and add others when you are ready.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Can you manage my website and digital marketing together?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Yes. That is where we add the most value: one plan, one team and channels that work together.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">How do I know which service my business needs?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>Book a free consultation. We look at your goals and current presence, then recommend a starting point.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">Do you work with small businesses?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Yes. We work with SMEs, MSMEs, startups and growing companies, and size the plan to your stage.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-6">
            <span class="w4u-pfaq-num">06</span>
            <span class="w4u-pfaq-question">What information do you need before starting?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-6" aria-hidden="true" inert>
          <div>
            <p>Your goals, target customers, existing website or social accounts if any, brand assets and key contacts.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-7">
            <span class="w4u-pfaq-num">07</span>
            <span class="w4u-pfaq-question">How do project timelines work?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-7" aria-hidden="true" inert>
          <div>
            <p>We agree milestones after discovery. Timelines depend on scope and how quickly content and approvals are available.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-8">
            <span class="w4u-pfaq-num">08</span>
            <span class="w4u-pfaq-question">Do you provide ongoing support?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-8" aria-hidden="true" inert>
          <div>
            <p>Yes. Maintenance, optimisation and campaign management are available as recurring services.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-9">
            <span class="w4u-pfaq-num">09</span>
            <span class="w4u-pfaq-question">Can existing websites be redesigned or optimised?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-9" aria-hidden="true" inert>
          <div>
            <p>Yes. We audit what you have and recommend a redesign or targeted improvements.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-10">
            <span class="w4u-pfaq-num">10</span>
            <span class="w4u-pfaq-question">How can I request a proposal?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-10" aria-hidden="true" inert>
          <div>
            <p>Use the consultation form below or message us on WhatsApp. We will reply with next steps.</p>
          </div>
        </div>
      </article>

    </div>
  </div>

  <div class="container w4u-launchpad-wrap reveal" id="launch-cta" style="--delay:80ms">
    <div class="w4u-launchpad">
      <div class="w4u-launchpad-copy">
        <span class="eyebrow eyebrow--light">Ready when you are</span>
        <h2>Let's build something that's <span class="text-gradient">truly yours.</span></h2>
        <p>Tell us where your enquiries get lost. We will show you how to bring them into one pipeline — owned by you, from day one.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="/contact/">Start my project <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
