<?php
/** QA preview: минимальная модалка для проверки клика по js-modal-form (не для прода). */
?>
<div id="modal-mail-qa" class="modal modal-mail" tabindex="-1" role="dialog" aria-hidden="true" style="display:none;">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title js-ap-mtitle">Заявка</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" class="js-ap-tomail" value="">
        <p class="m_success" hidden></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn js-ap-btn">Отправить заявку</button>
      </div>
    </div>
  </div>
</div>
<script>
(function () {
  if (!window.jQuery) {
    var s = document.createElement('script');
    s.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
    s.onload = bindModal;
    document.head.appendChild(s);
  } else {
    bindModal();
  }
  function bindModal() {
    var $ = window.jQuery;
    if (!$ || !$.fn) { return; }
    $.fn.modal = $.fn.modal || function () {
      this.addClass('in').css('display', 'block');
      return this;
    };
    $('.js-modal-form').on('click', function (e) {
      var tomail = $(this).data('tomail') || '';
      var mtitle = $(this).data('mtitle') || 'Заявка';
      $('.js-ap-tomail').val(tomail);
      $('.js-ap-mtitle').text(mtitle);
      $('#modal-mail-qa').modal();
      e.preventDefault();
    });
  }
})();
</script>