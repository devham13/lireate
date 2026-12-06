<style>
#shortServices .content-padding{
    padding-top: 0;
}
    .shortService{
        margin-bottom:40px;
        padding:40px;
        background-color:white;
        box-shadow: 0px 0px 22px -8px rgb(60 68 161 / 20%);}
        
    .shortService2{
        margin-bottom:0;
        background: #eeeff5;
        border-radius: 16px;
        margin-top: 30px;
        position: relative;
    }
    .shortService2h3{
        font-size:20px;
        font-weight:700;
        color: #383d62;
        line-height: 1.8;
        margin-bottom: 10px;
    }
    .shortService2Img{
        position:absolute;
        width:10%;
        aspect-ratio:1/1;
        top:20px;
        right:20px;
        background-position: center;
        background-repeat: no-repeat;
        background-size: contain;
    }
        
    .shortService:nth-child(2){
        margin-bottom:0;
    }
    .shortService b{
        color:#383d62;}
    .shortService span{
        color: #6bbbf9;
        font-weight: 800;}
    #shortServices .h4{
        font-weight:800;
        font-size:26px;
        color:#383d62;}
        
    #shortServices .p{
        line-height: 1.8;
        margin-bottom: 10px;}
        
    #shortServices .p1{
        line-height: 1.8;
        font-size:16px;
        margin-bottom:30px;}
        
    .shortServ-flex{
        display:flex;
        flex-wrap:wrap;}
        .shortServ-icon{
            width: 120px;
            height: 120px;
            border-radius: 50%;
            box-shadow: 0px 0px 32px -8px rgb(60 68 161 / 20%);
            background-size: 60%;
            background-position: center;
            background-repeat: no-repeat;}
        .shortServ-flex>div:nth-child(2){
            width:calc(100% - 150px);
            padding-left: 40px;
        }
    @media(max-width:860px){
        .shortServ-flex>div:nth-child(2) {
            width: 100%;
            padding-left:0;
            padding-top: 20px;}
        .shortServ-icon {
            width: 80px;
            height: 80px;}
            .shortService2h3{
                font-size:16px;
                font-weight:700;
                line-height: 1.4;
            }
            .shortService2Img{
                position:absolute;
                width:30%;
                aspect-ratio:1/1;
                top:10px;
                right:10px;
                
               
            }
    }    
    @media(max-width:640px){
        #shortServices .h4 {
            font-size: 22px;}
        .shortService {
            padding: 20px;}}
    </style>
<section id="shortServices" class="section">
    <div class="content content-padding">
        <div class='shortService'>
            <div class='shorServicesIcon'></div>
            <div class='shorServicesDesc'>
                <h4 class="h4">Зарегистрируем ваш товарный знак "под ключ"</h4>
                <p class="p1">С рассрочкой оплаты и гарантией результата, закрепленными в договоре</p>
                <div class='shortServ-flex'>
                    <div class='shortServ-icon' style='background-image:url(inc/img/icon/shield.svg)'></div>
                    <div>
                        <p class='p'><span>—</span> 50% стоимости наших услуг вы можете <b>оплатить после получения решения о государственной регистрации</b> или <b>разбить сумму на несколько платежей</b>. Мы готовы договариваться!</p>
                        <p class='p'><span>—</span> Мы выполним столько действий, <b>сколько потребуется</b> для регистрации</p>
                        <p class='p'><span>—</span> Если Роспатент откажет в регистрации вашего товарного знака, <b>мы по вашему выбору подадим бесплатно второй товарный знак или вернем деньги за наши услуги</b></p>
                        <p class='p'><span>—</span> В процессе работы <b>стоимость не изменится</b></p>
                    </div>
                </div>
         
            </div>
        </div>
        
        <div class='shortService'>
            <div class='shorServicesIcon'></div>
            <div class='shorServicesDesc'>
                <h4 class="h4">Квалифицированно и бесплатно проверим ваш товарный знак</h4>
                <p class="p1">Чтобы обезопасить вас от рисков, связанных с использованием чужого товарного знака мы проверим не зарегистрирован ли уже ваш товарный знак:</p>
                <div class='shortServ-flex'>
                    <div class='shortServ-icon' style='background-image:url(inc/img/icon/examination.svg)'></div>
                    <div>
                        <p class='p'><span>—</span> По полной <b>платной базе</b> товарных знаков <b>Роспатента</b></p>
                        <p class='p'><span>—</span> По официальной <b>базе поданных в Роспатент заявок</b></p>
                        <p class='p'><span>—</span> По <b>официальной международной базе</b> товарных знаков и заявок</p>
                        <button class="button-2 js-open-appearForm" data-service="Проверка словесного товарного знака">Бесплатная проверка знака</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>