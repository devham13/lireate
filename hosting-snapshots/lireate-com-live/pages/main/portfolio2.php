<?php 
            
    $lcom_db_pf = function_exists('connectDBOptional') ? connectDBOptional() : null;
    $result = ($lcom_db_pf && ($result = $lcom_db_pf->query('SELECT * FROM trademarks'))) ? $result : null;
    
    //echo $result->num_rows;
    
    $array = array();
    
    while ($result && ($row = $result->fetch_assoc())) { 
        
        //Если нет региона в массиве
        if(!array_key_exists($row['region'], $array)){
            $array[$row['region']] = array();
            $array[$row['region']][$row['city']] = array();
            $array[$row['region']][$row['city']][$row['name']] = array(
                'title' => $row['name'],
                'time' => $row['time'],
                'start_date' => $row['start_date'],
                'finish_date' => $row['finish_date'],
                'img' => $row['folder'],
                'img_exp' => $row['img_exp'],
                'adress' => $row['address'],
                'activity' => $row['kind'],
                'fips_link' => $row['fips_link'],
                );
        }
        
        //Если регион уже есть в массиве, а города нету
        elseif(!array_key_exists($row['city'], $array[$row['region']])){ 
            $array[$row['region']][$row['city']] = array();
            $array[$row['region']][$row['city']][$row['name']] = array(
                'title' => $row['name'],
                'time' => $row['time'],
                'start_date' => $row['start_date'],
                'finish_date' => $row['finish_date'],
                'img' => $row['folder'],
                'img_exp' => $row['img_exp'],
                'adress' => $row['address'],
                'activity' => $row['kind'],
                'fips_link' => $row['fips_link'],
                );
                
        }
        
        //регион и город есть
        else{
            $array[$row['region']][$row['city']][$row['name']] = array(
                'title' => $row['name'],
                'time' => $row['time'],
                'start_date' => $row['start_date'],
                'finish_date' => $row['finish_date'],
                'img' => $row['folder'],
                'img_exp' => $row['img_exp'],
                'adress' => $row['address'],
                'activity' => $row['kind'],
                'fips_link' => $row['fips_link'],
                );
        }
       
       //$n++;
    } 

?>

<style>
     #portfolio2{
        position:relative;
        background-color: #f3f3ff;
        overflow: hidden;}
        #portfolio_open{
            display:none;
            position: absolute;
            padding-top:60px;
            width: calc(100% - 80px);
            bottom: 20px;
            z-index: 3;
            cursor: pointer;}
            #portfolio_open>p{
                background-color: white;
                padding: 20px;
                text-align: center;
                border-radius: 8px;
                box-shadow: 0 -10px 32px -8px rgb(60 68 161 / 20%);}
            #portfolio_open:hover>p{
                box-shadow: 0 -15px 32px 0px rgb(60 68 161 / 25%);}
        
    @media(max-width:880px){
        #portfolio_open{
            display:block;}}
            
    @media(max-width:640px){
        #portfolio_open{
            width: calc(100% - 40px);}}
        
</style>





<section id="portfolio2" class="section">
    <div id='portfolio_open'>
        <p  class='region_title'>Посмотреть все регионы</p>
    </div>
    <div class="content content-padding">
        <h2 class="section-title">Портфолио</h2>
        <div class="title-bb"></div>
   
<style>

.page_container {
        padding: 0px; 
        background: white;
    }
    p{margin:0;}
 
    
    .contentBox{
        max-width:1200px;
        height: 100%;
        margin:0 auto;}
    
    

    
    /**************************************************************************/
    
    
    
    /**************потом перекинь в файл distance.css**************************/
    
    .margin_top_64{ margin-top:64px; }
    .margin_top_32{ margin-top:32px; }   
    
    
    @media(max-width:700px){
      .margin_top_64{ margin-top:32px;}
      .margin_top_32{ margin-top:16px; }
    }
    /**************************************************************************/
    
    /**************потом перекинь в файл font.css**************************/
    .h1{
        padding:0; margin:0;
        font-size: calc(1.6vw + 22px);
        line-height: calc(1.6vw + 20px);
        font-weight: 800;
        color: #262c40;
        text-transform: uppercase;
    }
    .h2{
        padding:0; margin:0;
        color: #262c40;
        font-weight: 800;
        font-size: calc(.6vw + 20px);
        text-transform: uppercase;
    }
    
    .h3{
        font-family: "Open Sans",sans-serif!important;
        font-weight: 600;
        color: #262c40;
        margin: 0;
        font-size: calc(.2vw + 18px);
        
    }
    .default_text{
        font-family: "Open Sans",sans-serif!important;
        font-size: 15px;
        color: #262c40;
        line-height: 22px;} 
        
    .titleDesc{
        padding: 0;
        margin: 0;
        font-size: calc(0.3vw + 15px);
        font-weight: 400;
        color: #262c40;
        line-height: 26px;
    }
    .simple_text{
        font-size: 16px;
        color: #262c40;
        line-height: 22px;
    }
    @media(max-width:1000px){
        .titleDesc{line-height: 18px;}
    }
    /**************************************************************************/





.contentBox{position:relative; z-index:2;}

.face_line {
    position: relative;
    height: 30px;
    background: #E7EBF5;
    box-shadow: 0px -15px 15px -12px rgba(59, 78, 127, 0.1);
}





   
</style>
    

    

<style>
 
    #portfolio_box .contentBox{
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        height: 1650px;
    }

    #portfolio_box .default_text{
        display: table;
        border-bottom: 1px dashed #9eaad3;
        cursor:pointer;
        font-size: 14px;
        color: #525b78;
        margin-top:2px;
    }
    #portfolio_box .default_text:hover{
        border-bottom: 1px dashed red;
    }    
    .region_title{
        font-family: "Open Sans",sans-serif!important;
        font-size: 16px;
        color: #262c40;
        line-height: 22px;
        font-weight:600;
    } 
    
    .region_list{
        padding-right:24px;
        margin-bottom: 24px;
        width:25%;
    }
    .city_button{
        position:relative;
    }
    .trade_mark_box{
        display:none;
        position:absolute;
        background:white;
        padding:24px;
        box-shadow: 0 0px 20px 0px rgb(38 44 64 / 28%);
        border: 1px solid #e4e6eb;
        border-radius: 8px;
        z-index:10;
        padding-top:32px;
        max-height: 450px;
        overflow: auto;
    }
    .trade_mark_link{
        margin-bottom:8px;
    }
    .trade_mark_box_close{
        position:absolute;
        right:0; top:0;
        width:30px; height:30px;
        cursor:pointer;
        background-image:url(/template/img/icon/close.svg);
        background-size: cover;
    }
    @media(max-width:1450px){
        #portfolio_box .contentBox{ height: 2180px;}
        .region_list{width:33.3333%;}}
        
    
    
    @media (max-width: 880px){
        #portfolio_box{
            height:600px;
            overflow:hidden;} 
        #portfolio_box .contentBox{height: 3320px;}
        .region_list{width:50%;}}
    
    @media (max-width: 605px){
        .region_list {padding-right: 0px;}
        #portfolio_box .contentBox{height: auto;}
        .region_list{width:100%;}}
        
    
</style>
    
<section class="sectionPadding" id="portfolio_box">
    <div class="contentBox">
    
    <?php 
        
        //Получаем список регионов в виде массива из ключей
        $keys = array_keys($array);
        $i = 0;
        //Общее количество товарных знаков
        $trade_mark_count_itog = 0;  
        
        
        
        
        
        
        
        
        
        
        //Создаём цикл которые перебирает каждый массив, количество которых равно количеству регионов
        foreach($array as $value){ 
            //Выводим регион ?>
            <div class="region_list">
            <?php 
                //Расчёт количества товарных знаков в регионе
                $city_keys = array_keys($array[$keys[$i]]);
                $y = 0;
                
                $trade_mark_count = 0;
                foreach($array[$keys[$i]] as $value){ 
                    $trade_mark_count = $trade_mark_count + count($array[$keys[$i]][$city_keys[$y]]);
                    $y++;
                } 
                $trade_mark_count_itog = $trade_mark_count_itog + $trade_mark_count;
                
            ?>
                <p class="region_title"><?= $keys[$i].' ('.$trade_mark_count.')' ?></p>
                
            <?php 
                $city_keys = array_keys($array[$keys[$i]]);
                $y = 0;
                foreach($array[$keys[$i]] as $value){ 
                    if($city_keys[$y] != 'Другие населенные пункты'){
                        $city_name = $city_keys[$y];
                    }else{$city_name = 'Небольшие населенные пункты';}
            ?>
                        
                <p class="default_text city_button js-city_button" style=""><?= $city_name.' ('.count($array[$keys[$i]][$city_keys[$y]]).')' ?>
                    <div class="trade_mark_box js-city_tm_box">
                        <div class="trade_mark_box_close js-tm_box_close_button"></div>
                
            <?php
                //Перебираем товарные знаки
                $trade_mark_keys = array_keys($array[$keys[$i]][$city_keys[$y]]);
                $q = 0;
                foreach($array[$keys[$i]][$city_keys[$y]] as $value){?>
                    <p 
                        class="default_text trade_mark_link" 
                        data-title="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['title']?>"
                        data-time="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['time']?>"
                        data-start="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['start_date']?>"
                        data-finish="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['finish_date']?>"
                        data-img="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['img']?>"
                        data-adress="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['adress']?>"
                        data-activity="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['activity']?>"
                        data-fips="<?= $array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['fips_link']?>"
                        data-img_exp="<?php if($array[$keys[$i]][$city_keys[$y]][$trade_mark_keys[$q]]['img_exp'] == 'png'){echo 'png';}else{echo 'jpg';}?>"
                        >
                        <?= str_replace('Регистрация товарного знака', '', $trade_mark_keys[$q])?>
                    </p>
                  
                  <?php  $q++; 
                }
                echo'</div></p>';
                
                $y++;
                } ?> <?= '</div>' ?><?php
                    
                    $i++;

            }
            
           
           //echo 'Итого: '.$trade_mark_count_itog.' товарных знаков';
        ?>
        
    </div>
</section>

<script>

    let city_buttons = document.querySelectorAll('.js-city_button');
    let city_trade_marks_boxes = document.querySelectorAll('.js-city_tm_box');
    let tm_box_close_buttons = document.querySelectorAll('.js-tm_box_close_button');
    
    for(let i=0; i < city_buttons.length; i++){
        tm_box_close_buttons[i].addEventListener('click', function(){
            city_trade_marks_boxes[i].style.display = 'none';
        })
        
        city_buttons[i].addEventListener('focusout', function(){
            for(let y = 0; y < city_trade_marks_boxes.length; y++){
                city_trade_marks_boxes[y].style.display = 'none';
            }
        })
        
        city_buttons[i].addEventListener('click', function(){
            for(let y = 0; y < city_trade_marks_boxes.length; y++){
                city_trade_marks_boxes[y].style.display = 'none';
            }
            city_trade_marks_boxes[i].style.display = 'block';
        })
    }
    /*document.addEventListener('click',(event)=>{
        if(!event.target.closest('.js-city_tm_box') && !event.target.closest('.js-city_button')){
            city_trade_marks_boxes.forEach((elem)=>elem.style.display='none')
        }
    })*/
</script>

<style>
    #tm_info_box {
        display:none;
        position: fixed;
        z-index: 500;
        height: 100%;
        width: 100%;
        top: 0;
        right: 0;
    }
    
    #tm_info_box_shadow{
        position: fixed;
        z-index: 1;
        background: #262c4066;
        height: 100%;
        width: 100%;
        top: 0;
        right: 0;
        opacity:0;
        transition:0.4s;
    }
    #tm_info{
        position: fixed;
        z-index: 2;
        background: white;
        height: 100%;
        width: calc(100% - 60px);
        max-width:600px;
        top: 0;
        right: -100%;
        border-radius: 30px 0 0 30px;
        box-shadow: 0 0px 20px 0px rgb(38 44 64 / 18%);
        transition:0.4s;
        transition-timing-function:ease;
        padding:64px;
        overflow: auto;
    }    
    #tm_info_title{
        font-size: calc(0.4vw + 16px);
        line-height: calc(0.7vw + 20px);
        font-weight: 500;
        color: #262c40;} 
        
    #tm_info_title span{
        display:block;
        font-size: calc(0.6vw + 22px);
        font-weight: 800;
        color: #262c40;
    }  
    #tm_info_img{
        margin-top: 32px;
        width: 20%;
        min-width: 130px;
        border: 1px solid #cfd2dd;
        border-radius: 8px;
    }
        
    #tm_info_desc{
        width: 400px;
        margin-top: 32px;
    }
    #tm_info_desc .default_text{
        color: #7d86aa;
        margin-bottom: 12px;
        font-size:13px;
        line-height: 20px;
    }
        
    #tm_info_desc .default_text span{
        font-size:16px;
        display:block;
        color: #262b3f;}
        
    #tm_certificate{
        margin-bottom: 32px;
        position:relative;
        width:75px; height:100px;
        margin-top:4px;
        border: 1px solid #cfd2dd;
        border-radius: 8px;
        background-size: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        background-position:center;
        background-image:url(https://example.invalid/template/img/page/portfolio/for_page/certificate_icon.jpg);
        cursor:pointer;
    }
    #zoom_icon{
        width: 40%;
        height: 45%;
        cursor: pointer;
        background-position: center;
        background-repeat: no-repeat;
        background-image: url(https://example.invalid/template/img/icon/zoom_in.svg);
        background-size: contain;
        opacity: 0.9;
    }
    #tm_fips_link{
        font-size:16px;
        display: table;
        color: #262b3f;
        border-bottom: 1px dashed #9eaad3;
    }
    @media(max-width:530px){
        #tm_info {border-radius: 30px 0 0 0px;}
        #tm_info{padding:32px;}
        #tm_info_desc {
            width: 100%;}}
        
    @media(max-width:430px){
        #tm_info_title {font-size: calc(0.4vw + 12px);}
        #tm_info_img {
            margin-top: 16px;
            min-width: 100px;}
        #tm_info_desc {
            margin-top: 16px;}
        #tm_certificate {
            margin-bottom: 16px;
            width: 50px;
            height: 75px;}  
        #tm_info_desc .default_text {
            margin-bottom: 8px;
            font-size: 12px;
            line-height: 17px;}
        #tm_info_desc .default_text span {font-size: 14px;}
    }
    

    
</style>

<section id="tm_info_box">
    <div id="tm_info_box_shadow"></div>
    <div id="tm_info">
        <div id="tm_info_title">Регистрация товарного знака <span id="tm_name">Cuba Print</span></div>
        <img id="tm_info_img" src="">
        <div id="tm_info_desc">
            <p class="default_text">Свидетельство:<div id="tm_certificate" data-img=""><div id="zoom_icon"></div></div></p>
            <p class="default_text">Срок регистрации:<span id="tm_time"> 7 месяцев</span></p>
            <p class="default_text">Дата поступления заявки:<span id="tm_start"> 29.11.2018</span></p>
            <p class="default_text">Решение о регистрации:<span id="tm_finish"> 23.05.2019</span></p>
            <p class="default_text">Адрес:<span id="tm_adress"> Омск</span></p>
            <p class="default_text" id="tm_activity_box">Деятельность:<span id="tm_activity"> Производство мебели</span></p>
            <p class="default_text">Ознакомиться со стадией регистрацией Вы можете на официальном сайте ФИПС перейдя по ссылке<a id="tm_fips_link" href="" target="_blank">www1.fips.ru</a></p>
        </div>
    </div>
</section>


<script>

    //Функция для закрытия информации и товарном знаке
    function tm_display_none(){
        tm_info_box.style.display = 'none';
    }
    tm_info_box_shadow.addEventListener('click', function(){
        tm_info_box_shadow.style.opacity = '0';
        tm_info.style.right = '-100%';
        setTimeout(tm_display_none, 400);
    })
    
    
    //Функции для открытия блока с информацией о товарном знаке
    let trade_mark_links = document.querySelectorAll('.trade_mark_link');
    function tm_opacity(){
        tm_info_box_shadow.style.opacity = '1';
        tm_info.style.right = '0';
    }
    for(let i = 0; i < trade_mark_links.length; i++){
        trade_mark_links[i].addEventListener('click', function(){
            
            //Обновление данных
            tm_name.innerHTML = trade_mark_links[i].getAttribute('data-title');
            tm_time.innerHTML = trade_mark_links[i].getAttribute('data-time') + ' месяцев';
            tm_start.innerHTML = trade_mark_links[i].getAttribute('data-start');
            tm_finish.innerHTML = trade_mark_links[i].getAttribute('data-finish');
            tm_adress.innerHTML = trade_mark_links[i].getAttribute('data-adress');
            tm_certificate.setAttribute('data-img', trade_mark_links[i].getAttribute('data-img'));
            tm_certificate.setAttribute('data-img_exp', trade_mark_links[i].getAttribute('data-img_exp'));
            if(trade_mark_links[i].getAttribute('data-activity')){
                console.log('Данные есть');
                tm_activity_box.style.display = "block"
                tm_activity.innerHTML = trade_mark_links[i].getAttribute('data-activity');
            }else{
                console.log('Данных нет');
                tm_activity_box.style.display = "none";
            }
            
            tm_fips_link.setAttribute('href', trade_mark_links[i].getAttribute('data-fips'))
            //Изображение
            tm_info_img.setAttribute('src', '/pages/main/img/portfolio/' + trade_mark_links[i].getAttribute('data-img') + '/logo.jpg')
            
            tm_info_box.style.display = 'block';
            setTimeout(tm_opacity, 100);
        })
    }
    
</script>


<style>

#certificate_box{
    display: none; align-items: center; justify-content: center;
    position:fixed; z-index: 999;
    width:100%; height:100%; 
    top:0; left:0;}

#certificate_box_shadow{
    position: fixed; z-index: 1;
    top: 0; right: 0;
    height: 100%;width: 100%;
    background: #262c4066;
    /*opacity:0;*/
    transition:0.4s;
}
#certificate{
    position:absolute; z-index:2;
    width: calc(100% - 32px);
    max-width: 550px;
    background-color:white;
    border-radius:4px; 
    box-shadow: 0 0px 20px 0px rgb(38 44 64 / 18%);
}
#certificate::before{
    content:'';
    position:absolute;
    width:30px; height:30px;
    background:red;
}
</style>

<section id="certificate_box">
    <div id="certificate_box_shadow"></div>
    <img id="certificate" src="/pages/main/img/portfolio/Santini/1.jpg">
        <div></div>
    </img>
</section>

<script>
    
certificate_box_shadow.addEventListener('click', function(){
    certificate_box.style.display = 'none';});
    
tm_certificate.addEventListener('click', function(){
    certificate.setAttribute('src', '/pages/main/img/portfolio/' + tm_certificate.getAttribute('data-img') + '/1.' +  tm_certificate.getAttribute('data-img_exp'));
    certificate_box.style.display = 'flex';
});    
</script>
        </div>
</section>
<script>
    portfolio_open.addEventListener('click', ()=>{ 
        portfolio_open.style.display = 'none'
        portfolio_box.style.height = 'auto'
    })
</script>