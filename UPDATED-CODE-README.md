# Updated ZFI Laravel application

This archive contains application source, public assets, migrations, seeders, and the editable chatbot knowledge file. Vendor dependencies, private environment files, database dumps, preview databases, and runtime logs/caches are excluded.

The original local project has already been updated at C:\xampp\htdocs\zakat_foundation_institiute and the public design changes are deployed to https://zfi.infinityfreeapp.com/.

For a fresh installation: install PHP/Composer dependencies with composer install, copy .env.example to a private .env, configure approved database credentials and APP_URL, set/generate APP_KEY appropriately, then run migrations and approved seeders. Preserve the original APP_KEY for an existing deployment. Do not overwrite existing production .env or import demonstration seed content blindly.

Edit database/data/chatbot-knowledge.json for chatbot FAQs and public website content. Keep secrets out of this file. Consult CHATBOT-KNOWLEDGE.md for the schema and production update steps. API-generated answers currently require available OpenAI API credit; curated FAQs work without API access.

Shared theme: public/templates/assets/css/theme-polish.css. Story template: resources/views/pages/templates/student_stories/show.blade.php. Alumni template: resources/views/pages/templates/alumni/index.blade.php. Global Footprint: resources/views/layouts/home/fact.blade.php.
