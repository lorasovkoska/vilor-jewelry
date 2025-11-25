# Vilor Theme

WordPress + WooCommerce theme for Vilor jewelry store. Built with Vite, Tailwind CSS, and modern tooling.

## Quick Start

1. Install dependencies:
   ```bash
   npm install
   ```

2. Build assets:
   ```bash
   npm run build
   ```

3. For development with hot reload:
   ```bash
   npm run dev
   ```

## Setup

### WordPress Setup

- Activate the theme in WordPress admin
- Set permalinks to "Post name" (Settings → Permalinks)
- Install and activate WooCommerce plugin
- Enable HPOS in WooCommerce → Settings → Advanced
- Enable WooCommerce Blocks and Block-based Cart & Checkout

### Development

Edit files in `assets/src/` - they'll be compiled to `assets/dist/` automatically.

- `npm run dev` - Development server
- `npm run build` - Production build


## Tech Stack

- Vite 5.x - Build tool
- Tailwind CSS 3.x - Styling
- PostCSS + Autoprefixer
- PHP 8.0+

## Debug Mode

Add to `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

## Deployment

Always run `npm run build` before deploying. The `assets/dist/` folder contains the compiled files that WordPress uses.

You can either:
- Build on the server (requires Node.js)
- Build locally and commit `assets/dist/`

## Notes

- Theme automatically disables WooCommerce marketing hub
- Clean WordPress defaults (no emoji, oEmbed, etc.)
- Gutenberg block support via `theme.json`
