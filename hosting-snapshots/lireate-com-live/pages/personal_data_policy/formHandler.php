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
        inputsValue.forEach(function(item){
            if(item.type != 'submit'){
                item.value=""
            }
        })
    }
    function answerHandler(){
        gtag_report_conversion();
    
          fbq('track', 'Lead', {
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
        let url = "/sendAmo";
        request.responseType = "json";
        request.open("POST", url, true);
        request.send(data);
        request.onload  = function() {
             document.location.href = '/spasibo'
        };
        
    }
    
     function sendForm(form){
        
        form.addEventListener('submit', function(event){
            console.log('код сработал')
            
            
            // Останавливаем отправку формы
            event.preventDefault()
            
                
            // Валидация формы
            checkForm(form)
            if(!form.checkValidity()) return false;
            
            
            // Отключение и включение кнопок
            let submitButtons = document.querySelectorAll('.submitBox')
            submitButtons.forEach(function(elem){
                elem.querySelector('input').disabled = true
            })
            setTimeout(()=>{
                submitButtons.forEach(function(elem){
                elem.querySelector('input').disabled = false
            })}, 3000)
            
            
            // Собираем данные
            let formData = new FormData(this);
            formData.append('name', 'Без имени (заявка с лэндинга)');
            formData.append('command', 'sendMail'); // Добавляем дополнительную команду
            formData.append('url', document.location.href); // Добавляем дополнительную команду
            formData.append('pageName', 'Заявка с лендинга - lcom-snapshot');
            
        
            // Отправка запроса
            sendAjaxRequest(formData, answerHandler);
            sendAjaxRequestToAmo(formData)
            
            appearAnswer(form);
            
        })
    }
        
   
    
    let forms = document.querySelectorAll('.js-form')
    for(i = 0; i < forms.length; i++){
        sendForm(forms[i])
    }
    
    
   
  
</script>