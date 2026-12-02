<?php
/**
 * Превью-раскладки reg-blocks: ?regv=a|b| legacy; v7: ?regv=c|d|e (canonical/SEO без изменений).
 */
if (!isset($lx_reg_layout_v)) {
    $lx_reg_layout_v = 'a';
    if (isset($_GET['regv'])) {
        $lx_reg_v_raw = strtolower((string) $_GET['regv']);
        if ($lx_reg_v_raw === 'a' || $lx_reg_v_raw === 'b' || $lx_reg_v_raw === 'c' || $lx_reg_v_raw === 'd' || $lx_reg_v_raw === 'e') {
            $lx_reg_layout_v = $lx_reg_v_raw;
        }
    }
}

$lx_reg_v6_preview = false;
if (isset($_SERVER['HTTP_HOST'])) {
    $lx_reg_v6_host = (string) $_SERVER['HTTP_HOST'];
    if (strpos($lx_reg_v6_host, '127.0.0.1') !== false || strpos($lx_reg_v6_host, 'localhost') !== false) {
        $lx_reg_v6_preview = true;
    }
}
if (isset($_GET['regv'])) {
    $lx_reg_v6_preview = true;
}

$lx_reg_v6_team = array();
$lx_team_manifest = __DIR__ . '/../data/team-members.json';
if (is_file($lx_team_manifest)) {
    $lx_team_raw = file_get_contents($lx_team_manifest);
    if ($lx_team_raw !== false) {
        $lx_team_data = json_decode($lx_team_raw, true);
        if (is_array($lx_team_data) && !empty($lx_team_data['members'])) {
            foreach ($lx_team_data['members'] as $lx_m) {
                if (empty($lx_m['photo']) || empty($lx_m['name'])) {
                    continue;
                }
                $lx_photo_abs = realpath(__DIR__ . '/../' . ltrim((string) $lx_m['photo'], '/'));
                if ($lx_photo_abs === false || !is_file($lx_photo_abs)) {
                    continue;
                }
                $lx_key = '';
                if (strpos($lx_m['photo'], 'person-1.jpg') !== false) {
                    $lx_key = 'elvira';
                } elseif (strpos($lx_m['photo'], 'person-17.jpg') !== false) {
                    $lx_key = 'anna';
                } elseif (strpos($lx_m['photo'], 'person-9.jpg') !== false) {
                    $lx_key = 'alyona';
                } elseif (strpos($lx_m['photo'], 'person-11.jpg') !== false) {
                    $lx_key = 'yury';
                }
                if ($lx_key !== '') {
                    $lx_reg_v6_team[$lx_key] = array(
                        'name' => (string) $lx_m['name'],
                        'role' => isset($lx_m['role']) ? (string) $lx_m['role'] : '',
                        'photo' => (string) $lx_m['photo'],
                    );
                }
            }
        }
    }
}

$lx_reg_v6_cases = array(
    'umnye' => array('src' => '/images/cases/vk-4187.webp', 'alt' => 'Кейс LIREATE: УМНЫЕ СКАЗКИ'),
    'svoya' => array('src' => '/images/cases/vk-4134.webp', 'alt' => 'Кейс LIREATE: Своя культура'),
    'yugry' => array('src' => '/images/cases/vk-4198.webp', 'alt' => 'Кейс LIREATE: регистрация знаков Югры'),
);

$lx_reg_v6_doc_visual = '/template/images/og/registraciya-tovarnogo-znaka-v1.jpg';

if (!function_exists('lx_reg_v6_href')) {
    function lx_reg_v6_href($rel)
    {
        global $lx_service_asset_dir;
        if (strpos($rel, 'assets/') === 0 && function_exists('lireate_service_asset_href')) {
            return htmlspecialchars(lireate_service_asset_href($rel, $lx_service_asset_dir), ENT_QUOTES, 'UTF-8');
        }
        return htmlspecialchars($rel, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('lx_reg_v6_render_figure')) {
    function lx_reg_v6_render_figure($member, $extra_class)
    {
        if (!is_array($member) || empty($member['photo'])) {
            return;
        }
        $cls = 'lx-reg-v6-fig ' . $extra_class;
        echo '<figure class="' . htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') . '">';
        echo '<div class="lx-reg-v6-fig-media">';
        echo '<img class="lx-reg-photo-person" src="' . lx_reg_v6_href($member['photo']) . '" alt="' . htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8') . '" loading="lazy" decoding="async" width="320" height="400">';
        echo '</div>';
        echo '<figcaption class="lx-reg-v6-fig-cap">';
        echo '<span class="lx-reg-v6-fig-name">' . htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8') . '</span>';
        if (!empty($member['role'])) {
            echo '<span class="lx-reg-v6-fig-role">' . htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8') . '</span>';
        }
        echo '</figcaption></figure>';
    }
}

if (!function_exists('lx_reg_v6_render_case_tile')) {
    function lx_reg_v6_render_case_tile($case, $extra_class)
    {
        if (!is_array($case) || empty($case['src'])) {
            return;
        }
        $cls = 'lx-reg-v6-case-tile ' . $extra_class;
        echo '<figure class="' . htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') . '">';
        echo '<img src="' . lx_reg_v6_href($case['src']) . '" alt="' . htmlspecialchars($case['alt'], ENT_QUOTES, 'UTF-8') . '" loading="lazy" decoding="async" width="640" height="360">';
        echo '</figure>';
    }
}