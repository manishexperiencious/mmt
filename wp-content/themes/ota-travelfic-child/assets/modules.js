(() => {
  const menu = document.querySelector("#wt-menu");
  document.addEventListener("click", (event) => {
    if (!menu.contains(event.target) || event.target.closest("a"))
      menu.open = false;
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && menu.open) {
      menu.open = false;
      menu.querySelector("summary").focus();
    }
  });
  const all = document.querySelector("#wt-all");
  if (all) {
    const routes = [...document.querySelectorAll("[data-route]")];
    all.onclick = () => {
      const expand = all.getAttribute("aria-expanded") === "false";
      routes.slice(3).forEach((el) => (el.hidden = !expand));
      all.setAttribute("aria-expanded", expand);
      all.textContent = expand ? "Show less ↑" : "Show all ↓";
    };
    routes.forEach(
      (el) =>
        (el.onclick = () => {
          const pair = el.dataset.route.split("|");
          if (pair.length === 2)
            document.querySelector("#from").value = pair[0];
          const to = document.querySelector("#to");
          to.value = pair.at(-1);
          to.dispatchEvent(new Event("input", { bubbles: true }));
          to.form.requestSubmit();
        }),
    );
  }
  const budget = document.querySelector("#budget");
  if (budget) {
    const inputs = [...budget.querySelectorAll("input")];
    const money = (value) =>
      "₹" + value.toLocaleString("en-IN", { maximumFractionDigits: 2 });
    const calculate = () => {
      const output = budget.querySelector("output");
      if (inputs.some((el) => !el.validity.valid)) {
        output.textContent = "Enter whole rupees and at least one traveller.";
        return;
      }
      const [ride, stay, food, people] = inputs.map((el) => el.valueAsNumber);
      const total = ride + stay + food;
      output.textContent =
        money(total) + " total · " + money(total / people) + " per person";
    };
    budget.oninput = calculate;
    document.querySelector("#wt-reset").onclick = () => {
      inputs.forEach((el) => (el.value = el.defaultValue));
      calculate();
    };
    calculate();
  }
  const toggle = document.querySelector("#wt-expand");
  const answers = [...document.querySelectorAll("#faq details")];
  function reflect() {
    const expanded = answers.every((item) => item.open);
    toggle.textContent = expanded ? "Collapse all −" : "Expand all +";
    toggle.setAttribute("aria-expanded", expanded);
  }
  answers.forEach((item) => (item.ontoggle = reflect));
  toggle.onclick = () => {
    const expand = !answers.every((item) => item.open);
    answers.forEach((item) => (item.open = expand));
    reflect();
  };
})();
