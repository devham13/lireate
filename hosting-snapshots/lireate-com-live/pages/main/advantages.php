<style>
/*#advantages{background-color:#f3f3ff}*/
    #advantages .content{position: relative;}
    .advantages-banner{
        width: calc(250px + 7vw);
        height: calc(250px + 7vw);
        position: absolute;
        background-image: url(pages/main/img/banner/advantages-banner.jpg);
        background-repeat: no-repeat;
        background-position: 75% 83%;
        background-size: contain;
        right: 0;
        bottom: 0;}
        
    #advantages .flex{
        position:relative;}
        
    #advantages .p1{
        position:relative;
        font-weight:400;
        margin-top:20px;
        padding-left:35px;}
        #advantages .p1::before{
            content:'';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 20px;
            height: 100%;
            min-height:20px;
            background-position: center;
            background-repeat:no-repeat;
            background-image:url(pages/main/img/icon/ok2.svg);}
        .advantages-item{
            width: 100%;
            max-width: 550px; }
        
        @media(max-width:1000px){
            .advantages-item{
                max-width:450px;}}
            
        @media(max-width:880px){
            .advantages-item{
                max-width:650px;}
            .advantages-banner{
                display:none;}}
                
        @media(max-width:640px){
            #advantages .p1{
                margin-top:15px;}
        }
</style>

<section id="advantages" class="section">
    <div class="content content-padding">
        <h2 class="section-title">Ваши ценности <br><span>при работе с нами</span></h2>
        <div class="title-bb"></div>
        
        <div class="flex">
            <div class="advantages-banner"></div>
            <div class="advantages-item">
                <p class="p1">Работаем по всему миру</p>
                <p class="p1">Готовим все документы самостоятельно онлайн</p>
                <p class="p1">Выявляем и оцениваем риски отказа в регистрации, даем комплексные рекомендации по их минимизации</p>
                <p class="p1">Подаем заявку в день согласования с Клиентом</p>
                <p class="p1">Наши Клиенты платят гос. пошлины со скидкой 30%</p>
                <p class="p1">Самостоятельно дорабатываем ваш товарный знак (за счёт чего нет переплат посредникам)</p>
                <p class="p1">Получаем и направляем документы лично в руки курьерской службой или Почтой России</p>
            </div>
        </div>
    </div>
</section>