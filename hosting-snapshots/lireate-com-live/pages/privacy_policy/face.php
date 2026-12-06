<style>
    #face{
        background-color:#f5f5ff;
        background-image:url(pages/main/img/banner/face-image.jpg);
        background-repeat: no-repeat;
        background-position: 75% 44%;
        background-size: 65%;
        border-bottom: 1px solid #e7eefb;
    }
        #face .content{padding:80px 0;}
        .face-title{
            max-width: 500px;
            height:100%;
            display:flex; align-items:center;
            flex-wrap:wrap;}
            h1{
                width: 100%; max-width: 600px;
                line-height: 1;
                font-weight: 800;font-size: min(18px + 2vw, 3.5rem);;
                color: #46aaf7;}
                h1 span{
                    width: 100%; max-width: 450px;
                    display:block;
                    margin-top:20px;
                    font-size: min(12px + 1vw, 2rem);
                    line-height: 1;
                    color: #333;}
        .face-title .p2{
            width: 430px;
            margin-top: 60px;}
        .face-form-box{
            margin-top: 30px;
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
            display: flex;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 0px 32px -8px rgb(60 68 161 / 20%);
        }
        
        #face .submitBox{
            display: flex;
            align-items: baseline;}
    #formButton{
        display:none;
        margin-top:10px;
        border-radius: 4px;
        font-size: 14px;
        padding: 15px;
        cursor: pointer;
        border: none;
        font-weight: 500;
        color: white;
        background-color: #6daaf7;
        box-shadow: 0px 0px 32px -8px rgb(109 170 247);
    }
@media(max-width:1450px){ 
    #face {
        background-position: 126% 62%;
        background-size: 85%;}}  
@media(max-width:1200px){ 
    #face {
        background-position: 110% 66%;
        background-size: 85%;}} 
            
@media(max-width:1000px){
    #face {
        background-position: 427% 84%;
        background-size: 95%;}
    #face form {
        position: relative;
        flex-wrap: wrap;}
    #face .input-box {
        margin-bottom: 20px;
        width: calc(50% - 20px);}
    #face .submitBox {align-items: baseline;}
    .face-form-box {height: auto}
    #face {background-position: 200px 84%;}
    .face-title .p2 {width: 323px;}
    .face-form-box{display:none;}
    #formButton{ display:block;}
}
    
@media(max-width:850px){
    h1 span{
        line-height:auto; margin-top:10px;
        font-size: min(12px + 1.5vw, 2rem);}
    }
    
@media(max-width:650px){
    #face .content {padding: 40px 0;}
    
    #face {background-position: 180px 84%;} }       
@media(max-width:600px){
    #face{
        min-height: 600px;
        background-position: 34px 216px;
        background-size: 113%;}
    
    }    


@media(max-width:557px){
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
        background-position: 57% 30%;
        background-size: 150%;}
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
        background-position: 50% 110px;
        background-size: 155%;
        min-height:auto;
        height: 550px;}
    .face-title .p2 {display:none;}   
    .face-title{
        align-content: space-between;}}

</style>


<section id="face" class="section">
    <div class="content">
        <div class="face-title">
            <h1>Регистрация <br>товарного знака <span>с гарантией и рассрочкой <br>по всей России и миру</span></h1>
            
            
            <p class="p2">Получите подробную бесплатную консультацию и проверку вашего товарного знака</p>
            
            <div class="face-form-box">
                <form id='sendMail' class="formStyleClassic js-form" novalidate>
                   <p class="p2" >Получите подробную бесплатную консультацию и проверку вашего товарного знака</p>
                    <div class="input-box"> 
                        <label class="label">Имя*</label> 
                        <input type="text" prompt='name' placeholder="Александр" name="name" pattern="^[А-Яа-яЁё\sA-z]{2,}$" required>  
                        <p class="prompt"> </p> 
                    </div>  
                    <input type="text" name="service" value='Бесплатная консультация' hidden>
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
                </form>
            </div>
            <div id='formButton' class="js-open-appearForm" data-service="Получите подробную бесплатную консультацию и проверку вашего товарного знака">Бесплатная консультация</div>
        </div>
    </div>
</section>


