<style>
.footer-ap {
    background: #262c40;}
    #leftSideBar{
        width: 270px;
        height: 100%;
        position: fixed;
        background: #262c40;
        padding:20 0px;
        z-index:99;
        transition:0.3s;
        box-shadow: rgb(0 0 1 / 37%) 0px 5px 10px 2px;
        overflow: auto;
        padding-bottom: 40px;
        transition-timing-function: cubic-bezier(0, 0, 0.7, 1);
    }
            @media(min-width:650px){
                #leftSideBar::-webkit-scrollbar-button {
                background-image:url('');
                background-repeat:no-repeat;
                width:3px;
                height:0px}
        
            /* Цвет дорожки по которой идёт бегунок */
            #leftSideBar::-webkit-scrollbar-track {
                -webkit-border-radius: 0;
                border-radius: 0;
                background-color:#d7e5f3;}
            
            /* Цвет и закругление бегунка */
            #leftSideBar::-webkit-scrollbar-thumb {
                -webkit-border-radius:0;
                border-radius:0;
                background-color:#424c6b;}
            
            /* Цвет бегунка при наведении */
            #leftSideBar::-webkit-scrollbar-thumb:hover{
                background-color:#6ea7e0;}
            
            #leftSideBar::-webkit-resizer{
                background-image:url('');
                background-repeat:no-repeat;
                width:4px;
                height:0px}
            
            #leftSideBar::-webkit-scrollbar{
              width: 3px;}}
            
    .leftSideLogo{
        display:block;
        width:calc(100% - 40px);
        margin:0 auto;
        height:50px;
        background: url(/template/images/logo/logo.svg);
        background-size: contain;
        margin-bottom: 30px;
        margin-top: 30px;
        background-repeat: no-repeat;
        padding:0 20px;
    }
    
    .leftSideTitle{
        color:#6a7290;
        font-size:14px;
        padding:0 20px;
        margin-top: 20px;
    }
    .leftSideNaviButton{
        display:block;
        position:relative;
        color:#dde1ef;
        font-size:17px;
        font-weight:100;
        font-family:"Open Sans",sans-serif;
        cursor:pointer;
        transition:0.2s;
        padding:4px 20px;
        
    }
    .leftSideArrow{
        position: absolute;
        right: 20px;
        top: 0px;
        width: 30px;
        height: 100%;
        transition:0.4s;
        background: url(/template/images/icon/arrow.svg);
        background-repeat: no-repeat;
        background-position: right;
        background-size: 36%;
        transform-origin: 80% 50%;
    }
    .leftSideNaviButton:hover{
        background:#394363;
    }
    
   /*-------------------------------------------------------------------*/
   /*   Кнопка личного кабинета                                         */
   .personal_area_button{
        position: relative;
        width: calc(100% - 40px);
        margin: auto;
        text-align: center;
        background: #cb2136;
        border-radius: 5px;
        padding: 12px 0;
        color: white;
        box-shadow: 0 5px 23px -3px rgba(0,0,0,.4);
        cursor: pointer;
        color: white;
        font-size: 15px;
        transition: 0.3s;
        padding-left: 25px;
   }
   .personal_area_button:before{
        position: absolute;
        content: "";
        width: 31px;
        height: 31px;
        left: 25px;
        top: 9px;
        background-image: url(/template/images/for_Parts/personalIcon.svg);
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
   }
   .personal_area_button:hover{
       transform:translate(0px, -5px);
   }
   
   
    .leftSideNaviInSection{
        display:block;
        color:#dde1ef;
        font-size:13px;
        font-weight:100;
        font-family:"Open Sans",sans-serif;
        cursor:pointer;
        transition:0.2s;
        padding: 6px 20px;
        background: #3b425b;
        transition:0.4s;
    }
  .leftSideNaviInSection:hover{
       background: #555e80;
  }
    .bottomLine{
        width: calc(100% - 40px);
        margin: 0 auto;
        border-bottom: 1px solid #3a4056;
        margin-top: 3px;
    }
    #leftSideNav{
        /*border:1px dashed #7983a2;*/
    }
    .js-answer{
        transition: 0.2s;
        height: 0;
        overflow:hidden;}
        
    .leftSideSoc{
        display:flex;
        padding: 7px 20px 4px 20px;
    }
    .leftSideSoc>a{
        width: 30px;
        height: 30px;
        margin-right: 10px;
        border-radius: 3px;
        background-color: #475067;
        background-size: 55%;
        background-repeat: no-repeat;
        background-position: center;
        cursor: pointer;
        transition: 0.4s;
    }
    .leftSideSoc>a:first-child:hover{background-color:#3b5998;}
    .leftSideSoc>a:nth-child(2):hover{background-color:#C13584;}
    .leftSideSoc>a:nth-child(3):hover{background-color:#4d7198;}
    .leftSideSoc>a:nth-child(4):hover{background-color:#c4302b;}
    .leftSideTel{font-size:15px;}
    .leftSideTelFirst{ margin-top: 20px;}   
    
   
   .submitBox{
        position: relative;
        border:1px solid white;
        border-radius: 5px;
        color: #201c2e;
        overflow: hidden;
        padding: 12px 0;
        width: calc(100% - 40px);
        margin: 0 auto;
        text-align: center!important;
        cursor:pointer;
        margin-top: 20px;
        color: white;
        font-size: 15px;
        font-weight: 100;
        letter-spacing: 0.5px;
        transition:0.8s;
}



.submitBox:before {
    content:"";
    position: absolute;
    width: 100%;
    height:100%;
    background:#d22036;
    border-radius: 3px;
    transform: translateX(-100%);
    transition: 0.5s ease-in-out;
    top: 0;
    left: 0;
    z-index: -1;
    }

.submitBox:hover:before {
    transform: translateX(0%);
    color:white;
}  
.submitBox:hover{border:1px solid #d22036;}
.submitBox:hover input {
    color:white;
} 
#openCloseLeftSideBar{
    width: 40px;
    position: fixed;
    top: 20px;
    left: 20px;
    padding: 6px 9px;
    cursor: pointer;
    z-index: 5;
    transition:0.3s;
    overflow: hidden;
    border-radius: 5px;
    opacity: 0.75;
}
#openCloseLeftSideBar:before{
    position: absolute;
    content: "";
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    background: #262c40;
    z-index: -1;
}
#openCloseLeftSideBar>div{
    margin: 4px 0;
    height: 3px;
    background: #ffffff;
}
#veil{
    width:100%;
    height:100%;
    background:#262c40;
    position:fixed;
    z-index: 4;
    opacity: 0.8;
    display:none;
}

.mainCity{
    display: block;
    position: relative;
    color: #ed4242;
    font-size: 17px;
    font-weight: 500;
    font-family: "Open Sans",sans-serif;
    cursor: pointer;
    transition: 0.2s;
    padding: 4px 20px;}
    
.mainCity:hover{background:#394363;}
    
    
@media(max-width:1250px){
    #leftSideBar {width: 240px;}
    .content {padding-left: 240px;}}

@media (max-width: 1020px){
    .hamburger {display: none!important; }} 
   
@media(max-width:1150px){
    #leftSideBar {width: 270px; left:-270px;     padding-top: 100px}
    .content {padding-top: 60px;}
    .content {padding-left: 0px;}
    #topBar{display:flex;}
    .leftSideLogo {display: none;}
    
}
@media(max-width:650px){
    .leftSideTitle{margin-top:10px;}}
@media(max-width:500px){
    #leftSideBar {width: 100%;left:-100%;}}    
</style>
<div id="veil"></div>
<!--div id="openCloseLeftSideBar"-->
        <div></div>
        <div></div>
        <div></div>
    </div>
<section id="leftSideBar">
    <a class="leftSideLogo" href="/"></a>
    <!--div class="personal_area_button">Личный кабинет</div-->
    <nav id="leftSideNav">
        <div class="leftSideTitle">Услуги</div>
        
        <div class="leftSideNaviButton js-question">
            Товарный знак <div class="leftSideArrow"></div>
        </div>
        <div class="js-answer">
            <a href="/findtz/" class="leftSideNaviInSection">Проверка товарного знака</a>
            <a href="/registraciya_tovarnogo_znaka/" class="leftSideNaviInSection">Регистрация товарного знака</a><!-- lireate-menu:prodlenie-tovarnogo-znaka -->
            <a href="/prodlenie_tovarnogo_znaka/" class="leftSideNaviInSection">Продление товарного знака</a>

        </div>
        
        <div class="leftSideNaviButton js-question">
            Патенты <div class="leftSideArrow"></div>
        </div>
        <div class="js-answer">
            <a href="/patent" class="leftSideNaviInSection">Патентование изобретений</a>
            <a href="/patent_prom_obr" class="leftSideNaviInSection">Патентование промышленных образцов</a>
        </div>
        <!-- lireate-menu:uslugi audit06 step3 -->
        <a href="/uslugi/" class="leftSideNaviButton ">Все услуги</a>
        <div class="bottomLine"></div>
        
        <div class="leftSideTitle">Портфолио</div>
        <a href="/portfolio" class="leftSideNaviButton ">Портфолио</a>
        <a href="/reviews" class="leftSideNaviButton ">Видео отзывы</a>
        <div class="bottomLine"></div>
        
        <div class="leftSideTitle">Полезная информация</div>
        <a href="/news" class="leftSideNaviButton ">Блог</a>
        <a href="/mktu" class="leftSideNaviButton ">МКТУ</a>
<!-- lireate-menu:patentnye-zadachi -->
            <a href="/patentnye-zadachi/" class="leftSideNaviButton">Патентные задачи</a>
        <a href="/myprofile/lireat" class="leftSideNaviButton" target="_blank">Оплата услуг</a>
        <div class="bottomLine"></div>
        
        <div class="leftSideTitle">Информация о компании</div>
        <a href="/o_kompanii" class="leftSideNaviButton ">О компании</a>
        <a href="/team" class="leftSideNaviButton ">Команда Лирейт</a>
        <a href="/partners" class="leftSideNaviButton ">Партнёры</a>
        <a href="/docs" class="leftSideNaviButton ">Документы</a>
        <a href="/contacts/" class="leftSideNaviButton ">Контакты</a>
        
        <div class="bottomLine" style="margin-top:17px;"></div>
        <div class="leftSideSoc"><!-- lireate-menu-redesign v1 -->
            <!--a href="/lireate/" target="_blank" style="background-image:url(/template/images/icon/face.png)"></a>
            <a href="/_lireate_/" target="_blank" style="background-image:url(/template/images/icon/ins.png)"></a-->
            <a class="lsn-soc--tg" href="/lireate_patent" target="_blank" rel="noopener noreferrer" aria-label="Telegram" data-lx-ym-goal="perehod_v_telegramm"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg></a>
            <a class="lsn-soc--wa" href="/79600484957" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" data-lx-ym-goal="perehod_v_messendzher"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C6.5 2 2 6.2 2 11.4c0 1.9.5 3.7 1.5 5.3L2 22l5.6-1.5c1.5.8 3.2 1.3 4.9 1.3 5.5 0 10-4.2 10-9.4S17.5 2 12 2zm5.8 13.5c-.2.6-1.2 1.1-1.7 1.1-.4 0-1.1.2-3.6-.9-3-1.3-5-4.4-5.1-4.6-.2-.3-1.2-1.6-1.2-3.1 0-1.5.8-2.2 1.1-2.5.3-.3.6-.4.8-.4.2 0 .4 0 .6.1.2 0 .4.2.5.5.2.5.6 1.7.7 1.8.1.1.1.3 0 .4 0 .1-.1.2-.2.3l-.3.3c-.1.1-.2.2-.1.4.1.2.5 1 1.1 1.6.8.7 1.5 1 1.7 1.1.2.1.3 0 .4-.1l.6-.7c.1-.2.3-.2.5-.1.8.3 2.8 1.3 3.2 1.5.3.2.5.3.6.4.1.2.1.7-.1 1.3z"/></svg></a>
            <a class="lsn-soc--max" href="/channel_lireate" target="_blank" rel="noopener noreferrer" aria-label="Max" data-lx-ym-goal="perehod_v_messendzher"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path fill="currentColor" d="M50.76 0.26c27.54 0 49.13 22.34 49.13 49.89S77.61 99.49 51.02 99.49c-9.44 0-14.01-1.33-21.37-6.54-.51-.36-1.2-.27-1.63.19-5.66 6.04-20.17 10.28-20.83 2.03 0-14.39-7.19-23.73-7.19-45.3C0 21.55 23.22 0.26 50.76 0.26zm.77 24.55c-13.06-.69-23.26 8.39-25.51 22.57-1.86 11.75 1.44 26.07 4.27 26.79 1.2.31 4.08-1.88 6.18-3.86.39-.37 1-.44 1.46-.15 3.27 2 6.97 3.5 11.05 3.71 13.41.7 25.3-9.8 26.01-23.21.7-13.41-10.02-25.14-23.43-25.84z"/></svg></a>
            <a class="lsn-soc--vk" href="/lireate" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12.785 16.241s.288-.032.436-.194c.136-.148.132-.427.132-.427s-.02-1.304.58-1.496c.591-.19 1.35.956 2.155 1.378.605.318 1.064.248 1.064.248l2.141-.03s1.117-.07.587-.95c-.043-.073-.308-.65-1.588-1.838-1.344-1.245-1.163-.522.454-1.598.983-.656 1.377-1.055 1.254-1.224-.116-.155-.833-.114-.833-.114l-2.375.015s-.176-.024-.306.053c-.127.075-.208.249-.208.249s-.374 1.001-.87 1.852c-1.05 1.508-1.47 1.587-1.641 1.493-.399-.214-.299-.86-.299-1.319 0-1.434.216-2.03-.422-2.186-.212-.051-.368-.085-.911-.09-.697-.007-1.286.002-1.619.166-.222.115-.393.372-.289.387.129.018.421.078.576.285.2.264.193.855.193.855s.116 1.72-.27 1.936c-.266.175-.631-.182-1.414-1.283-.4-.54-.702-1.137-.702-1.137s-.058-.142-.162-.218c-.126-.093-.302-.122-.302-.122l-2.256.014s-.338.01-.462.156c-.111.13-.008.4-.008.4s1.77 4.146 3.773 6.24c1.836 1.918 3.927 1.794 3.927 1.794h.947z"/></svg></a>
            <a class="lsn-soc--yt" href="/channel/UCpg1LWotCQWwzviPDb_9Rew" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3L10 15z"/></svg></a>
        </div>
        <div class="bottomLine"></div>
        <a href="tel:+74999384595" class="leftSideNaviButton leftSideTel leftSideTelFirst " data-lx-ym-goal="klik_po_nomeru_telefona">+7 (499) 938-45-95</a>
        <a href="tel:+79600484957" class="leftSideNaviButton leftSideTel" data-lx-ym-goal="klik_po_nomeru_telefona">+7 (960) 048-49-57</a>
    </nav>
    <div class=" submitBox js-modal-form" data-toggle="modal" data-frm="name,tel" data-mtitle="Оставьте заявку и мы свяжемся с вами в ближайшее время" data-tomail="Заказать обратный звонок" data-success="Мы перезвоним Вам в ближайшее время." data-btn="Отправить заявку">Обратный звонок</div>
</section>
<script>/* lireate-menu-redesign v1: current page */(function(){try{var h0=location.hostname.replace(/^www\./,''),p=location.pathname.replace(/\/+$/,'')||'/',a=document.querySelectorAll('#leftSideNav a[href]');for(var i=0;i<a.length;i++){var l=a[i],hr=l.getAttribute('href')||'';if(/^(tel:|mailto:)/.test(hr))continue;if(l.hostname&&l.hostname.replace(/^www\./,'')!==h0)continue;var q=(l.pathname||'').replace(/\/+$/,'')||'/';if(q===p){l.className+=' lsn-current';var pr=l.parentNode;if(pr&&/(^| )js-answer( |$)/.test(pr.className)&&pr.previousElementSibling){pr.previousElementSibling.className+=' lsn-has-current';}}}}catch(e){}})();</script>



<script>
    function fag(){
        
    let questions = document.querySelectorAll('.js-question');
    let answers = document.querySelectorAll('.js-answer');
    let arrows = document.querySelectorAll('.leftSideArrow');   
    for(let i = 0; i < questions.length; i++){     
      
        questions[i].onclick = function(){
            if(answers[i].style.height == answers[i].scrollHeight + "px"){
                answers[i].style.height = "0px"; 
                arrows[i].style.transform = 'rotateZ(0deg)';
                
            }
            else{
                for(let n = 0; n < questions.length; n++){
                    answers[n].style.height = "0px"; 
                    arrows[n].style.transform = 'rotateZ(0deg)';
                   
                }
                answers[i].style.height = answers[i].scrollHeight + "px";
                arrows[i].style.transform = 'rotateZ(90deg)';
                
            }
        }
        }
    }
    fag();
    
    
function openCloseLeftSide(){
    
    let leftSideBarStyle = getComputedStyle(leftSideBar);
    
    if(leftSideBarStyle.left[0] == '-'){
        
        //Запрещает прокрутку страницы
        document.documentElement.style.overflow = 'hidden';
        topBar.style.borderBottom = "1px solid #5c6581"
        topBarButtonsDiv[0].style.background = 'red';
        topBarButtonsDiv[1].style.background = 'white';
        topBarButtonsDiv[2].style.background = 'red';
        topBarButtonsDiv[3].style.background = 'white';
        topBarButtonsDiv[4].style.background = 'red';
        topBarButtonsDiv[5].style.background = 'white';
        topBarButtonsDiv[6].style.background = 'red';
        topBarButtonsDiv[7].style.background = 'white';
        topBarButtonsDiv[8].style.background = 'red';
        
        
        //Изменяет положение блока
        leftSideBar.style.left = 0;
        leftSideBar.style.boxShadow = 'unset';
        
        veil.style.display = 'block';}
    
    else{
        leftSideBar.style.left = '-100%';
        topBarButtonsDiv[0].style.background = 'rgba(41, 38, 112, 0.9)';
        topBarButtonsDiv[1].style.background = 'rgba(41, 38, 112, 0.7)';
        topBarButtonsDiv[2].style.background = 'rgba(41, 38, 112, 0.5)';
        topBarButtonsDiv[3].style.background = 'rgba(41, 38, 112, 0.7)';
        topBarButtonsDiv[4].style.background = 'rgba(41, 38, 112, 0.6)';
        topBarButtonsDiv[5].style.background = 'rgba(41, 38, 112, 0.3)';
        topBarButtonsDiv[6].style.background = 'rgba(41, 38, 112, 0.5)';
        topBarButtonsDiv[7].style.background = 'rgba(41, 38, 112, 0.3)';
        topBarButtonsDiv[8].style.background = 'rgba(41, 38, 112, 0)';
        veil.style.display = 'none';
        topBar.style.borderBottom = "none"
        document.documentElement.style.overflow = 'auto';
    }
}

let topBarButtons = document.getElementsByClassName('topBarButton');
let topBarButtonsDiv = topBarButtons[0].getElementsByTagName('div');
console.log(topBarButtonsDiv);
veil.onclick = function(){ openCloseLeftSide();}
topBarButtons[0].onclick = function(){openCloseLeftSide();}
    

</script>

 

























