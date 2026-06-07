# Gas Station Pro WordPress Theme

A professional WordPress theme for **gas stations, fuel retailers, LPG cylinder suppliers, fuel delivery businesses, convenience stores, and local energy companies**.

<p align="center">
  <img src="assets/images/preview.png" alt="Gas Station Pro WordPress Theme Preview" width="1000">
</p>

## Features

- Modern gas station homepage
- About, Services, Pricing, and Contact page templates
- WooCommerce-ready styling
- Elementor-compatible structure
- Responsive mobile-first design
- Custom logo and WordPress menu support
- Blog, archive, single post, and 404 templates
- Fuel price section
- LPG cylinder and delivery service sections
- Contact form ready
- Lightweight PHP, CSS, and JavaScript
- SEO-friendly HTML structure

## Screenshots

### Homepage
![Homepage Preview](assets/images/homepage.png)

### About Page
![About Page Preview](assets/images/about.png)

### Services Page
![Services Page Preview](assets/images/services.png)

### Pricing Page
![Pricing Page Preview](assets/images/pricing.png)

### Contact Page
![Contact Page Preview](assets/images/contact.png)

## Theme File Structure

```text
gas-station-pro-theme/
├── assets/
│   ├── images/
│   │   ├── preview.png
│   │   ├── banner.png
│   │   ├── homepage.png
│   │   ├── about.png
│   │   ├── services.png
│   │   ├── pricing.png
│   │   └── contact.png
│   ├── css/
│   └── js/
├── front-page.php
├── page-about.php
├── page-services.php
├── page-pricing.php
├── page-contact.php
├── page.php
├── single.php
├── archive.php
├── 404.php
├── header.php
├── footer.php
├── functions.php
├── style.css
├── screenshot.png
├── LICENSE
└── README.md
```

## Recommended Plugins

- WooCommerce
- Elementor
- Contact Form 7 or WPForms
- Rank Math SEO or Yoast SEO

## Installation in WordPress

1. Download `gas-station-pro-theme.zip` from the GitHub release.
2. Go to **WordPress Dashboard > Appearance > Themes**.
3. Click **Add New > Upload Theme**.
4. Upload the ZIP file.
5. Activate the theme.
6. Create pages for Home, About, Services, Pricing, Contact, and Shop.
7. Set your homepage under **Settings > Reading**.

## Upload to GitHub from Terminal

```bash
git init
git add .
git commit -m "Initial release v1.0.0"
git branch -M main
git remote add origin https://github.com/yourusername/gas-station-pro-theme.git
git push -u origin main
```

## Create a GitHub Release

```bash
git tag -a v1.0.0 -m "Gas Station Pro Theme v1.0.0"
git push origin v1.0.0
```

With GitHub CLI:

```bash
gh release create v1.0.0 gas-station-pro-theme.zip \
  --title "Gas Station Pro Theme v1.0.0" \
  --notes "Initial stable release of Gas Station Pro WordPress Theme."
```

## License

GPL v2 or later.
