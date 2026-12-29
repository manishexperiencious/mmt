"""Refresh the child theme's bundled UI from the shared browser sources."""
from pathlib import Path
import shutil
import re

root = Path(__file__).resolve().parents[1]
source = root / 'public'
theme = root / 'wp-content/themes/ota-travelfic-child'
assets = theme / 'assets/app'
assets.mkdir(exist_ok=True)
for name in 'travel.js checkout.js planner.js checkout.css wing.jpg goa.jpg agra.jpg kerala.jpg jaipur.jpg icons.svg lucide-license.txt'.split():
    shutil.copyfile(source / name, assets / name)
css = (source / 'travel.css').read_text().replace('url(/wing.jpg)', 'url(wing.jpg)')
css = re.sub(r'body\[data-page="([\w-]+)"\]', r'body.wt-\1', css)
(assets / 'travel.css').write_text(css)
