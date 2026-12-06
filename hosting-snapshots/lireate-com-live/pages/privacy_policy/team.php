<style>
    #team{
        position:relative;}
        
    .slider-contain{
        display:flex; justify-content: space-between;}
        .team-slider{
            position:relative;
            width:30%;
            overflow:hidden;
            }    
            .team-slider{width:300px;}
                .person-decr{
                    transition:.2s;
                    transition-delay:.2s;
                    margin-top:35px;}
                .swiper-slide .person-decr{
                    opacity:.0;}
                .swiper-slide-active .person-decr{
                    opacity:1;}
                .team-img {
                    border-radius: 4px;
                    height:450px;
                    background-size: cover!important;}
                
        .thumbs-slider{
            height: min(45vw, 600px);
            overflow:hidden;
            width:calc(100% - 400px);}
            .thumbs-slider .swiper-wrapper{
                width: 100%;
                display:flex;
                flex-wrap:wrap;}
                 .thumbs-slider .swiper-slide {
                    cursor:pointer;
                    padding:5px;
                    height: calc(100% / 3);
                    width: calc(100% / 5);}
                    .swiper-slide-thumb-active{
                        border: 1px solid #abafcc;
                        border-radius: 4px;}
                      .thumbs-img{
                          border-radius: 4px;
                          background-size: cover!important;
                          background-position: top center;
                          width:100%;
                          height:100%;}
    @media(max-width:1200px){
        .thumbs-slider{
            width: calc(100% - 350px);}
    }
    @media(max-width:1000px){
        .thumbs-slider{
            height: min(60vw, 600px);}
        .thumbs-slider .swiper-slide {
            height: calc(100% / 4);
            width: calc(100% / 4);}}
    @media(max-width:850px){
        .thumbs-slider{
            width: calc(100% - 320px);
            height: min(65vw, 600px);}}
            
    @media(max-width:700px){
        .thumbs-slider{
            height: min(55vw, 600px);}}
            
    @media(max-width:600px){
        .team-slider {
            width: 100%;}
            .team-slider .swiper-slide{
                transition: opacity .9s;
                transition: transform .4s;
                width: 60vw;}
                .team-img{
                    min-height: 330px;
                    height: 90vw;}
            .team-slider .swiper-slide-next{
                -webkit-filter: grayscale(100%);
                -moz-filter: grayscale(100%);
                -ms-filter: grayscale(100%);
                -o-filter: grayscale(100%);
                filter: grayscale(100%);
                opacity:.7;
                transform: scale(.9) translate(0px, -27px);
            }
        .thumbs-slider{
            display:none;}}
            
        @media(max-width:450px){
            #team.section {
                padding-right: 0;}
            .person-decr{
                position: relative;
                height: 90px;}
            .individ-height{
                height: 110px;
            }
                .person-decr .h3{
                    max-width:100%;
                    position:absolute;
                    width: 100vw;}
                .person-decr .p2{
                    padding-right:20px;
                    position:absolute;
                    width: 100vw;
                    top: 40px;}}    
</style>

<section id="team" class="section">
    <div class="content content-padding">
        <h2 class="section-title">Специалисты <span>команды</span></h2>
        <div class="title-bb"></div>
        
        <div class="slider-contain">
            <!-- Slider main container -->
            <div class="team-slider">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/1.jpg)"></div>
                        <div class="person-decr individ-height">
                            <p class="h3">Габдрахманова Эльвира Дамировна</p>
                            <p class="p2">Должность: Руководитель отдела регистрации интеллектуальной собственности</p>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/5.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Захарова Ирина Николаевна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/6.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Прокопьева Алия Раифовна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/17.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Квасова Анна Андреевна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div>  
                    <!--div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/8.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Томилова Раиса Николаевна    </p>
                            <p class="p2">Должность: Делопроизводитель отдела по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div-->  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/9.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Ульданова Алёна Анатольевна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/10.jpg)"></div>
                        <div class="person-decr">    
                            <p class="h3">Бураков Андрей Геннадьевич    </p>
                            <p class="p2">Должность: Управляющий партнёр    </p>
                        </div>
                    </div> 
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/11.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Горбачев Юрий Александрович   </p>
                            <p class="p2">Должность: Управляющий партнёр    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/12.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Азизова Гузель Рустамовна    </p>
                            <p class="p2">Должность: Специалист патентного отдела    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/13.jpg)"></div>
                        <div class="person-decr">    
                            <p class="h3">Хайретдинов Рустем Афузалович    </p>
                            <p class="p2">Должность: Специалист патентного отдела    </p>
                        </div>
                    </div> 
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/21.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Гибадуллина Алия Юнусовна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/20.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Адиятуллина Лилия Ильдаровна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/16.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Яковлева Вероника Владиславовна    </p>
                            <p class="p2">Должность: Специалист патентного отдела    </p>
                        </div>
                    </div>  
                    <div class="swiper-slide">
                        <div class="team-img" style="background-image:url(https://example.invalid/template/images/team/person/22.jpg)"></div>
                        <div class="person-decr">
                            <p class="h3">Ибрагимова Алиса Айратовна    </p>
                            <p class="p2">Должность: Специалист по регистрации интеллектуальной собственности    </p>
                        </div>
                    </div> 
                </div>
                
                <!-- If we need pagination -->
                <div class="swiper-pagination">
                </div>
                
                <!-- If we need navigation buttons -->
                <!--div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div-->
                
                <!-- If we need scrollbar -->
                <!--div class="swiper-scrollbar"></div-->
            </div>
            
            <div class="thumbs-slider">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/1.jpg)"></div></div>  
                    
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/5.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/6.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/17.jpg)"></div></div>  
                    <!--div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/8.jpg)"></div></div-->  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/9.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/10.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/11.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/12.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/13.jpg)"></div></div>
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/21.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/20.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/16.jpg)"></div></div>  
                    <div class="swiper-slide"> <div class="thumbs-img" style="background-image:url(https://example.invalid/template/images/team/person/22.jpg)"></div></div>  
                </div>
                
                <!-- If we need pagination -->
                
                <!-- If we need navigation buttons -->
                <!--div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div-->
                
                <!-- If we need scrollbar -->
                <!--div class="swiper-scrollbar"></div-->
            </div>
        
        </div>
    </div>
</section>

<style>

</style>
<script>

    let swiper2 = new Swiper('.thumbs-slider', {
        slidesPerView: 4,
        slidesPerColumn: 4,
        breakpoints: {
            1000: {
                slidesPerView: 5,
                slidesPerColumn: 3,},},
    });
        

   
    swiper = new Swiper('.team-slider', {
        // Optional parameters
        slidesPerView: "auto",
        loop: true,
        // If we need pagination
        
        breakpoints: {
            601: {
                slidesPerView: 1,
                loop: true,
            },},
                
        thumbs: {
          swiper: swiper2,
        },
        
        // Navigation arrows
        /*navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
        },*/
        
        // And if we need scrollbar
        /*scrollbar: {
        el: '.swiper-scrollbar',
        },*/
    });
</script>