#!/usr/bin/env python3
import unittest
from pathlib import Path

REPO_ROOT = Path(__file__).resolve().parents[1]
import sys

sys.path.insert(0, str(REPO_ROOT / "scripts"))

import lireate_legal_install_lib as lib  # noqa: E402

MAIN_SAMPLE = """<body class="cms-default">
<div class="page_container">
\t\t\t\t<?php if($temp['page']=='o_kompanii'){ ?>
\t\t\t\t\tabout
\t\t\t\t<?php } elseif ($temp['apsw']){?>
\t\t\t\t\t<div class="txt-content"><?=$temp['db_page'][0]['text'];?></div>
\t\t\t\t<?php }else{ ?>
\t\t\t\t\tother
\t\t\t\t<?php }; ?>
</div>
</body>
"""


class LegalInstallTests(unittest.TestCase):
    def test_patch_inserts_hook_before_apsw_elseif(self):
        planned = lib.plan_main_content(MAIN_SAMPLE)
        self.assertIn(lib.INSTALL_MARKER, planned)
        self.assertIn("lireate-legal-cms.inc.php", planned)
        self.assertIn("politika_konfidencialnosti", planned)
        self.assertIn("private_data", planned)
        self.assertIn(lib.APSW_ELSEIF, planned)
        self.assertIn("lireate-legal-body", planned)

    def test_idempotent_when_marker_present(self):
        once = lib.plan_main_content(MAIN_SAMPLE)
        twice = lib.plan_main_content(once)
        self.assertEqual(once, twice)


if __name__ == "__main__":
    unittest.main()