<?php
/**
 * JSON-LD FAQPage + HowTo for home (visible FAQ and process blocks only). PHP 5.6.
 */
if (!defined('LIREATE_HOME_PHONE_DISPLAY')) {
    require_once __DIR__ . '/lireate-home-config.php';
}
$lh_origin = '/';
if (defined('LIREATE_HOME_CANONICAL_ORIGIN') && LIREATE_HOME_CANONICAL_ORIGIN !== '') {
    $lh_origin = rtrim((string) LIREATE_HOME_CANONICAL_ORIGIN, '/') . '/';
}
$faq = array(
    array(
        '@type' => 'Question',
        'name' => 'С чего начать регистрацию товарного знака?',
        'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => 'Начните с проверки товарного знака или консультации специалиста.',
        ),
    ),
    array(
        '@type' => 'Question',
        'name' => 'Можно ли запатентовать изобретение или полезную модель?',
        'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => 'Да, Лирейт занимается патентованием технических решений.',
        ),
    ),
    array(
        '@type' => 'Question',
        'name' => 'Помогаете ли вы с программами ЭВМ?',
        'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => 'Лирейт оказывает услуги по правовой защите программного кода и интерфейсов.',
        ),
    ),
    array(
        '@type' => 'Question',
        'name' => 'Как получить консультацию?',
        'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => 'Свяжитесь с командой по телефону или в Telegram.',
        ),
    ),
);
$howto_steps = array(
    array('@type' => 'HowToStep', 'name' => 'Постановка задачи', 'text' => 'Разбираемся в ситуации, уточняем объект защиты и предлагаем дальнейший план.'),
    array('@type' => 'HowToStep', 'name' => 'Подготовка документов', 'text' => 'Согласуем условия, готовим материалы и проверяем их перед подачей.'),
    array('@type' => 'HowToStep', 'name' => 'Сопровождение до результата', 'text' => 'Ведём дело, отслеживаем статус и помогаем пройти этапы рассмотрения.'),
);
?>
<script type="application/ld+json">
<?php
echo json_encode(
    array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faq,
    ),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
?>
</script>
<script type="application/ld+json">
<?php
echo json_encode(
    array(
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        'name' => 'Как мы работаем: сопровождение по интеллектуальной собственности',
        'description' => 'Этапы работы Лирейт от заявки до результата по товарным знакам, патентам и программам ЭВМ.',
        'step' => $howto_steps,
    ),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
?>
</script>
<script type="application/ld+json">
<?php
echo json_encode(
    array(
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => $lh_origin . '#webpage',
        'url' => $lh_origin,
        'name' => 'Патентное бюро Лирейт — регистрация и защита интеллектуальной собственности',
        'isPartOf' => array('@id' => $lh_origin . '#organization'),
    ),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
?>
</script>