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
        if (typeof gtag_report_conversion === 'function') gtag_report_conversion();
    
          if (typeof fbq === 'function') fbq('track', 'Lead', {
            value: 1,
            currency: 'RUB',
          });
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

    function sendAjaxRequestToAmo(data){
        let request = new XMLHttpRequest();
        let url = "https://lireate.com/sendAmo";
        request.responseType = "json";
        request.open("POST", url, true);
        request.send(data);
        request.onload  = function() {
             document.location.href = '/spasibo'
        };
        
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
            formData.append('pageName', 'Заявка с лендинга - lireate.com');
            formData.append('consent_version', '2026-10-14');
            formData.append('consent_form', form.getAttribute('data-consent-form') || 'js-form');

            sendAjaxRequest(formData, function(answer){
                submitButton.disabled = false;
                if (!answer || answer.code !== 1) {
                    alert('Не удалось отправить заявку. Проверьте согласие и попробуйте ещё раз.');
                    return;
                }
                answerHandler();
                sendAjaxRequestToAmo(formData);
                appearAnswer(form);
            });
        });
    }

    let forms = document.querySelectorAll('.js-form')
    for(i = 0; i < forms.length; i++){
        sendForm(forms[i])
    }
    
    
   
  
</script>