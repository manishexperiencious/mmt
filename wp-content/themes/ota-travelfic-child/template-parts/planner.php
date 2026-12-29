<?php defined('ABSPATH') || exit; ?>
<form>
            <label>Destination<select id="place"></select></label>
            <label>Start date<input id="start" type="date" required /></label>
            <label
              >Duration<select id="days">
                <option value="2">2 days</option>
                <option selected value="3">3 days</option>
                <option value="4">4 days</option>
              </select></label
            >
            <button>Plan my trip →</button>
          </form>
          <section id="plan" hidden>
            <h2 tabindex="-1"></h2>
            <ol></ol>
            <a download="WanderTrip.txt">Download itinerary ↓</a>
          </section>
          <section id="ideas">
            <h2>Handpicked getaways</h2>
            <div class="cards itinerary"></div>
          </section>
