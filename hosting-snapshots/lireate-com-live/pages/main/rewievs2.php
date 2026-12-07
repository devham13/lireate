<style>
     #rewievs{
        background-color: #f3f3ff;
        overflow: hidden;
    }
    .rewievs-flex{
        display:flex;
        flex-wrap:wrap;}
        .rewiev-padding{
            flex-basis: 25%;
            min-width: 150px;
            padding:5px; /*border: 1px solid #dddeec;*/}
    .review{
        position:relative;
        height: 100%;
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
        .review-desc{padding: 5px 10px 10px 10px;}
            .review-desc .p1{font-size: 14px; margin-top:0;} 
            .review-desc .p2{font-size: 14px; margin-top:5px;}         
                   
        .youtube-button,
        .video-platform-badge{
            position: absolute;
            z-index: 2;
            width: 100%;
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 20%;
        }
        .youtube-button,
        .video-platform-badge--youtube{
            background-image: url(/template/img/page/video_rewiev/youtube.svg);
        }
        .video-platform-badge--vk:after,
        .video-platform-badge--rutube:after{
            position:absolute; left:50%; top:50%; transform:translate(-50%,-50%);
            font-size:13px; font-weight:800; letter-spacing:.06em;
            padding:8px 12px; border-radius:999px; color:#fff;
            box-shadow:0 6px 18px rgba(0,0,0,.18);
        }
        .video-platform-badge--vk:after{ content:'VK'; background:#0077ff; }
        .video-platform-badge--rutube:after{ content:'Rutube'; background:#0b1d3a; font-size:11px; }
       
        
    @media(max-width:1010px){
        .rewiev-padding {
            flex-basis: 33%;}}
        
    @media(max-width:760px){
        .rewievs-flex {margin: 0 -10px;}
        .review-desc .p1{font-size: 12px; font-weight:600;} 
        .review-desc .p2{font-size: 12px; margin-top:5px;} 
        .rewiev-padding {
            flex-basis: 50%;}}    
       
         
  
</style>





<section id="rewievs" class="section">
    <div class="content content-padding">
        <h2 class="section-title">Реальные <span>видео отзывы</span></h2>
        <div class="title-bb"></div>
            <div class="rewievs-flex">
                 <?php
                    $lcom_review_rows = array();
                    $lcom_data_dir = dirname(dirname(dirname(__DIR__))) . '/lireate-com/data/';
                    $lcom_is_preview = getenv('LIREATE_COM_PREVIEW') === '1';
                    $lcom_db = connectDBOptional();
                    if ($lcom_db) {
                        $lcom_res = $lcom_db->query('SELECT * FROM rewievs');
                        if ($lcom_res) {
                            while ($lcom_r = $lcom_res->fetch_assoc()) {
                                $lcom_review_rows[] = $lcom_r;
                            }
                        }
                    }
                    if (empty($lcom_review_rows)) {
                        $lcom_json_candidates = array(
                            $lcom_data_dir . 'reviews-live-export.json',
                            $lcom_data_dir . 'reviews-export.json',
                        );
                        foreach ($lcom_json_candidates as $lcom_json) {
                            if (!is_file($lcom_json)) {
                                continue;
                            }
                            $lcom_raw = file_get_contents($lcom_json);
                            $lcom_dec = json_decode($lcom_raw, true);
                            if (is_array($lcom_dec) && !empty($lcom_dec)) {
                                $lcom_review_rows = $lcom_dec;
                                break;
                            }
                        }
                    }
                    $lcom_plat_map = array();
                    $lcom_map_file = $lcom_data_dir . 'review-platform-map.json';
                    if (is_file($lcom_map_file)) {
                        $lcom_map_raw = file_get_contents($lcom_map_file);
                        $lcom_map_dec = json_decode($lcom_map_raw, true);
                        if (is_array($lcom_map_dec) && isset($lcom_map_dec['by_youtube_id']) && is_array($lcom_map_dec['by_youtube_id'])) {
                            $lcom_plat_map = $lcom_map_dec['by_youtube_id'];
                        }
                    }
                    $lcom_img_prefix = $lcom_is_preview ? 'https://lireate.com/pages/main/img/reviews/' : '../pages/main/img/reviews/';
                    foreach ($lcom_review_rows as $row) {
                        $lcom_video_url = $row['videoUrl'];
                        $lcom_platform = 'youtube';
                        if (preg_match('/\\/embed\\/([A-Za-z0-9_-]+)/', $lcom_video_url, $lcom_yt_m)) {
                            $lcom_yt_id = $lcom_yt_m[1];
                            if (isset($lcom_plat_map[$lcom_yt_id]) && is_array($lcom_plat_map[$lcom_yt_id])) {
                                $lcom_plat_row = $lcom_plat_map[$lcom_yt_id];
                                if (!empty($lcom_plat_row['embed_url'])) {
                                    $lcom_video_url = $lcom_plat_row['embed_url'];
                                }
                                if (!empty($lcom_plat_row['platform'])) {
                                    $lcom_platform = $lcom_plat_row['platform'];
                                }
                            }
                        }
                        $lcom_badge_class = 'video-platform-badge video-platform-badge--' . preg_replace('/[^a-z0-9_-]/', '', $lcom_platform);
                ?>
                        <div class="rewiev-padding">
                            
                            <div class="review" data-link="<?php echo htmlspecialchars($lcom_video_url, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="review-img-box">
                                    <div class="<?php echo htmlspecialchars($lcom_badge_class, ENT_QUOTES, 'UTF-8'); ?>"></div>
                                    <img class="img_box" loading="lazy" decoding="async" src="<?php echo htmlspecialchars($lcom_img_prefix . $row['img_link'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                                <div class="review-desc">
                                    <p class="p1"><?= $row['company']?></p>
                                    <p class="p2"><?= $row['city']?></p>
                                </div>
                            </div>
                        </div>
                <?php } ?>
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

  
</script>