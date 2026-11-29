import fs from 'fs';
import { PRIMARY_CATEGORIES, DEFAULT_PRODUCTS, HERO_BANNER_IMAGE } from '../frontend/src/data/catalog.js';

function jtGetVideoPath(categorySlug) {
  if (categorySlug === 'dhanak') return '/videos/jt-dhanak-promo.mp4';
  if (categorySlug === 'karandi') return '/videos/jt-intro.mp4';
  return '/videos/jt-fashion-showcase.mp4';
}

const productsWithVideo = DEFAULT_PRODUCTS.map((p) => ({
  ...p,
  video_url: p.video_url || jtGetVideoPath(p.category_slug),
}));

// 1. Write data/products.json
fs.writeFileSync(
  './data/products.json',
  JSON.stringify(
    {
      brand: 'JT Collections',
      tagline: 'Your Identity, Our Design',
      type: 'Unstitched Clothing',
      currency: 'PKR',
      hero_image: HERO_BANNER_IMAGE,
      categories: PRIMARY_CATEGORIES,
      products: productsWithVideo,
    },
    null,
    2
  )
);

// 2. Write data/products.csv
const cols = [
  'code',
  'name',
  'category',
  'pieces',
  'fabric',
  'price',
  'currency',
  'availability',
  'colors',
  'shirt_details',
  'trouser_details',
  'dupatta_details',
  'embroidery_details',
  'printing_details',
  'image_urls',
  'product_url',
];
const esc = (v) => '"' + String(v ?? '').replace(/"/g, '""') + '"';
const rows = [cols.join(',')];
for (const p of DEFAULT_PRODUCTS) {
  rows.push(
    [
      p.code,
      p.name,
      p.category,
      p.pieces,
      p.fabric,
      p.price === null ? '' : p.price,
      p.currency,
      p.availability,
      p.colors.join('|'),
      p.shirt_details,
      p.trouser_details,
      p.dupatta_details,
      p.embroidery_details,
      p.printing_details,
      p.image_urls.join('|'),
      p.product_url,
    ]
      .map(esc)
      .join(',')
  );
}
fs.writeFileSync('./data/products.csv', rows.join('\n'));

// 3. Write wordpress-theme/jt-collections/inc/catalog-data.php
function phpStr(s) {
  if (s === null || s === undefined) return 'null';
  return "'" + String(s).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
}
function phpArr(arr) {
  return 'array( ' + arr.map(phpStr).join(', ') + ' )';
}

let php = `<?php
/**
 * Canonical Unstitched Clothing Catalog Data (synced with uploaded clothes folder)
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_get_starter_products_data() {
	$img_base = JT_THEME_URI . '/assets/images/products/';
	$vid_url  = JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4';
	return array(
`;

for (const p of DEFAULT_PRODUCTS) {
  const imgs = p.image_urls.map((u) => `$img_base . ${phpStr(u.replace('/images/products/', ''))}`);
  php += `\t\tarray(\n`;
  php += `\t\t\t'id'                 => ${phpStr(p.id)},\n`;
  php += `\t\t\t'code'               => ${phpStr(p.code)},\n`;
  php += `\t\t\t'slug'               => ${phpStr(p.slug)},\n`;
  php += `\t\t\t'name'               => ${phpStr(p.name)},\n`;
  php += `\t\t\t'category'           => ${phpStr(p.category)},\n`;
  php += `\t\t\t'category_slug'      => ${phpStr(p.category_slug)},\n`;
  php += `\t\t\t'collection'         => ${phpStr(p.collection)},\n`;
  php += `\t\t\t'pieces'             => ${phpStr(p.pieces)},\n`;
  php += `\t\t\t'fabric'             => ${phpStr(p.fabric)},\n`;
  php += `\t\t\t'description'        => ${phpStr(p.description)},\n`;
  php += `\t\t\t'price'              => ${p.price === null ? 'null' : p.price},\n`;
  php += `\t\t\t'regular_price'      => ${p.regular_price === null ? 'null' : p.regular_price},\n`;
  php += `\t\t\t'currency'           => 'PKR',\n`;
  php += `\t\t\t'sku'                => ${phpStr(p.sku)},\n`;
  php += `\t\t\t'shirt_details'      => ${phpStr(p.shirt_details)},\n`;
  php += `\t\t\t'trouser_details'    => ${phpStr(p.trouser_details)},\n`;
  php += `\t\t\t'dupatta_details'    => ${phpStr(p.dupatta_details)},\n`;
  php += `\t\t\t'embroidery_details' => ${phpStr(p.embroidery_details)},\n`;
  php += `\t\t\t'printing_details'   => ${phpStr(p.printing_details)},\n`;
  php += `\t\t\t'colors'             => ${phpArr(p.colors)},\n`;
  php += `\t\t\t'fabric_specs'       => ${phpArr(p.fabric_specs)},\n`;
  php += `\t\t\t'care_instructions'  => ${phpStr(p.care_instructions)},\n`;
  php += `\t\t\t'availability'       => ${phpStr(p.availability)},\n`;
  php += `\t\t\t'in_stock'           => ${p.in_stock ? 'true' : 'false'},\n`;
  php += `\t\t\t'image_urls'         => array( ${imgs.join(', ')} ),\n`;
  php += `\t\t\t'video_url'          => $vid_url,\n`;
  php += `\t\t\t'product_url'        => home_url( ${phpStr('/product/' + p.slug + '/')} ),\n`;
  php += `\t\t\t'is_featured'        => ${p.is_featured ? 'true' : 'false'},\n`;
  php += `\t\t),\n`;
}

php += `\t);\n}\n`;
fs.writeFileSync('./wordpress-theme/jt-collections/inc/catalog-data.php', php);
console.log('Synced JSON, CSV, and PHP catalog-data.php for', DEFAULT_PRODUCTS.length, 'products.');
