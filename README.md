# BrewCraft Coffee — WordPress Landing Page + Technical SEO

A lightweight, responsive WordPress theme for the fictional BrewCraft Coffee brand. It uses PHP, WordPress Theme APIs, HTML5, CSS3 and vanilla JavaScript. There is no Node/Vite/npm build process.

## Features
- Responsive hero, about, products and contact sections
- Exactly 3 product cards
- Accessible mobile navigation
- Contact Form 7 integrationexit 
- Technical SEO title/meta/canonical/Open Graph
- Organization + LocalBusiness JSON-LD
- Native WordPress XML sitemap
- Dynamic robots.txt via WordPress `robots_txt` filter
- WebP image assets
- Customizer fields for phone, email and address
- Skip link, semantic HTML, focus states and reduced-motion support
- Lightweight CSS and vanilla JavaScript

## Project structure
```text
brewcraft-coffee/
├── style.css
├── functions.php
├── index.php
├── front-page.php
├── page.php
├── single.php
├── archive.php
├── 404.php
├── header.php
├── footer.php
├── screenshot.png
├── README.md
├── PROJECT-REPORT.md
├── robots.txt
├── assets/
│   ├── css/
│   ├── js/main.js
│   ├── images/
│   └── icons/
└── inc/
    ├── seo.php
    ├── schema.php
    └── contact.php
```

## Local development with Local
1. Install Local by WP Engine.
2. Create a new WordPress site.
3. Start the site and open WP Admin.
4. Copy this theme folder into `wp-content/themes/`, or zip it and use Appearance → Themes → Add New → Upload Theme.
5. Activate **BrewCraft Coffee**.
6. Go to Settings → General and set the Site Title.
7. Go to Settings → Permalinks and select **Post name**, then Save Changes.
8. Go to Appearance → Menus (or Appearance → Editor depending on the WordPress version), create a menu named Primary Menu and add:
   - Home → `/`
   - About → `/#about`
   - Products → `/#products`
   - Contact → `/#contact`
9. Set the homepage to the theme's front page through Settings → Reading if required by your WordPress setup.

## Contact Form 7
Install the free **Contact Form 7** plugin.

Create a form titled `BrewCraft Contact` with:
```text
<label>Your name
[text* your-name autocomplete:name]
</label>

<label>Your email
[email* your-email autocomplete:email]
</label>

<label>Your message
[textarea* your-message]
</label>

[submit "Send message"]
```

Set the Mail tab recipient to the real business inbox you control. Do not put SMTP passwords or API keys in the theme.

The theme contains a placeholder shortcode:
```text
[contact-form-7 id="brewcraft-contact" title="BrewCraft Contact"]
```
For reliable CF7 installations, after creating the form, copy its generated shortcode from Contact → Contact Forms and replace the shortcode in `front-page.php`.

## SEO
- Homepage title: `BrewCraft Coffee | Freshly Roasted Coffee & Café`
- Homepage description: `BrewCraft Coffee serves freshly roasted coffee, handcrafted drinks and warm café experiences.`
- Canonical and Open Graph values are generated dynamically from WordPress URLs.
- Organization and LocalBusiness schema are generated only on the homepage.
- Native sitemap: `/wp-sitemap.xml`
- Dynamic robots: `/robots.txt`

## Customizer
Go to Appearance → Customize → BrewCraft Business Details and update:
- Phone
- Email
- Address

The schema uses the configured phone number. The address in schema remains the assignment's Pune address unless you extend the theme to make every address field configurable.

## Performance
- Original lightweight WebP assets
- Hero uses `fetchpriority="high"`
- Product images use lazy loading
- No jQuery, Bootstrap, Font Awesome, React or Vite
- Minimal vanilla JS
- System font stack
- No large animation library

Do not claim a PageSpeed score until you run Lighthouse/PageSpeed.

## Testing
### Functional
- Homepage
- Header navigation
- Hero buttons
- Anchor scrolling
- Mobile menu
- Contact form
- 404

### Responsive
Test 320, 375, 390, 480, 768, 1024, 1280 and 1440 px.

### SEO
1. View Source.
2. Confirm one homepage H1.
3. Confirm title/meta/canonical/Open Graph.
4. Validate JSON-LD using Google's Rich Results Test.
5. Open `/wp-sitemap.xml`.
6. Open `/robots.txt`.

### Performance
Run PageSpeed Insights at https://pagespeed.web.dev/ and record actual results in `PROJECT-REPORT.md`. Do not fabricate scores.

## Git
```bash
cd brewcraft-coffee
git init
git add .
git commit -m "Build BrewCraft Coffee WordPress landing page"
git branch -M main
git remote add origin YOUR_GITHUB_REPOSITORY_URL
git push -u origin main
```

Suggested `.gitignore`:
```gitignore
.DS_Store
.env
wp-config.php
*.sql
*.zip
node_modules/
vendor/
.idea/
.vscode/
```

## ZIP
From the directory containing `brewcraft-coffee/`:
```bash
zip -r brewcraft-coffee-wordpress-theme.zip brewcraft-coffee -x "*/.DS_Store"
```

## Deployment
1. Create a production WordPress site on your hosting provider.
2. Enable HTTPS.
3. Upload `brewcraft-coffee-wordpress-theme.zip` via Appearance → Themes → Add New → Upload Theme.
4. Activate the theme.
5. Set Site Title and Permalinks.
6. Configure the Primary Menu.
7. Install and configure Contact Form 7.
8. Set a real contact email and test form delivery.
9. Confirm `/wp-sitemap.xml` and `/robots.txt`.
10. Run PageSpeed and accessibility checks.
11. Submit the sitemap to Google Search Console if desired.

## Troubleshooting
- **Blank/white page:** enable WordPress debug logging and inspect PHP errors.
- **Menu not visible:** ensure the Primary Menu is assigned to the `primary` theme location.
- **Contact form missing:** install Contact Form 7 and replace the placeholder shortcode with the form's actual shortcode.
- **Schema errors:** inspect View Source and validate the JSON-LD.
- **Old CSS:** clear browser/hosting cache after theme updates.
