# RAISE SMART (rsmartedu.in) — Laravel

A Laravel 13 rebuild of the rsmartedu.in WordPress site with the same pages, markup,
styles and media. Nothing is loaded from the old WordPress install: every stylesheet,
script, font, image and video is in this repository.

## Setup

Requirements: PHP 8.3+, Composer. (Node is not needed; the site uses no Vite build.)

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate           # creates the SQLite database and the enquiries table
php artisan storage:link      # public/storage -> storage/app/public (images and video)
php artisan serve             # http://127.0.0.1:8000
```

Under XAMPP, point a virtual host's document root at `public/`, or open
`http://localhost/rsmartedu/public/`.

Run the tests with `php artisan test`.

## Pages

| Address | Route name | View |
|---|---|---|
| `/` | `home` | `home/index` |
| `/rsmart-intellect-arts-science` | `programmes.show` | `programmes/arts-science/index` |
| `/rsmart-intellect-engineering` | `programmes.show` | `programmes/engineering/index` |
| `/rsmart-intellect-management` | `programmes.show` | `programmes/management/index` |
| `/admission-2026-27` | `admission` | `admission/index` (standalone, no site header) |
| `/contact-us` | `contact` (POST `contact.store`) | `contact/index` |
| `/privacy-policy` | `privacy-policy` | `privacy-policy/index` |
| POST `/enquiry` | `enquiries.store` | Enquire Now pop-up and admission form |

Form submissions (pop-up, admission page, Contact Us) are stored in the `enquiries` table
(`source` = `enquiry` or `contact`).

## File layout

```
app/
  helpers.php                     storage_asset(), versioned_asset()
  Http/Controllers/               Home, Programme, Admission, Contact, Enquiry
  Http/Requests/                  StoreEnquiryRequest, StoreContactMessageRequest
  Models/Enquiry.php
  Support/ContentRepository.php   reads resources/data/*.php
resources/
  data/navigation.php             header menu
  data/site.php                   phone, e-mail, address, Enquire Now form options
  views/
    layouts/base.blade.php        <html>, <head>, favicons
    layouts/app.blade.php         Astra/Elementor page shell used by every main page
    partials/                     site-assets (CSS), site-header, site-menu, site-footer,
                                  site-scripts (JS), content-open/close, scroll-top,
                                  enquiry-widget, enquiry-form
    home/index.blade.php          + home/partials/<section>.blade.php
    programmes/<programme>/       index + partials/<section>
    contact/, privacy-policy/     index + partials/<section>
    admission/index.blade.php
public/
  vendor/                         Elementor, ElementsKit, Essential Addons, Unlimited
                                  Elements, Astra, jQuery, mediaelement, WPForms CSS,
                                  Bootstrap, Bootstrap Icons, Font Awesome
  css/elementor/                  Elementor page and header/footer stylesheets (post-*.css)
  css/essential-addons/, js/essential-addons/
                                  per-page Essential Addons bundles (eael-<page>.css/js)
  css/programmes/programme.css    layout for the three programme pages (see below)
  css/admission/, js/admission/   admission page styles and script
  css/enquiry/, js/enquiry/       Enquire Now pop-up
  fonts/google/                   Montserrat, Nunito Sans, Open Sans, Roboto, Poppins, ...
  fonts/admission/                Lato and Montserrat for the admission page
storage/app/public/assets/        served at /storage/assets via `php artisan storage:link`
  images/<year>/<month>/          the site's images
  images/admission/               admission page images
  videos/Rsmart-vd-.mp4           homepage background video (≈36 MB 1080p web encode, not in git: copy it by hand)
```

Each page view keeps the original Elementor markup, split into one partial per
top-level section. Their class names and `data-id` attributes are what the stylesheets
in `public/css/elementor` target, so keep them when editing text.

### Programme pages

The programme pages' own Elementor stylesheets (`post-1217/1652/1724.css`) were never
archived and are gone from the live site, so their layout is rebuilt by hand in
`public/css/programmes/programme.css`. It follows the home page's look: Montserrat
headings, Nunito Sans text, orange-to-purple accents. Their Essential Addons bundles
(`eael-1217/1652/1724`) were lost too. They are rebuilt the way the plugin builds them, from
the official Essential Addons 6.1.9 files: the CSS is `general.min.css` plus each widget's
view CSS (advanced tabs; image accordion on Engineering), and the JS is the widgets' view JS.

The "S2P" Instagram sections are hidden: their `[instagram-feed]` shortcode never rendered
on the original site either.
