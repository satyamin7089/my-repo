<?php
/**
 * Template Name: Build4U FAQ
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'faq' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
</defs></svg>

<?php
$groups = function_exists( 'build4u_faq_groups' ) ? build4u_faq_groups() : array();
$icons  = array(
	'general'      => 'i-spark',
	'website4u'    => 'i-web',
	'whatsapp4u'   => 'i-whatsapp',
	'seo4u'        => 'i-seo',
	'smo4u'        => 'i-social',
	'marketing4u'  => 'i-email',
);
$requested = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$active    = isset( $groups[ $requested ] ) ? $requested : 'general';
?>

<!-- ==========================================================================
     HERO: FAQ (#faq-top)
     ========================================================================== -->
<section class="faq-hero" id="faq-top">
  <div class="container">
    <span class="eyebrow eyebrow--light reveal">Frequently asked questions</span>
    <h1 class="faq-hero-title reveal" style="--delay:60ms">Straight answers, <span class="text-gradient">before you start.</span></h1>
    <p class="faq-hero-copy reveal" style="--delay:120ms">Every question here is one Indian SMEs actually ask us. Pick the solution you are looking at, and read the answers that matter for it.</p>
    <div class="faq-hero-actions reveal" style="--delay:180ms">
      <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request a free assessment <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      <a class="btn btn-outline-light" href="<?php echo esc_url( home_url( '/knowledge-hub/' ) ); ?>">Browse the Knowledge Hub</a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     FAQ TABS (#faq)
     ========================================================================== -->
<section class="faq-page" id="faq" aria-labelledby="faq-title">
  <div class="container">
    <div class="faq-tabbar" role="tablist" aria-label="FAQ categories">
      <?php $i = 0; ?>
      <?php foreach ( $groups as $slug => $group ) : ?>
        <button class="faq-tab<?php echo $slug === $active ? ' is-active' : ''; ?>" type="button" role="tab" id="faqtbtn-<?php echo esc_attr( $slug ); ?>" aria-controls="faqtab-<?php echo esc_attr( $slug ); ?>" aria-selected="<?php echo $slug === $active ? 'true' : 'false'; ?>" tabindex="<?php echo $slug === $active ? '0' : '-1'; ?>" data-tab="<?php echo esc_attr( $slug ); ?>">
          <svg aria-hidden="true"><use href="#<?php echo esc_attr( isset( $icons[ $slug ] ) ? $icons[ $slug ] : 'i-spark' ); ?>"/></svg>
          <b><?php echo esc_html( $group['label'] ); ?></b>
          <span><?php echo esc_html( count( $group['items'] ) ); ?> questions</span>
        </button>
      <?php $i++; endforeach; ?>
    </div>

    <?php foreach ( $groups as $slug => $group ) : ?>
      <div class="faq-panel<?php echo $slug === $active ? ' is-active' : ''; ?>" id="faqtab-<?php echo esc_attr( $slug ); ?>" role="tabpanel" aria-labelledby="faqtbtn-<?php echo esc_attr( $slug ); ?>" tabindex="0"<?php echo $slug === $active ? '' : ' hidden'; ?>>
        <div class="faq-panel-head">
          <h2 class="section-title" id="faq-title"><?php echo esc_html( $group['label'] ); ?> questions</h2>
          <p class="section-copy"><?php echo $slug === 'general' ? 'The questions we are asked most, whatever the solution.' : 'Everything Indian SMEs ask us about ' . esc_html( $group['label'] ) . '.'; ?></p>
        </div>
        <div class="faq-list" data-faq-list>
          <?php foreach ( $group['items'] as $j => $item ) : ?>
            <article class="faq faq-item">
              <h3>
                <button class="faq-q" type="button" aria-expanded="false" aria-controls="faq-a-<?php echo esc_attr( $slug ); ?>-<?php echo (int) $j; ?>">
                  <span class="faq-num"><?php echo esc_html( sprintf( '%02d', $j + 1 ) ); ?></span>
                  <span class="faq-question"><?php echo esc_html( $item[0] ); ?></span>
                  <span class="faq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
                </button>
              </h3>
              <div class="faq-a" id="faq-a-<?php echo esc_attr( $slug ); ?>-<?php echo (int) $j; ?>" aria-hidden="true" inert>
                <div><p><?php echo esc_html( $item[1] ); ?></p></div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="faq-foot reveal">
      <span class="faq-foot-badge"><svg aria-hidden="true"><use href="#i-shield"/></svg>Still not answered?</span>
      <p>Ask us directly and we will answer in plain language — no sales script.</p>
      <div class="faq-foot-actions">
        <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request a free assessment <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20ask%20a%20question." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.faq-tabbar [role="tab"]'));
  if (!tabs.length) return;

  function show(slug, focus) {
    tabs.forEach(function (t) {
      var on = t.getAttribute('data-tab') === slug;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.tabIndex = on ? 0 : -1;
      var panel = document.getElementById('faqtab-' + t.getAttribute('data-tab'));
      if (panel) { panel.classList.toggle('is-active', on); if (on) { panel.removeAttribute('hidden'); } else { panel.setAttribute('hidden', ''); } }
    });
    if (focus) { var b = document.getElementById('faqtbtn-' + slug); if (b) b.focus(); }
  }

  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { show(t.getAttribute('data-tab')); });
    t.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); show(tabs[(i + 1) % tabs.length].getAttribute('data-tab'), true); }
      if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); show(tabs[(i - 1 + tabs.length) % tabs.length].getAttribute('data-tab'), true); }
    });
  });

  function fromUrl() {
    var m = (location.search || '').match(/[?&]tab=([a-z0-9]+)/i);
    if (m && document.getElementById('faqtab-' + m[1])) { show(m[1]); return true; }
    var h = (location.hash || '').match(/^#faqtab-([a-z0-9]+)$/);
    if (h && document.getElementById('faqtab-' + h[1])) { show(h[1]); return true; }
    return false;
  }
  fromUrl();
  window.addEventListener('hashchange', fromUrl);

  // Accordion. js/theme.js also binds a click handler to every .faq-q, so this
  // page keeps its own state class (.is-open) and stops the shared handler from
  // toggling the item twice (which would leave every answer closed).
  document.querySelectorAll('.faq-item .faq-q').forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      event.stopImmediatePropagation();
      var item = btn.closest('.faq-item');
      var open = item.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      var panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (panel) {
        panel.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (open) { panel.removeAttribute('inert'); } else { panel.setAttribute('inert', ''); }
      }
    });
  });
})();
</script>
</main>
<?php get_footer(); ?>
