"""Browser regressions against tests/render.php; requires Playwright and local WP jQuery.

Start PHP's server at 127.0.0.1:8765 with the repository as document root.
Run: python tests/browser.py --jquery /path/to/wp-includes/js/jquery/jquery.min.js
"""
import argparse
from pathlib import Path
from playwright.sync_api import sync_playwright

parser = argparse.ArgumentParser()
parser.add_argument('--jquery', type=Path, required=True)
parser.add_argument('--url', default='http://127.0.0.1:8765')
parser.add_argument('--screenshots', type=Path)
args = parser.parse_args()
jquery = args.jquery.read_text(encoding='utf-8')
if args.screenshots:
    args.screenshots.mkdir(parents=True, exist_ok=True)

with sync_playwright() as p:
    browser = p.chromium.launch()
    page = browser.new_page()
    errors = []
    page.on('pageerror', lambda error: errors.append(str(error)))
    page.route('**/tests/jquery.js', lambda route: route.fulfill(content_type='application/javascript', body=jquery))
    for width in (375, 768, 1440):
        page.set_viewport_size({'width': width, 'height': 900})
        page.goto(args.url + '/tests/render.php')
        master = page.locator('#binlate-enabled')
        # Controls are visually hidden by existing switch CSS; space tests keyboard activation.
        master.focus()
        page.keyboard.press('Space')
        assert not master.is_checked()
        data = page.locator('form').evaluate('(form) => [...new FormData(form).entries()]')
        assert ['binlate_effect_options[enabled]', '0'] in data
        assert not any(key in ('binlate_effect_options[enable_falling]', 'binlate_effect_options[enable_decorations]') for key, _ in data)
        page.keyboard.press('Space')
        assert page.locator('#binlate-enable-falling').is_checked()
        assert page.locator('#binlate-enable-decorations').is_checked()
        assert page.locator('#binlate-count').input_value() == '40'
        page.locator('#binlate-enable-falling').focus()
        page.keyboard.press('Space')
        data = page.locator('form').evaluate('(form) => [...new FormData(form).entries()]')
        assert ['binlate_effect_options[enable_falling]', '0'] in data
        assert not any(key == 'binlate_effect_options[count]' for key, _ in data)
        if args.screenshots:
            page.screenshot(path=str(args.screenshots / f'admin-{width}.png'), full_page=True)

    page.clock.install()
    page.add_init_script('window.__nativeStop = window.stop; window.__mouseListeners = 0; const original = EventTarget.prototype.addEventListener; EventTarget.prototype.addEventListener = function(type, ...rest) { if (type === "mousemove") window.__mouseListeners++; return original.call(this, type, ...rest); };')
    for width in (375, 768, 1440):
        page.set_viewport_size({'width': width, 'height': 900})
        for effect in ('snow', 'rain', 'flower', 'snow2', 'snow3'):
            page.goto(args.url + '/tests/render.php?mode=frontend&effect=' + effect)
            page.clock.run_for(20000)
            assert page.evaluate('window.stop === window.__nativeStop'), effect + ': native stop overwritten'
            assert page.evaluate('window.__mouseListeners') == 0, effect + ': wind-off still listens for mouse'
            selector = '.winternetz' if effect == 'snow2' else ('body > div[aria-hidden="true"]' if effect == 'snow3' else '#snow .particle')
            count = page.locator(selector).count()
            assert 0 < count <= 40, (effect, width, count)
            if effect == 'snow2':
                assert page.locator(selector).evaluate_all('(els) => els.every(el => Number.isFinite(parseFloat(el.style.left)) && getComputedStyle(el).pointerEvents === "none")')
            if effect == 'snow3':
                assert page.evaluate('binlateSnowstorm !== window && binlateSnowstorm.followMouse === false')
                assert page.locator(selector).evaluate_all('(els) => els.every(el => getComputedStyle(el).pointerEvents === "none")')
            page.locator('#interaction').click()
            assert page.locator('#interaction').text_content() == 'Clicked'
            assert not page.locator('#binlate-audio-mute').is_hidden()
            page.locator('#binlate-audio-mute').click()
            assert page.locator('#binlate-audio-mute').get_attribute('aria-pressed') == 'true'
            if args.screenshots and effect in ('snow', 'snow3'):
                page.screenshot(path=str(args.screenshots / f'{effect}-{width}.png'))
    for effect in ('snow', 'snow2', 'snow3'):
        page.goto(args.url + '/tests/render.php?mode=frontend&wind=1&effect=' + effect)
        page.clock.run_for(1000)
        assert page.evaluate('window.__mouseListeners') > 0, effect + ': wind-on listener missing'
    page.goto(args.url + '/tests/render.php?mode=frontend&effect=snow')
    page.clock.run_for(1000)
    page.evaluate('Object.defineProperty(document, "hidden", {configurable: true, value: true}); document.dispatchEvent(new Event("visibilitychange"));')
    page.clock.run_for(20000)
    assert page.locator('#snow .particle').count() == 0, 'Hidden tab keeps spawning'
    page.evaluate('Object.defineProperty(document, "hidden", {configurable: true, value: false}); document.dispatchEvent(new Event("visibilitychange"));')
    page.clock.run_for(1000)
    assert 0 < page.locator('#snow .particle').count() <= 40, 'Visible tab fails to resume'
    page.emulate_media(reduced_motion='reduce')
    for effect in ('snow', 'rain', 'flower', 'snow2', 'snow3'):
        page.goto(args.url + '/tests/render.php?mode=frontend&effect=' + effect)
        page.clock.run_for(1000)
        assert page.locator('#snow .particle, .winternetz, body > div[aria-hidden="true"], #fireworksCanvas').count() == 0, effect
        assert page.evaluate('window.stop === window.__nativeStop')
    if args.screenshots:
        page.screenshot(path=str(args.screenshots / 'reduced-motion.png'))
    assert not errors, errors
    browser.close()
print('PASS: 3 viewport widths, 5 effects, form payloads, wind-off, particle limits, click-through, audio mute, reduced motion and no JS exceptions')
