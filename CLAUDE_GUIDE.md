# HTML to WordPress conversion guide

Read this before converting an HTML template into this theme. Companion plugin: `wptheme-data-uploader`.

## Deliverables for each project
1. `wptheme.zip`: the updated theme, including `acf-json/`.
2. `theme-data.zip`: JSON files only for the uploader, no images. The plugin itself is never edited per project.

## Workflow
1. Read every HTML page fully, including its CSS/JS includes.
2. Send the developer a mapping table (pages, shared sections, CPTs, global fields) and wait for approval.
3. Build the theme, then the data zip.
4. Test: import on a clean WordPress, open every page, compare with the HTML, check debug.log.

## Where content goes
| Found in the HTML | Implementation |
|---|---|
| Same on every page | Theme Options (`acf-json/group_global.json`), read with `wpt_option()` |
| Same section + same content on several pages | `template-parts/sections/*.php` + Theme Options (see `faq.php`) |
| Same design, different content | `template-parts/sections/*.php` + page fields (see `cta.php`, `inner-banner.php`) |
| Repeating items with their own identity | CPT as `acf-json/post_type_{slug}.json` + section part (see `services-grid.php`) |
| Categories / filters for those items | Taxonomy as `acf-json/taxonomy_{slug}.json` (see `taxonomy_service_category.json`) |
| One page only | Field group located on that page template (see `group_about.json`) |
| Navigation | WordPress menus |

## Code rules
- **Images:** every ACF image field and featured image uses `@media:placeholder`. Do not put content images from the HTML into the theme or the data zip. Print images with `wpt_image()`, or pass the ID through `wpt_image_id()`, so empty fields fall back to the default image.
- Create **all** post types, taxonomies and field groups as ACF JSON in `acf-json/`. Never call `register_post_type()` or `register_taxonomy()` in PHP.
- Keep the HTML markup, classes and IDs as they are, so the original CSS/JS keeps working.
- `functions.php` only loads files. Assets go in `inc/enqueue.php`, copied into `assets/`. No relative `img/...` paths.
- Page templates: `templates/tpl-{name}.php`. Load sections with `wpt_section('name')`.
- Read fields with `wpt_field()`, `wpt_option()`, `wpt_rows()`. Escape all output.
- Image fields return **ID**. Link fields return **array**.
- Field keys are stable and unique (`field_{group}_{name}`). Never rename a key on an existing site.
- Top-level field names must be unique among all groups that appear on the same edit screen.
- Bump `modified` in a field group JSON whenever it changes.
- Add the location rule for every new page template to each shared group it uses (e.g. `group_banner.json`).

## Data zip format
```
theme-data.zip
├── site.json        {"front_page": "home", "posts_page": "blog"}
├── options.json     {"field_name": value, ...}
├── terms.json       {"service_category": [{"slug": "design", "name": "Design", "description": "", "parent": "", "fields": {}}]}  (parents before children)
├── menus.json       {"primary_menu": {"name": "Header Menu", "items": [{"title": "About", "object": "page/about", "children": []}]}}
├── content/*.json   one object or an array of objects
(no media/ folder)
```

A content item:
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
  "terms": {"service_category": ["design"]},
  "featured_image": "@media:placeholder",
  "fields": {
    "about_heading": "Who we are",
    "about_image": "@media:placeholder",
    "some_button": {"title": "Contact", "url": "@url:page/contact", "target": ""},
    "some_repeater": [{"title": "Row 1"}, {"title": "Row 2"}],
    "some_post_object": "@id:service/web-design"
  }
}
```

Tokens (must be the whole string value):
- `@media:placeholder` becomes the ID of the shared default image, which the uploader downloads once
- `@id:type/slug` becomes the post ID
- `@term:taxonomy/slug` becomes the term ID
- `@url:type/slug` becomes the permalink, `@url:home` the home URL

Items are matched by `type` + `slug`. Existing items are skipped unless "Overwrite" is ticked.
SVG files are not imported; keep SVG icons in the theme's `assets/`.
WooCommerce product data is not handled by uploader v1.1.0.
