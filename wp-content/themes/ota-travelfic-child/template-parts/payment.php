<?php defined('ABSPATH') || exit; ?>
<noscript>Enable JavaScript to open this trip.</noscript>
      <div id="flow" hidden>
        <ol class="steps panel" aria-label="Checkout progress"></ol>
        <div class="columns">
          <section class="panel content">
            <div class="review">
              <h2>Travellers</h2>
              <a data-dest="travellers">Edit names</a>
            </div>
            <p id="roster"></p>
            <form>
              <fieldset>
                <legend>Choose a payment method</legend>
                <label class="method"
                  ><input
                    type="radio"
                    name="method"
                    value="UPI"
                    required
                    checked
                  />UPI <small>Simulation</small></label
                >
                <label class="method"
                  ><input
                    type="radio"
                    name="method"
                    value="Card"
                    required
                  />Credit or debit card <small>Simulation</small></label
                >
                <label class="method"
                  ><input
                    type="radio"
                    name="method"
                    value="Pay later"
                    required
                  />Pay later <small>Simulation</small></label
                >
              </fieldset>
              <h3>Payment terms</h3>
              <p id="terms" aria-live="polite"></p>
              <p>
                No reservation or payment is made. There are no cancellation
                fees or refunds. Actual fares and cancellation rules come from
                the travel provider.
              </p>
              <label class="agree"
                ><input type="checkbox" required id="agree" />I accept the demo
                payment terms and understand this is a sample trip.</label
              >
              <div class="actions">
                <a data-dest="travellers">← Travellers</a
                ><button class="action" id="finish">Confirm demo</button>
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
