# Al-Huda Static Theme

Version: 1.0.0

This classic WordPress theme was generated from the `static-site/` directory in the supplied archive.

## Included
- 14 static HTML page designs converted into PHP page templates.
- Original CSS, JavaScript, and image assets.
- WordPress title-tag support and `wp_head()` / `wp_footer()` hooks.
- Automatic creation of the 14 matching WordPress Page records on theme activation, without overwriting existing pages with matching slugs.
- Sets Home as the static front page only when the site does not already have a front page configured.
- Page-level Rank Math fields can be used because actual WordPress Page records are created.

## Important content limitation in version 1.0.0
This is a visual/theme deployment build. The original HTML body content remains inside the PHP theme templates. The Gutenberg content editor does not control those hardcoded page bodies. An admin notice explains this when editing one of the imported pages.

To make the page body content editable in WordPress, a separate content migration is required. Recommended next step: convert suitable text and media areas into Gutenberg blocks or ACF fields while retaining the custom theme layout and CSS.

## Important form limitation
The original JavaScript intercepts the trial/contact form submissions and displays a success message in the browser. It does not send the form data to WordPress, email, a CRM, or a database. Connect the forms to a real form handler (for example, a WordPress form plugin or a custom secure endpoint) before using them for live leads.

## Other items to review before production
- The social media links currently use `#` placeholders in the source HTML.
- Review all contact details and the displayed address.
- The CSS contains one externally hosted Unsplash background image and imports Google Fonts.
- The Blog page is the supplied static blog listing page. Individual post templates/content were not included in the `static-site/` directory.

## Install by ZIP
1. In WordPress, open Appearance > Themes > Add New > Upload Theme.
2. Upload `alhuda-static-theme.zip`.
3. Activate the theme.
4. Open Pages and confirm the page records were created.
5. Open Settings > Reading and confirm Home is selected as the homepage if it was not already configured.
6. Test the front end and all page links.

## Deploy with WP Pusher
1. Create a GitHub repository for this theme.
2. Put the **contents of this folder** at the repository root (so `style.css` and `functions.php` are at the top level). Do not push the outer ZIP or the original Next.js project.
3. Commit and push to the branch you want WP Pusher to track.
4. In WordPress, use WP Pusher > Install Theme and connect the repository.
5. Select the branch and enable Push-to-Deploy if desired.
6. For an existing installation, use WP Pusher's "Link installed theme" option only when the installed theme folder name matches the Git repository name.
7. Make a small safe change to a CSS value, push it, and verify the update on a staging site.

## Theme structure
- `page-home.php`: Home design (used when the Home page is selected as the static homepage)
- `page-{slug}.php`: Individual static page designs
- `header.php` / `footer.php`: WordPress document wrapper and required hooks
- `functions.php`: theme setup, asset loading, page creation
- `assets/css/style.css`: original static-site styles
- `assets/js/main.js`: original static-site interactions
- `assets/images/`: original images
