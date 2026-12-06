
// 1. Берем все формы на странице и добавляем к нему функцию отправки
// 2. Собираем все необходимые данные для отправки
// 3. Создаём объект AJAX и отправляем объект с данными в формате JSON
// 4. Получаем объект с ответом и обрабатываем функцией processingResponse

let forms = document.querySelector('form');
  
  // ОТПРАВКА ФОРМЫ /////////////////////////////////////////////////////
  //////////////////////////////////////////////////////////////////////
  forms.addEventListener('submit', function(e) {
  
      // Остановили дейтсвия по умолчанию при отправке   
      e.preventDefault();
  
      //////////////////////////////////////////////////////////////////  
      // 1. СОБИРАЕМ ДАННЫЕ ДЛЯ ОТПРАВКИ
      var inputs = this.querySelectorAll('input');
      var data = {};
      for(var i = 0; i < inputs.length; i++){
          if(!(inputs[i].name == 'button')){
              data[inputs[i].name] = inputs[i].value
          }
      }
      data.goal = 'sendLetter';
      data.url = document.location.host + decodeURI(document.location.pathname);
      data = JSON.stringify(data);
  
      // Собираем объект для отправки
      let request = new XMLHttpRequest();
      let url = "/ajax";
      request.responseType = "json";
      request.open("POST", url, true);
      request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  
  
      ////////////////////////////////////////////////////////////////// 
      // 2. КОНТРОЛИРУЕМ ОТПРАВКУ И ПОЛУЧЕНИЕ ОТВЕТА
      request.addEventListener("readystatechange", () => {
          if (request.readyState === 4 && request.status === 200) {
            let answer = request.response;
            processingResponse(answer, this);
          }
      });
  
  
      ////////////////////////////////////////////////////////////////// 
      // 4. ОТПРАВЛЕЯЕМ
      request.send(data);
    
  })
  
  
  
  
  
  ////////////////////////////////////////////////////////////////// 
      // 3. ФУНКЦИЯ ДЛЯ ОБОРАБОТКИ ОТВЕТА
  let processingResponse = function(answer, form){
      var message = "Что-то пошло не так, свяжитесь с нами по номеру телефона";
      if(answer != null){
            
            if(answer.code == 1){
                message = "Мы скоро Вам позвоним";
            }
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