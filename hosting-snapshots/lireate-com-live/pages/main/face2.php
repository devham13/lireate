<style>

    #face{
        position: relative;
        background-color: #f5f5ff;
        background-image: url(pages/main/img/banner/face.jpg);
        background-repeat: no-repeat;
        background-position: 130%;
        background-size: contain;
        border-bottom: 1px solid #e7eefb;
        min-height: min(35vw, 600px);
        height: auto;
        padding-bottom: 28px;
        overflow: visible;
        background-position-x: 30vw;
            text-wrap-style: pretty;
    }
        
        #bg-shadow{
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgb(245 245 255) 0%, rgb(245 245 255) 34%, rgba(64,116,233,0) 48%);}
            
        #face .content{
            position: relative;
            z-index: 2;}
            .face-title{
                max-width: 500px;
                min-height: 0;
                height: auto;
                display:flex; 
                align-content: flex-start;
                flex-wrap:wrap;}
                h1{
                    text-transform:uppercase;
                    width: 100%; 
                    max-width: 600px;
                    font-weight: 900;
                    font-size: min(18px + 2vw, 2.8rem);
                    color: #384963;}
                    h1 span{
                        text-transform:initial;
                        font-weight:500;
                        width: 100%; max-width: 450px;
                        display:block;
                        margin-top:10px;
                        font-size: min(12px + 1vw, 1.1rem);
                        color: #384963;}
            .face-title .p2{
                color: #384963;
                width: 430px;
                margin-top: 60px;}
        .face-form-box{
            margin-top: 80px;
            position: relative;
            height:100px;
            width:100%;
        }
            .formStyleClassic .p2{
                display:none;
                margin-top:0;
            }
        #face form{
            padding: 15px 20px;
            background-color: white;
            position: absolute;
            
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 0px 32px -8px rgb(60 68 161 / 20%);
        }
        .flex-row{display: flex;}
        #face .submitBox{
            display: flex;
            align-items: baseline;}
    #formButton{
        display:none;
        margin-top:40px;
        border-radius: 4px;
        font-size: 16px;
        padding: 14px 20px;
        min-height: 48px;
        min-width: 240px;
        line-height: 1.25;
        cursor: pointer;
        border: none;
        font-weight: 500;
        color: white;
        background-color: #f04647;
        box-shadow: 0px 0px 32px -12px rgb(240 70 71);
        text-align: center;
        box-sizing: border-box;
    }
    .refund-offer{
        font-weight: 600;
        color: #384963;
        margin-top: -15px;
        font-size: 14px;
        width: 100%;
    }
@media(max-width:1800px){
    #face{
        text-wrap-style: balance;
        background-position-x: 25vw;}}
        
        
@media(max-width:1690px){   
    h1{font-size: min(14px + 1.7vw, 2.5rem);}}
        
@media(max-width:1400px){
    .face-form-box { display: none;}
    #formButton{ display:inline-block;}
    h1{font-size: min(14px + 1.4vw, 2.5rem);}
    .refund-offer{
        margin-top: 5px;
    }
}

@media(max-width:1200px){
    #bg-shadow {background: linear-gradient(90deg, rgb(245 245 255) 0%, rgb(245 245 255) 28%, rgba(64,116,233,0) 42%);}
    #face{
        background-size:cover;
        background-position-x: 19vw;
        min-height: min(45vw, 600px);
        height: auto;}} 
     
     
@media(max-width:1000px){

    #face form {
        position: relative;
        flex-wrap: wrap;}
    #face .input-box {
        margin-bottom: 20px;
        width: calc(50% - 20px);}
    #face .submitBox {align-items: baseline;}
    .face-form-box {height: auto}
    .face-title .p2 {width: 323px;}
    .face-form-box{display:none;}
    #formButton{ display:inline-block;}
}
    
@media(max-width:950px){
    #bg-shadow {display: none;}
    #face {
        min-height: 60vw;
        height: auto;
        background-position-x: 15vw;
        background-image: url(pages/main/img/banner/face-mob.jpg);}
    h1 span{
        line-height:auto; margin-top:10px;
        font-size: min(12px + 1vw, 2rem);}
    }
    
  
@media(max-width:600px){
    .face-title {
        padding-top: 80px;
        align-content: baseline;}
    #face{
        background-size: 140%;
        background-position: 27% 100%;
        min-height: 0;
        padding-bottom: 32px;
        }
    
    }    


@media(max-width:557px){
    #face{
        background-position: 50% 120%;
        background-size: 180%;}
        
    h1 {font-size: min(18px + 1.4vw, 2.5rem);}
    .refund-offer{
        
        font-size:13px;
        background: #ffffff9c;
        padding: 5px 10px;
        border-radius: 12px;
        margin-top: 5px;
        width: auto;
    }

    .face-title {
        padding-top: 60px;}
    #face .input-box{
        margin-bottom:10px;}
    #face .submitBox{
        margin-top:20px;
    }    
    #face .input-box:nth-child(1){
        width:calc(50% - 10px);
        margin-right:10px;}
    #face .input-box:nth-child(2){
        width:calc(50% - 10px);
        margin-right:0px;
        margin-left:10px;}
    #face .input-box:nth-child(3) {
        margin-right:0;
        width:100%;}}

@media(max-width:400px){
    #face{
        background-position: 50% 140%;
        background-size: 200%;}
    #face .input-box{
        width:100%; 
        margin:0;
        margin-bottom:10px;
    }
    #face .p2{margin-top:220px;}
    .formStyleClassic .p2{
        display:block!important;}
    .face-form-box {
        margin-top: 250px;}
    #face{
        }
    #face .input-box{
        width:100%!important; 
        margin:0!important;
        margin-bottom:10px;
    }
    #face .submitBox{
        margin-top: 30px;
        width:100%;}
    #face .submitBox>input{width:100%;}
    
    /*test*/
    .face-form-box{
        display:none;}
    #face {
        min-height:auto;
        height: auto;
        padding-bottom: 24px;}
    .face-title .p2 {display:none;}   
    }
.form-agreement {
  margin: 10px 0;
  font-size: 0.8em; /* Уменьшенный размер текста */
  line-height: 1.2;
}


.form-agreement input[type="checkbox"] {
  margin-right: 8px;
  flex-shrink: 0;
}

.agreement-link {
  color: #0066cc;
  overflow-wrap: anywhere;
}

.agreement-link:hover {
  text-decoration: underline;
}

/* hero-fix: отступ от шапки, форма в потоке — без наложения мессенджеров */
@media (min-width: 601px) {
    #face .content {
        padding-top: clamp(32px, 3.5vw, 52px);
        box-sizing: border-box;
    }
}
@media (min-width: 1001px) {
    #face .face-form-box {
        height: auto;
        min-height: 0;
        margin-top: clamp(36px, 4vw, 56px);
        margin-bottom: 6px;
    }
    #face form.formStyleClassic {
        position: relative;
        display: block;
        width: max-content;
        max-width: 520px;
        overflow: visible;
    }
    #face .form-agreement {
        margin-top: 12px;
        margin-bottom: 6px;
    }
    #face .lcom-msg-wrap {
        margin-top: 32px;
    }
    #face .lcom-msg-wrap .lcom-msg-lead {
        margin-top: 0;
        margin-bottom: 12px;
    }
}
@media (max-width: 390px) {
    #face.section {
        max-width: 100%;
        box-sizing: border-box;
    }
    #face .face-title {
        padding-top: 48px;
    }
}
</style>


<section id="face" class="section">
    <div id="bg-shadow"></div>
    <div class="content">
        <div class="face-title">
            <h1>Гарантированная <br>регистрация <br>товарного знака
                <span>• С гарантией и рассрочкой по всей России и миру</span>
                <span>• Регистрация "Под Ключ" без доплат и скрытых платежей</span>
                <span>• Помогаем с регистрацией сложных знаков</span>
            </h1>
            
            
            <!--p class="p2">Получите подробную бесплатную консультацию и проверку вашего товарного знака</p-->
            
            <div class="face-form-box">
                <form id='sendMail' class="formStyleClassic js-form" data-consent-form="face" novalidate>
                   <!--p class="p2" >Получите подробную бесплатную консультацию и проверку вашего товарного знака</p-->
                    <div class="flex-row">
                       
                    <input type="text" name="service" value='Бесплатная консультация' hidden>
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
                    <div class="submitBox">
                        <input type="submit" name="button" value="Бесплатная консультация">
                    </div> 
                    </div>
                   <div class="form-agreement">
  <input type="checkbox" id="face-consent-request" name="consent_request" value="1" required>
  <label for="face-consent-request">Я даю <a href="/processing-consent.html" target="_blank" rel="noopener" class="agreement-link">согласие на обработку данных для ответа на обращение</a>.</label>
  <p><a href="/privacy_policy" target="_blank" rel="noopener" class="agreement-link">Политика обработки персональных данных</a></p>
</div>
                </form>
            </div>
            <div id='formButton' class="js-open-appearForm" data-service="Получите подробную бесплатную консультацию и проверку вашего товарного знака">Бесплатная консультация</div>
            <?php include 'pages/main/partials/lcom-hero-messengers.php'; ?>
            <p class='refund-offer'>Зарегистрируем или вернем деньги!</p>
        </div>
    </div>
</section>


