# Edit the website assistant knowledge

Edit database/data/chatbot-knowledge.json in UTF-8. It is private application data, outside the public folder. This is content retrieval, not model training.

The faqs list contains curated answers. Each entry has id, title, source_path, questions (an array of alternative phrasings), answer, and enabled (true or false). Exact question matches ignore capitalization and punctuation and return your curated answer without an OpenAI call. Related wording also participates in website content search; add question variants when a wording does not match well. Keep every answer factual and consistent with the linked public page.

The documents list holds longer information. Add entries with title, source_path, content, and enabled. Use a relative public route like /master-of-arts; external links are rejected. Unknown questions still receive an honest no-information response. Do not put passwords, API keys, private student details, or unpublished information here: this content can be shown to visitors and sent to OpenAI when enabled.

Example document:
{"title":"Program information","source_path":"/programs","content":"Paste verified public program information here.","enabled":true}

Save valid JSON (double quotes, no trailing commas). The chatbot reads the file on each request: no migration, seed command, or retraining is needed. For local edits, save the local file. For live edits, upload only this JSON file into /htdocs/database/data/ in the InfinityFree file manager, replacing the previous version. A local edit does not automatically update production. Invalid JSON is ignored and normal database content remains available.

Existing public page snapshots remain in chatbot_documents and database/data/chatbot-pages.json. Active faculty, alumni and student stories continue to come from the database. This new file supplements them; it does not edit website pages.

OpenAI generative responses require available API credit. Curated FAQ responses and website excerpts work without credit.
