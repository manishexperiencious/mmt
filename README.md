# WanderTrip for Vercel

1. Unzip the Vercel package and add its contents to a GitHub repository. Keep vercel.json and the public folder at the repository root.
2. In Vercel select Add New → Project and import the repository.
3. Choose Other as the framework. Leave the build command empty. The output directory is public. No environment variables are needed. Select Deploy.

For a local preview run `python3 -m http.server 8000 --directory public` and visit http://localhost:8000.

The static site uses the uploaded child theme’s branding, CSS tokens and header styles. Edit public/planner.js to change the three sample itineraries. The planner uses the selected dates in the browser and downloads a text file. It has no live pricing, reservation service, accounts or CMS connection. Vercel serves the files directly.

The optional WordPress source is for separate development. Its Docker setup uses WordPress's default cache. The changes affect new installations and leave any existing database records intact. Never upload local credentials. The original planning documents and duplicate theme copy are omitted.

## Photo sources

- [Lake](https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1) — illustrative hero
- [Goa](https://images.unsplash.com/photo-1512343879784-a960bf40e7f2)
- [Jaipur](https://images.unsplash.com/photo-1599661046289-e31897846e41)
- [Kerala](https://images.unsplash.com/photo-1602216056096-3b40cc0c9944)
