<?php
/**
 * Knowledge Hub: a custom post type for Build4U's guides.
 *
 * The hub is a normal WordPress post type, so every article is 100% editable in
 * the block editor, supports featured images, excerpts, authors, revisions and
 * categories — exactly like posts.
 *
 *  - Archive:  /knowledge-hub/            (archive-knowledge_hub.php)
 *  - Single:   /knowledge-hub/<slug>/     (single-knowledge_hub.php)
 *  - Filter:   ?solution=seo4u            (solution taxonomy filter)
 *
 * Ten starter articles ship in data/knowledge-hub.json and are imported on theme
 * activation. They can also be re-imported from Tools > Knowledge Hub.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/** Seed revision. Bump to re-import the starter articles. */
const BUILD4U_KH_VERSION = '1';

/** Post type and taxonomy names. */
const BUILD4U_KH_POST_TYPE = 'knowledge_hub';
const BUILD4U_KH_TAXONOMY  = 'kh_solution';

/** Solution terms shown as filters, in build4u.in order. */
function build4u_kh_solutions() {
	return array(
		'website4u'    => 'Website4U',
		'whatsapp4u'   => 'WhatsApp4U',
		'seo4u'        => 'SEO4U',
		'smo4u'        => 'SMO4U',
		'marketing4u'  => 'Marketing4U',
	);
}

/**
 * The Knowledge Hub archive URL.
 *
 * A plain home_url() build rather than post_type_archive_link(): the archive lives
 * at a fixed path and this cannot fail on a site where the post type is not
 * registered yet.
 *
 * @return string
 */
function build4u_kh_archive_url() {
	return home_url( '/knowledge-hub/' );
}

/**
 * Published article count, safe to call before the post type exists.
 *
 * @return int
 */
function build4u_kh_count() {
	if ( ! post_type_exists( BUILD4U_KH_POST_TYPE ) ) {
		return 0;
	}
	$counts = wp_count_posts( BUILD4U_KH_POST_TYPE );

	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Register the post type and taxonomy.
 */
function build4u_kh_register() {
	register_taxonomy(
		BUILD4U_KH_TAXONOMY,
		BUILD4U_KH_POST_TYPE,
		array(
			'labels'       => array(
				'name'          => __( 'Solutions', 'build4u' ),
				'singular_name' => __( 'Solution', 'build4u' ),
				'menu_name'     => __( 'Solutions', 'build4u' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'knowledge-hub/solution' ),
		)
	);

	register_post_type(
		BUILD4U_KH_POST_TYPE,
		array(
			'labels'        => array(
				'name'               => __( 'Knowledge Hub', 'build4u' ),
				'singular_name'      => __( 'Knowledge Hub article', 'build4u' ),
				'menu_name'          => __( 'Knowledge Hub', 'build4u' ),
				'add_new_item'       => __( 'Add new article', 'build4u' ),
				'edit_item'          => __( 'Edit article', 'build4u' ),
				'new_item'           => __( 'New article', 'build4u' ),
				'view_item'          => __( 'View article', 'build4u' ),
				'search_items'       => __( 'Search articles', 'build4u' ),
				'not_found'          => __( 'No articles found', 'build4u' ),
				'not_found_in_trash' => __( 'No articles found in Trash', 'build4u' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'hierarchical'  => false,
			'menu_icon'     => 'dashicons-book-alt',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'page-attributes' ),
			'rewrite'       => array( 'slug' => 'knowledge-hub', 'with_front' => false ),
			'show_in_rest'  => true,
			'taxonomies'    => array( BUILD4U_KH_TAXONOMY ),
		)
	);
}
add_action( 'init', 'build4u_kh_register' );

/**
 * Filter the archive by ?solution=<slug>, as linked from the five home cards.
 *
 * @param WP_Query $query Query.
 */
function build4u_kh_archive_filter( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( BUILD4U_KH_POST_TYPE ) ) {
		return;
	}
	if ( empty( $_GET['solution'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$solution = sanitize_key( wp_unslash( $_GET['solution'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! taxonomy_exists( BUILD4U_KH_TAXONOMY ) ) {
		return;
	}
	$tax_query = (array) $query->get( 'tax_query' );
	$tax_query[] = array(
		'taxonomy' => BUILD4U_KH_TAXONOMY,
		'field'    => 'slug',
		'terms'    => $solution,
	);
	$query->set( 'tax_query', $tax_query );
	$query->set( 'is_feed', false );
}
add_action( 'pre_get_posts', 'build4u_kh_archive_filter' );

/**
 * The starter articles.
 *
 * @return array
 */
function build4u_kh_data() {
	$file = get_template_directory() . '/data/knowledge-hub.json';
	if ( ! file_exists( $file ) ) {
		return array();
	}
	$decoded = json_decode( (string) file_get_contents( $file ), true );
	return ( is_array( $decoded ) && isset( $decoded['articles'] ) ) ? $decoded['articles'] : array();
}

/**
 * Import the starter articles. Existing posts are never overwritten.
 *
 * @return int Number of posts created.
 */
function build4u_kh_seed() {
	$articles = build4u_kh_data();
	if ( empty( $articles ) ) {
		return 0;
	}

	$created = 0;
	foreach ( $articles as $article ) {
		if ( empty( $article['title'] ) || empty( $article['slug'] ) ) {
			continue;
		}
		$existing = get_page_by_path( $article['slug'], OBJECT, BUILD4U_KH_POST_TYPE );
		if ( $existing ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_title'   => wp_strip_all_tags( $article['title'] ),
				'post_name'    => sanitize_title( $article['slug'] ),
				'post_content' => isset( $article['content'] ) ? (string) $article['content'] : '',
				'post_excerpt' => isset( $article['excerpt'] ) ? (string) $article['excerpt'] : '',
				'post_status'  => 'publish',
				'post_type'    => BUILD4U_KH_POST_TYPE,
				'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		if ( ! empty( $article['solution'] ) && taxonomy_exists( BUILD4U_KH_TAXONOMY ) ) {
			wp_set_object_terms( $post_id, sanitize_title( $article['solution'] ), BUILD4U_KH_TAXONOMY, false );
		}
		if ( ! empty( $article['read_time'] ) ) {
			update_post_meta( $post_id, '_build4u_read_time', (int) $article['read_time'] );
		}
		$created++;
	}

	update_option( 'build4u_kh_seeded', BUILD4U_KH_VERSION );
	return $created;
}

/**
 * Seed once when the theme is activated, then flush the rewrite rules.
 */
function build4u_kh_activate() {
	build4u_kh_seed();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'build4u_kh_activate' );

/**
 * Seed once when the theme is updated on a site where it is already active.
 *
 * @return void
 */
function build4u_kh_maybe_seed() {
	if ( wp_installing() || BUILD4U_KH_VERSION === (string) get_option( 'build4u_kh_seeded', '' ) ) {
		return;
	}
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( build4u_kh_seed() > 0 ) {
		flush_rewrite_rules();
	}
}
add_action( 'init', 'build4u_kh_maybe_seed', 20 );

/**
 * Import on demand from Tools > Knowledge Hub.
 */
function build4u_kh_admin_menu() {
	add_management_page(
		__( 'Knowledge Hub', 'build4u' ),
		__( 'Knowledge Hub', 'build4u' ),
		'edit_posts',
		'build4u-knowledge-hub',
		'build4u_kh_admin_page'
	);
}
add_action( 'admin_menu', 'build4u_kh_admin_menu' );

/**
 * Handle the import button.
 */
function build4u_kh_admin_action() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'build4u' ) );
	}
	check_admin_referer( 'build4u-kh-seed' );

	$created = build4u_kh_seed();
	$url     = add_query_arg(
		array(
			'page'    => 'build4u-knowledge-hub',
			'created' => (int) $created,
		),
		admin_url( 'tools.php' )
	);
	wp_safe_redirect( $url );
	exit;
}
add_action( 'admin_post_build4u_kh_seed', 'build4u_kh_admin_action' );

/**
 * Tools > Knowledge Hub screen.
 *
 * Deliberately plain: no post_type_archive_link() and no submit_button(), so a
 * missing post type or a stripped admin include cannot turn this screen into a
 * critical error.
 */
function build4u_kh_admin_page() {
	try {
		build4u_kh_admin_page_render();
	} catch ( Throwable $e ) { // phpcs:ignore squidlabs/php-code-sniffer
		echo '<div class="wrap"><h1>' . esc_html__( 'Knowledge Hub', 'build4u' ) . '</h1>';
		echo '<div class="notice notice-error"><p>' . esc_html__( 'The Knowledge Hub screen could not be rendered. Please check the site error log for details.', 'build4u' ) . '</p></div>';
		echo '<p><a href="' . esc_url( build4u_kh_archive_url() ) . '">' . esc_html__( 'View the Knowledge Hub archive', 'build4u' ) . '</a></p></div>';
	}
}

/**
 * The Tools screen body, kept separate so the caller can catch failures.
 */
function build4u_kh_admin_page_render() {
	$count   = build4u_kh_count();
	$created = isset( $_GET['created'] ) ? (int) $_GET['created'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$archive = build4u_kh_archive_url();
	$manage  = admin_url( 'edit.php?post_type=' . BUILD4U_KH_POST_TYPE );
	$action  = admin_url( 'admin-post.php' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Knowledge Hub', 'build4u' ); ?></h1>
		<?php if ( $created > 0 ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( _n( '%d starter article imported.', '%d starter articles imported.', $created, 'build4u' ), $created ) ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'The Knowledge Hub is a normal post type: every article is edited in the block editor, with featured images, excerpts and authors.', 'build4u' ); ?></p>
		<ul style="list-style:disc;margin-left:20px">
			<li><?php echo esc_html( sprintf( __( 'Published articles: %d', 'build4u' ), $count ) ); ?></li>
			<li><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'View the Knowledge Hub archive', 'build4u' ); ?></a></li>
			<li><a href="<?php echo esc_url( $manage ); ?>"><?php esc_html_e( 'Manage articles', 'build4u' ); ?></a></li>
		</ul>
		<form method="post" action="<?php echo esc_url( $action ); ?>">
			<input type="hidden" name="action" value="build4u_kh_seed">
			<?php wp_nonce_field( 'build4u-kh-seed' ); ?>
			<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Import / update the 10 starter articles', 'build4u' ); ?></button></p>
		</form>
		<p class="description"><?php esc_html_e( 'Articles that already exist are never overwritten.', 'build4u' ); ?></p>
	</div>
	<?php
}

/**
 * Remind admins that the hub is empty.
 */
function build4u_kh_admin_notice() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( build4u_kh_count() > 0 ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=build4u_kh_seed' ), 'build4u-kh-seed' );
	echo '<div class="notice notice-info"><p>' . esc_html__( 'The Knowledge Hub is empty. Import the 10 starter articles to publish it.', 'build4u' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Import now', 'build4u' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'build4u_kh_admin_notice' );

/**
 * Per-article head data for the Knowledge Hub page shell.
 *
 * The archive and single templates both use the 'knowledge-hub' page data so they
 * inherit the site header, footer, styles and scripts. On a single article the
 * title, description and canonical must describe that article, not the archive.
 *
 * @param array|null $data Page data.
 * @param string     $key  Page key.
 * @return array|null
 */
function build4u_kh_page_data( $data, $key ) {
	if ( 'knowledge-hub' !== $key || ! is_singular( BUILD4U_KH_POST_TYPE ) ) {
		return $data;
	}

	try {
		return build4u_kh_page_data_inner( $data );
	} catch ( Throwable $e ) { // phpcs:ignore squidlabs/php-code-sniffer
		return $data;
	}
}

/**
 * @param array|null $data Page data.
 * @return array
 */
function build4u_kh_page_data_inner( $data ) {

	$data = (array) $data;
	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) ) {
		return $data;
	}

	$title   = get_the_title( $post );
	$desc    = has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 );
	$url     = get_permalink( $post );

	$data['title']       = $title . ' | Build4U';
	$data['description'] = $desc;
	$data['head_extra']  = build4u_kh_head_extra( $title, $desc, $url, $post );

	return $data;
}
add_filter( 'build4u_page_data', 'build4u_kh_page_data', 10, 2 );

/**
 * Head extras for one article: canonical, Open Graph and Twitter tags.
 *
 * @param string  $title Article title.
 * @param string  $desc  Article description.
 * @param string  $url   Article URL.
 * @param WP_Post $post  Article.
 * @return string
 */
function build4u_kh_head_extra( $title, $desc, $url, $post ) {
	$out  = '<meta name="theme-color" content="#f7fbff" />' . "\n";
	$out .= '<meta name="robots" content="index, follow, max-image-preview:large" />' . "\n";
	$out .= '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	$out .= '<meta property="og:type" content="article" />' . "\n";
	$out .= '<meta property="og:site_name" content="Build4U" />' . "\n";
	$out .= '<meta property="og:locale" content="en_IN" />' . "\n";
	$out .= '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	$out .= '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	$out .= '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	$out .= '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c', $post ) ) . '" />' . "\n";
	$out .= '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c', $post ) ) . '" />' . "\n";
	$out .= '<meta property="article:author" content="' . esc_attr( get_the_author_meta( 'display_name', $post->post_author ) ) . '" />' . "\n";
	if ( has_post_thumbnail( $post ) ) {
		$out .= '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( $post, 'large' ) ) . '" />' . "\n";
	}
	$out .= '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	$out .= '<meta name="geo.region" content="IN-UP" />' . "\n";
	$out .= '<meta name="geo.placename" content="Kanpur" />' . "\n";
	$out .= '<meta name="author" content="Build4U" />' . "\n";

	return $out;
}

/**
 * Article + breadcrumb JSON-LD on a single Knowledge Hub article.
 */
function build4u_kh_article_schema() {
	if ( ! is_singular( BUILD4U_KH_POST_TYPE ) ) {
		return;
	}

	try {
		build4u_kh_article_schema_inner();
	} catch ( Throwable $e ) { // phpcs:ignore squidlabs/php-code-sniffer
		return;
	}
}

/**
 * @return void
 */
function build4u_kh_article_schema_inner() {

	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) ) {
		return;
	}

	$url     = get_permalink( $post );
	$desc    = has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : '';
	$terms   = wp_get_post_terms( $post->ID, BUILD4U_KH_TAXONOMY, array( 'fields' => 'names' ) );
	$solution = is_wp_error( $terms ) ? '' : implode( ', ', $terms );

	$graph = array(
		array(
			'@type'      => 'Article',
			'@id'        => $url . '#article',
			'headline'   => get_the_title( $post ),
			'description'=> $desc,
			'url'        => $url,
			'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => $url ),
			'datePublished' => get_the_date( 'c', $post ),
			'dateModified' => get_the_modified_date( 'c', $post ),
			'author'     => array( '@type' => 'Organization', 'name' => 'Build4U', 'url' => 'https://build4u.in' ),
			'publisher'  => array( '@id' => 'https://build4u.in/#organization' ),
			'isPartOf'   => array( '@id' => 'https://build4u.in/#website' ),
			'about'      => array( '@id' => 'https://build4u.in/#organization' ),
			'inLanguage' => 'en-IN',
			'keywords'   => $solution,
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Knowledge Hub', 'item' => build4u_kh_archive_url() ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => get_the_title( $post ), 'item' => $url ),
			),
		),
	);

	printf( "<script type=\"application/ld+json\">%s</script>\n", wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'build4u_kh_article_schema' );

/**
 * Reading time in minutes, from the article body (or the saved meta value).
 *
 * @param int $post_id Post ID.
 * @return int
 */
function build4u_kh_read_time( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$saved   = (int) get_post_meta( $post_id, '_build4u_read_time', true );
	if ( $saved > 0 ) {
		return $saved;
	}
	$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );

	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * The solution a Knowledge Hub article belongs to.
 *
 * @param int $post_id Post ID.
 * @return string Solution slug, or empty.
 */
function build4u_kh_solution( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = wp_get_post_terms( $post_id, BUILD4U_KH_TAXONOMY, array( 'fields' => 'slugs' ) );

	return ( is_wp_error( $terms ) || empty( $terms ) ) ? '' : $terms[0];
}
