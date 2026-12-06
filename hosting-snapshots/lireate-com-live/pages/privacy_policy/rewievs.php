<style>
    #rewievs{
        background-color: #f3f3ff;
        overflow: hidden;
    }
    #rewievs .content{
        overflow: hidden;
    }
    .rewievs-slider .swiper-slide{
        padding:10px;
        width: 40%; min-width: 300px;
    }
    .review{
        position:relative;
        box-shadow: 0px 0px 32px -8px rgba(60, 68, 161, 0.2);
        background-color: white;
        border-radius: 8px;
        cursor:pointer;
        overflow: hidden;}
        .review img{
            position:relative;
            width:100%;}
        .review-img-box{
            position:relative;
        }
        .youtube-button{
            position: absolute;
            z-index: 2;
            width: 100%;
            height: 100%;
            background-image: url(https://example.invalid/template/img/page/video_rewiev/youtube.svg);
            background-repeat: no-repeat;
            background-position: center;
            background-size: 20%;
        }
       
        
        .rewievs-slider .swiper-slide{
            transition:.4s;
            -webkit-filter: grayscale(100%);
            -moz-filter: grayscale(100%);
            -ms-filter: grayscale(100%);
            -o-filter: grayscale(100%);
            filter: grayscale(100%);
            opacity: .5;
        }
        .rewievs-slider .swiper-slide-active{
            opacity:1;
            filter:none;
        }
        
        .rewievs-slider .swiper-slide-next{transform: translate(-25px, -9%) scale(0.8);}
        .rewievs-slider .swiper-slide-prev{transform: translate(25px, -9%) scale(0.8);}
        .rewievs-slider .review-desc{padding:10px 20px;}  
         
    @media(max-width:640px){
        .rewievs-slider .swiper-slide{
            min-width: auto;
            width: 90%;}
        #rewievs.section{
            padding-right:0;}}
     @media(max-width:450px){
         .rewievs-slider .swiper-slide-next {transform: translate(-15px, -9%) scale(0.8);}
     }
     .review-desc>.p1:nth-child(1){
         margin-top:0;
     }
</style>





<section id="rewievs" class="section">
    <div class="content content-padding">
        <h2 class="section-title">Реальные <span>видео отзывы</span></h2>
        <div class="title-bb"></div>
        
        <!-- Slider main container -->
        <div class="rewievs-slider">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">
                <!-- Slides -->
                 <?php 
                    $result = connectDB()->query('SELECT * FROM reviews');
                    while($row = $result->fetch_assoc()){
                ?>
                
                <div class="swiper-slide">
                    <div class="review" data-link="<?= $row['videoUrl']?>">
                        <div class="review-img-box">
                            <div class="youtube-button"></div>
                            <img class="img_box"  src="https://example.invalid/template/img/page/video_rewiev/images/<?= $row['img_link']?>">
                        </div>
                        <div class="review-desc">
                            <p class="p1"><?= $row['company']?></p>
                            <p class="p2"><?= $row['city']?></p>
                        </div>
                    </div>
                </div>
                
                <?php } ?>
            </div>
            
            <!-- If we need pagination -->
            <!--div class="swiper-pagination"></div-->
            
            <!-- If we need navigation buttons -->
            <!--div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div-->
            
            <!-- If we need scrollbar -->
            <!--div class="swiper-scrollbar"></div-->
        </div>
        
    </div>
</section>
<style>
    #video_box{
        display:none;
        position:fixed;
        width:100%; height:100%;
        top:0; left:0;
        z-index: 500;
        align-items: center;
        justify-content:center;
    }
    #video_box_shadow{
        position:absolute; width:100%; height:100%;
        background-color: rgba(38, 44, 64, 0.8);
    }
    
    #video_box_content_box{
        position: relative;
        z-index: 101;
        width: 75vw;
        max-height: 450px;
        height: 45vw;
        max-width: 750px;
        padding: 4px;
        border-radius: 8px;
    }
    #video_frame{
        width:100%; 
        height:100%; 
        border-radius: 8px;
        border:none;
    }
     @media(max-width:650px){
        #video_box_content_box {
            width:100%;
            padding:0;
            height:60vw;}
            
        #video_frame{
            border-radius: 0px;
         }
        .rewievs-slider .swiper-slide {
            padding: 10px 0;}
     }
    
</style>
<section id="video_box">
    <div id="video_box_shadow"></div>
    <div id="video_box_content_box"></div>
</section>

<script src="//www.youtube.com/player_api"></script>
<script>

    

    let review_box = document.querySelectorAll('.review');
    
    for(let i = 0; i < review_box.length; i++){
        review_box[i].addEventListener('click', function(){
            let iframe = document.createElement('iframe');
            iframe.setAttribute('id','video_frame');
            iframe.setAttribute('src',review_box[i].getAttribute('data-link'));
            iframe.setAttribute('allow','accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture');
            iframe.setAttribute('allowfullscreen', '');
            video_box_content_box.append(iframe);
            video_box.style.display = 'flex';
        });
    }
    
    video_box_shadow.addEventListener('click', function(){
        video_box.style.display = 'none';
        video_frame.remove();
    });

</script>


<script>

  
   
    const swiper = new Swiper('.rewievs-slider', {
        // Optional parameters
        loop: true,
        slidesPerView: "auto",
        breakpoints:{
            600:{
                loop: true,
                slidesPerView: "auto",
                centeredSlides: true,
            },
        },
        // If we need pagination
        /*pagination: {
        el: '.swiper-pagination',
        },*/
        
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