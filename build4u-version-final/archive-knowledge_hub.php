<?php
/**
 * The Knowledge Hub archive: every article, filterable by solution.
 *
 * @package Build4U
 */
defined( 'ABSPATH' ) || exit;

build4u_use_page( 'knowledge-hub' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v16H6.5A2.5 2.5 0 0 0 4 21.5V5.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H19" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7.5V12l3 1.8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
</defs></svg>

<?php
$kh_icons = array(
	'website4u'   => 'i-web',
	'whatsapp4u'  => 'i-whatsapp',
	'seo4u'       => 'i-seo',
	'smo4u'       => 'i-social',
	'marketing4u' => 'i-email',
);
$kh_solutions = function_exists( 'build4u_kh_solutions' ) ? build4u_kh_solutions() : array();
$kh_requested = isset( $_GET['solution'] ) ? sanitize_key( wp_unslash( $_GET['solution'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$kh_active    = isset( $kh_solutions[ $kh_requested ] ) ? $kh_requested : '';
$kh_archive   = function_exists( 'build4u_kh_archive_url' ) ? build4u_kh_archive_url() : home_url( '/knowledge-hub/' );
?>

<!-- ==========================================================================
     HERO (#kh-top)
     ========================================================================== -->
<section class="kh-hero" id="kh-top">
  <div class="container">
    <span class="eyebrow eyebrow--light reveal">Knowledge Hub</span>
    <h1 class="kh-hero-title reveal" style="--delay:60ms">Practical guides, <span class="text-gradient">written by the team that builds them.</span></h1>
    <p class="kh-hero-copy reveal" style="--delay:120ms">Websites, WhatsApp Business Platform, SEO, social media and email marketing for Indian SMEs — the same thinking we bring to client work, published in full.</p>
    <div class="kh-hero-actions reveal" style="--delay:180ms">
      <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request a free assessment <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      <a class="btn btn-outline-light" href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Read the FAQ</a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     FILTERS + ARTICLES (#kh-articles)
     ========================================================================== -->
<section class="kh-archive" id="kh-articles" aria-labelledby="kh-archive-title">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow reveal">Browse</span>
      <h2 class="section-title reveal" id="kh-archive-title" style="--delay:60ms"><?php echo $kh_active && isset( $kh_solutions[ $kh_active ] ) ? esc_html( $kh_solutions[ $kh_active ] . ' articles' ) : 'Every article'; ?></h2>
      <p class="section-copy reveal" style="--delay:120ms"><?php echo $kh_active && isset( $kh_solutions[ $kh_active ] ) ? esc_html( 'Guides that belong to the ' . $kh_solutions[ $kh_active ] . ' solution.' ) : 'Ten starter guides, fully editable in the WordPress editor.'; ?></p>
    </div>

    <div class="kh-filters" role="group" aria-label="Filter articles by solution">
      <a class="kh-chip<?php echo $kh_active ? '' : ' is-active'; ?>" href="<?php echo esc_url( $kh_archive ); ?>"<?php echo $kh_active ? '' : ' aria-current="page"'; ?>>All articles</a>
      <?php foreach ( $kh_solutions as $kh_slug => $kh_name ) : ?>
        <a class="kh-chip<?php echo $kh_active === $kh_slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'solution', $kh_slug, $kh_archive ) ); ?>"<?php echo $kh_active === $kh_slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $kh_name ); ?></a>
      <?php endforeach; ?>
    </div>

    <?php if ( have_posts() ) : ?>
      <div class="kh-grid">
        <?php
        $kh_delay = 0;
        while ( have_posts() ) :
            the_post();
            $kh_slug = function_exists( 'build4u_kh_solution' ) ? build4u_kh_solution( get_the_ID() ) : '';
            $kh_icon = isset( $kh_icons[ $kh_slug ] ) ? $kh_icons[ $kh_slug ] : 'i-book';
            $kh_name = ( $kh_slug && isset( $kh_solutions[ $kh_slug ] ) ) ? $kh_solutions[ $kh_slug ] : 'Knowledge Hub';
            $kh_mins = function_exists( 'build4u_kh_read_time' ) ? build4u_kh_read_time( get_the_ID() ) : 0;
            $kh_delay = ( $kh_delay + 60 ) % 240;
            ?>
            <article class="kh-card reveal" style="--delay:<?php echo (int) $kh_delay; ?>ms">
              <a class="kh-card-cover" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>"></a>
              <span class="kh-card-ico" aria-hidden="true"><svg><use href="#<?php echo esc_attr( $kh_icon ); ?>"/></svg></span>
              <span class="kh-card-meta">
                <span class="kh-card-solution"><?php echo esc_html( $kh_name ); ?></span>
                <?php if ( $kh_mins ) : ?><span class="kh-card-time"><svg aria-hidden="true"><use href="#i-clock"/></svg><?php echo (int) $kh_mins; ?> min read</span><?php endif; ?>
              </span>
              <h3 class="kh-card-title"><?php the_title(); ?></h3>
              <p class="kh-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() ), 22 ) ); ?></p>
              <span class="kh-card-more">Read the guide <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
            </article>
        <?php endwhile; ?>
      </div>

      <?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next' ) ); ?>
    <?php else : ?>
      <div class="kh-empty">
        <h3 class="kh-empty-title">No articles here yet</h3>
        <p class="kh-empty-copy">Import the starter articles from Tools &gt; Knowledge Hub, or publish your own in the WordPress editor.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ==========================================================================
     FOOTER CTA (#kh-talk)
     ========================================================================== -->
<section class="kh-cta" id="kh-talk">
  <div class="container">
    <div class="kh-cta-inner reveal">
      <span class="eyebrow eyebrow--light">Next step</span>
      <h2 class="kh-cta-title">Have a question the hub does not answer?</h2>
      <p class="kh-cta-copy">Tell us what you are trying to grow and we will reply with a straight answer — not a sales deck.</p>
      <div class="kh-cta-actions">
        <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Talk to Build4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Browse the FAQ</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
