<style>
    #topBar{
        display:flex;
        align-items:center;
        height:90px;
        position: relative;}
        #topBar .content{
            position:relative;
            display: flex;
            height: auto;
            align-items: center;
            max-width:1200px;
            justify-content: space-between;}
    #topBar svg{height:51%;}
    .topBar-logo{
        width: 220px;
        height: 50px;
        background-image: url(inc/img/logo/SSDFSD3.svg);
        background-repeat: no-repeat;
        background-position: center;
    }
    .topBar-navi{
        display:flex;}
        .topBar-navi-point{
            text-decoration:none;
            color:#333;
            margin-left:35px;
            font-size:18px;
            font-weight:500;}
            .topBar-navi-point:hover{
                 text-decoration: underline;}
    .topBar-contact{
        color: #333339;
        font-weight: 600;
        display:flex; align-items: center;}
        .topBar-contact .link{
            margin-right: 15px;
            text-decoration: none;
            width: fit-content;
            cursor: pointer;
            border-bottom: 1px dashed #373737;
            color: #333333;
            font-weight: 400;
        }
            .topBar-icon{
                cursor:pointer;
                width: 36px;
                height: 36px;
                background-color: #ecf3ff;
                background-repeat: no-repeat;
                background-position: center;
                margin-right: 10px;
                border-radius: 8px;
                transition:.4s;
                background-size: 52%;}
            .topBar-icon:hover{
                transform: translateY(-3px);
            }
            .max-icon{background-image: url(inc/img/icon/max_square.png); background-color:white; background-size: contain;}
            .whatsapp-icon{background-image: url(inc/img/icon/whatsapp.svg); background-color:#43d854;}
            .teleg-icon{background-image: url(inc/img/icon/telegram.svg);background-color:#0088cc;}
            .phone-icon{background-image: url(inc/img/icon/phone.svg);}
        #menuOpen{
            width: 20px; height: 17px;
            margin-left:10px;
            display: none;
            flex-wrap: wrap;
            align-content: space-around;
            cursor:pointer;}
            #menuOpen>div{
                width:100%; height:2px;
                background-color: #373737;
            }    
@media(max-width:1200px){
    .topBar-navi-point {
        margin-left: 25px;
        font-size: 16px;}
    #topBar{height:70px}
    .topBar-logo{width: 190px;}
}
@media(max-width:1200px){
    #topBar{
        -webkit-box-shadow: 0px 5px 25px -20px rgba(9, 9, 9, 0.2);
        -moz-box-shadow: 0px 5px 25px -20px rgba(9, 9, 9, 0.2);
        box-shadow: 0px 5px 25px -20px rgba(9, 9, 9, 0.2);}
    #menuOpen{display: flex;}
    .topBar-navi{display:none;}
    .yandexRating{display:none;}
}    
    
@media(max-width:800px){
    #topBar{height:60px}
    .topBar-logo{width: 160px; opacity:.95;}}
    
@media(max-width:650px){
     .topBar-contact .link{display:none}
    .phone-icon, .max-icon, .whatsapp-icon{display:block;}
    .topBar-icon{
        width: 35px;
        height: 35px;
    }
} 
@media(max-width:390px){
    .topBar-contact .teleg-icon{display:none;}
}

/* Responsive header fix - 2026-10-30 */
/* Lireate header: keep navigation and contact groups intact at every width.
   Scoped IDs deliberately override the legacy inline header stylesheet. */
#topBar.section {
    width: 100%;
    height: auto;
    min-height: 88px;
    padding: 16px 32px;
}
#topBar > .content {
    display: grid;
    grid-template-columns: 200px minmax(0, 1fr) auto auto;
    gap: 24px;
    max-width: 1440px;
    align-items: center;
}
#topBar .topBar-logo {
    width: 200px;
    height: 48px;
    background-size: contain;
}
#topBar .topBar-navi {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
}
#topBar .topBar-navi-point {
    margin: 0;
    font-size: 16px;
    line-height: 1.5;
    white-space: nowrap;
}
#topBar .topBar-contact {
    gap: 8px;
    flex-wrap: nowrap;
}
#topBar .topBar-contact .link {
    margin: 0 8px 0 0;
    font-size: 17px;
    line-height: 1.5;
    white-space: nowrap;
    flex-shrink: 0;
}
#topBar .topBar-icon {
    display: block;
    width: 36px;
    height: 36px;
    margin: 0;
    flex: 0 0 36px;
}
#topBar .yandexRating {
    width: 150px;
    height: 50px;
}
#topBar .yandexRating iframe { display: block; }
#topBar #menuOpen { margin: 0; flex-shrink: 0; }
#topBar a:focus-visible { outline: 2px solid #0055ff; outline-offset: 4px; }
/* An intentional second row is more legible than squeezing five menu items. */
@media (max-width: 1599px) {
    #topBar > .content {
        grid-template-columns: 200px minmax(0, 1fr) auto;
        gap: 12px 24px;
    }
    #topBar .topBar-contact { justify-self: end; }
    #topBar .topBar-navi {
        grid-column: 1 / -1;
        grid-row: 2;
        gap: 32px;
        padding-top: 12px;
        border-top: 1px solid #edf0f4;
    }
}
@media (max-width: 1200px) {
    #topBar.section { min-height: 76px; padding: 12px 24px; }
    #topBar > .content { grid-template-columns: 180px minmax(0, 1fr); gap: 20px; }
    #topBar .topBar-logo { width: 180px; height: 44px; }
    #topBar .topBar-navi, #topBar .yandexRating { display: none; }
    #topBar .topBar-contact { justify-self: end; }
    #topBar #menuOpen {
        display: flex;
        width: 40px;
        height: 40px;
        padding: 10px 8px;
        margin-left: 4px;
    }
}
@media (max-width: 650px) {
    #topBar.section { min-height: 68px; padding: 12px 16px; }
    #topBar > .content { grid-template-columns: minmax(0, 1fr) auto; gap: 12px; }
    #topBar .topBar-logo { width: 100%; max-width: 140px; height: 40px; }
    #topBar .topBar-contact { gap: 6px; }
    #topBar .topBar-icon { width: 40px; height: 40px; flex-basis: 40px; }
    #topBar .topBar-contact .link { display: none; }
    #topBar #menuOpen { margin-left: 0; }
}
@media (max-width: 374px) {
    #topBar.section { padding-right: 12px; padding-left: 12px; }
    #topBar > .content { gap: 8px; }
    #topBar .topBar-logo { max-width: 112px; }
    #topBar .topBar-contact { gap: 4px; }
    #topBar #menuOpen { width: 40px; }
}

/* hero-fix: desktop ~1440 — одна строка, общая вертикальная ось */
@media (min-width: 1201px) {
    #topBar.section {
        box-sizing: border-box;
        min-height: 88px;
        padding: 14px 32px;
    }
    #topBar > .content {
        grid-template-columns: 200px minmax(0, 1fr) auto 150px;
        grid-template-rows: auto;
        gap: 16px 20px;
        align-items: center;
    }
    #topBar .topBar-logo {
        grid-column: 1;
        grid-row: 1;
        align-self: center;
    }
    #topBar .topBar-navi {
        grid-column: 2;
        grid-row: 1;
        display: flex !important;
        justify-content: center;
        align-items: center;
        gap: clamp(10px, 1.1vw, 20px);
        padding-top: 0;
        border-top: none;
    }
    #topBar .topBar-contact {
        grid-column: 3;
        grid-row: 1;
        justify-self: end;
        align-items: center;
    }
    #topBar .yandexRating {
        grid-column: 4;
        grid-row: 1;
        display: block !important;
        align-self: center;
    }
    #topBar .topBar-navi-point,
    #topBar .topBar-contact .link {
        line-height: 1.25;
        display: inline-flex;
        align-items: center;
    }
}

</style>
<div id="topBar" class="section">
    <div class="content">
        <?php
            if (isset($_GET['test'])):
        ?>  
            <div style="position:absolute; left:-100%">
               <iframe src="https://yandex.ru/sprav/widget/rating-badge/4770028872?type=rating&theme=dark" width="150" height="50" frameborder="0" ></iframe>
             </div>
        <?php
            endif;
        ?>
        
        <div class="topBar-logo"></div>
        <div class="topBar-navi">
            <a class="topBar-navi-point" href="#services">Услуги</a>
            <a class="topBar-navi-point" href="#rewievs">Видео отзывы</a>
            <a class="topBar-navi-point" href="#team">Команда</a>
            <a class="topBar-navi-point" href="#about">О Компании</a>
            <a class="topBar-navi-point" href="https://partners.лирейт.рф/">Партнёрам</a>
        </div>
        <div class="topBar-contact">
            <a class="link" href='tel:+7 (499) 938-45-95'>+7 (499) 938-45-95</a>
            <a class="topBar-icon max-icon" href="<?= $MAX ?>" target='_blank'></a>
            <a class="topBar-icon teleg-icon" href="<?= $TELEGRAM ?>" target='_blank'></a>
            <a class="topBar-icon phone-icon" href="tel:+79600484957"></a>
            <div id="menuOpen">
                <div></div>
                <div></div>
                <div></div>
            </div>
            
            
        </div>
        <div class="yandexRating">
               <iframe src="https://yandex.ru/sprav/widget/rating-badge/4770028872?type=rating&theme=dark" width="150" height="50" background="red" frameborder="0"></iframe>
             </div>
    </div>
</div>

<style>
    
    #leftSideBar{
        overflow: auto;
        padding:40px;
        position:fixed; z-index: 5; left:-100%; top:0;
        width:85%;
        max-width:300px; height:100%;
        background-color:white;
        transition:.3s;}
        
    #leftSideBarShadow{
        display:none;
        position:fixed; z-index: 4; left:0; top:0;
        width:100%;height:100%;
        background-color: #000000;
        opacity: .3;}
        .leftSideBar-navi{margin-top: 50px;}
        .leftSideBar-navi-point{
            position:relative;
            display: block;
            padding: 10px 0px 10px 35px;
            text-decoration: none;
            color: #525151;}
        .leftSideBar-navi-point:before{
            content:'';
            background-size: 60%;
            background-repeat: no-repeat;
            background-position: center;
            position:absolute;
            width:25px; height:25px;
            top:8px; left:0px;
            border-radius: 4px;
            background-color: #dce3f0;
            opacity: .5;}
        .leftSideBar-navi-point:nth-child(1):before{background-image:url(pages/main/img/icon/services2.svg);}
        .leftSideBar-navi-point:nth-child(2):before{background-image:url(pages/main/img/icon/review.svg);}    
        .leftSideBar-navi-point:nth-child(3):before{background-image:url(pages/main/img/icon/team.svg);}
        .leftSideBar-navi-point:nth-child(4):before{background-image:url(pages/main/img/icon/advantages.svg);}
        .leftSideBar-navi-point:nth-child(5):before{background-image:url(pages/main/img/icon/about.svg);}
    .topBar-phone{
        margin-top:5px;
        display:block;
        font-size: 14px;}
        .topBar-title{
            font-size:16px;
            font-weight:600;
        }
        .topBar-write{
            display:flex;}
            .topBar-write .topBar-icon{
                margin-right:10px;
                margin-top:10px;
            }
        #leftSideBar .footer-network{
            margin-top:10px!important;
        }
</style>
<div id='leftSideBar'>
    <p class="topBar-title">Позвоните нам</p>
    <a class="topBar-phone link" href='tel:+7 (499) 938-45-95'>+7 (499) 938-45-95</a>
    <a class="topBar-phone link" href="tel:+79600484957">+7 (960) 048-49-57</a>
    <p class="topBar-title" style="margin-top:20px">Или напишите</p>
    <div class="topBar-write">
        <a class="topBar-icon max-icon" href="<?= $MAX ?>" target='_blank'></a>
        <a class="topBar-icon teleg-icon" href="<?= $TELEGRAM ?>" target='_blank'></a>
    </div>
      <div style="margin-top:20px">
               <iframe src="https://yandex.ru/sprav/widget/rating-badge/4770028872?type=rating&theme=dark" width="150" height="50" background="red" frameborder="0"></iframe>
             </div>
    <div class="leftSideBar-navi">
        <a class="leftSideBar-navi-point" href='#services'>Услуги</a>
        <a class="leftSideBar-navi-point" href='#rewievs'>Видео отзывы</a>
        <a class="leftSideBar-navi-point" href='#team'>Команда</a>
        <a class="leftSideBar-navi-point" href='#advantages'>Преимущества</a>
        <a class="leftSideBar-navi-point" href='#about'>О компании</a>
        <a class="leftSideBar-navi-point" href='https://partners.лирейт.рф/'>Партнёрам</a>
    </div>
    <p class="topBar-title" style='margin-top:50px'>Много интересного</p>
    <div class="footer-network">
        <!--a href="https://www.facebook.com/lireate/" target="_blank" style="background-image:url(/template/images/icon/face.png)"></a>
        <a href="https://www.instagram.com/_lireate_/" target="_blank" style="background-image:url(/template/images/icon/ins.png)"></a-->
        <a href="https://vk.com/lireate" target="_blank" style="background-image:url(/template/images/icon/vk.png)"></a>
        <a href="https://www.youtube.com/channel/UCpg1LWotCQWwzviPDb_9Rew" target="_blank" style="background-image:url(/template/images/icon/youtube.svg); background-size: 75%;"></a>
    </div>
</div>
<div id="leftSideBarShadow"></div>
<script>
    
    function closeLeftSideBar(){
        leftSideBar.style.left="-100%"
        leftSideBarShadow.style.display = 'none';
    }
    let leftSideNavi = document.querySelectorAll('.leftSideBar-navi-point');
    leftSideNavi.forEach(function(item){
        item.addEventListener('click', function(){
          closeLeftSideBar()  
        })
    });
    menuOpen.addEventListener('click', function(){
        let leftSideBarStyle = window.getComputedStyle(leftSideBar);
        if(leftSideBarStyle.left == '0px'){
            closeLeftSideBar();
        }else{
            leftSideBar.style.left="0"
            leftSideBarShadow.style.display = 'block';
        } 
    })
    leftSideBarShadow.addEventListener('click', function(){
        closeLeftSideBar()
    })
</script>































