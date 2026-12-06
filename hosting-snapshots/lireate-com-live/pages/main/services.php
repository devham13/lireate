<style>
    #services{}
    .services-first{
        display:flex;}
       .flexes{
           margin:0px -20px;}     
        .services-reg{
            width:70%;
            padding:20px;}
            .services-reg>div{
                background-image:url(pages/main/img/services.jpg);
                background-repeat: no-repeat;
                display: flex; align-items: flex-end;
                padding:40px;
                border-radius: 4px;
                width:100%;height:100%;
                background-color: #edf0ff;}
            .services-reg .services-box{
                padding: 30px 20px;
                border-radius: 4px;
                width: 100%;
                box-shadow: 0px 0px 32px -8px rgb(60 68 161 / 20%);
                background-color: white;}   
                .services-reg .services-box .h4{font-size:22px;}
        .services-second{
            min-width: 350px;
            width:30%; height:100%;}
            .services-second>div{
                padding:20px;
                width:100%;}
            .services-second>div>div{
                padding:30px 20px;
                border-radius: 4px;
                width:100%; height:100%;
                background-color: #edf0ff;}
    .services-third{
        display:flex; flex-wrap:wrap;}
    .services-third>div{
        padding:20px;
        flex-basis:50%;
        min-width:300px;
        flex-grow:1;}
    .services-third>div>div{
        padding:30px 20px;
        border-radius: 4px;
        width:100%; height:100%;
        border-radius:8px;
        border:1px dashed grey;}
        .services-box{
            display:flex; flex-wrap:wrap;
            align-content:space-between;} 
        .services-box .p2{
            font-size:14px;}
        .services-box .h4{
            font-size: 17px;
            font-weight: 800;
            color: #383d62;}
        .button-1{
            margin-top:20px;}
            
@media(max-width:850px){
    .services-first {flex-wrap: wrap;}
    .services-reg {min-height: 600px; width:100%;}
    .services-second {
        display: flex;
        width: 100%;}
    .services-second>div {
        width: 50%;}}
        
@media(max-width:750px){ 
    .services-reg>div{
        padding:20px;}
    .services-second>div>div{
        padding: 30px 20px;}}   
        
@media(max-width:650px){
    .button-1 {margin-top: 20px;}
    .price {margin-top: 10px;}
    .services-second>div>div {padding: 16px; background-color: #f5f5ff;}
    .services-reg .services-box {padding: 16px;}
    .services-reg .services-box .h4 { font-size: 18px;}
    .services-third>div>div {padding:16px}
    .services-box .h4 {
        font-size: 16px;
        font-weight: 600;}
    .price {font-size: 22px;}
    .services-reg {min-height:470px;}
    .services-reg>div {
        background-position: 0% 7px;
        background-size: 103%;
        padding: 1px;}
    .flexes {margin: 0px -10px;}
    .services-third>div {padding: 10px;}
    .services-reg {padding: 10px;}
    .services-second {
        flex-wrap: wrap;
        min-width:auto;
    }
    .services-second>div {
        width: 100%;
        padding: 10px;
    }}
@media(max-width:380px){
    .services-reg>div {background-position: 0% 20px;}
}    
</style>

<section id="services" class="section">
    <div class="content content-padding">
        <h2 class="section-title">Стоимость <span>услуг</span></h2>
        <div class="title-bb"></div>
        <p class="p">
            У нас нет тарифов от и до, мы понимаем что нельзя построить дом на половину 
            и остальное оставить в руках собственника, если он не строитель. 
            Поэтому мы знаем, как делать и сколько должно это стоить.
        </p>
        <div class="flexes">
            <div class="services-first">
                <div class="services-reg">
                    <div>
                        <div class="services-box">
                            <div>
                                <h4 class="h4">Регистрация товарного знака «под ключ» </h4>
                                <p class="price">от 15&nbsp;000&nbsp;р.</p>
                                <p class="p2">в стоимость услуг входят все действия, чтобы вы получили свидетельство о государственной регистрации</p>
                            </div>
                            <button class="button-2 js-open-appearForm" data-service='Регистрация товарного знака «под ключ» '>Заказать услугу</button>
                        </div>
                    </div>
                </div>
                <div class="services-second">
                    <div>
                        <div class="services-box">
                            <div>
                                <h4 class="h4">Проверка словесного товарного знака</h4>
                                <p class="price">Бесплатно*</p>
                                <p class="p2">*в рамках заключения договора</p>
                            </div>
                            <button class="button-2 js-open-appearForm" data-service='Проверка словесного товарного знака'>Заказать услугу</button>
                        </div>
                    </div>
                    <div>
                        <div class="services-box">
                            <div>
                                <h4 class="h4">Проверка изобразительного товарного знака</h4>
                                <p class="price">Бесплатно*</p>
                                <p class="p2">*Поверка проводится по базам Роспатента среди зарегистрированных товарных знаков</p>
                            </div>
                            <button class="button-2 js-open-appearForm" data-service='Проверка изобразительного товарного знака'>Заказать услугу</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="services-third">
                <div>
                    <div class="services-box">
                        <div>
                            <h4 class="h4">Доработка словесного товарного знака до возможности его регистрации </h4>
                            <p class="price">10000р.</p>
                        </div>
                        <button class="button-2 js-open-appearForm" data-service='Доработка словесного товарного знака до возможности его регистрации'>Заказать услугу</button>
                    </div>
                </div>
                <div>
                    <div class="services-box">
                        <div>
                            <h4 class="h4">Доработка/разработка изобразительного товарного знака до возможности его регистрации </h4>
                            <p class="price">15000р.</p>
                        </div>
                        <button class="button-2 js-open-appearForm" data-service='Доработка/разработка изобразительного товарного знака до возможности его регистрации'>Заказать услугу</button>
                    </div>
                </div>
            </div>
        </div> 
    </div>
</section>