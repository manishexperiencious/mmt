"""Exercise the homepage, quick searches, guides and help on both builds."""
import shutil
from playwright.sync_api import sync_playwright
from demo import base, server


def check(browser, width):
    page = browser.new_page(viewport={"width": width, "height": 880}, reduced_motion="reduce")
    errors = []
    page.on("pageerror", lambda error: errors.append(str(error)))
    page.on("response", lambda r: errors.append(r.url) if r.status >= 400 else None)
    page.set_default_timeout(12000)
    page.goto(base)
    assert page.locator("footer a").count() >= 20
    assert page.locator("main nav a").count() == 8
    page.click("#wt-menu summary")
    page.keyboard.press("Escape")
    assert not page.locator("#wt-menu").evaluate("el => el.open")
    page.click('button[aria-label="Next offer"]')
    page.wait_for_function("document.querySelector('#deal-list').scrollLeft > 0")
    page.click(".deal-tabs button:text-is('Hotels')")
    assert page.locator("#deal-list a:visible").count() == 2
    page.click("#offers .wt-view")
    assert page.locator("#deal-list a:visible").count() >= 5
    for key, count in [("hotels", 6), ("holidays", 6), ("destinations", 8)]:
        visible = page.locator(f"#list-{key} > :visible")
        assert visible.count() < count
        page.click(f"#{key} .wt-view")
        assert visible.count() == count
    assert page.evaluate("document.documentElement.scrollWidth <= innerWidth")
    page.fill("#budget input:first-of-type >> nth=0", "1000")
    assert "₹7,000" in page.inner_text("#budget output")
    page.click("#wt-reset")
    assert "₹9,000" in page.inner_text("#budget output")
    page.click("#wt-expand")
    assert page.locator("#faq details[open]").count() >= 6
    page.click("#wt-all")
    page.locator("[data-route]").last.click()
    page.wait_for_selector("#list")
    assert "Jaipur" in page.inner_text("#results h2")
    page.locator("#list-destinations a").last.click()
    assert page.input_value("#place") == "Bengaluru"
    page.click("#search form button")
    assert page.locator("#plan li").count() == 3
    for section in ("hotels", "holidays"):
        page.goto(base)
        card = page.locator(f"#{section} .wt-product").first
        name = card.locator("strong").inner_text()
        city = card.locator("small").text_content().split(" · ")[0]
        details = card.locator("div a").first
        if "option=" in details.get_attribute("href"):
            details.click()
            page.wait_for_selector("#flow:not([hidden])")
            assert name in page.inner_text("#option")
            page.click(".return")
        else:
            card.locator("div a").last.click()
        page.wait_for_selector("#list")
        assert city in page.inner_text("#results h2")
        assert name in page.inner_text("#list")
        assert page.evaluate("document.querySelector('#departure').checkValidity()")
    assert not errors, errors
    page.close()
    print(width, base, "discovery passed", flush=True)


with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=shutil.which("chromium"), args=["--no-sandbox"])
    for width in (1280, 360):
        check(browser, width)
    browser.close()
server.shutdown()
