<style>
/*#advantages{background-color:#f3f3ff}*/
    #advantages .content{position: relative;}
    .advantages-banner{
        width: calc(250px + 7vw);
        height: calc(250px + 7vw);
        position: absolute;
        background-image: url(pages/main/img/banner/advantages-banner.jpg);
        background-repeat: no-repeat;
        background-position: 75% 83%;
        background-size: contain;
        right: 0;
        bottom: 0;}
        
    #advantages .flex{
        position:relative;}
        
    #advantages .p1{
        position:relative;
        font-weight:400;
        margin-top:20px;
        padding-left:35px;}
        #advantages .p1::before{
            content:'';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 20px;
            height: 100%;
            min-height:20px;
            background-position: center;
            background-repeat:no-repeat;
            background-image:url(pages/main/img/icon/ok2.svg);}
        .advantages-item{
            width: 100%;
            max-width: 550px; }
        
        @media(max-width:1000px){
            .advantages-item{
                max-width:450px;}}
            
        @media(max-width:880px){
            .advantages-item{
                max-width:650px;}
            .advantages-banner{
                display:none;}}
                
        @media(max-width:640px){
            #advantages .p1{
                margin-top:15px;}
        }
</style>

<section id="advantages" class="section">
    <div class="content content-padding">
        <h2 class="section-title">What you gain <br><span>working with us</span></h2>
        <div class="title-bb"></div>
        
        <div class="flex">
            <div class="advantages-banner"></div>
            <div class="advantages-item">
                <p class="p1">We work worldwide</p>
                <p class="p1">We prepare all documents online</p>
                <p class="p1">We identify refusal risks and recommend how to reduce them</p>
                <p class="p1">We file on the day you approve the application</p>
                <p class="p1">Clients pay official fees with a 30% discount</p>
                <p class="p1">We refine your mark in-house—no middleman markup</p>
                <p class="p1">Certificates delivered by courier or Russian Post</p>
            </div>
        </div>
    </div>
</section>