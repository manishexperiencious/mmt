(() => {
  const $ = (selector) => document.querySelector(selector);
  const page = window.wtConfig?.page || document.body.dataset.page;
  const id = new URLSearchParams(location.search).get("id");
  const key = "wt-trip-" + id;
  const url = (step) => window.wtUrl(step, "id=" + encodeURIComponent(id));
  const steps = ["trip-details", "travellers", "payment", "confirmation"];
  const labels = ["Details", "Travellers", "Payment", "Summary"];
  const tips = {
    flights:
      "Before booking a flight, check baggage limits and airport terminals. For a return trip, the sample price covers both flights.",
    trains:
      "Check the boarding station and coach class with the operator. This example has no seat allocation or PNR.",
    buses:
      "Check the exact boarding stop, luggage rules and drop-off location with your operator.",
    hotels:
      "Check the room occupancy, check-in time and meal plan with the hotel before making a reservation.",
    homestays:
      "Ask the host about shared spaces, check-in times and house rules.",
    cabs: "The estimate covers one vehicle. Confirm pickup, tolls and parking charges with your driver.",
    holidays:
      "Check the day-by-day itinerary, transfers and included meals with the tour operator.",
    activities:
      "Confirm the meeting point, minimum age and any equipment requirements with the guide.",
  };
  function recover(message) {
    const panel = document.createElement("section");
    panel.className = "panel content";
    panel.innerHTML =
      '<h2>Open a trip to continue</h2><p></p><a href="/">Search trips →</a> &nbsp; <a href="/my-trips/">My trips</a>';
    panel.querySelector("p").textContent = message;
    panel.querySelector("a").href = window.wtUrl("home");
    panel.querySelector("a:last-child").href = window.wtUrl("my-trips");
    $("main").replaceChildren(panel);
  }
  function persist(data) {
    try {
      sessionStorage.setItem(key, JSON.stringify(data));
      return true;
    } catch {
      recover(
        "Your browser could not save this step. Enable tab storage and try again.",
      );
      return false;
    }
  }

  // Recheck completion on back/forward navigation, including cached documents.
  window.addEventListener("pageshow", (event) => {
    if (event.persisted) location.reload();
  });
  let state;
  try {
    state = JSON.parse(sessionStorage.getItem(key));
  } catch {}
  if (!id || !state?.trip) {
    recover(
      "This checkout is only available in the tab where you opened it. Select a search result or a saved trip.",
    );
    return;
  }
  const { trip, names, receipt } = state;
  const [service, journey, ...parts] = trip.title.split(" · ");
  const option = parts.join(" · ");
  const [dates, ...details] = trip.summary.split(" · ");
  const people =
    trip.people ||
    Number(trip.summary.match(/(\d+) (traveller|guest)/)?.[1] || 1);
  const now = new Date();
  const today = new Date(Date.now() - now.getTimezoneOffset() * 60000)
    .toISOString()
    .slice(0, 10);
  if (!receipt && dates.slice(0, 10) < today) {
    recover(
      "The date for this option has passed. Search again with a future date.",
    );
    return;
  }
  if (receipt && page !== "confirmation")
    return location.replace(url("confirmation"));
  if (!receipt && page === "confirmation")
    return location.replace(url("trip-details"));
  if (!names && page === "payment") return location.replace(url("travellers"));

  const index = steps.indexOf(page);
  steps.forEach((step, i) => {
    const li = document.createElement("li");
    const label = document.createElement(i < index && !receipt ? "a" : "span");
    if (label.tagName === "A") label.href = url(step);
    if (i === index) li.setAttribute("aria-current", "step");
    if (i < index) li.className = "done";
    label.textContent = labels[i];
    li.dataset.number = i < index ? "✓" : i + 1;
    li.append(label);
    $(".steps").append(li);
  });
  document
    .querySelectorAll("[data-dest]")
    .forEach((link) => (link.href = url(link.dataset.dest)));
  $("#journey").textContent = journey;
  $("#option").textContent = service + " · " + option;
  $("#summary").textContent = trip.summary;
  $("#basis").textContent = trip.basis || "Sample total";
  $(".amount").textContent = trip.cost;
  $("#flow").hidden = false;

  function fact(label, value) {
    const dt = document.createElement("dt"),
      dd = document.createElement("dd");
    dt.textContent = label;
    dd.textContent = value;
    $("#facts").append(dt, dd);
  }
  if (page === "trip-details") {
    const back = $(".return");
    if (Object.hasOwn(tips, trip.service) && trip.query) {
      back.href = window.wtUrl(
        trip.service,
        new URLSearchParams(trip.query).toString(),
      );
    } else {
      back.href = window.wtUrl("my-trips");
      back.textContent = "← My trips";
    }
    $("#selection").textContent = journey;
    fact("Service", service);
    fact("Selection", option);
    fact("Travel dates", dates);
    fact("Preferences", details.join(" · "));
    $("#tip").textContent =
      tips[trip.service] ||
      "Confirm availability and pricing with the service provider.";
  }
  if (page === "travellers") {
    const inputs = [];
    const samples = [
      "Aarav",
      "Diya",
      "Kabir",
      "Meera",
      "Rohan",
      "Anya",
      "Arjun",
      "Sara",
      "Neha",
    ];
    for (let i = 0; i < people; i++) {
      const label = document.createElement("label");
      label.textContent = "Traveller " + (i + 1);
      const input = document.createElement("input");
      input.type = "text";
      input.required = true;
      input.maxLength = 60;
      input.pattern = ".*\\S.*";
      input.placeholder = "Sample name";
      input.value = names?.[i] || "";
      label.append(input);
      $("#names").append(label);
      inputs.push(input);
    }
    $("#examples").onclick = () =>
      inputs.forEach((field, i) => (field.value = samples[i] + " Sharma"));
    $("#flow form").onsubmit = (event) => {
      event.preventDefault();
      if (persist({ trip, names: inputs.map((field) => field.value.trim()) }))
        location.assign(url("payment"));
    };
  }
  if (page === "payment") {
    $("#roster").textContent = names.join(", ");
    const form = $("#flow form");
    const method = () => form.elements.method.value;
    function updateTerms() {
      $("#agree").checked = false;
      const later = method() === "Pay later";
      $("#terms").textContent = later
        ? "Pay later simulates deferring " +
          trip.cost +
          ". Nothing is owed now or later."
        : "Simulate paying " +
          trip.cost +
          " by " +
          method() +
          ". No payment details are needed or collected.";
      $("#finish").textContent = later
        ? "Confirm demo · Pay later"
        : "Simulate payment · " + trip.cost;
    }
    form
      .querySelectorAll("[name=method]")
      .forEach((field) => (field.onchange = updateTerms));
    updateTerms();
    form.onsubmit = (event) => {
      event.preventDefault();
      const result = {
        reference: "DEMO-" + id.slice(0, 8).toUpperCase(),
        method: method(),
      };
      if (persist({ trip, receipt: result })) {
        $("#finish").disabled = true;
        location.replace(url("confirmation"));
      }
    };
  }
  if (page === "confirmation") {
    fact("Demo reference", receipt.reference);
    fact("Method", receipt.method + " (simulated)");
    fact("Sample total", trip.cost);
    fact("Paid / due", "₹0 / ₹0");
    $("#download").onclick = () => {
      const lines = [
        "WanderTrip · DEMO ONLY",
        "No reservation or payment. Not valid for travel.",
        receipt.reference,
        trip.title,
        trip.summary,
        "Sample total: " + trip.cost,
        receipt.method + " (simulated)",
        "Paid: ₹0 · Due: ₹0",
      ];
      const a = document.createElement("a");
      a.href =
        "data:text/plain;charset=utf-8," + encodeURIComponent(lines.join("\n"));
      a.download = receipt.reference + ".txt";
      a.click();
    };
  }
})();
