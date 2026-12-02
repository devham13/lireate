<style>

    #topBar{
        display:none;
        position:fixed;
        width:100%;
        z-index:100;
        height:60px; background:#262c40;}
    
        /*--------------------------------------------------------------------------------------*/
        
        .topBarButton{
            cursor:pointer;
            background: white;
            width:60px; height:60px;
            border:1px solid rgba(41, 38, 112, 0.1);
            padding:20px;
            display:flex;
            /*align-items:center;*/
            /*justify-content:space-around;*/
            flex-wrap:wrap;
            align-content: baseline;}
    
            .topBarButton>div{
                width:33.333%; height:33.333%; 
                border:1px solid white; background:red;
                transition:1s;
            }
                .topBarButton>div:nth-child(1){background:rgba(41, 38, 112, 0.9); }
                .topBarButton>div:nth-child(2){background:rgba(41, 38, 112, 0.7);}
                .topBarButton>div:nth-child(3){background:rgba(41, 38, 112, 0.5);}
                .topBarButton>div:nth-child(4){background:rgba(41, 38, 112, 0.7);}
                .topBarButton>div:nth-child(5){background:rgba(41, 38, 112, 0.6);}
                .topBarButton>div:nth-child(6){background:rgba(41, 38, 112, 0.3);} 
                .topBarButton>div:nth-child(7){background:rgba(41, 38, 112, 0.5);}
                .topBarButton>div:nth-child(8){background:rgba(41, 38, 112, 0.3);}
                .topBarButton>div:nth-child(9){background:rgba(41, 38, 112, 0);}
            .topBarButton:hover>div{background:#262c40;}
        /*--------------------------------------------------------------------------------------*/
        
        .topBarLogo{
            display:block;
            width: 150px;
            height:60px;
            background: url(/template/images/logo/logo.svg);
            background-size: contain;
            margin-left: 30px;
            background-repeat: no-repeat;
            height: 60px;
            background-position: center;
        }
        
        .topBarPhone{
            flex-grow: 1;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        .topBarPhoneContact{
            margin-right:20px;
            padding:0 10px;
            display: flex;
            position: relative;
            color: #dde1ef;
            font-size: 17px;
            font-weight: 100;
            font-family: "Open Sans",sans-serif;
            cursor: pointer;
            transition: 0.2s;
            align-items: center;}
        .topBarPhone a:first-child{margin-right:0;}
        .topBarPhoneContact:hover{
            background: #3b425b;
        }
        .topBarPhoneMobile{
            display:none;
            width: 30px;
            height: 30px;
            background-image: url(/template/img/parts/phone.svg);
            background-repeat: no-repeat;
            background-position: center;
            background-size:65%;
            margin-right: 20px!important;
        }
        
        @media(max-width:750px){
            .topBarLogo{margin-left:20px;}
            .topBarPhoneContact{display:none;}
            .topBarPhoneMobile{display:block}
            
        }
</style>


<div id="topBar">
    
    <div class="topBarButton">
        <div></div><div></div><div></div>
        <div></div><div></div><div></div>
        <div></div><div></div><div></div>
    </div>
    <a class="topBarLogo" href="/"></a>
    <div class="topBarPhone">
        <a href="tel:+74999384595" class="topBarPhoneContact" data-lx-ym-goal="klik_po_nomeru_telefona">+7 (499) 938-45-95</a>
        <a href="tel:+79600484957" class="topBarPhoneContact" data-lx-ym-goal="klik_po_nomeru_telefona">+7 (960) 048-49-57</a>
        <a href="tel:+74999384595" class="topBarPhoneMobile" aria-label="Позвонить +7 (499) 938-45-95" data-lx-ym-goal="klik_po_nomeru_telefona"></a>
    </div>
</div>