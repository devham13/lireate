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
                <h4 class="h4">We register your trademark turnkey</h4>
                <p class="p1">Installment plans and a guaranteed outcome set out in the contract</p>
                <div class='shortServ-flex'>
                    <div class='shortServ-icon' style='background-image:url(inc/img/icon/shield.svg)'></div>
                    <div>
                        <p class='p'><span>—</span> You may pay <b>50% of our fee after Rospatent issues a registration decision</b> or <b>split payments</b>. We are flexible.</p>
                        <p class='p'><span>—</span> We take as many steps as <b>needed</b> to secure registration</p>
                        <p class='p'><span>—</span> If Rospatent refuses registration, <b>we will file a second mark at no extra service fee or refund our fee</b>, your choice</p>
                        <p class='p'><span>—</span> The <b>price will not change</b> during the project</p>
                    </div>
                </div>
         
            </div>
        </div>
        
        <div class='shortService'>
            <div class='shorServicesIcon'></div>
            <div class='shorServicesDesc'>
                <h4 class="h4">Professional trademark search at no charge</h4>
                <p class="p1">To reduce the risk of infringing another mark, we check whether yours is already taken:</p>
                <div class='shortServ-flex'>
                    <div class='shortServ-icon' style='background-image:url(inc/img/icon/examination.svg)'></div>
                    <div>
                        <p class='p'><span>—</span> Rospatent’s full <b>paid trademark database</b></p>
                        <p class='p'><span>—</span> Official <b>pending applications</b> database</p>
                        <p class='p'><span>—</span> Official <b>international marks and applications</b></p>
                        <button class="button-2 js-open-appearForm" data-service="Word mark search">Free mark search</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>