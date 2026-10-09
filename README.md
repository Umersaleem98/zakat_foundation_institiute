<p align="center">
  <img src="public/templates/assets/images/logo/logo-zfi-zfa.png" width="420" alt="Zakat Foundation Institute">
</p>

<h1 align="center">Zakat Foundation Institute</h1>
<p align="center">Education, humanitarian leadership, philanthropy, and professional development.</p>
<p align="center">
  <a href="https://zfi.infinityfreeapp.com/"><strong>Live Laravel Website</strong></a>
  &nbsp; · &nbsp;
  <a href="https://www.zfinstitutes.com/"><strong>Official ZFI Website</strong></a>
  &nbsp; · &nbsp;
  <a href="CHATBOT-KNOWLEDGE.md"><strong>Chatbot Content Guide</strong></a>
</p>

![ZFI Global Footprint](docs/images/global-footprint.png)

## Website and design

The Laravel site includes academic program pages, faculty and management profiles, alumni testimonials, student stories, research, training, and contact inquiries. Shared blue and green colors, reusable page headers, responsive layouts, compressed WebP photographs, and SVG artwork keep the design consistent.

| Explore | Live page |
| --- | --- |
| Programs | [Academic pathways](https://zfi.infinityfreeapp.com/programs) |
| Alumni | [Alumni testimonials](https://zfi.infinityfreeapp.com/alumni) |
| Student stories | [Student experiences](https://zfi.infinityfreeapp.com/student-stories) |
| Global Footprint | [Homepage infographic](https://zfi.infinityfreeapp.com/#global-footprint) |
| Contact | [Contact and admissions inquiries](https://zfi.infinityfreeapp.com/contact-us) |

### Alumni testimonials

Circular portraits, profile details, quotes, and accessible slider controls.

![Alumni testimonial page](docs/images/alumni-testimonials.png)

### Student story pages

A clear reading layout with student information, story text, quotations, and related stories.

![Student story page](docs/images/student-story.png)

## Local setup

Requires PHP 8.2 or newer, Composer, and a supported database. Public front-end assets are included.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

On Windows, copy `.env.example` to `.env` in your editor or with PowerShell. Set `APP_URL` and database settings in the private `.env`, then:

```sh
php artisan migrate
php artisan db:seed --class=ChatbotKnowledgeSeeder
php artisan serve
```

`DemoContentSeeder` optionally adds fictional demonstration profiles. Review seeders before running them on an existing production database. Preserve the existing `APP_KEY` when updating an installed site.

## Edit the chatbot

Edit [`database/data/chatbot-knowledge.json`](database/data/chatbot-knowledge.json). It contains approved FAQ answers, question variants, source-page paths, and website information. Saved changes are read on the next request. Upload this file to `/htdocs/database/data/` to update InfinityFree; a local edit does not automatically update hosting.

Read [the content guide](CHATBOT-KNOWLEDGE.md) for examples. Exact FAQ matches return the approved answer. Other questions use website content search, with optional OpenAI generation when enabled and API credit is available.

Keep API keys in the private `.env`. Do not place credentials or private student information in the knowledge file. Current records include explicitly identified sample profiles and stories.

## Customize pages and images

| File or directory | Purpose |
| --- | --- |
| `config/page_headers.php` | Page titles, descriptions, and banner mapping |
| `config/site.php` | Website links and Global Footprint figures |
| `public/templates/assets/css/theme-polish.css` | Shared blue/green theme and latest component styling |
| `public/templates/assets/css/pages/` | Page-specific CSS |
| `public/templates/images/banners/modern/` | Responsive page banners in WebP |
| `config/media.php` | Optimized image mappings |
| `resources/views/layouts/home/` | Shared header, footer, homepage sections, and chatbot |
| `resources/views/pages/templates/` | Public page templates |

Use relevant banner images from the existing page mapping. Keep photographs in compressed WebP and vector artwork in SVG. A photograph wrapped in SVG is still a raster image.

## Deployment

See [UPDATED-CODE-README.md](UPDATED-CODE-README.md) for the current deployment and application paths. Serve Laravel from `public/` and keep private environment files, runtime caches, and dependencies out of Git. InfinityFree uses the existing root rewrite configuration and uploaded Composer dependencies.
