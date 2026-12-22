<?php
/**
 * NSP slim pages: lead scripts only from shared bundle web path (not page-local assets).
 */
?>
<script>window.lireateMailSpamGuard=<?php echo json_encode(md5(date('m.Y'))); ?>;</script>
<script src="/template/js/lireate-utm.js?v=20261117b1"></script>
<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-lead-mail.js'); ?>"></script>
<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-contact.js'); ?>"></script>