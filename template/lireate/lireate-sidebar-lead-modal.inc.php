<?php
/**
 * Fallback lead modal for pages with menu-01 but without CMS .modal-mail (patent tools, etc.).
 * PHP 5.6+. Include once before </body>.
 */
if (defined('LIREATE_SIDEBAR_LEAD_MODAL_RENDERED')) {
    return;
}
define('LIREATE_SIDEBAR_LEAD_MODAL_RENDERED', true);

$lr01_host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$lr01_mail_action = ($lr01_host !== '' ? 'https://' . $lr01_host : '') . '/mail.php';
$lr01_spam_guard = md5(date('m.Y'));
$lr01_consent_pd_id = 'lr01-sidebar-consent-pd';
$lr01_consent_mkt_id = 'lr01-sidebar-consent-mkt';
?>
<div id="lr01-sidebar-lead-modal" class="lr01-sidebar-lead-modal" hidden aria-hidden="true">
  <div class="lr01-sidebar-lead-modal__backdrop" data-lr01-modal-close tabindex="-1"></div>
  <div class="lr01-sidebar-lead-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="lr01-sidebar-lead-title">
    <button type="button" class="lr01-sidebar-lead-modal__close" data-lr01-modal-close aria-label="Закрыть">&times;</button>
    <h2 class="lr01-sidebar-lead-modal__title" id="lr01-sidebar-lead-title"></h2>
    <form
      id="lr01-sidebar-lead-form"
      class="lx-mail-lead-form lr01-sidebar-lead-form"
      method="POST"
      action="<?php echo htmlspecialchars($lr01_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
      data-lx-mail-action="<?php echo htmlspecialchars($lr01_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
      data-lead-topic="Заказать обратный звонок"
      data-lx-success-text="Мы перезвоним Вам в ближайшее время."
      data-lireate-consent-managed="1"
      data-lireate-skip-legacy-consent="1"
      novalidate
    >
      <input type="hidden" name="mail_token" value="503066424d5f7b5ad2097703ef3404d2">
      <input type="hidden" name="fuck_spamers" value="<?php echo htmlspecialchars($lr01_spam_guard, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="mail" value="mailorder">
      <input type="hidden" name="form-type" value="order">
      <input type="hidden" name="tomail" value="Заказать обратный звонок">
      <input type="hidden" name="consent_form" value="lr01-sidebar-lead">
      <label for="lr01-lf-name">Имя</label>
      <input id="lr01-lf-name" name="name" type="text" required autocomplete="name" placeholder="Как к вам обращаться">
      <label for="lr01-lf-phone">Телефон</label>
      <input id="lr01-lf-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 …" inputmode="tel">
      <?php
      $lx_consent_pd_id = $lr01_consent_pd_id;
      $lx_consent_mkt_id = $lr01_consent_mkt_id;
      $lr01_consent_paths = array();
      $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/\\') : ''; // pragma: allowlist secret
      if ($doc !== '') {
          $lr01_consent_paths[] = $doc . '/pages/services/_shared/lireate-lead-consent-fields.inc.php';
      }
      $lr01_consent_paths[] = dirname(dirname(__DIR__)) . '/pages/services/_shared/lireate-lead-consent-fields.inc.php';
      $lr01_consent_inc = '';
      foreach ($lr01_consent_paths as $lr01_try) {
          if ($lr01_try !== '' && is_file($lr01_try)) {
              $lr01_consent_inc = $lr01_try;
              break;
          }
      }
      if ($lr01_consent_inc !== '') {
          require $lr01_consent_inc;
      }
      ?>
      <button type="submit" class="lr01-sidebar-lead-modal__submit js-ap-btn"></button>
      <p class="lr01-sidebar-lead-modal__success m_success" role="status" aria-live="polite" hidden></p>
      <p class="lr01-sidebar-lead-modal__error" role="alert" hidden></p>
    </form>
  </div>
</div>
<script>window.lireateMailSpamGuard=<?php echo json_encode($lr01_spam_guard); ?>;</script>