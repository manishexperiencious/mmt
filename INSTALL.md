# Install WanderTrip on WordPress

Use a WordPress site with PHP 8.1 or later and WordPress 6.5 or later. Start on staging or make a backup before changing an existing site. No Redis, payment gateway or paid plugins are required.

## Install the three components

Extract the outer WanderTrip-WordPress.zip once. Keep the three smaller ZIP files compressed. Sign in to your site's WordPress dashboard at /wp-admin/.

1. Under Appearance → Themes → Add New Theme → Upload Theme, install **travelfic.zip** (the original Travelfic 1.3.3 parent). Leave it installed. If Travelfic is already installed, keep the current compatible version.
2. Under Plugins → Add New Plugin → Upload Plugin, install and activate **ota-core.zip** (WanderTrip OTA Core).
3. Under Appearance → Themes → Add New Theme → Upload Theme, install and activate **ota-travelfic-child.zip**. The active theme should be WanderTrip OTA (Travelfic Child).
4. Open **WanderTrip** in the dashboard sidebar. For the complete demo, select **Set the travel page as the site homepage** and **Publish editable sample listings and four destinations**. Click **Create missing pages and apply selections**. The homepage choice replaces the current front-page setting. Leave it unchecked to keep your homepage and use the View link for the travel home page instead.
5. Open the site. With Post name permalinks, a fresh site has /flights/, /hotels/, /trains/, /buses/, /cabs/, /holidays/, /homestays/, /activities/, /planner/ and /my-trips/. If a slug was taken, use the View links in WanderTrip. If pretty links return 404, save Settings → Permalinks and check your host's WordPress rewrite settings.

The parent theme may suggest importing another demo or adding Tourfic or WooCommerce. Skip those steps for this site. Keep the parent installed when updating the child.

## Share a temporary Local preview

1. In Local, start the site you want to share. If you have both `waandertrip.local` and `wandertrip.local`, check the selected domain and click **Open site** first.
2. Sign in to a free Local account using the profile icon. Select the site and click **Enable** next to **Live Link** or open **Tools → Live Links**.
3. On the other computer, open the generated HTTPS URL and enter the Live Link credentials when prompted. Share those preview details privately. Keep WordPress admin and Local account passwords to yourself.
4. Keep the original PC awake, connected to the internet and running Local with the site started. Disable the Live Link after the preview.

The second computer only needs a browser. Saved trips and demo confirmations stay in the original browser. A GitHub push does not transfer a Local database or enable a Live Link.

## Edit the site

- **Settings → General** controls the site name. Use the WordPress custom logo setting to replace the text logo.
- **Pages** controls the main headings and introductory text. Use the WanderTrip page list to find each page. Keep the generated pages published.
- **Flight Routes, Hotels, Trains, Bus Routes, Cab Routes, Holiday Packages, Homestays and Activities** control search options. Publish a title and positive base price in INR. Leave cities blank to match any route or limit results to selected cities. Activities also support an interest filter. The title appears in results. The editor content and featured image appear on the individual listing page.
- **Destinations** controls cards and itineraries. Add a unique title, a short excerpt, a featured image and up to four daily suggestions, one per line. A destination needs at least one suggestion to appear. The search form uses a separate fixed list of 12 cities.
- **Offers** controls homepage promotions. Add a title, description and optional featured image. Offers are editorial and do not change prices.

## Try demo checkout

Search and choose **View details**, then **Continue to travellers** and **Fill sample names**. Review the simulated method, accept its terms and finish. Download the sample summary or reopen it from **My trips** in the same tab.

This demo has no live supplier connection, real payment handling, ticket issuance or central booking records. Prices are examples adjusted for quantity and class. No real customer data is needed. Saved options stay in that browser profile. Completed demos stay in the tab session. The setup button can be used again to restore missing pages without replacing unrelated pages or importing the initial examples twice.

## Updating an existing WanderTrip site to child theme 1.3.1

Back up any changes you made directly to the child theme files. Under Appearance → Themes → Add New Theme → Upload Theme choose ota-travelfic-child.zip, click Install Now, then Replace current with uploaded. Keep the parent and OTA Core installed. The existing travel pages and catalogue are reused. Refresh the site after installation.

- Choose FAQs → Add New. Use the question as the title and write the answer in the editor. Under Show on website select a service, Homepage or All travel pages, then publish. Internal only keeps the entry off the website.
- A featured image on a travel page replaces its default hero photograph. Featured images on destination posts control the guide cards.
- Route shortcuts use the current search dates, passenger count and class. The budget estimator uses manually entered group costs. Budget and checklist changes last until the page reloads.

## Homepage update 1.3

Replace only the child theme ZIP as described above. No new page setup or sample import is required. The homepage includes a swipeable offers carousel with category filters, featured hotels, holiday packages and destination guides. View all expands each section in place.

Published WordPress offers appear first. The theme adds sample promotions from the current catalogue. Hotel and package prices come from their WordPress listings. City-neutral listings can appear in multiple cities. Set a destination on a listing to restrict it to that city. Use a featured image to replace the default artwork. Details opens the individual listing and Compare searches the city for dates starting two days ahead.

Delhi, Mumbai, Amritsar and Bengaluru guides are included in the theme. A published Destination using the same title and at least one itinerary day takes precedence. The catalogue's search cities are separate from the itinerary guides.
