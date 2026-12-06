// 1. Берем все формы на странице и добавляем к нему функцию отправки
// 2. Собираем все необходимые данные для отправки
// 3. Создаём объект AJAX и отправляем объект с данными в формате JSON
// 4. Получаем объект с ответом и обрабатываем функцией processingResponse

function sendAjaxRequest(data, funcHandler){
  
    let request = new XMLHttpRequest();
    let url = "/function/ajax.php";
    request.responseType = "json";
    request.open("POST", url, true);
     
    request.onload = function(){
        funcHandler(request.status === 200 ? request.response : null);
    };
    request.onerror = function(){ funcHandler(null); };
    request.send(data);
}

  
  
  
  
  
  ////////////////////////////////////////////////////////////////// 
      // 3. ФУНКЦИЯ ДЛЯ ОБОРАБОТКИ ОТВЕТА
      function responseProcessing(answer, form){
      var message = "Что-то пошло не так, свяжитесь с нами по номеру телефона";
      if(answer != null){
            if(answer.code == 1){ message = "Мы скоро Вам позвоним";}
                
            
      }
      
      var answerBlock = form.querySelector('.answerAjaxForm');
      
      answerBlock.style.display = 'flex';
      
      setTimeout(function(){
        answerBlock.style.width = '100%';
        answerBlock.style.height = '100%';
        answerBlock.style.borderRadius = '0%';
      }, 100);
  
      setTimeout(function(){answerBlock.querySelector('p').innerText = message; }, 400);
       
      
      setTimeout(function(){
        answerBlock.style.width = '0%';
        answerBlock.style.height = '0%';
        answerBlock.style.borderRadius = '50%';
        
      }, 3000);
      /*setTimeout(function(){
          answerBlock.style.display = 'none';
        }, 5200);*/
      
    
    }  