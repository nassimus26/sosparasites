# Bilingual SEO routing

Production keeps the existing language domains: `sosparasites.fr` for French and
`sosparasites.com` for English. Deploy the same `website/` directory to both.
No `/fr/` or `/en/` migration is needed.

- Article paths live in `includes/blog_data.php` under `slugs.fr` and `slugs.en`.
  Keep published slugs stable when changing a title. The original `slug` remains
  the legacy identifier for permanent redirects from `article.php?slug=...`.
  The bare `/article.php` endpoint (including an empty slug or tracking query)
  permanently redirects to the bed-bug guide it displayed before the migration.
  Keep this compatibility redirect after Google updates its index; old links
  and bookmarks still depend on it. Unknown nonempty slugs remain 404s.
- Services live in `includes/services_data.php`. Cafards/blattes share one
  canonical page; `/sos-blatte` redirects to `/sos-cafard`.
- `sitemap.xml` and `robots.txt` are served dynamically by Apache rewrites.
  The checked-in sitemap is only a French snapshot; rewrite support is required
  for the dynamic, domain-specific version.
- Apache 2.4 needs mod_rewrite and permission to use these `.htaccess` rules,
  including `Options -MultiViews`. Unknown article/service identifiers return 404.
- There are 20 preserved articles and 13 service pages in each language.
  New services should reflect services actually offered, with specific copy in
  both languages, rather than adding unsupported pest categories.

Local verification:

```sh
php -S 127.0.0.1:8098 -t website website/router.php
# In another terminal:
python3 tests/seo_routes.py
```

The HTTP checks cover both domains via Host headers: sitemap entries, canonical
and hreflang, language, JSON-LD parsing, internal links, redirects and 404s.
The PHP server exercises application routing, not Apache's rewrite engine.
After deployment, verify `/sitemap.xml`, `/robots.txt`, one legacy article redirect
and a translated service URL on each real domain, then submit each domain's
sitemap in its Google Search Console property. No deployment or Search Console
submission is performed by these tests.
