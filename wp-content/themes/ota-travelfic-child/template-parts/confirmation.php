<?php defined('ABSPATH') || exit; ?>
<noscript>Enable JavaScript to open this trip.</noscript>
      <div id="flow" hidden>
        <ol class="steps panel" aria-label="Checkout progress"></ol>
        <div class="columns">
          <section class="panel content">
            <span class="tick" aria-hidden="true">✓</span>
            <h2>Demo checkout complete</h2>
            <p>
              This is a sample confirmation. No booking was made and no money
              was charged.
            </p>
            <dl id="facts"></dl>
            <div class="actions">
              <a href="<?php echo esc_url(wt_url('my-trips')); ?>">My trips</a
              ><button class="action" id="download">Download summary ↓</button>
            </div>
            <a href="<?php echo esc_url(wt_url('home')); ?>" class="restart">Plan another trip →</a>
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
