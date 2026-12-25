<?php
/**
 * A single Knowledge Hub article.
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
  <symbol id="i-arrow-left" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v16H6.5A2.5 2.5 0 0 0 4 21.5V5.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H19" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7.5V12l3 1.8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 10h18M8 3v4M16 3v4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
</defs></svg>

<?php
if ( ! have_posts() ) {
	get_footer();
	return;
}
the_post();

$kh_icons = array(
	'website4u'   => 'i-web',
	'whatsapp4u'  => 'i-whatsapp',
	'seo4u'       => 'i-seo',
	'smo4u'       => 'i-social',
	'marketing4u' => 'i-email',
);
$kh_solutions = function_exists( 'build4u_kh_solutions' ) ? build4u_kh_solutions() : array();
$kh_slug      = function_exists( 'build4u_kh_solution' ) ? build4u_kh_solution( get_the_ID() ) : '';
$kh_icon      = isset( $kh_icons[ $kh_slug ] ) ? $kh_icons[ $kh_slug ] : 'i-book';
$kh_name      = ( $kh_slug && isset( $kh_solutions[ $kh_slug ] ) ) ? $kh_solutions[ $kh_slug ] : 'Knowledge Hub';
$kh_mins      = function_exists( 'build4u_kh_read_time' ) ? build4u_kh_read_time( get_the_ID() ) : 0;
$kh_archive   = function_exists( 'build4u_kh_archive_url' ) ? build4u_kh_archive_url() : home_url( '/knowledge-hub/' );
?>

<!-- ==========================================================================
     ARTICLE HEAD (#kh-article)
     ========================================================================== -->
<section class="kh-post-head" id="kh-article">
  <div class="container">
    <nav class="kh-breadcrumb" aria-label="Breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
      <span aria-hidden="true">/</span>
      <a href="<?php echo esc_url( $kh_archive ); ?>">Knowledge Hub</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page"><?php the_title(); ?></span>
    </nav>
    <span class="kh-post-solution">
      <svg aria-hidden="true"><use href="#<?php echo esc_attr( $kh_icon ); ?>"/></svg>
      <?php echo esc_html( $kh_name ); ?>
    </span>
    <h1 class="kh-post-title reveal"><?php the_title(); ?></h1>
    <?php if ( has_excerpt() ) : ?>
      <p class="kh-post-lede reveal" style="--delay:60ms"><?php echo esc_html( get_the_excerpt() ); ?></p>
    <?php endif; ?>
    <div class="kh-post-meta reveal" style="--delay:120ms">
      <span><svg aria-hidden="true"><use href="#i-calendar"/></svg><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
      <?php if ( $kh_mins ) : ?><span><svg aria-hidden="true"><use href="#i-clock"/></svg><?php echo (int) $kh_mins; ?> min read</span><?php endif; ?>
      <span><svg aria-hidden="true"><use href="#i-spark"/></svg>By <?php the_author(); ?></span>
    </div>
    <?php if ( has_post_thumbnail() ) : ?>
      <figure class="kh-post-figure reveal" style="--delay:160ms"><?php the_post_thumbnail( 'large' ); ?></figure>
    <?php endif; ?>
  </div>
</section>

<!-- ==========================================================================
     ARTICLE BODY + ASIDE
     ========================================================================== -->
<section class="kh-post-body" aria-label="Article">
  <div class="container kh-post-layout">
    <article class="kh-post-content">
      <?php the_content(); ?>
      <?php
      wp_link_pages(
          array(
              'before' => '<nav class="kh-post-pages">' . esc_html__( 'Pages:', 'build4u' ),
              'after'  => '</nav>',
          )
      );
      ?>
      <div class="kh-post-back">
        <a class="btn btn-outline" href="<?php echo esc_url( $kh_archive ); ?>"><svg aria-hidden="true"><use href="#i-arrow-left"/></svg> Back to the Knowledge Hub</a>
        <?php if ( $kh_slug && isset( $kh_solutions[ $kh_slug ] ) ) : ?>
          <a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/services/' . $kh_slug . '/' ) ); ?>">Explore <?php echo esc_html( $kh_solutions[ $kh_slug ] ); ?> <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        <?php endif; ?>
      </div>
    </article>

    <aside class="kh-post-aside" aria-label="Related reading">
      <div class="kh-aside-box">
        <h2 class="kh-aside-title">Free digital presence assessment</h2>
        <p class="kh-aside-copy">Tell us what you are trying to grow. We reply with a straight answer — not a sales deck.</p>
        <a class="btn btn-primary btn-block" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Talk to Build4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      </div>

      <?php
      $kh_related = new WP_Query(
          array(
              'post_type'           => 'knowledge_hub',
              'posts_per_page'      => 3,
              'post__not_in'        => array( get_the_ID() ),
              'ignore_sticky_posts' => true,
              'tax_query'           => $kh_slug ? array(
                  array(
                      'taxonomy' => 'kh_solution',
                      'field'    => 'slug',
                      'terms'    => $kh_slug,
                  ),
              ) : array(),
          )
      );
      if ( ! $kh_related->have_posts() ) {
          $kh_related = new WP_Query(
              array(
                  'post_type'           => 'knowledge_hub',
                  'posts_per_page'      => 3,
                  'post__not_in'        => array( get_the_ID() ),
                  'ignore_sticky_posts' => true,
              )
          );
      }
      if ( $kh_related->have_posts() ) :
          ?>
          <div class="kh-aside-box kh-aside-box--quiet">
            <h2 class="kh-aside-title">More guides</h2>
            <ul class="kh-aside-list">
              <?php while ( $kh_related->have_posts() ) : $kh_related->the_post(); ?>
                <li>
                  <a href="<?php echo esc_url( get_permalink() ); ?>">
                    <span class="kh-aside-link-title"><?php the_title(); ?></span>
                    <span class="kh-aside-link-meta"><?php echo (int) build4u_kh_read_time( get_the_ID() ); ?> min read</span>
                  </a>
                </li>
              <?php endwhile; ?>
            </ul>
          </div>
      <?php endif; wp_reset_postdata(); ?>
    </aside>
  </div>
</section>
</main>
<?php get_footer(); ?>
