<!DOCTYPE html>
<head>
    <meta http-equiv="X-UA-Compatible" content="ie=edge,chrome=1"> <!--IE=edge при заходе через IE указывает браузеру включать поддержку максимально доступной версии.
    chrome=1 в IE при установленом плагине Google Chrome Frame включает рендер страницы через движок WebKit -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?php echo $pageSetting['title'] ?></title>
    <meta name="description" content="<?php echo $pageSetting['description'] ?>">
    <meta name="keywords" content="<?php echo $pageSetting['keywords'] ?>">

    <!--      FAVICON - Большинство браузеров сам находит изображение, если оно лежит в главной папке  -->
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

    <!--      pageCSS     -->
    <link rel="stylesheet" href="/<?php echo $folderPlace.$pageSetting[link]; ?>page.css ">
    <!--      CSS     -->
    <link rel="stylesheet" href="./everest/inc/css/main.css ">
    <!--      naviCSS     -->
    <?php if($pageSetting[pageData][navi][topbar] !='false' || $pageSetting[pageData][navi][sideBar] != 'false'){ ?>
        <link rel="stylesheet" href='/template/navi/<?php echo $pageSetting['pageData']['navi']['folder'] ?>/navi.css '>
    <?php } ?>
    
    <!--      JS      -->
    <script src="/inc/js/ajax/ajax.js"></script>
    <!--      pageJS     -->
    <script src="/<?php echo $pageSetting[link]; ?>page.js"></script>
    <!--      naviJS     -->
    <!-- Смотри под footer  -->
    
    <!--      YANDEX      -->
    <meta name="yandex-verification" content="349937619cbfdef7" />
    <!-- Для анализа качества сайта и SEO необходимо подключить сайт к https://webmaster.yandex.ru/ -->
    <!-- Для анализа посешений сайта необходимо  подключить сайт к https://metrika.yandex.ru/ -->

</head>
