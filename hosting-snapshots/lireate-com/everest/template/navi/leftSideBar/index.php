<style>
    #leftSideBar{
        position:fixed; overflow: auto;
        display:flex; flex-wrap: wrap; align-content: space-between;
        width:300px; height:100%;
        padding: 40px 0px;
        background-color:rgb(18 27 44);}
        #leftSideBar>div{width:100%;}
        #leftSideBar>div:nth-child(2){margin-top:20px;}
        #LSB-logo{
            display:block;
            width: calc(100% - 80px); height:50px; 
            margin: 0px auto; margin-bottom:40px;
            background: url(./everest/inc/img/logo/logoLight.svg) no-repeat;
            background-size: contain;}
    
        /* Навигация */
        .LSB-title{
            padding:0 40px;
            font-size:13px;
            color:#b2bbd2;}
        .LSB-point{
            display:block;
            position:relative;
            padding:5px 40px;
            font-size:15px;
            color:white;
            cursor:pointer;}  
            .LSB-point:hover{background-color: #172235}
            .LSB-icon_arrow{
                position: absolute;
                pointer-events: none;
                width: 20px;
                height: 100%;
                border: 1px dashed white;
                right: 40px;
                top: 0;
                -webkit-mask-image: url(./everest/inc/img/icon/arrow-down.svg);
                background-color: #9da9c0;
                -webkit-mask-size: 60%;
                -webkit-mask-repeat: no-repeat;
                -webkit-mask-position: center;
                transform: rotate(270deg);} 
        .LSB-line{
            height:1px; margin:12px auto;
            width:calc(100% - 80px);
            border-bottom:1px solid #2c3446;}
            
        /* Ссылка на соц сети */    
        .networkBox{
            padding:0 40px;
            display:flex;}
           .networkElem{
                width:30px; height:30px;
                margin-right:15px;
                background-color:#37435f;
                border-radius:4px;
                background-repeat: no-repeat;
                background-position: center;
                transition:.4s;
                cursor:pointer;} 
                .networkElem>div{
                    width:100%; height:100%;
                    -webkit-mask-repeat: no-repeat;
                    -webkit-mask-position: center;
                    background-color: white;}
                    .networkElem:nth-child(1):hover{background-color: #3b5998}
                    .networkElem:nth-child(2):hover{background-color: #C13584}
                    .networkElem:nth-child(3):hover{background-color: #4d7198}
                    .networkElem:nth-child(4):hover{    background-color: #c4302b;}
               .facebook{-webkit-mask-image:url(./everest/inc/img/icon/network/facebook.svg); -webkit-mask-size: 33%;}
               .instagram{-webkit-mask-image:url(./everest/inc/img/icon/network/instagram.svg); -webkit-mask-size: 50%;}
               .vk{-webkit-mask-image:url(./everest/inc/img/icon/network/vk.svg); -webkit-mask-size: 50%;}
               .youtube{-webkit-mask-image:url(./everest/inc/img/icon/network/youtube.svg); -webkit-mask-size: 55%;}
               
                .LSB-subpoint{
                    background-color: #0b1422;
                    font-size: 13px;
                    padding-left: 50px;}
                         
              .js-dropDown-box{
                  transition: 0.2s;
                  height: 0;
                  overflow:hidden;
                  color:black;} 
            .LSB-phone{
                display: block;
                width: calc(100% - 80px);
                margin: 0 auto;
                padding-bottom: 20px;
                color: white;
                font-size: 14px;}
            #leftSideBar .button-1{width: calc(100% - 80px);}
            
</style>


<div id="leftSideBar">
    <div>
        <a href="/" id="LSB-logo"></a>
        <div class="LSB-title">Услуги</div>
        <div class="LSB-point js-dropDown-button">Товарный знак    <i class="LSB-icon_arrow"></i></div>
        <div class="js-dropDown-box">
            <a class="LSB-point LSB-subpoint" hre="/">Проверка товарного знака</a>
            <a class="LSB-point LSB-subpoint" hre="/">Регистрация товарного знака</a>
        </div>
        <div class="LSB-point js-dropDown-button">Патенты      <i class="LSB-icon_arrow"></i></div>
        <div class="js-dropDown-box">
            <a class="LSB-point LSB-subpoint" hre="/">Проверка товарного знака</a>
            <a class="LSB-point LSB-subpoint" hre="/">Регистрация товарного знака</a>
        </div>
        <div class="LSB-line"></div>
        
        <div class="LSB-title">Портфолио</div>
        <a class="LSB-point">Портфолио</a>
        <a class="LSB-point">Видео отзывы</a>
        <div class="LSB-line"></div>
        
        <div class="LSB-title">Полезная информация</div>
        <a class="LSB-point">Блог</a>
        <a class="LSB-point">МКТУ</a>
        <div class="LSB-line"></div>
        
        <div class="LSB-title">Информация о компании</div>
        <a class="LSB-point">О компании</a>
        <a class="LSB-point">Команда Лирейт</a>
        <a class="LSB-point">Партнёры</a>
        <a class="LSB-point">Документы</a>
        <a class="LSB-point">Контакты</a>
    </div>
    <div>
        <div class="LSB-line"></div>
        <div class="networkBox">
            <div class="networkElem"><div class="facebook"></div></div>
            <div class="networkElem"><div class="instagram"></div></div>
            <div class="networkElem"><div class="vk"></div></div>
            <div class="networkElem"><div class="youtube"></div></div>
        </div>
        <div class="LSB-line"></div>
        <a class="LSB-phone" href="tel:+7(499)938-45-95">+7 (499) 938-45-95</a>
        <a class="LSB-phone" href="tel:+7(960)048-49-57">+7 (960) 048-49-57</a>
        <button class="button-1"><span></span>Обратный звонок </button>
    </div>
</div>