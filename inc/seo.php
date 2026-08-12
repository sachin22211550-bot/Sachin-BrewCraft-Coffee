<?php
if (!defined('ABSPATH')) { exit; }

function brewcraft_meta_description() {
    if (is_front_page()) {
        return 'BrewCraft Coffee serves freshly roasted coffee, handcrafted drinks and warm café experiences.';
    }
    return wp_strip_all_tags(get_bloginfo('description'));
}

function brewcraft_seo_head() {
    if (is_admin()) return;
    $description = brewcraft_meta_description();
    $url = is_singular() ? get_permalink() : home_url('/');
    $title = is_front_page() ? 'BrewCraft Coffee | Freshly Roasted Coffee & Café' : wp_get_document_title();
    $image = get_template_directory_uri() . '/assets/images/hero-coffee.webp';
    ?>
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <link rel="canonical" href="<?php echo esc_url($url); ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:type" content="<?php echo esc_attr(is_front_page() ? 'website' : 'article'); ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <meta property="og:image" content="<?php echo esc_url($image); ?>">
    <?php
}
add_action('wp_head','brewcraft_seo_head',1);

function brewcraft_robots($output, $public) {
    if (!$public) return $output;
    return "User-agent: *\nDisallow:\nSitemap: " . esc_url_raw(home_url('/wp-sitemap.xml')) . "\n";
}
add_filter('robots_txt','brewcraft_robots',10,2);
