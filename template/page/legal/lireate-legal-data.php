<?php
/**
 * UI-метаданные юридических страниц. Текст документа — макет (см. lireate-legal-maket-content.php); БД CMS — fallback.
 */
require_once __DIR__ . '/lireate-legal-config.php';

if (!function_exists('lireate_legal_supported_slugs')) {
function lireate_legal_supported_slugs()
{
    return array(
        LIREATE_LEGAL_POLICY_SLUG,
        LIREATE_LEGAL_CONSENT_SLUG,
    );
}
}

if (!function_exists('lireate_legal_is_supported_slug')) {
function lireate_legal_is_supported_slug($slug)
{
    return in_array((string) $slug, lireate_legal_supported_slugs(), true);
}
}

if (!function_exists('lireate_legal_page_ui')) {
function lireate_legal_page_ui($slug)
{
    $slug = (string) $slug;
    if ($slug === LIREATE_LEGAL_CONSENT_SLUG) {
        return array(
            'slug' => $slug,
            'eyebrow' => 'Документы Лирейт',
            'title' => 'Согласие на обработку персональных данных',
            'lead' => 'Условия обработки данных, которые пользователь предоставляет при обращении через сайт.',
            'crumb' => 'Согласие на обработку данных',
            'tab_label' => 'Согласие на обработку данных',
            'hero_aside_title' => 'Перед обращением',
            'hero_aside_text' => 'Текст согласия опубликован на отдельной странице. Переключитесь по ссылке, если вам нужна политика конфиденциальности.',
        );
    }
    return array(
        'slug' => LIREATE_LEGAL_POLICY_SLUG,
        'eyebrow' => 'Документы Лирейт',
        'title' => 'Политика конфиденциальности',
        'lead' => 'Как устроена работа с персональными данными и куда обратиться, если у вас возникли вопросы.',
        'crumb' => 'Политика конфиденциальности',
        'tab_label' => 'Политика конфиденциальности',
        'hero_aside_title' => 'Открыто и понятно',
        'hero_aside_text' => 'Основные положения собраны в одном документе. Используйте содержание, чтобы быстро найти нужный раздел.',
    );
}
}