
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
        <h2 class="section-title">Полезные видео-материалы с нашего RUTUBE канала</h2>
        <div class="title-bb"></div>
        <div class='twovideo'> 
            <iframe  src="https://rutube.ru/play/embed/24e82512a4722d40695d01eca8fade6f" frameborder="0" allowfullscreen width='100%' style="aspect-ratio:16/9;">
            </iframe><iframe  src="https://rutube.ru/play/embed/93d4d70d7a932632c790a4e9a045b446" frameborder="0" allowfullscreen width='100%' style="aspect-ratio:16/9;"></iframe>
        </div>
         <div class='fourvideo'> 
            <iframe  width='100%' style="aspect-ratio:9/16"  src="https://rutube.ru/play/embed/94ca7478e8d35ba9900c8b7542a334b5" title="Рубрика: Вопросы/Ответы" frameborder="0"  allowfullscreen></iframe>
            <iframe width='100%' style="aspect-ratio:9/16" src="https://rutube.ru/play/embed/98986e5409ab66889ef0fe6b6d8a1dfe" title="Рубрика: Вопросы/Ответы" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            <iframe width='100%' style="aspect-ratio:9/16" src="https://rutube.ru/play/embed/d18ceda2772387714fd47af6a6b4d7bb" title="Рубрика: Вопросы/Ответы" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            <iframe width='100%' style="aspect-ratio:9/16" src="https://rutube.ru/play/embed/835b7324bdde5db7aa12f8b3d1712892" title="Рубрика: Вопросы/Ответы" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
</section>
