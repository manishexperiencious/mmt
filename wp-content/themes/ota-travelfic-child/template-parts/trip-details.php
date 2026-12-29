<?php defined('ABSPATH') || exit; ?>
<noscript>Enable JavaScript to open this trip.</noscript>
      <div id="flow" hidden>
        <ol class="steps panel" aria-label="Checkout progress"></ol>
        <div class="columns">
          <section class="panel content">
            <a class="return">← Back to results</a>
            <h2 id="selection"></h2>
            <dl id="facts"></dl>
            <div class="notice" id="tip"></div>
            <div class="actions">
              <a class="action" data-dest="travellers"
                >Continue to travellers →</a
              >
            </div>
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
