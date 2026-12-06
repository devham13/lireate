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
        z-index:2;
        top:2px;
    }
    
    #telegram_icon {
        position:absolute;
        background-color: #0088cc;
        z-index:1;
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
    
    /*@keyframes pulse {
      0% {box-shadow: 0px 0px 1px 0px hsl(139deg 44% 54% / 90%);}
      100% {box-shadow: 0px 0px 0px 20px hsl(139deg 44% 54% / 0%);}
    }*/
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
        bottom: 25vw;}
    }
    
</style>

<div  id="floatingBlock">
    <a id='whatsapp_icon' class="floatingBlockIcon" href="<?= $WHATSAPP ?>" target="_blank">
        <svg style='width: 50%;' xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="whatsapp" role="img" viewBox="0 0 448 512" class="svg-inline--fa fa-whatsapp fa-w-14 fa-2x" style="fill: white;"><path fill="currentColor" d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" class="" style="fill: white;"/></svg>
    </a>
    
    <a id='telegram_icon' class="floatingBlockIcon" href="<?= $TELEGRAM ?>" target='_blank'>
        <svg xmlns="http://www.w3.org/2000/svg" style='width: 60%;' viewBox="0 0 192 192" fill="white"><path stroke="#0088CC" stroke-width="12" d="M23.073 88.132s65.458-26.782 88.16-36.212c8.702-3.772 38.215-15.843 38.215-15.843s13.621-5.28 12.486 7.544c-.379 5.281-3.406 23.764-6.433 43.756-4.54 28.291-9.459 59.221-9.459 59.221s-.756 8.676-7.188 10.185c-6.433 1.509-17.027-5.281-18.919-6.79-1.513-1.132-28.377-18.106-38.214-26.404-2.649-2.263-5.676-6.79.378-12.071 13.621-12.447 29.891-27.913 39.728-37.72 4.54-4.527 9.081-15.089-9.837-2.264-26.864 18.483-53.35 35.835-53.35 35.835s-6.053 3.772-17.404.377c-11.351-3.395-24.594-7.921-24.594-7.921s-9.08-5.659 6.433-11.693Z"/></svg>
    </a>
    <div id='manager_icon' class="floatingBlockIcon">
        <div id="managerImageCircle" class='floatingBlockIcon'></div>
        <div id="greenCircle"></div>
        <div id="animationCircle" class='floatingBlockIcon'></div>
        <div id='managerMessage'><p>Пишите, мы онлайн</p></div>
        
    </div>
    <div id='close_icon'  class="floatingBlockIcon">
        <svg xmlns="http://www.w3.org/2000/svg" style='width: 40%;' viewBox="0 0 24 24" fill="none">
            <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z" fill="#0F0F0F"/>
        </svg>
    </div>
</div>

<script>

    manager_icon.addEventListener('click', ()=> {
        manager_icon.style.opacity ='0'
        whatsapp_icon.style.transform = 'translateY(-70px)'
        telegram_icon.style.transform = 'translateY(-140px)'
        close_icon.style.display ='flex'
        setTimeout(()=>{
            manager_icon.style.display ='none'
            }
            ,50)
    })
    close_icon.addEventListener('click', ()=> {
        manager_icon.style.opacity ='100'
        manager_icon.style.display ='flex'
        close_icon.style.display ='none'
        whatsapp_icon.style.transform = 'translateY(0px)'
        telegram_icon.style.transform = 'translateY(0px)'
    })
</script>
