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
        <h2 class="section-title">Service <span>pricing</span></h2>
        <div class="title-bb"></div>
        <p class="p">
            We do not quote vague ranges—we know trademark work cannot be half-done 
            and leave the rest to the owner if they are not a specialist. 
            We know exactly what to do and what it should cost.
        </p>
        <div class="flexes">
            <div class="services-first">
                <div class="services-reg">
                    <div>
                        <div class="services-box">
                            <div>
                                <h4 class="h4">Turnkey trademark registration </h4>
                                <p class="price">from 15&nbsp;000&nbsp;RUB</p>
                                <p class="p2">our fee covers every step until you receive the registration certificate</p>
                            </div>
                            <button class="button-2 js-open-appearForm" data-service='Turnkey trademark registration '>Request service</button>
                        </div>
                    </div>
                </div>
                <div class="services-second">
                    <div>
                        <div class="services-box">
                            <div>
                                <h4 class="h4">Word mark search</h4>
                                <p class="price">Free*</p>
                                <p class="p2">*when signing a service agreement</p>
                            </div>
                            <button class="button-2 js-open-appearForm" data-service='Word mark search'>Request service</button>
                        </div>
                    </div>
                    <div>
                        <div class="services-box">
                            <div>
                                <h4 class="h4">Figurative mark search</h4>
                                <p class="price">Free*</p>
                                <p class="p2">*Search in Rospatent databases of registered marks</p>
                            </div>
                            <button class="button-2 js-open-appearForm" data-service='Figurative mark search'>Request service</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="services-third">
                <div>
                    <div class="services-box">
                        <div>
                            <h4 class="h4">Amending a word mark to make it registrable </h4>
                            <p class="price">10&nbsp;000&nbsp;RUB</p>
                        </div>
                        <button class="button-2 js-open-appearForm" data-service='Доработка словесного товарного знака до возможности его регистрации'>Request service</button>
                    </div>
                </div>
                <div>
                    <div class="services-box">
                        <div>
                            <h4 class="h4">Designing or revising a figurative mark for registrability </h4>
                            <p class="price">15&nbsp;000&nbsp;RUB</p>
                        </div>
                        <button class="button-2 js-open-appearForm" data-service='Доработка/разработка изобразительного товарного знака до возможности его регистрации'>Request service</button>
                    </div>
                </div>
            </div>
        </div> 
    </div>
</section>