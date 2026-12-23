"""Save the local site as plain HTML for GitHub Pages: python bin/preview.py <empty output folder>"""
import pathlib, re, sys, urllib.error, urllib.parse, urllib.request

SITE, BASE = 'http://localhost:8088', '/Rob-The-Toolman'
FAST = 'http://127.0.0.1:8088'  # Python waits 2 seconds per file on "localhost" on Windows
out = pathlib.Path(sys.argv[1])
if out.exists() and any(out.iterdir()):
    sys.exit(f'{out} is not empty')
queue, seen, bad = ['/'], set(), []


def save(path, data):
    f = out / urllib.parse.unquote(path).lstrip('/')
    if path.endswith('/'):
        f = f / 'index.html'
    f.parent.mkdir(parents=True, exist_ok=True)
    f.write_bytes(data)


def clean(html):
    html = re.sub(r'<link[^>]+(?:wp-json|/feed/|xmlrpc|\?p=|shortlink|rel=.canonical)[^>]*>', '', html)
    html = re.sub(r'<meta name=.robots.[^>]*>', '', html)
    html = re.sub(r'<form\b[^>]*role="search".*?</form>', '', html, flags=re.S)  # search needs WordPress
    html = html.replace('href="/"', f'href="{BASE}/"')
    return html.replace('<head>', '<head>\n<meta name="robots" content="noindex, nofollow">', 1).replace('</head>', '<style>header a[href^="tel:"] { margin-left: auto; }</style>\n</head>', 1)


while queue:
    path = queue.pop()
    if path in seen:
        continue
    seen.add(path)
    try:
        with urllib.request.urlopen(urllib.request.Request(FAST + path, headers={'Host': 'localhost:8088'})) as r:
            data, kind = r.read(), r.headers.get_content_type()
            if r.geturl() != FAST + path:
                bad.append(f'redirect {path} -> {r.geturl()}')
    except urllib.error.HTTPError as e:
        bad.append(f'{e.code} {path}')
        continue
    if kind == 'text/html':
        html = clean(data.decode())
        found = re.findall(re.escape(SITE) + r'(/[^\s"\'<>)#?,]*)', html)
        data = html.replace(SITE, BASE).replace(SITE.replace('/', '\\/'), BASE.replace('/', '\\/')).encode()
    elif kind == 'text/css':
        found = [urllib.parse.urljoin(path, u) for u in re.findall(r'url\(["\']?(?!data:|#)([^"\')?#]+)', data.decode())]
    else:
        found = []
    save(path, data)
    queue += found
(out / '.nojekyll').touch()
print(len(seen), 'files,', sum(p.endswith('/') for p in seen), 'pages')
print('\n'.join(bad) or 'no broken links')
sys.exit(bool(bad))
