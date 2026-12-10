"""Run against: php -S 127.0.0.1:8098 -t website website/router.php"""
import http.client
import json
import re
import xml.etree.ElementTree as ET

COUNT = 0

def get(path, lang='fr'):
    global COUNT
    conn = http.client.HTTPConnection('127.0.0.1', 8098)
    conn.request('GET', path, headers={'Host': 'sosparasites.' + ('com' if lang == 'en' else 'fr')})
    res = conn.getresponse()
    body = res.read().decode()
    COUNT += 1
    assert 'Fatal error' not in body and 'Warning:' not in body, (path, body[:300])
    return res.status, dict(res.getheaders()), body

ns = {'s': 'http://www.sitemaps.org/schemas/sitemap/0.9', 'x': 'http://www.w3.org/1999/xhtml'}
for lang in ['fr', 'en']:
    origin = 'https://sosparasites.' + ('com' if lang == 'en' else 'fr')
    status, _, body = get('/sitemap.xml', lang)
    assert status == 200
    entries = ET.fromstring(body).findall('s:url', ns)
    assert len(entries) == 40
    seen = set()
    for entry in entries:
        url = entry.find('s:loc', ns).text
        assert url.startswith(origin + '/') and url not in seen and 'article.php' not in url
        seen.add(url)
        path = url.removeprefix(origin)
        status, _, html = get(path, lang)
        assert status == 200, (path, status)
        canonical = re.findall(r'<link rel="canonical" href="([^"]+)"', html)
        assert canonical == [url], (path, canonical)
        assert f'<html lang="{lang}"' in html
        for alternate in entry.findall('x:link', ns):
            target = alternate.attrib['href']
            assert f'hreflang="{alternate.attrib["hreflang"]}" href="{target}"' in html
        if path.startswith(('/blog/', '/sos-')):
            assert len(re.findall(r'<h1\b', html)) == 1
            for block in re.findall(r'<script type="application/ld\+json">(.*?)</script>', html, re.S):
                json.loads(block)
            status, headers, _ = get(path + '/', lang)
            assert status == 301 and headers['Location'] == url
            for target in re.findall(r'href="(/(?:blog/|sos-)[^"]+)"', html):
                assert get(target, lang)[0] == 200, target
    for path in ['/blog/not-a-real-article', '/article.php?slug=unknown', '/article.php?slug[]=x', '/sos-unavailable', '/service.php']:
        status, headers, _ = get(path, lang)
        assert status == 404 and headers.get('X-Robots-Tag') == 'noindex', (path, status)
    status, headers, _ = get('/article.php?slug=comment-se-debarrasser-des-punaises-de-lit', lang)
    assert status == 301
    target = '/blog/how-to-get-rid-of-bed-bugs' if lang == 'en' else '/blog/comment-se-debarrasser-des-punaises-de-lit'
    assert headers['Location'] == origin + target
    for legacy_path in ['/article.php', '/article.php?slug=', '/article.php?slug=%20', '/article.php?utm_source=google']:
        status, headers, _ = get(legacy_path, lang)
        assert status == 301 and headers['Location'] == origin + target, (legacy_path, headers)
        assert get(target, lang)[0] == 200
    assert origin + '/sitemap.xml' in get('/robots.txt', lang)[2]

for path, lang, target in [
    ('/article.php?lang=en', 'fr', 'https://sosparasites.com/blog/how-to-get-rid-of-bed-bugs'),
    ('/article.php?lang=fr', 'en', 'https://sosparasites.fr/blog/comment-se-debarrasser-des-punaises-de-lit'),
    ('/sos-blatte', 'fr', 'https://sosparasites.fr/sos-cafard'),
    ('/sos-punaise-de-lit', 'en', 'https://sosparasites.com/sos-bed-bugs'),
    ('/blog/how-to-get-rid-of-bed-bugs', 'fr', 'https://sosparasites.fr/blog/comment-se-debarrasser-des-punaises-de-lit'),
    ('/article.php?slug=comment-se-debarrasser-des-punaises-de-lit&lang=en', 'fr', 'https://sosparasites.com/blog/how-to-get-rid-of-bed-bugs'),
    ('/sos-punaise-de-lit?lang=en', 'fr', 'https://sosparasites.com/sos-bed-bugs'),
]:
    status, headers, _ = get(path, lang)
    assert status == 301 and headers['Location'] == target, (path, headers)
print(f'Passed {COUNT} HTTP checks across French and English routes.')
