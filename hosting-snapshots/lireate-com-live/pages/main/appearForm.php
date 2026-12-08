<style>
    
    #appearBox{
        padding:20px;
        display:none; align-items: center; justify-content: center;
        position:fixed; z-index:6;
        width:100%; height:100%;
        top:0; left:0;}
        
        /* Фон для всплывающей формы */
        #appearBox_shadow{
            cursor:pointer;
            position:absolute;
            width:100%; height:100%;
            top:0; left:0;
            background-color:#00000073;}
        
        /* Блок с формой */    
        #appearBox-container{
            position:relative;
            width: 100%;
            padding:40px 30px;
            border-radius:8px;
            position:relative;
            max-width:350px; min-height:350px;
            background-color:white;} 
            #appear_close_button{
                position:absolute; top:10px; right:10px;
                width:28px; height:28px;
                border-radius:4px;
                background-color: #ecf3ff;
                cursor:pointer;
                display:flex;
                align-items:center;
                justify-content:center;
                border:0;
                padding:0;
            }
            #appear_close_button img{
                width:14px;
                height:14px;
                display:block;
                pointer-events:none;
            }
            #appearBox-container .face-form-box{
                margin-top:0;
                height:auto;}
            #appearBox-container .formStyleClassic{}
            #appearBox-container .input-box{width:100%;}
            #appearBox-container .submitBox{margin-top:20px; }
            #appearBox-container .p2 {
                margin-bottom: 30px;
                display:block;
                margin-top:0;
                text-align: center;
                font-size: 17px;
                font-weight: 500;
                color: #484952;}
            #appearBox-container .input-box input {font-size: 15px;}
            #appearBox-container .input-box label {font-size: 15px;}
            #appearBox-container input[type='submit']{
                width:100%;}
            #appearBox-container .face-form-box {display: block;}
            #appearBox-container .input-box .label_not_active {font-size: 11px;}
            @media (max-width: 850px){
                #appearBox-container .face-form-box {display: block;}
                #appearBox-container .face-form-box {margin-top: 0px!important}}
            @media (max-width: 450px){
                #appearBox-container {padding: 30px 20px;}}
                
            
            .appear_online_box {
                margin-top:30px;
            }
            .appear_online_box p{
                text-align:center;
            }
            #appearBox-container .write-us{
                display:flex;
                justify-content:center;
                align-items:center;
                gap:12px;
                width:auto;
                margin:16px auto 0;
            }
            #appearBox-container .write-us .topBar-icon{
                display:flex;
                align-items:center;
                justify-content:center;
                width:50px;
                height:50px;
                margin:0;
                border-radius:8px;
                flex-shrink:0;
                text-decoration:none;
                background-image:none;
                background-size:auto;
            }
            #appearBox-container .write-us .topBar-icon img{
                display:block;
                width:28px;
                height:28px;
                object-fit:contain;
                pointer-events:none;
            }
            #appearBox-container .write-us .whatsapp-icon{
                background-color:#43d854;
            }
            #appearBox-container .write-us .teleg-icon{
                background-color:#0088cc;
            }
            #appearBox-container .write-us .max-icon{
                background-color:#fff;
            }
            #appearBox-container .write-us .max-icon img{
                width:34px;
                height:34px;
            }
               
        .agreement-link {
            text-wrap: auto;}
</style>

<div id="appearBox">
    <div id='appearBox_shadow'></div>
    <div id='appearBox-container'>
        <div id="appear_close_button" role="button" tabindex="0" aria-label="Закрыть окно"><img src="/inc/img/icon/close.svg" alt="" width="14" height="14" decoding="async"></div>
        <div class="face-form-box">
            <form id='sendMail' class="formStyleClassic js-form" data-consent-form="popup" novalidate>
               <p class="p2" id='formTitle'>Получите подробную бесплатную консультацию и проверку вашего товарного знака</p>
                <!--div class="input-box"> 
                    <label class="label">Имя*</label> 
                    <input type="text" prompt='name' placeholder="Александр" name="name" pattern="^[А-Яа-яЁё\sA-z]{2,}$" required>  
                    <p class="prompt"> </p> 
                </div-->
                <input type="text" name="service" id='services_input' value='Бесплатная консультация' hidden>
                    <input type="hidden" name="utm_source" value=""><input type="hidden" name="utm_medium" value=""><input type="hidden" name="utm_campaign" value=""><input type="hidden" name="utm_content" value=""><input type="hidden" name="utm_term" value=""><input type="hidden" name="yclid" value=""><input type="hidden" name="ym_uid" value=""><input type="hidden" name="lr_referrer" value=""><input type="hidden" name="lr_landing" value=""><!-- LIREATE 2026-10-31: first-touch UTM, заполняет /inc/js/lireate-utm.js -->
                <div class="input-box"> 
                    <input type="tel" id="phone" name="phone" placeholder="+7 (XXX) XXX-XX-XX" class="mask_true" pattern="\+\d \(\d+\)\s\d+-\d+-\d{2}" required>
                    <label class="label">Телефон*</label>
                    <p class="prompt"></p> 
                </div>
                <!--div class="input-box">
                    <input type="email" name="email" placeholder="email@yandex.ru" pattern="([A-z0-9_.-]{1,})@([A-z0-9_.-]{1,}).([A-z]{2,8})">
                    <label class="label">email</label> 
                    <p class="prompt"> </p>  
                </div-->
                 <div class="form-agreement">
  <input type="checkbox" id="popup-consent-request" name="consent_request" value="1" required>
  <label for="popup-consent-request">Я даю <a href="/processing-consent.html" target="_blank" rel="noopener" class="agreement-link">согласие на обработку данных для ответа на обращение</a>.</label>
  <p><a href="/privacy_policy" target="_blank" rel="noopener" class="agreement-link">Политика обработки персональных данных</a></p>
</div>
                <div class="submitBox">
                    <input id='sendFormButton' type="submit" name="button" value="Бесплатная консультация">
                </div> 
                 <div class="appear_online_box">
                    <p class="p">Проконсультируем по регистрации товарного знака в мессенджере, без заполнения форм и ожидания операторов</p>
                <div class="write-us" aria-label="Мессенджеры во всплывающей форме">
                    <a class="topBar-icon whatsapp-icon" href="<?= $WHATSAPP ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><img src="/inc/img/icon/whatsapp.svg" alt="" width="28" height="28" decoding="async"></a>
                    <a class="topBar-icon teleg-icon" href="<?= $TELEGRAM ?>" target="_blank" rel="noopener noreferrer" aria-label="Telegram"><img src="/inc/img/icon/telegram.svg" alt="" width="28" height="28" decoding="async"></a>
                    <a class="topBar-icon max-icon" href="<?= $MAX ?>" target="_blank" rel="noopener noreferrer" aria-label="MAX"><img src="/inc/img/icon/max_square.png" alt="" width="34" height="34" decoding="async"></a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    let open_appearForm = document.querySelectorAll('.js-open-appearForm');
    for(i = 0; i < open_appearForm.length; i++){
        sendFormButton.value;
        open_appearForm[i].addEventListener('click', function(e){
            console.log(e.target.getAttribute('data-service'));
            services_input.setAttribute('value', e.target.getAttribute('data-service'))
            formTitle.innerHTML = e.target.getAttribute('data-service');
            sendFormButton.value = e.target.innerHTML
            appearBox.style.display = 'flex'
        })
    }
    
    appearBox_shadow.addEventListener('click', function(){
        appearBox.style.display = 'none'
    })
    appear_close_button.addEventListener('click', function(){
        appearBox.style.display = 'none'
    })
</script>

