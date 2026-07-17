# Carmo Product Mobile Gallery

WordPress/WooCommerce plugin that adds a dedicated mobile-only image gallery
field to product pages, via a new "Galeria Mobile" tab in the product data
panel.

## Requirements

- WordPress 6.0+
- WooCommerce
- PHP 8.0+
- Node.js (for building assets)

## Development

```bash
npm install
npm start     # watch mode
npm run build # production build
```

## Scripts

- `npm run build` — bumps the patch version, syncs it across files, and builds assets.
- `npm run symlink` — symlinks this plugin folder into a local WordPress `wp-content/plugins` directory.
- `npm run updateGIT` — interactive add/commit/push helper.
- `npm run plugin-zip` — packages the plugin into a distributable zip.
