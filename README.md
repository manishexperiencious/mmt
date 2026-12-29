# WanderTrip for WordPress

The primary site uses Travelfic as its parent, the WanderTrip child theme for presentation, and OTA Core for the WordPress content types and setup screen. See [installation and editing instructions](INSTALL.md). The parent is unchanged.

## Developer setup

Run `docker compose up -d wordpress` and open http://localhost:8787/ to complete the local WordPress installer. The three components are already mounted. Activate the plugin and child theme, then follow step 4 in INSTALL.md. For a different port, set WP_PORT before the initial installation. Use standard WordPress hosting for deployment. The Docker defaults are for local development.

- Edit the PHP templates and hooks under wp-content/themes/ota-travelfic-child. The header and footer use Travelfic filters. Non-travel pages use the parent templates.
- The plugin registers the catalogue, admin fields and page IDs. The sample import comes from wp-content/plugins/ota-core/examples.json. Custom search metadata is stored with WordPress posts.
- Edit shared search, planner and checkout scripts in `public/`. Run `python3 scripts/sync-theme.py` to copy the browser assets into the theme before testing WordPress. Edit the planner and checkout markup in the child theme’s `template-parts/` directory. No build or JavaScript package installation is required on the host.
- Run `python3 scripts/package-wordpress.py` to generate the bundle and individual uploads in dist/.
- To test a fresh demo with Post name permalinks, run `TRAVEL_BASE_URL=http://localhost:8787/ python3 tests/checkout.py` with Python Playwright and Chromium installed. Use the exact site URL from Settings → General.

## Standalone static demo

The checked-in `public/` site serves the same 15 travel pages, eight services, offers carousel, hotel and package collections, eight guides, trip tools, FAQs and demo checkout without a running WordPress server. The homepage's Details links open the selected option directly in demo checkout. Compare shows all matches. Each featured search starts two days after the visitor opens the link.

Vercel serves these static files. Changes made inside LocalWP stay on that PC. To share the current WordPress site temporarily, see [Local Live Links](INSTALL.md#share-a-temporary-local-preview).

1. In Vercel select Add New → Project and import this repository with the project root set to the repository root.
2. Choose Other as the framework. Leave the build command empty. The output directory is public. No environment variables are needed. Select Deploy.

For a local preview run `python3 -m http.server 8000 --directory public` and visit http://localhost:8000.

### Refresh the static demo

1. Use a clean local WordPress demo with the bundled theme, OTA Core samples, the travel homepage and Post name permalinks. Keep the site's title set to WanderTrip. The exporter reads public markup and listings, so keep private or client content out of this demo.
2. Install Python's `lxml` package. Run `python3 scripts/export-static.py http://localhost:8787` using the exact loopback address from WordPress settings. This regenerates the HTML, module scripts, styles and photos in `public/`. The export uses the local checkout for assets, so run against the matching theme.
3. Review the diff and run `python3 tests/discovery.py` and `python3 tests/checkout.py` with Playwright and Chromium installed. Set `TRAVEL_BASE_URL` to the local WordPress URL with a trailing slash to run the same tests on WordPress.

## Travel pages

The homepage defaults to flights. Direct links include `/flights/`, `/hotels/`, `/trains/`, `/buses/`, `/cabs/`, `/holidays/`, `/homestays/` and `/activities/`. Serve the public directory at the domain root.

The shared interface in public/travel.js uses a fixed city list and illustrative schedules and prices. It does not query providers or check whether a particular route exists. My Trips stores saved options in localStorage on the current device. Anyone using the same browser profile can see them. Remove entries on /my-trips/ or clear site data to erase them.

## Try the demo checkout

1. Choose a service, search and select **View details** on a result or saved option.
2. Check the dates, selection and sample price on `/trip-details/`. Use **Back to results** to change the selection.
3. Continue to `/travellers/` and choose **Fill sample names**. Use fictional names only.
4. At `/payment/`, review the travellers and select simulated UPI, card or pay later. Accept the displayed terms. Changing the method requires a new acknowledgement.
5. Finish to view `/confirmation/` and download a text summary. A demo reference cannot be used for travel. The amount paid and amount due are both zero.

No provider receives a reservation or payment. The site has no card, PIN or UPI ID fields. Traveller names are held in session storage for the current checkout and removed from that record on completion. Completed summaries are available under **My trips** in the same tab. Checkout URLs rely on this tab's session storage. Use the service page to start a new checkout.

For browser tests install Python Playwright and Chromium, then run `python tests/checkout.py`. The test starts a local HTTP server and exercises all eight services at phone and desktop widths.

## Itinerary planner

The planner at /planner/ generates downloadable itineraries for Goa, Kerala, Jaipur, Agra, Mumbai, Delhi, Amritsar and Bengaluru. The guides come from the published sample destinations and the child theme's guides.php. There are no accounts, payments, live reservations or CMS connections on the static site.

The WordPress Docker setup uses WordPress's default cache. The changes affect new installations and leave any existing database records intact. Never upload local credentials. The original planning documents and duplicate theme copy are omitted.

## Photo sources

See the [service photos](public/assets/scenes/credits.txt) and [homepage photos](public/assets/discover/credits.txt) for the additional image credits.

- [Lake](https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1) — illustrative hero
- [Goa](https://images.unsplash.com/photo-1512343879784-a960bf40e7f2)
- [Jaipur](https://images.unsplash.com/photo-1599661046289-e31897846e41)
- [Kerala](https://images.unsplash.com/photo-1602216056096-3b40cc0c9944)

- [Airplane wing](https://images.unsplash.com/photo-1436491865332-7a61a109cc05)
- [Agra](https://images.unsplash.com/photo-1564507592333-c60657eea523)

Icons from [Lucide](https://lucide.dev/) are included with their license in public/lucide-license.txt.
