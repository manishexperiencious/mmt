# WanderTrip for WordPress

The primary site uses Travelfic as its parent, the WanderTrip child theme for presentation, and OTA Core for the WordPress content types and setup screen. See [installation and editing instructions](INSTALL.md). The parent is unchanged.

## Developer setup

Run `docker compose up -d wordpress` and open http://localhost:8787/ to complete the local WordPress installer. The three components are already mounted. Activate the plugin and child theme, then follow step 4 in INSTALL.md. For a different port, set WP_PORT before the initial installation. Use standard WordPress hosting for deployment. The Docker defaults are for local development.

- Edit the PHP templates and hooks under wp-content/themes/ota-travelfic-child. The header and footer use Travelfic filters. Non-travel pages use the parent templates.
- The plugin registers the catalogue, admin fields and page IDs. The sample import comes from wp-content/plugins/ota-core/examples.json. Custom search metadata is stored with WordPress posts.
- Shared browser code, planner and checkout markup come from public/. After editing those files run `python3 scripts/sync-theme.py` and commit the generated assets and template parts. No build or JavaScript package installation is required on the host.
- Run `python3 scripts/package-wordpress.py` to generate the bundle and individual uploads in dist/.
- To test a fresh demo with Post name permalinks, run `TRAVEL_BASE_URL=http://localhost:8787/ python3 tests/checkout.py` with Python Playwright and Chromium installed. Use the exact site URL from Settings → General.

## Standalone static demo

The optional public/ build remains independent of WordPress and uses fixed data. Vercel serves this static version only. WordPress admin edits are visible on the WordPress installation.

1. Unzip the Vercel package and add its contents to a GitHub repository. Keep vercel.json and the public folder at the repository root.
2. In Vercel select Add New → Project and import the repository.
3. Choose Other as the framework. Leave the build command empty. The output directory is public. No environment variables are needed. Select Deploy.

For a local preview run `python3 -m http.server 8000 --directory public` and visit http://localhost:8000.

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

The planner at /planner/ generates downloadable itineraries for Goa, Kerala, Jaipur and Agra. Edit public/planner.js to change the suggestions. There are no accounts, payments, live reservations or CMS connections on the static site.

The optional WordPress source is for separate development. Its Docker setup uses WordPress's default cache. The changes affect new installations and leave any existing database records intact. Never upload local credentials. The original planning documents and duplicate theme copy are omitted.

## Photo sources

- [Lake](https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1) — illustrative hero
- [Goa](https://images.unsplash.com/photo-1512343879784-a960bf40e7f2)
- [Jaipur](https://images.unsplash.com/photo-1599661046289-e31897846e41)
- [Kerala](https://images.unsplash.com/photo-1602216056096-3b40cc0c9944)

- [Airplane wing](https://images.unsplash.com/photo-1436491865332-7a61a109cc05)
- [Agra](https://images.unsplash.com/photo-1564507592333-c60657eea523)

Icons from [Lucide](https://lucide.dev/) are included with their license in public/lucide-license.txt.
