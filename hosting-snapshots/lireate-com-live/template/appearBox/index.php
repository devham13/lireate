<style>
    #appearBox_wrapper{
        display: none; 
        justify-content: center; 
        align-items: center;
        position:fixed; top:0; left:0;
        width:100%;
        height:100%;
        z-index:5;}
        #appearBox_shadow2{
            position:absolute; left:0; top:0;
            width:100%; height:100%;
            background-color:rgba(38, 44, 64, 0.8);}
        #appearBox2{
            position: relative;
            max-width: calc(100% - 20px);
            max-height: calc(100% - 20px);
            overflow: hidden;}
            
        #appearBox_button{
            position: absolute;
            top: 10px;
            right: 10px;
            width: 25px;
            height: 25px;
            border-radius: 4px;
            background-color: #ecf3ff;
            background-image: url(inc/img/icon/close.svg);
            background-repeat: no-repeat;
            background-position: center;
            background-size: 40%;
            cursor: pointer;}
            
        #appearBox_content{
            max-height:100%;
        }
    
</style>


<div id='appearBox_wrapper'>
    <div id='appearBox_shadow2' class='js-appearBox-close'></div>
    <div id='appearBox2'>
        <div id='appearBox_button' class='js-appearBox-close'></div>
        <div id='appearBox_content'>
            
        </div>
    </div>
</div>


<script>

    function appearBox_open(){
        document.querySelector('body').style.overflow = 'hidden'
        appearBox_wrapper.style.display = 'flex'}
        
    function appearBox_close(){
        document.querySelector('body').style.overflow = 'auto'
        appearBox_wrapper.style.display = 'none'}
        
   
    appearBox_shadow2.addEventListener('click', appearBox_close);
    appearBox_button.addEventListener('click', appearBox_close);
</script>

