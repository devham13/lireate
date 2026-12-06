<style>
    #online{
        background-color: #f3f3ff;}
        #online .content-padding {padding: min(80px, calc(20px + 2vw)) 0px;}
    
        #online .content{
            
            background-image:url(pages/main/img/banner/online-bg.jpg);
            background-repeat:no-repeat;
            background-position:center;}
        #online .section-title{
            max-width:100%;
            font-size: min(16px + 2vw, 2rem);}
        #online .p{
            margin-top:20px;
        }
        .online-box{
            padding:30px;
            text-align:center;
            width:100%;
            max-width:900px;
            box-shadow: 0px 0px 32px -8px rgb(60 68 161 / 20%);
            background-color: white;
            border-radius:8px;
            margin:0 auto;
        }
    
    .write-us{
        display: flex; justify-content: space-around;
        width: 135px;
        margin: 0 auto; margin-top: 30px;}
        .write-us>a{
            display:block;
            width:50px; height:50px;
            }
    
        .write-us .whatsapp-icon{
            background-color:#43d854;}
            .write-us .teleg-icon{
            background-color:#0088cc;}
    @media(max-width:500px){
        .online-box{padding:30px 20px;}
         .write-us{ margin-top: 30px;}
    }
    
</style>

<section id="online" class="section">
    <div class="content content-padding">
        <div class="online-box">
            <h2 class="section-title">Консультация <span>онлайн</span></h2>
            <p class="p">Получите консультацию по регистрации товарного знака без заполнения форм и ожидания операторов. Мы проконсультируем вас в мессенджере и ответим на все ваши вопросы. Мы понимаем, что многим удобнее общаться данным способом связи.</p>
        <div class="write-us">
            <a class="topBar-icon whatsapp-icon" href="<?= $WHATSAPP ?>" target="_blank"></a>
            <a class="topBar-icon teleg-icon" href="<?= $TELEGRAM ?>" target="_blank"></a>
        </div>
        </div>
    </div>
</section>
        