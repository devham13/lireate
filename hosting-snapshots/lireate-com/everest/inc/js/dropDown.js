    function create_drop_down_boxes(){
        let drop_down_button = document.querySelectorAll('.js-dropDown-button');
        let drop_down_boxes = document.querySelectorAll('.js-dropDown-box');
        
        function drop_down_open(box){
            box.style.height = box.scrollHeight + "px";
            box.style.opacity ='1';}
        
        function drop_down_closed(box){
            box.style.opacity ='0';
            box.style.height = "0px"; }
         
        for(let i = 0; i < drop_down_button.length; i++){     
            drop_down_button[i].onclick = function(){
                drop_down_boxes.forEach((box)=>{drop_down_closed(box)})
                let boxHeight = getComputedStyle(drop_down_boxes[i]).height
                if(boxHeight == drop_down_boxes[i].scrollHeight + "px"){
                    drop_down_closed(drop_down_boxes[i]) }
                else{
                    drop_down_open(drop_down_boxes[i]);}
            }
        }

        document.addEventListener('click', function(click){
            if(!click.target.classList.contains('js-dropDown-button')){
                 drop_down_boxes.forEach((box)=>{drop_down_closed(box)})
            }
        });
    }
    create_drop_down_boxes();