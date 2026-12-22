<?php
/**
 * Данные главной: команда (reuse contacts), этапы процесса.
 */
$lh_contacts_candidates = array(
    __DIR__ . '/../../../template/page/kontaktyi/lireate-contacts-data.php',
    __DIR__ . '/../kontaktyi/lireate-contacts-data.php',
);
foreach ($lh_contacts_candidates as $lh_contacts_data) {
    if ($lh_contacts_data !== '' && is_file($lh_contacts_data)) {
        require_once $lh_contacts_data;
        break;
    }
}

if (!function_exists('lireate_home_team_group')) {
function lireate_home_team_group($role)
{
    $role_l = mb_strtolower((string) $role, 'UTF-8');
    if (strpos($role_l, 'партн') !== false || strpos($role_l, 'управляющ') !== false) {
        return 'management';
    }
    if (strpos($role_l, 'патент') !== false) {
        return 'patent';
    }
    if (strpos($role_l, 'регистрац') !== false || strpos($role_l, 'делопроизвод') !== false) {
        return 'registration';
    }
    return 'registration';
}
}

if (!function_exists('lireate_home_team_tag')) {
function lireate_home_team_tag($group)
{
    if ($group === 'management') {
        return 'руководство';
    }
    if ($group === 'patent') {
        return 'патенты';
    }
    return 'регистрация';
}
}

if (!function_exists('lireate_home_team_members')) {
function lireate_home_team_members()
{
    if (!function_exists('lireate_contacts_team_members')) {
        return array();
    }
    $rows = lireate_contacts_team_members();
    $out = array();
    $lx_web_base = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : ''; // pragma: allowlist secret
    foreach ($rows as $member) {
        $group = lireate_home_team_group(isset($member['role']) ? $member['role'] : '');
        $photo = isset($member['photo']) ? (string) $member['photo'] : '';
        if ($photo !== '' && preg_match('/\.jpg$/i', $photo) && !defined('LIREATE_PREVIEW_LIVE_ORIGIN')) {
            $webp = preg_replace('/\.jpg$/i', '.webp', $photo);
            $candidate = $lx_web_base !== '' ? $lx_web_base . $webp : '';
            if ($candidate !== '' && is_file($candidate)) {
                $photo = $webp;
            }
        }
        if ($photo !== '' && function_exists('lireate_preview_live_url')) {
            $photo = lireate_preview_live_url($photo);
        }
        $photo_w = 350;
        $photo_h = 525;
        if ($photo !== '' && $lx_web_base !== '' && is_file($lx_web_base . preg_replace('#\\?.*$#', '', $photo))) {
            $local = $lx_web_base . preg_replace('#\\?.*$#', '', $photo);
            $size = @getimagesize($local);
            if ($size && !empty($size[0]) && !empty($size[1])) {
                $photo_w = (int) $size[0];
                $photo_h = (int) $size[1];
            }
        }
        $out[] = array(
            'name' => isset($member['name']) ? $member['name'] : '',
            'role' => isset($member['role']) ? $member['role'] : '',
            'photo' => $photo,
            'photo_width' => $photo_w,
            'photo_height' => $photo_h,
            'group' => $group,
            'tag' => lireate_home_team_tag($group),
        );
    }
    return $out;
}
}

if (!function_exists('lireate_home_process_stages')) {
function lireate_home_process_stages()
{
  return array(
    array(
      'title' => 'Постановка задачи',
      'intro' => 'Начинаем с понимания вашей ситуации — чтобы выбрать подходящий способ защиты интеллектуальной собственности.',
      'tasks' => array(
        'Выясняем, что именно нужно защитить: бренд, разработку, программу или права по договору.',
        'Уточняем цели, сроки, текущие документы и вопросы клиента.',
        'Объясняем возможные пути работы и следующий шаг.',
      ),
      'result' => 'Понятный план действий',
      'resultText' => 'Вы понимаете, какие действия предстоят, какие данные понадобятся и с чего начинается работа.',
      'action' => 'Обсудить задачу',
      'url' => LIREATE_HOME_TELEGRAM_URL,
    ),
    array(
      'title' => 'Подготовка документов',
      'intro' => 'После согласования условий специалисты подготавливают документы применительно к выбранному виду защиты.',
      'tasks' => array(
        'Согласуем состав работ и исходные материалы, которые потребуются от клиента.',
        'Проверяем информацию, готовим необходимые заявления, описания и иные документы.',
        'Согласуем подготовленные материалы с вами перед подачей.',
      ),
      'result' => 'Согласованный комплект материалов',
      'resultText' => 'Вы видите, какие документы подготовлены, что согласовано и к какому этапу переходим дальше.',
      'action' => 'Услуги Лирейт',
      'url' => '/uslugi',
    ),
    array(
      'title' => 'Сопровождение до результата',
      'intro' => 'Не оставляем клиента один на один с процедурой: сопровождаем работу после подачи документов.',
      'tasks' => array(
        'Передаём документы в компетентное ведомство в рамках согласованной услуги.',
        'Контролируем движение заявки и при необходимости готовим ответы на запросы экспертизы.',
        'Сообщаем о ходе рассмотрения, итоговом решении и дальнейших действиях.',
      ),
      'result' => 'Прозрачный статус и итоговые документы',
      'resultText' => 'Вы получаете информацию о результате процедуры и материалы, предусмотренные согласованным объёмом работы.',
      'action' => 'Посмотреть портфолио',
      'url' => '/portfolio',
    ),
  );
}
}

if (!function_exists('lireate_home_hero_expert_portrait')) {
function lireate_home_hero_expert_portrait()
{
    $jpg_rel = '/template/images/home/gabdrakhmanova-elvira-2026-11.jpg';
    $webp_rel = '/template/images/home/gabdrakhmanova-elvira-2026-11.webp';
    $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : '';
    $has_jpg = $doc !== '' && is_file($doc . $jpg_rel);
    $has_webp = $doc !== '' && is_file($doc . $webp_rel);
    $jpg = $jpg_rel;
    $webp = '';
    if ($has_webp) {
        $webp = $webp_rel;
    }
    if (!$has_jpg && function_exists('lireate_preview_live_url')) {
        $jpg = lireate_preview_live_url($jpg);
        if ($webp !== '' && ! $has_webp) {
            $webp = lireate_preview_live_url($webp);
        }
    }
    return array(
        'jpg' => $jpg,
        'webp' => $webp,
        'alt' => 'Габдрахманова Эльвира — Лирейт',
        'width' => 683,
        'height' => 1024,
    );
}
}