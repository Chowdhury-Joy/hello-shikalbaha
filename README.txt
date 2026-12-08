Hello Shikalbaha (হ্যালো শিকলবাহা) - static website
Open index.html in a browser, or upload this whole folder to any static host
(Netlify, Cloudflare Pages, GitHub Pages, or a normal web server).
Pages: index, about, gallery, people, history, alert, contact.
Not yet working: the story form (contact.html) and the alert sign-up box only look
like forms; connect them to a form service before launch.
Text in [square brackets] is a placeholder waiting for real, verified information.

Before launch: the share/SEO tags, sitemap.xml and robots.txt use the placeholder
domain https://hello-shikalbaha.example . Once the real domain is known, replace it
everywhere, e.g. (macOS):
  sed -i '' 's|https://hello-shikalbaha.example|https://YOUR-DOMAIN|g' *.html sitemap.xml robots.txt
Styling lives in styles.css; the only inline styles left are per-photo object-position
(how each photo is cropped), which belong with the image.
