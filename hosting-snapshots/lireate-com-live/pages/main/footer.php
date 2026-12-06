<style>
    footer{
        width:100%!important;
        color:white;
        background-color:#171a1e;
    }
    footer .content{
        padding:40px 0px;
        display:flex; flex-wrap:wrap;
    }
    .footer-contact{
        display: flex;
        align-content: space-between;
        width: 30%;
        min-height: 170px;
        flex-wrap: wrap;}
        .footer-logo{
            width:100%; height:37px;
            background-repeat: no-repeat;
            background-image:url(inc/img/logo/Gorizont-while-white.svg);}
        .footer-phone{
            display: block;
            margin-top:10px;
            color:white;
            border-bottom: 1px dashed white;}
        .footer-network{
            margin-top:30px;
            display: flex;
            width: 100%;
            height: 30px;}
            .footer-network>a{
                display: block;
                width: 30px;
                height: 30px;
                background-color: #25292e;
                border-radius: 4px;
                margin-right: 10px;
                background-size: 55%;
                background-repeat: no-repeat;
                background-position: center;
                cursor:pointer;}
            .footer-network>a:nth-child(1){background-color:#3b5998;}
            .footer-network>a:nth-child(2){background-color:#C13584;}    
            .footer-network>a:nth-child(3){background-color:#4d7198;}
            .footer-network>a:nth-child(4){background-color:#c4302b;}
    .footer-navi{    
        flex-basis: 70%;
        min-height: 170px;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-content: space-between;}
        .footer-navi-point{text-align: right;}
            .footer-navi-point>a{
                color: white;
                text-decoration: none;
                margin-bottom: 10px;
                display: inline-block;
                margin-left: 20px;
                font-weight: 500;}
                .footer-navi-point>a:hover{text-decoration: revert;}
        .line-dark{
            width:100%;
            border-bottom:1px solid #40454b;}
        .footer-law{
            width: 500px;
            text-align: end;
            font-size: 14px;
            color: white;
            font-weight: 400;}
        .footer-law p span{
            color: #bdc3cc;
        }
@media(max-width:800px){
    .footer-contact{width:100%;}
    .footer-navi{
        flex-basis:100%;
        margin-top:30px;}
    .footer-navi-point {
        margin-bottom:20px;
        text-align: left;}
    .footer-navi-point>a{
        margin-left: 0px;
        margin-right: 20px;}
    .footer-law{
        margin-top: 20px;
        width:auto;
        text-align:left;}}
@media(max-width:470px){
    .footer-contact{min-height:150px;}
    .footer-logo {height: 25px;}
    .footer-navi-point>a{display:flex;}
    .footer-navi-point>a, .footer-phone {font-size: 14px;}
    .footer-navi {justify-content: end;}
}
</style>
<footer class='section'>
    <div class='content'>
        <div class="footer-contact">
            <div class="footer-logo"></div>
            <div>
                <div>
                    <a class="footer-phone link" href='tel:+7 (499) 938-45-95'>+7 (499) 938-45-95</a>
                    <a class="footer-phone link" href="tel:+79600484957">+7 (960) 048-49-57</a>
                </div>
                <div class="footer-network">
                    <!--a href="https://www.facebook.com/lireate/" target="_blank" style="background-image:url(https://example.invalid/template/images/icon/face.png)"></a>
                    <a href="https://www.instagram.com/_lireate_/" target="_blank" style="background-image:url(https://example.invalid/template/images/icon/ins.png)"></a-->
                    <a href="https://vk.com/lireate" target="_blank" style="background-image:url(https://example.invalid/template/images/icon/vk.png)"></a>
                    <a href="https://www.youtube.com/channel/UCpg1LWotCQWwzviPDb_9Rew" target="_blank" style="background-image:url(https://example.invalid/template/images/icon/youtube.svg); background-size: 75%;"></a>
                </div>
            </div>
        </div>
        <div class="footer-navi">
            <div class="footer-navi-point">
                <a href='#services'>Стоимость услуг</a>
                <a href='#advantages'>Ваши ценности при работе с нами</a>
                <a href='#team'>Специалисты команды</a>
                <a href='#rewievs'>Реальные видео вызовы</a>
                <a href='#about'>О компании</a>
                <a href='#online'>Консультация онлайн</a>
            </div>
            <div class="line-dark"></div>
            <div class="footer-law">
                <p><span>ОГРН</span> 1151673001578</p>
                <p><span>ИНН/КПП</span>  1648040894 / 164801001</p>
                <p><span>Юридический адрес:</span> 422542, Татарстан Республика, Район Зеленодольский, г. Зеленодольск, ул. Королёва, 11Б, 2 этаж</p>
            </div>
        </div>
    </div>
    
    <?php include 'pages/main/politics.php'; ?>
    
</footer>

<script>
    // Функция для нормализации номера телефона
    function normalizePhoneNumber(phoneNumber) {
      return phoneNumber.replace(/\D/g, '').replace(/^7|^8/, '');
    }
    
    // Основная функция для изменения номеров телефонов
    function updatePhoneNumbers() {
      const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
    
      phoneLinks.forEach(link => {
        const currentPhoneHref = normalizePhoneNumber(link.getAttribute('href'));
        const currentPhoneText = normalizePhoneNumber(link.textContent);
    
        const allowedPhones = ["74999384595", "79600484957"].map(normalizePhoneNumber);
    
        if (!allowedPhones.includes(currentPhoneHref) || (currentPhoneText && !allowedPhones.includes(currentPhoneText))) {
          // Изменяем href всегда
          link.setAttribute('href', 'tel:+79600484957');
          
          // Изменяем текст ссылки только если он не пустой
          if (link.textContent.trim()) {
            link.textContent = '+7 (960) 048-49-57';
          }
        }
      });
    }
    
    // Вызов функции updatePhoneNumbers с задержкой в 2 секунды (2000 миллисекунд)
    setTimeout(updatePhoneNumbers, 2000);

</script>