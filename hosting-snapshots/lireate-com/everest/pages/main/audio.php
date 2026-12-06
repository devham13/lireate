<style>
    #audio-box{
        width:100%;
        padding:0 40px;
        pointer-events: none;
        position:fixed; z-index: 4; bottom:150px;}
        #audio_shadow{
            cursor:pointer;
            opacity:.8;
            max-width:100%;
            display: flex;
            align-items: center;
            overflow: hidden;
            height: 50px; width:50px;
            border-radius: 30px;
            background-color: #F1F3F4;
            padding:5px;
            box-shadow: 0px 0px 32px -7px rgb(21 33 43 / 65%);}
            #audio_button{
                width:40px; min-width:40px;
                height:40px; min-height:40px;
                border-radius:50%;
                transition:.4s;
                pointer-events: auto;
                }
            
            #audio_message{
                transition:.4s;
                opacity: 0;
                pointer-events: auto;
            }
            .audio-width{
                width:0;
                
            }
            .audio-play{
                background-color: #46aaf7;
                background-image: url(inc/img/icon/play.svg);
                background-position: 59%;
                background-repeat: no-repeat;
                background-size: 35%;
            }
            .audio-stop{
                background-color: red!important;
                background-image: url(inc/img/icon/stop.svg);
                background-position: center;
                background-repeat: no-repeat;
                background-size: 35%;
            }
    @media(max-width:640px){
        #audio-box{
            bottom: 50px;
            padding:0 20px;}}    
</style>

<div id="audio-box" class="">
    <div class="content">
        <div id="audio_shadow">
            <div id="audio_button" class="audio-play"></div>
            <audio id="audio_message" class="audio-width" src="https://lireate.com/pages/main/mp3/Lireate.mp3" controls type="audio/mp3"></audio>
        </div>    
        
    </div>
</div>

<script>

    let audio_button_play = document.querySelector('.audio-play')
    
    audio_button.addEventListener('click', function(){
        if(!audio_button.classList.contains("audio-play")){
            audio_message.pause()
            audio_message.classList.add("audio-width");
            audio_button.classList.remove("audio-stop");
            audio_button.classList.add("audio-play");
            audio_shadow.style.width = '50px'
            audio_message.style.opacity = '0';
        }
        else{
            audio_shadow.style.width = 'fit-content'
            audio_message.play()
            audio_message.classList.remove("audio-width");
            audio_button.classList.remove("audio-play");
            audio_button.classList.add("audio-stop");
            audio_message.style.opacity = '1';
            
            
        }
        
        });
</script>