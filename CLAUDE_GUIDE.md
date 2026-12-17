# HTML to WordPress conversion guide

Read this before converting an HTML template into this theme. Companion plugin: `wptheme-data-uploader`.

## The most important rule
Write the theme the way a WordPress developer writes it by hand. A developer must be able to open
`front-page.php` or `templates/tpl-about.php`, read it top to bottom, and see the whole page.

## Coding style
- Page-specific sections are written **inline in the page template**, in the same order as the HTML,
  each starting with a comment: `<!-- Hero Section -->`.
- Set `$page_id = get_the_ID();` once and read fields with `get_field( 'field_name', $page_id )`.
- Global fields: `get_field( 'field_name', 'option' )`. CPT fields: `get_field( 'field_name', $service->ID )`.
- Declare a section's variables directly above that section's markup.
- Image fields return an ID: `wp_get_attachment_image( $id, 'full' )`.
- Link fields return an array: `$button['url']`, `$button['title']`.
- Repeaters: `$items = get_field( ... );` then `if ( $items ) : foreach ( $items as $item ) :`.
- Escape output: `esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`.
- Create a file in `template-parts/` **only** when a section is used on two or more pages. Include it
  with its own explicit line: `get_template_part( 'template-parts/testimonials' );`

## Do NOT
- Wrap ACF or WordPress functions in custom helpers (`wpt_field()`, `wpt_image()`, `wpt_section()`, `wpt_bg()` etc.).
- Loop over an array of section names to render a page.
- Split a single-page section into its own template part.
- Build render engines, section registries or config-driven templates.

## Example
```php
<!-- About Section -->
<?php
$about_heading = get_field( 'about_heading', $page_id );
$about_image   = get_field( 'about_image', $page_id );
?>
<section class="about-section">
	<h2><?php echo esc_html( $about_heading ); ?></h2>
	<?php if ( $about_image ) echo wp_get_attachment_image( $about_image, 'full' ); ?>
</section>
```

## ACF
- All field groups, CPTs and taxonomies are ACF JSON in `acf-json/`. No `register_post_type()` or `register_taxonomy()` in PHP.
- **One field group per page template**, with **one tab per section**, tabs in the same order as the page.
- A shared section with per-page content (banner, CTA) gets its tab in each page's group, with the same field names.
- A shared section with the same content everywhere goes in Theme Options (`group_global.json`).
- Field keys are unique: `field_{group}_{name}`. Image fields return **ID**, link fields return **array**.

## Images
Every ACF image field and featured image is `@media:placeholder` in the data JSON. The uploader downloads
the default image once and reuses its ID. No content images in the theme or the data zip.

## Workflow
1. Read every HTML page fully, including its CSS/JS includes.
2. Show the developer a mapping (pages, sections/tabs, shared parts, Theme Options, CPTs, taxonomies, menus) and wait for approval.
3. Build the theme, keeping the original HTML markup, classes and IDs. Assets go in `assets/` and `inc/enqueue.php`.
4. Build `theme-data.zip` (JSON only). The plugin itself is not edited per project.
5. Test: import on a clean WordPress, open every page, compare with the HTML, check debug.log.

## Data zip format
```
theme-data.zip
├── site.json        {"front_page": "home", "posts_page": "blog"}
├── options.json     {"field_name": value}
├── terms.json       {"service_category": [{"slug": "design", "name": "Design", "description": "", "parent": "", "fields": {}}]}
├── menus.json       {"primary_menu": {"name": "Header Menu", "items": [{"title": "About", "object": "page/about", "children": []}]}}
└── content/*.json   one object or an array of objects
```

A content item (tabs do not appear in the data, only field names):
```json
{
  "type": "page",
  "slug": "about",
  "title": "About Us",
  "status": "publish",
  "template": "templates/tpl-about.php",
  "content": "",
  "excerpt": "",
  "menu_order": 0,
  "featured_image": "@media:placeholder",
  "terms": {},
  "fields": {
    "about_heading": "Who we are",
    "about_image": "@media:placeholder",
    "some_button": {"title": "Contact", "url": "@url:page/contact", "target": ""},
    "some_repeater": [{"title": "Row 1"}, {"title": "Row 2"}]
  }
}
```

Tokens (whole string value): `@media:placeholder`, `@id:type/slug`, `@term:taxonomy/slug`, `@url:type/slug`, `@url:home`.
Items are matched by `type` + `slug`. Existing items are skipped unless "Overwrite" is ticked.
WooCommerce product data is not handled by the uploader.
