Hello Shikalbaha (হ্যালো শিকলবাহা) - static website
Open index.html in a browser, or upload this whole folder to any static host
(Netlify, Cloudflare Pages, GitHub Pages, or a normal web server).
Pages: index, about, gallery, people, history, mosques, alert, contact.
Forms: they send to a Google Sheet once the URL is set in site.js (see setup/FORMS-SETUP.md).
Until then they stay in preview mode and send nothing.
Text in [square brackets] is a placeholder waiting for real, verified information.

Before launch: the share/SEO tags, sitemap.xml and robots.txt use the placeholder
domain https://hello-shikalbaha.example . Once the real domain is known, replace it
everywhere, e.g. (macOS):
  sed -i '' 's|https://hello-shikalbaha.example|https://YOUR-DOMAIN|g' *.html sitemap.xml robots.txt
Styling lives in styles.css; the only inline styles left are per-photo object-position
(how each photo is cropped), which belong with the image.
