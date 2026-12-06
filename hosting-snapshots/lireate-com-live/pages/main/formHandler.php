<style>
    .answerBox{
        position: absolute; top: 0; left: 0;
        background: #46aaf7;
        width: 100%; height: 100%;
        color: white;
        padding: 20px;
        text-align: center;
        border-radius: 4px;
        display: flex;
        align-items: center;
    }
    .answerBox p{ 
        width: 100%;
        text-align:center;}
</style>

<script>
    
    function emptyValueInput(form){
        let inputsValue = form.querySelectorAll('input');
        form.reset()
    }
    function answerHandler(){
        // LIREATE 2026-10-31: gtag на странице закомментирован — вызов падал с ReferenceError и обрывал отправку в amo и переход на /spasibo
        try { if (typeof gtag === 'function' && typeof gtag_report_conversion === 'function') gtag_report_conversion(); } catch (e) {}
        try {
          if (typeof fbq === 'function') fbq('track', 'Lead', {
            value: 1,
            currency: 'RUB',
          });
        } catch (e) {}
    }
    
    function checkForm(form){
        let inputBox = form.querySelectorAll('.input-box')
        for(var i = 0; i < inputBox.length; i++){ 
            let inputOne = inputBox[i].querySelector('input');
            let inputPromt = inputBox[i].querySelector('.prompt')
            checkValidity(inputOne, inputPromt)}}
        
    function appearAnswer(form){
        let answerBox = document.createElement('div');
        let text = document.createElement('p');
        answerBox.className = 'answerBox';
        text.innerHTML = 'Спасибо! <br> Заявка на консультацию отправлена, наш менеджер скоро Вам позвонит!';
        answerBox.append(text);
        form.append(answerBox);
        setTimeout(deleteAnswer, 6000, form)
        emptyValueInput(form)
    }
        
    function deleteAnswer(form){
        let elemForRemove = form.querySelector('.answerBox');
        elemForRemove.remove();}


    function sendAjaxRequestToAmo(data, syncTok) {
    let phone = data.get('phone');
    let currentUrl = document.location.href;
    
    // Функция для отправки запроса
    function sendRequest(url, data) {
        return new Promise((resolve) => {
            let request = new XMLHttpRequest();
            request.open("POST", url, true);
            request.setRequestHeader("Content-Type", "application/json");
            request.onload = resolve;
            request.onerror = resolve;
            request.timeout = 6000; request.ontimeout = resolve; // LIREATE 2026-10-31: не ждём внешний сервис бесконечно
            request.send(JSON.stringify(data));
        });
    }
    
    // Отправляем оба запроса параллельно
    Promise.all([
        sendRequest("https://kilotukugil.beget.app/api/universal/amo", {
            project: "lireate",
            url: currentUrl,
            phone: phone,
            consent_request: data.get('consent_request') === '1' ? '1' : '0',
            consent_marketing_data: data.get('consent_marketing_data') === '1' ? '1' : '0',
            consent_ads: data.get('consent_ads') === '1' ? '1' : '0',
            consent_version: data.get('consent_version'),
            consent_form: data.get('consent_form')
        })
    ]).then(() => {
        // LIREATE 2026-10-31: дописать в сделку amo UTM/yclid (сервер), ждём не дольше 4 с, затем /spasibo
        var go = function(){ document.location.href = '/spasibo'; };
        if (!syncTok || !window.fetch) { go(); return; }
        var fd = new FormData(); fd.append('sync', syncTok);
        var done = false, fin = function(){ if (!done) { done = true; go(); } };
        setTimeout(fin, 4000);
        fetch('/function/lireate-amo-sync.php', {method: 'POST', body: fd, keepalive: true, credentials: 'same-origin'}).then(fin, fin);
    });
}
    function sendForm(form){
        form.addEventListener('submit', function(event){
            event.preventDefault();
            checkForm(form);
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var submitButton = form.querySelector('input[type="submit"]');
            submitButton.disabled = true;
            var formData = new FormData(form);
            formData.set('name', formData.get('name') || 'Без имени (заявка с лендинга)');
            formData.append('command', 'sendMail');
            formData.append('url', document.location.href);
            formData.append('pageName', 'Заявка с лендинга - lcom-snapshot');
            formData.append('consent_version', '2026-10-14');
            formData.append('consent_form', form.getAttribute('data-consent-form') || 'js-form');

            sendAjaxRequest(formData, function(answer){
                submitButton.disabled = false;
                if (!answer || answer.code !== 1) {
                    alert('Не удалось отправить заявку. Проверьте согласие и попробуйте ещё раз.');
                    return;
                }
                try { ym(83377726, 'reachGoal', 'lead_form_submit'); } catch (e) {}
                answerHandler();
                sendAjaxRequestToAmo(formData, answer.sync || '');
                appearAnswer(form);
            });
        });
    }

    let forms = document.querySelectorAll('.js-form')
    for(i = 0; i < forms.length; i++){
        sendForm(forms[i])
    }
    
    
   
  
</script>