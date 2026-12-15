<?php
/**
 * Site header, footer and page header markup (shared by theme templates).
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Flat list of top-level items of a menu location, or the TeamTees pages as a fallback. */
function teamtees_menu_links( $location = 'primary' ) {
	$links = array();
	$locs  = get_nav_menu_locations();
	if ( ! empty( $locs[ $location ] ) ) {
		$items = wp_get_nav_menu_items( $locs[ $location ] );
		if ( $items ) {
			_wp_menu_item_classes_by_context( $items );
			foreach ( $items as $it ) {
				if ( empty( $it->menu_item_parent ) ) {
					$cur     = in_array( 'current-menu-item', (array) $it->classes, true ) || in_array( 'current_page_item', (array) $it->classes, true ) || in_array( 'current_page_parent', (array) $it->classes, true );
					$links[] = array( 'label' => $it->title, 'url' => $it->url, 'current' => $cur );
				}
			}
			return $links;
		}
	}
	$links[] = array( 'label' => __( 'Home', 'teamtees' ), 'url' => home_url( '/' ), 'current' => is_front_page() );
	foreach ( (array) get_option( 'teamtees_pages', array() ) as $key => $id ) {
		if ( 'home' === $key || ! $id || 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		$links[] = array( 'label' => get_the_title( $id ), 'url' => get_permalink( $id ), 'current' => is_page( $id ) || ( 'blog' === $key && is_home() ) );
	}
	return $links;
}

/** WhatsApp logo (green badge). No phone numbers are shown anywhere on the site. */
function teamtees_wa_icon( $size = 22 ) {
	return '<svg class="tt-wa-ic" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="12" fill="#25D366"/><g transform="translate(3.6 3.6) scale(.7)"><path fill="#fff" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-2.9.8.8-2.8-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 1.8.8 2.6.9 3.5.7.6-.1 1.6-.7 1.8-1.3.2-.6.2-1.2.2-1.3-.1-.2-.3-.2-.6-.4z"/></g></svg>';
}

function teamtees_wa_url() {
	$wa = preg_replace( '/\D/', '', (string) teamtees_opt( 'wa' ) );
	return $wa ? 'https://wa.me/' . $wa : '';
}

function teamtees_site_header() {
	$links = teamtees_menu_links( 'primary' );
	$logo  = teamtees_logo_url();
	$cta   = teamtees_opt( 'hd_cta' );
	$wa    = teamtees_wa_url();
	?>
	<a class="skip" href="#primary"><?php esc_html_e( 'Skip to content', 'teamtees' ); ?></a>
	<header id="hd" class="tt tt-site-hd" data-tt="header">
		<a class="logo<?php echo $logo ? ' logo-img' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' – ' . __( 'home', 'teamtees' ) ); ?>">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="51" height="48" fetchpriority="high">
			<?php else : ?>
				<?php echo esc_html( teamtees_opt( 'hd_badge1' ) ); ?><br><?php echo esc_html( teamtees_opt( 'hd_badge2' ) ); ?>
			<?php endif; ?>
		</a>
		<nav aria-label="<?php esc_attr_e( 'Primary', 'teamtees' ); ?>">
			<?php foreach ( $links as $l ) : ?>
				<a href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $l['current'] ? ' aria-current="page" class="cur"' : ''; ?>><?php echo esc_html( $l['label'] ); ?></a>
			<?php endforeach; ?>
			<?php if ( $cta ) : ?>
				<a class="btn y" href="<?php echo esc_url( teamtees_quote_url() ); ?>"><?php echo esc_html( $cta ); ?></a>
			<?php endif; ?>
			<button type="button" class="tt-burger" aria-expanded="false" aria-controls="tt-mnav" aria-label="<?php esc_attr_e( 'Open menu', 'teamtees' ); ?>"><i></i><i></i></button>
		</nav>
	</header>
	<div id="tt-mnav" class="tt tt-mnav" hidden>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'teamtees' ); ?>">
			<?php foreach ( $links as $i => $l ) : ?>
				<a href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $l['current'] ? ' aria-current="page"' : ''; ?>><small><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></small><?php echo esc_html( $l['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="tt-mnav-f">
			<?php if ( $cta ) : ?><a class="btn y" href="<?php echo esc_url( teamtees_quote_url() ); ?>"><?php echo esc_html( $cta ); ?></a><?php endif; ?>
			<?php if ( $wa ) : ?><a class="btn ghost tt-wa-btn" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo teamtees_wa_icon( 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Chat on WhatsApp', 'teamtees' ); ?></a><?php endif; ?>
		</div>
	</div>
	<?php
}

function teamtees_social_links() {
	$icons = array(
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>',
		'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>',
		'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M7 10v7M7 7v.01M11 17v-4a2 2 0 0 1 4 0v4M11 10v7"/>',
		'youtube'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9l5 3-5 3z" fill="currentColor"/>',
		'x'         => '<path d="M4 4l16 16M20 4L4 20"/>',
	);
	$out = '';
	foreach ( $icons as $k => $svg ) {
		$u = teamtees_opt( 'so_' . $k );
		if ( $u ) {
			$out .= '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( ucfirst( $k ) ) . '"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $svg . '</svg></a>'; // SVG is fixed markup.
		}
	}
	return $out;
}

function teamtees_site_footer() {
	$wa     = teamtees_wa_url();
	$email  = function_exists( 'teamtees_biz' ) ? teamtees_biz( 'email' ) : '';
	$links  = has_nav_menu( 'footer' ) ? teamtees_menu_links( 'footer' ) : teamtees_menu_links( 'primary' );
	$social = teamtees_social_links();
	$copy   = str_replace( '{year}', gmdate( 'Y' ), (string) teamtees_opt( 'ft_copy' ) );
	?>
	<footer class="tt tt-ft tt-site-ft" data-tt="footer">
		<?php if ( teamtees_opt( 'ft_cta_title' ) ) : ?>
			<div class="ft-cta">
				<div><h2><?php echo esc_html( teamtees_opt( 'ft_cta_title' ) ); ?></h2><p><?php echo esc_html( teamtees_opt( 'ft_cta_text' ) ); ?></p></div>
				<div class="cta">
					<?php if ( teamtees_opt( 'ft_cta_btn' ) ) : ?><a class="btn y" href="<?php echo esc_url( teamtees_quote_url() ); ?>"><?php echo esc_html( teamtees_opt( 'ft_cta_btn' ) ); ?></a><?php endif; ?>
					<?php if ( $wa ) : ?><a class="btn ghost tt-wa-btn" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo teamtees_wa_icon( 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Chat on WhatsApp', 'teamtees' ); ?></a><?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
		<div class="ft-grid">
			<div class="ft-about">
				<?php $flogo = teamtees_logo_url(); ?>
				<a class="logo<?php echo $flogo ? ' logo-img' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><?php if ( $flogo ) : ?><img src="<?php echo esc_url( $flogo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="76" height="72" loading="lazy"><?php else : ?><?php echo esc_html( teamtees_opt( 'hd_badge1' ) ); ?><br><?php echo esc_html( teamtees_opt( 'hd_badge2' ) ); ?><?php endif; ?></a>
				<p><?php echo esc_html( teamtees_opt( 'ft_about' ) ); ?></p>
				<?php if ( $social ) : ?><div class="ft-social"><?php echo $social; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></div><?php endif; ?>
			</div>
			<nav class="ft-col" aria-label="<?php esc_attr_e( 'Footer', 'teamtees' ); ?>">
				<b class="tag"><?php esc_html_e( 'Pages', 'teamtees' ); ?></b>
				<?php foreach ( $links as $l ) : ?><a href="<?php echo esc_url( $l['url'] ); ?>"><?php echo esc_html( $l['label'] ); ?></a><?php endforeach; ?>
			</nav>
			<div class="ft-col">
				<b class="tag"><?php esc_html_e( 'Contact', 'teamtees' ); ?></b>
				<?php if ( $wa ) : ?><a class="tt-wa-link" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo teamtees_wa_icon( 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Chat on WhatsApp', 'teamtees' ); ?></a><?php endif; ?>
				<?php if ( $email ) : ?><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a><?php endif; ?>
				<?php if ( teamtees_opt( 'address' ) ) : ?><span><?php echo esc_html( teamtees_opt( 'address' ) ); ?></span><?php endif; ?>
				<?php if ( teamtees_opt( 'hours' ) ) : ?><span><?php echo esc_html( teamtees_opt( 'hours' ) ); ?></span><?php endif; ?>
			</div>
		</div>
		<div class="wm" id="wm"><?php echo esc_html( teamtees_opt( 'ft_wm_a' ) ); ?><span><?php echo esc_html( teamtees_opt( 'ft_wm_b' ) ); ?></span></div>
		<div class="fr"><span><?php echo esc_html( $copy ); ?><?php if ( teamtees_opt( 'ft_note' ) ) : ?> · <?php echo esc_html( teamtees_opt( 'ft_note' ) ); ?><?php endif; ?></span><a href="#top"><?php esc_html_e( 'Back to top ↑', 'teamtees' ); ?></a></div>
		<?php if ( teamtees_opt( 'ft_float_wa' ) && $wa ) : ?>
			<a class="wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'teamtees' ); ?>"><svg width="28" height="28" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-2.9.8.8-2.8-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 1.8.8 2.6.9 3.5.7.6-.1 1.6-.7 1.8-1.3.2-.6.2-1.2.2-1.3-.1-.2-.3-.2-.6-.4z"/></svg></a>
		<?php endif; ?>
	</footer>
	<?php
}

/**
 * Inner-page header band (blog, posts, archives, plain pages). Same look as the TT Page Hero widget.
 *
 * @param array $a label, title, text, meta.
 */
function teamtees_page_header( $a ) {
	$a = wp_parse_args( $a, array( 'label' => '', 'title' => '', 'text' => '', 'meta' => '' ) );
	?>
	<section class="tt tt-sec tt-phero tt-s-cream">
		<div class="gl" aria-hidden="true"></div>
		<div class="tt-phero-in">
			<div class="tt-phero-t">
				<?php teamtees_breadcrumbs(); ?>
				<?php if ( $a['label'] ) : ?><div class="shd tag"><span><b><?php echo esc_html( $a['label'] ); ?></b></span></div><?php endif; ?>
				<h1><?php echo esc_html( $a['title'] ); ?></h1>
				<?php if ( $a['text'] ) : ?><p class="lead"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
				<?php if ( $a['meta'] ) : ?><p class="tt-meta tag"><?php echo esc_html( $a['meta'] ); ?></p><?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

function teamtees_breadcrumbs() {
	if ( is_front_page() || ! function_exists( 'teamtees_breadcrumb_items' ) ) {
		return;
	}
	$crumbs = teamtees_breadcrumb_items();
	if ( is_home() ) {
		$crumbs[] = array( 'name' => single_post_title( '', false ), 'url' => '' );
	}
	$last = count( $crumbs ) - 1;
	echo '<nav class="tt-crumbs tag" aria-label="' . esc_attr__( 'Breadcrumb', 'teamtees' ) . '"><ol>';
	foreach ( $crumbs as $i => $c ) {
		if ( $i === $last ) {
			echo '<li aria-current="page">' . esc_html( $c['name'] ) . '</li>';
		} else {
			echo '<li><a href="' . esc_url( $c['url'] ) . '">' . esc_html( $c['name'] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}
