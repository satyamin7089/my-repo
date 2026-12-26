<?php
/**
 * Shared site footer and the closing body and html tags.
 *
 * Footer links come from the menus (Appearance > Menus): footer-services, footer-company,
 * footer-resources and footer-legal. Footer styles: css/footer.css.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

// Keep template indentation out of the rendered footer.
ob_start();
?>
<?php if ( build4u_current_page() ) : ?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo footer-logo" aria-label="Build4U home"><?php echo build4u_brand_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
        <p class="footer-about">
          Build4U.in is owned by ASRSBot Technology. We combine technology and marketing under one roof — websites, WhatsApp Business Platform, search visibility, social presence and email marketing for Indian SMEs.
        </p>
        <ul class="footer-contact">
          <li>
            <a href="mailto:support@build4u.in">support@build4u.in</a>
          </li>
          <li>
            <a href="tel:+917007607191">+91 700 760 7191</a>
          </li>
          <li>
            MIG-49, Barra-6, Kanpur (UP) 208027, India
          </li>
        </ul>
      </div>
      <nav aria-label="Solutions (footer)">
        <h3 class="footer-h">
          Solutions
        </h3>
        <?php build4u_render_footer_menu( 'footer-services' ); ?></nav>
      <nav aria-label="Company (footer)">
        <h3 class="footer-h">
          Company
        </h3>
        <?php build4u_render_footer_menu( 'footer-company' ); ?></nav>
      <nav aria-label="Resources (footer)">
        <h3 class="footer-h">
          Resources
        </h3>
        <?php build4u_render_footer_menu( 'footer-resources' ); ?></nav>
      <div class="footer-news">
        <h3 class="footer-h">
          Newsletter
        </h3>
        <p class="footer-about">
          Practical notes on websites, search behaviour, WhatsApp and email marketing.
        </p>
        <form class="news-form">
          <label for="news-email" class="sr-only">Email address</label><input id="news-email" name="news-email" type="email" required="" placeholder="Your email" autoComplete="email"/><button type="submit" class="btn btn-primary btn-sm">Join</button>
        </form>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <!-- --><?php echo esc_html( date( 'Y' ) ); ?><!-- --> Build4U.in. All rights reserved. Build4U.in is owned by ASRSBot Technology.</span>
      <div>
        <?php build4u_render_footer_menu( 'footer-legal', false ); ?></div>
    </div>
  </div>
</footer>
<?php endif; ?>
<button class="bar-top" type="button" aria-label="Back to top" title="Back to top" aria-hidden="true" inert>
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>
<div class="scroll-progress" aria-hidden="true">
</div>

<?php if ( build4u_current_page() ) : ?>
<div class="modal-bg" id="contact" role="dialog" aria-modal="true" aria-labelledby="contact-title" aria-hidden="true">
  <div class="modal">
    <button class="modal-x" aria-label="Close"><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"></path></svg></button>
    <h3 id="contact-title">
      Connect with Build4U
    </h3>
    <p class="ctx">
      Tell us what you need. We connect via WhatsApp within minutes.
    </p>
    <form>
      <div class="field">
        <label for="cname">Your name</label><input id="cname" required="" placeholder="e.g. Rahul Sharma" value=""/>
      </div>
      <div class="field">
        <label for="cphone">WhatsApp phone number</label><input id="cphone" type="tel" required="" placeholder="+91 98765 43210" value=""/>
      </div>
      <div class="field">
        <label for="cservice">Which solution are you interested in?</label><select id="cservice"><option selected="">Not sure yet</option><option>Website4U – Website Development</option><option>SEO4U – Search Engine Optimisation</option><option>WhatsApp4U – WhatsApp Business API</option><option>SMO4U – Social Media Optimisation</option><option>Marketing4U – Email Marketing</option></select>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-whatsapp">Start live WhatsApp chat <?php echo build4u_whatsapp_icon( 16 ); ?></button>
    </form>
  </div>
</div>
<div class="b4u-plans-bg" id="build4u-plans" role="dialog" aria-modal="true" aria-labelledby="plans-title" aria-hidden="true" data-lenis-prevent="true">
  <div class="b4u-plans" role="document">
    <button class="b4u-plans-x" type="button" aria-label="Close plans"><svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"></path></svg></button>
    <header class="b4u-plans-head">
      <span class="b4u-plans-eyebrow">Build4U plans</span>
      <h2 class="b4u-plans-title" id="plans-title">Flexible <span>plans</span></h2>
      <p class="b4u-plans-sub">Every business is different, so every plan is quoted to your scope.</p>
    </header>

    <div class="b4u-plans-track" data-plans-track tabindex="0" aria-label="Plan cards — swipe or use the arrow keys">
      <article class="b4u-plan">
        <h3 class="b4u-plan-name">Starter</h3>
        <p class="b4u-plan-tag">For small businesses establishing their digital presence.</p>
        <p class="b4u-plan-price">Custom quote</p>
        <ul class="b4u-plan-list">
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Business website or landing page</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Google Business Profile setup</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>WhatsApp chat button</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Basic analytics</span></li>
        </ul>
        <button class="b4u-plan-cta" type="button" data-plans-quote="Starter">Get Custom Quote <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
      </article>
      <article class="b4u-plan b4u-plan--featured">
        <span class="b4u-plan-badge">Recommended for lead generation</span>
        <h3 class="b4u-plan-name">Growth</h3>
        <p class="b4u-plan-tag">For businesses actively generating and nurturing leads.</p>
        <p class="b4u-plan-price">Custom quote</p>
        <ul class="b4u-plan-list">
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Everything in Starter</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Ongoing SEO</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Social media optimisation</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Email newsletters and nurture</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>WhatsApp Business Platform setup</span></li>
        </ul>
        <button class="b4u-plan-cta" type="button" data-plans-quote="Growth">Get Custom Quote <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
      </article>
      <article class="b4u-plan">
        <h3 class="b4u-plan-name">Scale</h3>
        <p class="b4u-plan-tag">For businesses needing higher automation, integrations and ongoing optimisation.</p>
        <p class="b4u-plan-price">Custom quote</p>
        <ul class="b4u-plan-list">
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Everything in Growth</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>CRM and automation integrations</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Multi-user WhatsApp workflows</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Advanced segmentation</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Conversion optimisation</span></li>
        </ul>
        <button class="b4u-plan-cta" type="button" data-plans-quote="Scale">Get Custom Quote <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
      </article>
    </div>

    <div class="b4u-plans-dots" data-plans-dots aria-hidden="true"></div>

    <div class="b4u-plans-quote">
      <h3 class="b4u-plans-quote-title">What a quote can include</h3>
      <ul class="b4u-plans-quote-list">
        <li><strong>One-time implementation</strong><span>Design, development, setup and integrations.</span></li>
        <li><strong>Recurring service</strong><span>SEO, social, email campaigns, maintenance and support.</span></li>
        <li><strong>Third-party platform</strong><span>Domain, hosting, WhatsApp/Meta messaging, email sending tools; billed by the provider.</span></li>
        <li><strong>Optional add-ons</strong><span>Content writing, photography, paid ads management, extra integrations.</span></li>
      </ul>
    </div>
  </div>
</div>
</div>
<?php endif; ?>

  
<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

wp_footer();
?>
</body>
</html>
