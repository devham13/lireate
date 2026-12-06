
<style>
    #youtube {
    -webkit-tap-highlight-color: transparent;
    outline: none;
    text-wrap: balance;
}
#youtube .twovideo{
    display: grid;
    grid-template-columns: repeat(1, minmax(0, 1fr)); /* Два элемента в строке */
    gap: 10px; 
}

@media screen and (min-width: 640px) {
#youtube .twovideo{
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr)); /* Два элемента в строке */
    gap: 20px; 
}}

#youtube .fourvideo{
    margin-top:10px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr)); /* Два элемента в строке */
    gap: 10px; 
}
@media screen and (min-width: 640px) {
#youtube .fourvideo{
    margin-top:20px;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr)); /* Два элемента в строке */
    gap: 20px; 
}}
</style>


<section id="youtube" class="section">
    <div class="content content-padding">
        <h2 class="section-title">Полезные видео-материалы с нашего YouTube канала</h2>
        <div class="title-bb"></div>
        <div class='twovideo'> 
            <iframe  src="https://www.youtube.com/embed/zb3cdV16xOE?si=ufbrFDqxxEDk8iQ7" frameborder="0" allowfullscreen width='100%' style="aspect-ratio:16/9;">
            </iframe><iframe  src="https://www.youtube.com/embed/icx5esieO4w?si=5z24C3v-O8G9oFcI" frameborder="0" allowfullscreen width='100%' style="aspect-ratio:16/9;"></iframe>
        </div>
         <div class='fourvideo'> 
            <iframe  width='100%' style="aspect-ratio:9/16"  src="https://www.youtube.com/embed/jTv5sIqkNAo" title="Рубрика: Вопросы/Ответы" frameborder="0"  allowfullscreen></iframe>
            <iframe width='100%' style="aspect-ratio:9/16" src="https://www.youtube.com/embed/bE5QyBjQv4U" title="Рубрика: Вопросы/Ответы" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            <iframe width='100%' style="aspect-ratio:9/16" src="https://www.youtube.com/embed/aG1VrPDjgtQ" title="Рубрика: Вопросы/Ответы" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            <iframe width='100%' style="aspect-ratio:9/16" src="https://www.youtube.com/embed/a-fEq5Hd8l0" title="Рубрика: Вопросы/Ответы" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
</section>
