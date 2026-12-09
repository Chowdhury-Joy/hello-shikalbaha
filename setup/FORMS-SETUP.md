# Connecting the website forms to a Google Sheet

Takes about 5 minutes. Do it once, from the Google account that should own the submissions.

## 1. Make the Sheet
1. Go to <https://sheets.new> and name the sheet, for example **Hello Shikalbaha – submissions**.
2. In the menu, open **Extensions → Apps Script**.
3. Delete everything in the editor, paste the whole of `setup/google-apps-script.gs`, and press **Save** (the disk icon).

## 2. Publish it as a web app
1. Click **Deploy → New deployment**.
2. Click the gear next to "Select type" and choose **Web app**.
3. Set **Execute as: Me** and **Who has access: Anyone**.
4. Click **Deploy**. Google asks you to authorise access to your spreadsheet: choose your account, then **Advanced → Go to … (unsafe) → Allow**. ("Unsafe" only means Google hasn't reviewed your own script.)
5. Copy the **Web app URL**. It ends in `/exec`.

Check it works by opening that URL in a browser. You should see `{"ok":true,"service":"hello-shikalbaha-forms"}`.

## 3. Put the URL into the website
In `site.js`, at the top, set:

```js
formEndpoint: 'https://script.google.com/macros/s/XXXX/exec',
```

Then commit and push. Until this is set, the forms stay in preview mode: they show a message and send nothing.

## What you get
- An **Alert sign-ups** tab: time, phone (always written as `01XXXXXXXXX`) and the page it came from. A number that is already on the list is not added again.
- A **Stories** tab: time, which form, name, contact, message and page.
- Times are in Bangladesh time.

## If you change the script later
Use **Deploy → Manage deployments → Edit (pencil) → Version: New version → Deploy**. This keeps the same URL. A *new* deployment gives a new URL, which you would then have to put into `site.js` again.

## Good to know
- The web app URL is public, so anyone who finds it could post to it. A hidden spam trap catches most bots. If junk ever gets through, delete those rows, or redeploy to get a new URL.
- Phone numbers are personal data. Share the Sheet only with people who need it, and remove a number whenever someone asks.
