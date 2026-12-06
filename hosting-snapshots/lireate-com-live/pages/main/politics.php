<?php
    include 'template/appearBox/index.php'; ?>
    
<style>
    #politics{
        background-color: #0d0f12;}
    #politics .content{
        padding:10px 0;
        justify-content:space-between;}
    #politics .link{
        font-size:13px;
        color:#bfc7d0;;
        border-bottom: 1px dashed #bfc7d0;}
       
        .policy-text{
            max-height: 100%;
            padding:20px;
            background-color:white;
            max-width:800px;
            border-radius:8px;
            overflow: hidden;
            color:#555;}
            .policy-text>.h3{padding-bottom:20px;}
            .policy-text .h4{padding:20px 0px 10px 0; }
            .policy-text>div{
                overflow: auto;
                max-height: calc(100vh - 200px);}
            
    @media(max-width:1300px){
        #politics{
            border-top: 1px solid #40454b;
            background-color: #171a1e;}}
    @media(max-width:720px){
        #politics .content{display:block;}
        #politics .link{margin-bottom: 5px;}
    }
</style>

<div id='politics'>
    <div class="content">
      <a href="/personal_data_policy" target="_blank">Согласие на обработку персональных данных</a>
        <a href="/privacy_policy" target="_blank">Политика конфиденциальности</a>
    </div>
</div>
