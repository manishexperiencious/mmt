<?php defined('ABSPATH') || exit; ?>
<noscript>Enable JavaScript to open this trip.</noscript>
      <div id="flow" hidden>
        <ol class="steps panel" aria-label="Checkout progress"></ol>
        <div class="columns">
          <section class="panel content">
            <h2>Who’s travelling?</h2>
            <p>
              Use sample names for this demo. They stay in this tab until you
              finish. Leave out ID numbers and contact details.
            </p>
            <form autocomplete="off">
              <div id="names"></div>
              <button type="button" id="examples">Fill sample names</button>
              <div class="actions">
                <a data-dest="trip-details">← Trip details</a
                ><button class="action">Review payment →</button>
              </div>
            </form>
          </section>
          <aside class="panel" aria-label="Price summary">
            <span class="tag">DEMO CHECKOUT</span>
            <h2 id="journey"></h2>
            <p id="option"></p>
            <p id="summary"></p>
            <div class="price">
              <span id="basis"></span><strong class="amount"></strong>
            </div>
            <div class="price">
              <span>Charged today</span><strong>₹0</strong>
            </div>
            <small
              >Illustrative prices in INR. No tickets, rooms or services will be
              reserved.</small
            >
          </aside>
        </div>
      </div>
