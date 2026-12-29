(() => {
  const destinations = window.wtConfig?.destinations ?? {
    Agra: {
      theme: "Mughal gardens and monuments",
      stops: [
        "Visit the Taj Mahal at sunrise and explore Agra Fort. The Taj Mahal is closed on Fridays.",
        "Take a day trip to Fatehpur Sikri and walk through the palace courtyards.",
        "Visit the tomb of Itmad-ud-Daulah and watch the sunset from Mehtab Bagh.",
        "Explore Akbar’s tomb at Sikandra and sample petha in the old city.",
      ],
    },
    Goa: {
      theme: "Beaches & coastal villages",
      stops: [
        "Walk through the colourful lanes of Fontainhas and spend sunset at Miramar Beach.",
        "Start at Fort Aguada, then follow the coast to Candolim for lunch and a swim.",
        "Visit the churches of Old Goa and take the ferry to Divar Island.",
        "Head south to explore the old houses of Chandor and finish at Benaulim Beach.",
      ],
    },
    Jaipur: {
      theme: "Palaces & pink sandstone",
      stops: [
        "Photograph Hawa Mahal in the morning, then visit City Palace and Jantar Mantar.",
        "Explore Amber Fort early and stop at the Jal Mahal lakeside promenade on the way back.",
        "Browse textiles in Bapu Bazaar and head up to Nahargarh Fort before sunset.",
        "Visit Albert Hall Museum and spend the afternoon at the Patrika Gate gardens.",
      ],
    },
    Kerala: {
      theme: "Backwaters & houseboats",
      stops: [
        "Start in Fort Kochi with a waterfront walk and a visit to the cafés on Princess Street.",
        "Travel to Alleppey and take a canoe through the village canals.",
        "Spend the morning at Marari Beach and return to Alleppey for a sunset boat ride.",
        "Stop at the Kerala Folklore Museum on the way back to Kochi.",
      ],
    },
  };

  const form = document.querySelector("#search form");
  const place = document.querySelector("#place");
  const start = document.querySelector("#start");
  const plan = document.querySelector("#plan");
  const requestedCity =
    new URLSearchParams(location.search).get("city") || "Goa";
  const today = new Date();
  today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
  start.min = start.value = today.toISOString().slice(0, 10);

  if (!Object.keys(destinations).length) {
    document.querySelector("#search").textContent =
      "No itineraries are available yet.";
    return;
  }
  function updateDays() {
    const days = document.querySelector("#days");
    const previous = days.value;
    days.replaceChildren();
    for (let n = 1; n <= destinations[place.value].stops.length; n++)
      days.add(new Option(n + (n === 1 ? " day" : " days"), n));
    days.value = Math.min(Number(previous) || 3, days.options.length);
  }
  place.onchange = updateDays;
  for (const [city, guide] of Object.entries(destinations)) {
    place.add(new Option(city, city));
    if (requestedCity === city) place.value = city;
    const card = document.createElement("button");
    card.style.backgroundImage =
      "linear-gradient(transparent 32%, #031328ed), url(/" +
      city.toLowerCase() +
      ".jpg)";
    if (guide.image)
      card.style.backgroundImage =
        'linear-gradient(transparent 32%, #031328ed),url("' +
        encodeURI(guide.image) +
        '")';
    const name = document.createElement("b");
    name.textContent = city + " →";
    card.append(name, guide.theme);
    card.onclick = () => {
      place.value = city;
      updateDays();
      plan.hidden = true;
      form.scrollIntoView({ block: "center" });
      start.focus({ preventScroll: true });
    };
    document.querySelector(".cards").append(card);
  }

  updateDays();
  form.oninput = () => {
    plan.hidden = true;
  };
  form.onsubmit = (event) => {
    event.preventDefault();
    const heading = plan.querySelector("h2");
    const list = plan.querySelector("ol");
    const days = Number(document.querySelector("#days").value);
    heading.textContent = days + " days in " + place.value;
    list.replaceChildren();
    const date = start.valueAsDate;
    const lines = [heading.textContent];
    for (const stop of destinations[place.value].stops.slice(0, days)) {
      const item = document.createElement("li");
      const label = document.createElement("b");
      label.textContent = date.toLocaleDateString("en-IN", {
        timeZone: "UTC",
        dateStyle: "medium",
      });
      item.append(label, " — " + stop);
      list.append(item);
      lines.push(item.textContent);
      date.setUTCDate(date.getUTCDate() + 1);
    }
    lines.push(
      "Suggested itinerary only. Check opening times and arrange reservations separately.",
    );
    plan.querySelector("a").href =
      "data:text/plain;charset=utf-8," + encodeURIComponent(lines.join("\n\n"));
    plan.hidden = false;
    heading.focus({ preventScroll: true });
    plan.scrollIntoView({ block: "center" });
  };
})();
