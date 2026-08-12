<?php
if (!defined('ABSPATH')) { exit; }

function brewcraft_schema() {
    if (!is_front_page()) return;
    $business = array(
        '@context'=>'https://schema.org',
        '@graph'=>array(
            array(
                '@type'=>'Organization',
                'name'=>'BrewCraft Coffee',
                'url'=>home_url('/'),
                'logo'=>get_template_directory_uri() . '/assets/images/logo.svg',
            ),
            array(
                '@type'=>'LocalBusiness',
                'name'=>'BrewCraft Coffee',
                'url'=>home_url('/'),
                'telephone'=>brewcraft_business('phone'),
                'priceRange'=>'$$',
                'address'=>array(
                    '@type'=>'PostalAddress',
                    'streetAddress'=>'12 Coffee Lane',
                    'addressLocality'=>'Pune',
                    'addressRegion'=>'MH',
                    'postalCode'=>'411001',
                    'addressCountry'=>'IN',
                ),
                'openingHours'=>array('Mo-Fr 08:00-20:00','Sa-Su 09:00-21:00'),
            ),
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode($business, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head','brewcraft_schema',20);
