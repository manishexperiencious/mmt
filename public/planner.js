(() => {
  const destinations = window.wtConfig.destinations;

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
