<style>
 #floatingBlock *{
     cursor:pointer;
 }
    #floatingBlock{
        position: fixed;
        width: 50px;
        height: 50px;
        right: 12vw;
        bottom: 12vw;
        z-index:20;
    }
    .floatingBlockIcon{
        display:flex;
        justify-content:center;
        align-content:center;
        width: 63px;
        height: 63px;
        border-radius: 50px;
        position: absolute;
        transition:.4s;
    }
    #whatsapp_icon{
        position:absolute;
        background-color: #4dbd75;
        z-index:0;
        top:2px;
        opacity: 0;
    }
    
    #telegram_icon {
        position:absolute;
        background-color: #0088cc;
        z-index:0;
        top:2px;
    }

    #max_icon {
        position:absolute;
        background-color: #ff6f61; /* Цвет MAX — можно изменить */
        z-index:0;
        top:2px;
    }
    
    #close_icon{
        display:none;
       border:1px solid gray;
       background-color:white;
       z-index:4;
       box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
       top:2px;
    }
    
    #manager_icon{
        z-index:5;
    }
    #managerImageCircle{
        background-image: url(pages/main/img/6B8A7855.jpg);
        background-position: center;
        background-size: 115%;
        z-index:3;
        width: 65px;
        height: 65px;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    }
    #animationCircle {
        animation: pulse 2s infinite;
        z-index:2;
        background-color:#383d62;
        width: 63px;
        height: 63px;
        top:1px;
        
    }
    #greenCircle {
        position:absolute;
        width: 10px;
        height: 10px;
        background-color: #21b121;
        border-radius: 999px;
        right: 3px;
        border:1px solid white;
        z-index:4;
    }
    
    #managerMessage {
        position: absolute;
        right: 110%;
        bottom:5px;
        color: white;
        padding: 10px;
        background-color: #383d62;
        width: max-content;
        font-size: 14px;
        border-radius:12px 0 12px 12px;
    }
    
    @keyframes pulse {
        0% {
            opacity: 0.6;
            transform: scale(1);
        }
        100% {
            opacity: 0;
            transform: scale(1.4);
        }
    }
    
    @media(max-width:700px){
        #floatingBlock{
            right: 8vw;
            bottom: 25vw;
        }
    }
</style>

<div id="floatingBlock">
    
    
    <a id='telegram_icon' class="floatingBlockIcon" href="<?= $TELEGRAM ?>" target='_blank'>
        <svg xmlns="http://www.w3.org/2000/svg" style='width: 60%;' viewBox="0 0 192 192" fill="white"><path stroke="#0088CC" stroke-width="12" d="M23.073 88.132s65.458-26.782 88.16-36.212c8.702-3.772 38.215-15.843 38.215-15.843s13.621-5.28 12.486 7.544c-.379 5.281-3.406 23.764-6.433 43.756-4.54 28.291-9.459 59.221-9.459 59.221s-.756 8.676-7.188 10.185c-6.433 1.509-17.027-5.281-18.919-6.79-1.513-1.132-28.377-18.106-38.214-26.404-2.649-2.263-5.676-6.79.378-12.071 13.621-12.447 29.891-27.913 39.728-37.72 4.54-4.527 9.081-15.089-9.837-2.264-26.864 18.483-53.35 35.835-53.35 35.835s-6.053 3.772-17.404.377c-11.351-3.395-24.594-7.921-24.594-7.921s-9.08-5.659 6.433-11.693Z"/></svg>
    </a>

    <a id='whatsapp_icon' class="floatingBlockIcon" href="<?= $WHATSAPP ?>" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
  <path fill="#25D366" d="M12 0C5.373 0 0 5.373 0 12c0 2.117.55 4.106 1.507 5.836L0 24l6.305-1.474A11.94 11.94 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"></path>
  <path fill="#fff" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.611-.916-2.206-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.273.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"></path>
</svg>
              
    </a>
    <!-- НОВАЯ ИКОНКА MAX -->
    <a id='max_icon' class="floatingBlockIcon" href="https://max.ru/u/f9LHodD0cOI8jsPagjibEve2cn5_xPW0X1sf3PhbS5TMijA78DnUeDEpUAI" target="_blank">
        <img src="inc/img/icon/max.png" alt="MAX">
    </a>

    <div id='manager_icon' class="floatingBlockIcon">
        <div id="managerImageCircle" class='floatingBlockIcon'></div>
        <div id="greenCircle"></div>
        <div id="animationCircle" class='floatingBlockIcon'></div>
        <div id='managerMessage'><p>Пишите, мы онлайн</p></div>
    </div>
    <div id='close_icon' class="floatingBlockIcon">
        <svg xmlns="http://www.w3.org/2000/svg" style='width: 40%;' viewBox="0 0 24 24" fill="none">
            <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z" fill="#0F0F0F"/>
        </svg>
    </div>
</div>

<script>
    const manager_icon = document.getElementById('manager_icon');
    
    const telegram_icon = document.getElementById('telegram_icon');
      const whatsapp_icon = document.getElementById('whatsapp_icon');
    const max_icon = document.getElementById('max_icon');
    const close_icon = document.getElementById('close_icon');

    manager_icon.addEventListener('click', () => {
        manager_icon.style.opacity = '0';
        whatsapp_icon.style.transform = 'translateY(-210px)';
        whatsapp_icon.style.opacity = '1';
        telegram_icon.style.transform = 'translateY(-70px)';
        max_icon.style.transform = 'translateY(-140px)'; // новая иконка
        close_icon.style.display = 'flex';
        setTimeout(() => {
            manager_icon.style.display = 'none';
        }, 50);
    });

    close_icon.addEventListener('click', () => {
        manager_icon.style.opacity = '1';
        manager_icon.style.display = 'flex';
        close_icon.style.display = 'none';
        whatsapp_icon.style.opacity = '0';
        whatsapp_icon.style.transform = 'translateY(0px)';
        telegram_icon.style.transform = 'translateY(0px)';
        max_icon.style.transform = 'translateY(0px)';
    });
</script>