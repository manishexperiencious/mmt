"""Run with python tests/checkout.py after installing Playwright and Chromium."""
import os
import shutil
import threading
from functools import partial
from http.server import SimpleHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from playwright.sync_api import sync_playwright

class Handler(SimpleHTTPRequestHandler):
    def log_message(self, *args):
        pass

root = Path(__file__).resolve().parents[1] / 'public'
server = ThreadingHTTPServer(('127.0.0.1', 0), partial(Handler, directory=str(root)))
threading.Thread(target=server.serve_forever, daemon=True).start()
base = f'http://127.0.0.1:{server.server_port}/'
base = os.getenv("TRAVEL_BASE_URL", base)


def check(browser, width):
    page = browser.new_page(viewport={'width': width, 'height': 880})
    page.set_default_timeout(10000)
    errors = []
    page.on("pageerror", lambda e: errors.append(str(e)))
    page.on("response", lambda r: errors.append(r.url) if r.status>=400 else None)
    def verify(step):
        page.wait_for_url('**/'+step+'/?id=*')
        page.wait_for_selector('#flow:not([hidden])')
        assert page.evaluate('document.documentElement.scrollWidth <= innerWidth'), (step,width)
        if os.getenv('SCREENSHOTS') and i == 0:
            page.screenshot(path=f'/tmp/{step}{width}.png', full_page=True)

    page.goto(base)
    links = page.locator('main nav a').evaluate_all('links=>links.map(a=>a.href)')
    assert len(links)==8
    for i,link in enumerate(links):
        page.goto(link)
        if i==0:
            page.check('#round')
            page.click('#swap')
        page.select_option('#people','2')
        page.click('.primary')
        page.wait_for_selector('#list')
        row = page.locator('#list article').nth(1)
        cost = row.locator('strong').inner_text()
        if i==1:
            row.locator('button').first.click()
            page.goto(base+'my-trips/')
            page.click('.view-trip')
        else:
            row.locator('.view-trip').click()
        verify('trip-details')
        if i==0:
            page.click('.return')
            page.wait_for_selector('#list')
            assert page.is_checked('#round') and page.input_value('#to')=='Delhi'
            row.locator('.view-trip').click()
            verify('trip-details')
        assert page.inner_text('.amount')==cost
        page.click('.action')
        verify('travellers')
        assert page.locator('#names input').count()==2
        page.click('.action')
        assert '/travellers/' in page.url
        page.click('#examples')
        page.click('.action')
        verify('payment')
        if i==0:
            page.click('.review a')
            verify('travellers')
            assert page.locator('#names input').first.input_value()
            page.locator('#names input').first.fill('Sample Name')
            page.click('.action')
            verify('payment')
            assert 'Sample Name' in page.inner_text('#roster')
        page.click('#finish')
        assert '/payment/' in page.url
        method=['UPI','Card','Pay later'][i%3]
        if method!='UPI':
            page.check('#agree')
            page.check(f'input[value="{method}"]')
            assert not page.is_checked('#agree')
        page.check('#agree')
        page.click('#finish')
        verify('confirmation')
        assert cost==page.inner_text('.amount')
        assert method in page.inner_text('#facts')
        reference = page.locator('dd').first.inner_text()
        page.reload()
        assert reference==page.locator('dd').first.inner_text()
        assert 'Sample Name' not in page.evaluate('JSON.stringify(sessionStorage)+JSON.stringify(localStorage)')
        with page.expect_download() as download:
            page.click('#download')
        text = download.value.path().read_text()
        assert reference in text and cost in text and 'DEMO ONLY' in text
        print(width,link,'passed',flush=True)
    page.click('.actions a')
    page.wait_for_url('**/my-trips/')
    summaries = page.locator('#search section article a')
    assert summaries.count() == 8
    summaries.first.click()
    verify('confirmation')
    for step in ['trip-details','payment','travellers','confirmation']:
        page.goto(base+step+'/')
        assert page.inner_text('main h2')=='Open a trip to continue'
    assert not errors,errors
    page.close()

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=shutil.which('chromium'), args=['--no-sandbox'])
    for width in (int(os.environ["WIDTH"]),) if "WIDTH" in os.environ else (1280,360):
        check(browser,width)
    browser.close()
server.shutdown()
