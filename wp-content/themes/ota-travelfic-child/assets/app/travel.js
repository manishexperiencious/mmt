(() => {
  const cms = window.wtConfig;
  const pageUrl = (slug, query = "") => {
    const path = cms?.urls[slug] || (slug === "home" ? "/" : "/" + slug + "/");
    return query ? path + (path.includes("?") ? "&" : "?") + query : path;
  };
  window.wtUrl = pageUrl;
  const services = {
    flights: [
      "Flights",
      "plane",
      "Find your next flight",
      "Economy|Premium economy|Business",
      4200,
    ],
    hotels: ["Hotels", "hotel", "Find a hotel", "Standard|Deluxe|Suite", 2500],
    trains: [
      "Trains",
      "train-front",
      "Search train journeys",
      "Sleeper|AC 3 Tier|AC 2 Tier|AC First Class",
      480,
    ],
    buses: ["Buses", "bus", "Find a bus", "Seater|AC seater|AC sleeper", 650],
    cabs: [
      "Cabs",
      "car",
      "Plan an intercity ride",
      "Hatchback|Sedan|SUV",
      2900,
    ],
    holidays: [
      "Holiday Packages",
      "tree-palm",
      "Plan a holiday",
      "3 days|5 days|7 days",
      8200,
    ],
    homestays: [
      "Homestays",
      "house",
      "Find a homestay",
      "Private room|Entire home|Villa",
      1950,
    ],
    activities: [
      "Activities",
      "binoculars",
      "Explore local activities",
      "Sightseeing|Food|Outdoors",
      550,
    ],
  };
  const cities = {
    Delhi: ["DEL", "New Delhi", 28.61, 77.21],
    Mumbai: ["BOM", "Maharashtra", 19.08, 72.88],
    Bengaluru: ["BLR", "Karnataka", 12.97, 77.59],
    Goa: ["GOI", "Dabolim", 15.38, 73.83],
    Jaipur: ["JAI", "Rajasthan", 26.91, 75.79],
    Chennai: ["MAA", "Tamil Nadu", 13.08, 80.27],
    Kolkata: ["CCU", "West Bengal", 22.57, 88.36],
    Hyderabad: ["HYD", "Telangana", 17.39, 78.49],
    Kochi: ["COK", "Kerala", 9.93, 76.27],
    Pune: ["PNQ", "Maharashtra", 18.52, 73.86],
    Agra: ["AGR", "Uttar Pradesh", 27.18, 78.01],
    Ahmedabad: ["AMD", "Gujarat", 23.02, 72.57],
  };
  const $ = (selector) => document.querySelector(selector);
  const icon = (name) =>
    '<svg aria-hidden="true"><use href="' +
    (cms?.assets || "/") +
    "icons.svg#" +
    name +
    '"/></svg>';
  const page = cms?.page || document.body.dataset.page;
  const key = page === "home" ? "flights" : page;
  const service = services[key];
  const heading =
    {
      home: "Where are you headed?",
      planner: "Build your itinerary",
      "my-trips": "My trips",
    }[page] ||
    service?.[2] ||
    document.title.split(" | ")[0];
  if (!cms) {
    const links = Object.entries(services)
      .map(
        ([id, [title, image]]) =>
          '<a href="/' +
          id +
          '/" ' +
          (id === key ? 'aria-current="page"' : "") +
          ">" +
          icon(image) +
          title +
          "</a>",
      )
      .join("");
    $("header").innerHTML =
      '<div class="top"><a class="logo" href="/">' +
      icon("send") +
      "Wander<span>Trip</span></a>" +
      '<a href="/planner/">' +
      icon("map") +
      'Trip planner</a><a href="/my-trips/">' +
      icon("luggage") +
      "My trips</a></div><h1>" +
      heading +
      "</h1>";
    if ($("nav")) $("nav").innerHTML = links;
    $("footer").innerHTML =
      "<strong>WanderTrip</strong><div>" +
      links +
      "</div>Sample prices in INR for planning only. Confirm schedules and availability with providers.";
  }
  if (document.body.classList.contains("checkout")) return;
  const results = $("#results");
  const search = $("#search");
  const storageKey = "wandertrip-v1";
  function saved() {
    try {
      return JSON.parse(localStorage.getItem(storageKey) || "[]");
    } catch {
      return [];
    }
  }
  function save(trips) {
    try {
      localStorage.setItem(storageKey, JSON.stringify(trips));
      return true;
    } catch {
      alert("Enable browser storage to save your trips.");
      return false;
    }
  }
  function addDetails(row, trip) {
    const button = document.createElement("button");
    button.className = "view-trip";
    button.textContent = "View details →";
    button.onclick = () => {
      const id = Array.from(crypto.getRandomValues(new Uint8Array(16)), (n) =>
        n.toString(16).padStart(2, "0"),
      ).join("");
      try {
        sessionStorage.setItem("wt-trip-" + id, JSON.stringify({ trip }));
      } catch {
        alert("Allow storage in this tab to continue.");
        return;
      }
      location.assign(pageUrl("trip-details", "id=" + id));
    };
    row.append(button);
  }
  // Completed demos stay in the current tab. Saved options persist separately.
  function showSummaries() {
    const prefix = "wt-trip-";
    const section = document.createElement("section");
    section.innerHTML =
      "<h2>Demo confirmations</h2><p>Available in this tab only. No reservations or payments were made.</p>";
    let keys;
    try {
      keys = Object.keys(sessionStorage).filter((k) => k.startsWith(prefix));
    } catch {
      return;
    }
    for (const k of keys) {
      let record;
      try {
        record = JSON.parse(sessionStorage.getItem(k));
      } catch {
        continue;
      }
      if (!record?.receipt || !record.trip) continue;
      const row = document.createElement("article");
      row.innerHTML = "<div><b></b><p></p></div><a>View summary →</a>";
      row.querySelector("b").textContent = record.trip.title;
      row.querySelector("p").textContent =
        record.receipt.reference + " · " + record.trip.summary;
      row.querySelector("a").href = pageUrl(
        "confirmation",
        "id=" + encodeURIComponent(k.slice(prefix.length)),
      );
      section.append(row);
    }
    if (section.querySelector("article")) search.prepend(section);
  }
  function renderSaved() {
    const trips = saved();
    search.innerHTML =
      "<h2>Saved options</h2><p>Stored on this device only. Saving a trip does not reserve it.</p>";
    if (!trips.length)
      search.insertAdjacentHTML(
        "beforeend",
        '<a href="' + pageUrl("flights") + '">Find a trip →</a>',
      );
    trips.forEach((trip, index) => {
      const row = document.createElement("article");
      row.innerHTML =
        "<div><b></b><p></p></div><strong></strong><button>Remove</button>";
      row.querySelector("b").textContent = trip.title;
      row.querySelector("p").textContent = trip.summary;
      row.querySelector("strong").textContent = trip.cost;
      row.querySelector("button").onclick = () => {
        trips.splice(index, 1);
        if (save(trips)) renderSaved();
      };
      addDetails(row, trip);
      search.append(row);
    });
    showSummaries();
  }
  if (page === "my-trips") {
    renderSaved();
    window.addEventListener("pageshow", (event) => {
      if (event.persisted) renderSaved();
    });
  }
  if (page === "planner") return;
  const explore = $("#explore");
  if (!cms)
    explore.innerHTML =
      '<div class="line"><h2>Popular destinations</h2><a href="/planner/">Trip planner ' +
      icon("arrow-right") +
      '</a></div><div class="cards">' +
      [
        ["Goa", "Sun & sand"],
        ["Jaipur", "Royal heritage"],
        ["Kerala", "Backwaters"],
        ["Agra", "Historic wonders"],
      ]
        .map(
          ([city, tag]) =>
            '<a style="background-image:linear-gradient(transparent 25%,#061831e6),url(/' +
            city.toLowerCase() +
            '.jpg)" href="/planner/?city=' +
            city +
            '"><b>' +
            city +
            "</b>" +
            tag +
            icon("arrow-right") +
            "</a>",
        )
        .join("") +
      "</div>";
  if (!service) return;

  const [title, image, , choices, base] = service;
  const flight = key === "flights";
  const stay = ["hotels", "homestays"].includes(key);
  const cab = key === "cabs";
  const route = !stay && key !== "activities";
  const select = (id, label, values, initial, sub = "") =>
    "<label>" +
    label +
    '<select id="' +
    id +
    '">' +
    values
      .map(
        (value) =>
          "<option " +
          (value === initial ? "selected" : "") +
          ">" +
          value +
          "</option>",
      )
      .join("") +
    "</select><small>" +
    sub +
    "</small></label>";
  const city = (id, label, value) =>
    select(id, label, Object.keys(cities), value);
  const date = (id, label) =>
    "<label>" +
    label +
    '<input required type="date" id="' +
    id +
    '"><small></small></label>';
  const count = (id, label, max) =>
    select(
      id,
      label,
      Array.from({ length: max }, (_, i) => String(i + 1)),
      "1",
    );
  const options = flight
    ? '<label><input type="radio" name="mode" checked> One way</label><label><input type="radio" name="mode" id="round"> Round trip</label>'
    : "<b>" + service[2] + "</b>";
  const names = {
    flights: "Cabin",
    trains: "Class",
    buses: "Bus type",
    cabs: "Car type",
    holidays: "Duration",
    activities: "Interest",
    hotels: "Room type",
    homestays: "Stay type",
  };
  search.innerHTML =
    '<form><div class="options">' +
    options +
    '<span>Sample prices only</span></div><div class="fields">' +
    (route
      ? city("from", "From", "Delhi") +
        '<button type="button" id="swap" aria-label="Swap cities">' +
        icon("arrow-right-left") +
        "</button>"
      : "") +
    city(
      "to",
      route ? "To" : "Destination",
      flight ? "Mumbai" : route ? "Jaipur" : "Goa",
    ) +
    date(
      "departure",
      stay ? "Check-in" : key === "activities" ? "Visit date" : "Departure",
    ) +
    (stay || flight ? date("end", stay ? "Check-out" : "Return") : "") +
    (cab
      ? '<label>Pickup time<input required type="time" id="pickup" value="09:00"></label>'
      : "") +
    '</div><div class="extras">' +
    (stay ? count("rooms", key === "homestays" ? "Units" : "Rooms", 5) : "") +
    count("people", stay ? "Guests" : "Travellers", cab ? 4 : 9) +
    select("type", names[key], choices.split("|")) +
    '</div><button class="primary">' +
    icon("search") +
    "Search " +
    title.toLowerCase() +
    "</button></form>";
  const form = search.querySelector("form");
  const from = $("#from"),
    to = $("#to"),
    start = $("#departure"),
    end = $("#end");
  const day = 86400000;
  const now = new Date();
  const iso = (ms) => new Date(ms).toISOString().slice(0, 10);
  const today = Date.now() - now.getTimezoneOffset() * 60000;
  start.min = iso(today);
  start.value = iso(today + day);
  const round = () => flight && $("#round").checked;
  function update() {
    results.hidden = true;
    to.setCustomValidity(
      from?.value === to.value ? "Choose two different cities." : "",
    );
    for (const field of [from, to].filter(Boolean)) {
      const [code, region] = cities[field.value];
      field.nextElementSibling.textContent = flight
        ? code + " · India"
        : region;
    }
    if (end) {
      end.disabled = flight && !round();
      end.min = start.value
        ? iso(start.valueAsNumber + (stay ? day : 0))
        : start.min;
      if (!end.value || end.value < end.min) end.value = end.min;
      end.parentElement.classList.toggle("muted", end.disabled);
    }
    for (const input of [start, end].filter(Boolean)) {
      input.nextElementSibling.textContent = input.disabled
        ? "Add a return flight"
        : input.value
          ? input.valueAsDate.toLocaleDateString("en-IN", {
              weekday: "long",
              timeZone: "UTC",
            })
          : "";
    }
  }
  if (from)
    $("#swap").onclick = () => {
      [from.value, to.value] = [to.value, from.value];
      update();
    };
  if (flight)
    end.parentElement.onclick = () => {
      if (end.disabled) {
        $("#round").checked = true;
        update();
      }
    };
  form.oninput = update;
  update();

  const variants = {
    flights: [
      "Morning flight · 06:45",
      "Afternoon flight · 13:20",
      "Evening flight · 19:10",
    ],
    trains: [
      "Morning express · 07:10",
      "Intercity express · 14:30",
      "Overnight express · 21:15",
    ],
    buses: [
      "Early departure · 06:30",
      "Afternoon service · 14:00",
      "Night service · 22:00",
    ],
    cabs: [
      "Standard transfer",
      "Flexible pickup",
      "Transfer with a sightseeing stop",
    ],
    hotels: [
      "Garden Court · Wi-Fi",
      "The Courtyard · Breakfast",
      "Skyline Hotel · Pool & breakfast",
    ],
    homestays: [
      "Orchard House · Garden",
      "The Veranda · Kitchen",
      "Sunrise Retreat · Terrace",
    ],
    holidays: [
      "Stay & breakfast",
      "Stay with sightseeing",
      "Guided tour with transfers",
    ],
    activities: [
      ["Heritage walk", "Guided city tour", "Private photography tour"],
      ["Street food walk", "Market tour", "Cooking workshop"],
      ["Morning walk", "Cycling tour", "Guided nature trail"],
    ],
  };
  const money = (value) => "₹" + Math.round(value).toLocaleString("en-IN");
  form.onsubmit = (event) => {
    event.preventDefault();
    // Restore this search when returning from a trip detail page.
    const query = new URLSearchParams();
    for (const field of form.querySelectorAll("select, input[id]")) {
      if (!field.disabled && (field.type !== "radio" || field.checked))
        query.set(field.id, field.value);
    }
    history.replaceState(null, "", pageUrl(page, query.toString()));
    const people = Number($("#people").value);
    const rooms = stay ? Number($("#rooms").value) : 1;
    const type = $("#type");
    const nights = stay ? (end.valueAsNumber - start.valueAsNumber) / day : 1;
    const dates = start.value + (stay || round() ? " to " + end.value : "");
    const journey =
      (from ? from.value + (round() ? " ↔ " : " → ") : "") + to.value;
    const summary = [
      dates,
      cab ? $("#pickup").value : "",
      type.value,
      people + (stay ? " guest" : " traveller") + (people > 1 ? "s" : ""),
      stay
        ? rooms +
          (key === "hotels" ? " room" : " unit") +
          (rooms > 1 ? "s" : "")
        : "",
    ]
      .filter(Boolean)
      .join(" · ");
    let factor = 1;
    if (from) {
      const a = cities[from.value],
        b = cities[to.value];
      const km = Math.hypot((a[2] - b[2]) * 111, (a[3] - b[3]) * 102);
      if (flight) factor = 0.65 + km / 3000;
      else if (key !== "holidays") factor = Math.max(0.6, km / 260);
    }
    const multiplier =
      (cab ? 1 : stay ? rooms * nights : people) *
      (round() ? 2 : 1) *
      (key === "activities" ? 1 : 1 + type.selectedIndex * 0.55);
    results.innerHTML =
      '<div class="line"><h2></h2><select aria-label="Sort prices"><option>Lowest first</option><option>Highest first</option></select></div><p></p><div id="list"></div>';
    results.querySelector("h2").textContent = journey;
    results.querySelector("p").textContent =
      summary + " · Sample totals only. No live availability or reservations.";
    const list = $("#list");
    const items =
      key === "activities"
        ? variants.activities[type.selectedIndex]
        : variants[key];
    const options = cms
      ? cms.listings.filter(
          (item) =>
            (!item.from || item.from === from?.value) &&
            (!item.to || item.to === to.value) &&
            (!item.interest || item.interest === type.value),
        )
      : items.map((name, i) => ({
          name,
          price: base * factor * [1, 1.18, 1.46][i],
        }));
    if (!options.length) {
      list.textContent =
        "No listings for these choices. Try a different city or category.";
      results.querySelector("select").hidden = true;
    }
    options
      .sort((a, b) => a.price - b.price)
      .forEach(({ name, price, link }) => {
        const cost = money(price * multiplier);
        const trip = {
          title: title + " · " + journey + " · " + name,
          summary,
          cost,
          service: key,
          people,

          basis: stay
            ? rooms +
              (key === "hotels" ? " room" : " unit") +
              (rooms > 1 ? "s" : "") +
              " × " +
              nights +
              (nights > 1 ? " nights" : " night")
            : cab
              ? "1 vehicle"
              : people +
                (people === 1 ? " traveller" : " travellers") +
                (round() ? " × 2 flights" : ""),
          query: query.toString(),
        };
        const row = document.createElement("article");
        row.innerHTML =
          icon(image) + "<b></b><strong></strong><button></button>";
        const label = row.querySelector("b");
        label.textContent = name;
        if (link) {
          const more = document.createElement("a");
          more.href = link;
          more.textContent = "About this option ↗";
          more.className = "wt-more";
          label.append(more);
        }
        row.querySelector("strong").textContent = cost;
        const button = row.querySelector("button");
        const matches = (item) =>
          item.title === trip.title && item.summary === summary;
        function refresh() {
          button.disabled = saved().some(matches);
          button.textContent = button.disabled ? "Saved ✓" : "Save trip";
        }
        refresh();
        button.onclick = () => {
          const trips = saved();
          if (!trips.some(matches)) save([...trips, trip]);
          refresh();
        };
        addDetails(row, trip);
        list.append(row);
      });
    results.querySelector("select").onchange = () =>
      list.append(...Array.from(list.children).reverse());
    results.hidden = false;
    results.scrollIntoView({ block: "center" });
  };

  const params = new URLSearchParams(location.search);
  if (params.has("departure")) {
    for (const field of form.querySelectorAll("select, input[id]")) {
      const value = params.get(field.id);
      if (!value) continue;
      if (field.type === "radio") field.checked = true;
      else if (
        field.tagName !== "SELECT" ||
        Array.from(field.options).some((option) => option.value === value)
      )
        field.value = value;
    }
    update();
    if (form.checkValidity()) form.requestSubmit();
  }
})();
