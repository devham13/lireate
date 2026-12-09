<?php
require_once dirname(dirname(__DIR__)) . '/bootstrap.php';
ob_start();
include LIREATE_COM_HOME . '/pages/main/portfolio2.php';
$html = ob_get_clean();
$map = array(
    'Посмотреть все регионы' => 'View all regions',
    '>Портфолио<' => '>Portfolio<',
    'Небольшие населенные пункты' => 'Smaller localities',
    'Регистрация товарного знака' => 'Trademark registration',
    ' месяцев' => ' months',
    'месяцев' => 'months',
    'Другие населенные пункты' => 'Other localities',
    'Свидетельство:' => 'Certificate:',
    'Срок регистрации:' => 'Registration time:',
    'Дата поступления заявки:' => 'Application filed:',
    'Решение о регистрации:' => 'Registration decision:',
    'Адрес:' => 'Address:',
    'Деятельность:' => 'Business activity:',
    'Ознакомиться со стадией регистрацией Вы можете на официальном сайте ФИПС перейдя по ссылке' => 'Track registration status on the official Rospatent (FIPS) website:',
);
echo str_replace(array_keys($map), array_values($map), $html);
