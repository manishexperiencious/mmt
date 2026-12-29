"""Create one distribution containing three independently uploadable ZIPs."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
import sys

root = Path(__file__).resolve().parents[1]
output = Path(sys.argv[1]) if len(sys.argv)>1 else root / 'dist'
output.mkdir(parents=True, exist_ok=True)
components = ['themes/travelfic', 'themes/ota-travelfic-child', 'plugins/ota-core']
with ZipFile(output/'WanderTrip-WordPress.zip','w') as bundle:
    bundle.write(root/'INSTALL.md', 'INSTALL.md')
    for component in components:
        folder = root/'wp-content'/component
        archive = output/(folder.name+'.zip')
        with ZipFile(archive, 'w', ZIP_DEFLATED) as upload:
            for path in sorted(folder.rglob('*')):
                if path.is_file() and not any(item.startswith('.') for item in path.relative_to(folder).parts):
                    upload.write(path, path.relative_to(folder.parent))
        with ZipFile(archive) as upload:
            assert upload.testzip() is None
        bundle.write(archive, archive.name)
