# WanderTrip for Vercel

1. Unzip the Vercel package and add its contents to a GitHub repository. Keep vercel.json and the public folder at the repository root.
2. In Vercel select Add New → Project and import the repository.
3. Choose Other as the framework. Leave the build command empty. The output directory is public. No environment variables are needed. Select Deploy.

For a local preview run `python3 -m http.server 8000 --directory public` and visit http://localhost:8000.

## Travel pages

The homepage defaults to flights. Direct links include `/flights/`, `/hotels/`, `/trains/`, `/buses/`, `/cabs/`, `/holidays/`, `/homestays/` and `/activities/`. Serve the public directory at the domain root.

The shared interface in public/travel.js uses a fixed city list and illustrative schedules and prices. It does not query providers or check whether a particular route exists. My Trips stores saved options in localStorage on the current device. Anyone using the same browser profile can see them. Remove entries on /my-trips/ or clear site data to erase them.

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
