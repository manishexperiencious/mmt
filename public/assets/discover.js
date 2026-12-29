(() => {
  const row = document.querySelector("#deal-list");
  if (!row) return;
  const arrows = document.querySelector(".wt-arrows");
  const tabs = document.querySelectorAll(".deal-tabs button");
  const offers = document.querySelector("#offers");
  const visible = () => Array.from(row.children).filter((el) => !el.hidden);
  function controls() {
    arrows.hidden =
      offers.classList.contains("expanded") ||
      row.scrollWidth <= row.clientWidth + 1;
  }
  function filter(btn) {
    tabs.forEach((tab) => tab.setAttribute("aria-pressed", tab === btn));
    for (const card of row.children)
      card.hidden =
        btn !== tabs[0] && btn.textContent !== card.dataset.category;
    row.scrollLeft = 0;
    controls();
  }
  tabs.forEach((tab) => (tab.onclick = () => filter(tab)));
  arrows.querySelectorAll("button").forEach(
    (btn, i) =>
      (btn.onclick = () => {
        const cards = visible();
        const max = row.scrollWidth - row.clientWidth;
        if (cards.length < 2) return;
        const delta = cards[1].offsetLeft - cards[0].offsetLeft;
        const next = i
          ? row.scrollLeft >= max - 2
            ? 0
            : row.scrollLeft + delta
          : row.scrollLeft < 2
            ? max
            : row.scrollLeft - delta;
        row.scrollTo({
          left: next,
          behavior: matchMedia("(prefers-reduced-motion: reduce)").matches
            ? "instant"
            : "smooth",
        });
      }),
  );
  document.querySelectorAll(".wt-view").forEach(
    (button) =>
      (button.onclick = () => {
        const shelf = button.closest(".wt-shelf");
        const expanded = shelf.classList.toggle("expanded");
        button.setAttribute("aria-expanded", expanded);
        button.textContent = expanded ? "Show less ↑" : "View all →";
        if (shelf === offers) filter(tabs[0]);
      }),
  );
  window.addEventListener("resize", controls);
  controls();
})();
