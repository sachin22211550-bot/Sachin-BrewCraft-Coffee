<?php
if (!defined('ABSPATH')) { exit; }
get_header();
$theme_uri = get_template_directory_uri();
?>
<main id="main-content">
<section class="hero" aria-labelledby="hero-title">
  <div class="container hero-grid">
    <div>
      <p class="eyebrow">FRESHLY ROASTED • LOCALLY LOVED</p>
      <h1 id="hero-title">Good coffee.<br>Good mood.</h1>
      <p>Discover small-batch roasted beans, handcrafted drinks and a cozy space made for your everyday coffee ritual.</p>
      <div class="actions">
        <a class="button button-primary" href="#products">Explore Coffee</a>
        <a class="button button-secondary" href="#contact">Contact Us</a>
      </div>
    </div>
    <div class="hero-card">
      <img src="<?php echo esc_url($theme_uri . '/assets/images/hero-coffee.webp'); ?>" width="900" height="1125" fetchpriority="high" decoding="async" alt="Freshly brewed coffee in a ceramic cup">
      <div class="hero-badge">Small-batch roasted</div>
    </div>
  </div>
</section>

<section class="section" id="about" aria-labelledby="about-title">
  <div class="container about-grid">
    <div class="about-copy">
      <p class="eyebrow">ABOUT BREWCRAFT</p>
      <h2 id="about-title">From better beans to better mornings.</h2>
      <p>We source quality coffee, roast it in small batches and focus on balanced flavor. BrewCraft is built around simple ingredients, thoughtful preparation and friendly service.</p>
      <ul class="check-list">
        <li>Small-batch roasted coffee</li>
        <li>Fresh ingredients and handcrafted drinks</li>
        <li>Comfortable café atmosphere</li>
      </ul>
    </div>
    <aside class="promise" aria-labelledby="promise-title">
      <h3 id="promise-title">Our promise</h3>
      <p>Every cup should be fresh, consistent and worth coming back for. We keep the menu focused so we can do the important things really well.</p>
    </aside>
  </div>
</section>

<section class="section products" id="products" aria-labelledby="products-title">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">OUR FAVORITES</p>
      <h2 id="products-title">Made for coffee people</h2>
      <p>Three customer favorites to start your BrewCraft experience.</p>
    </div>
    <div class="product-grid">
      <?php
      $products = array(
        array('name'=>'Classic Espresso','description'=>'Rich, balanced and aromatic with a smooth finish.','price'=>'₹140','image'=>'classic-espresso.webp','alt'=>'Classic espresso served in a small ceramic cup'),
        array('name'=>'Signature Latte','description'=>'Silky steamed milk with our house espresso blend.','price'=>'₹190','image'=>'signature-latte.webp','alt'=>'Signature latte with a simple milk foam finish'),
        array('name'=>'Cold Brew','description'=>'Slow-steeped for a clean, naturally sweet cup.','price'=>'₹180','image'=>'cold-brew.webp','alt'=>'Cold brew coffee served over ice'),
      );
      foreach ($products as $product) :
      ?>
      <article class="product-card">
        <img src="<?php echo esc_url($theme_uri . '/assets/images/' . $product['image']); ?>" width="800" height="600" loading="lazy" decoding="async" alt="<?php echo esc_attr($product['alt']); ?>">
        <div class="product-body">
          <h3><?php echo esc_html($product['name']); ?></h3>
          <p><?php echo esc_html($product['description']); ?></p>
          <span class="price"><?php echo esc_html($product['price']); ?></span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="contact" aria-labelledby="contact-title">
  <div class="container contact-grid">
    <div class="contact-card">
      <p class="eyebrow">GET IN TOUCH</p>
      <h2 id="contact-title">Have a question?</h2>
      <p>Send us a message and we will get back to you.</p>
      <div class="contact-details">
        <div class="detail"><strong>Hours</strong>Mon–Fri 8 AM–8 PM<br>Sat–Sun 9 AM–9 PM</div>
        <div class="detail"><strong>Phone</strong><?php echo esc_html(brewcraft_business('phone')); ?></div>
        <div class="detail"><strong>Email</strong><?php echo esc_html(brewcraft_business('email')); ?></div>
      </div>
    </div>
    <div class="form-card">
      <?php
      if (function_exists('do_shortcode')) {
        echo do_shortcode('[contact-form-7 id="brewcraft-contact" title="BrewCraft Contact"]');
      } else {
        echo '<p>' . esc_html__('Install Contact Form 7 to enable the contact form.','brewcraft-coffee') . '</p>';
      }
      ?>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
