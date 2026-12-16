<?php
/**
 * Роли из team-members.json по точному ФИО; список hero-слайдера из hero-team-slides.json.
 */

if (!function_exists('lireate_spory_team_role_for_name')) {
    function lireate_spory_team_role_for_name($name, $members)
    {
        if (!is_array($members)) {
            return '';
        }
        foreach ($members as $lx_member) {
            if (isset($lx_member['name']) && $lx_member['name'] === $name) {
                return isset($lx_member['role']) ? (string) $lx_member['role'] : '';
            }
        }
        return '';
    }
}

if (!function_exists('lireate_spory_load_hero_team_slides')) {
    function lireate_spory_load_hero_team_slides($service_dir)
    {
        $lx_manifest = $service_dir . '/data/hero-team-slides.json';
        $lx_team_file = $service_dir . '/data/team-members.json';
        if (!is_file($lx_manifest) || !is_file($lx_team_file)) {
            return array();
        }
        $lx_raw = file_get_contents($lx_manifest);
        $lx_team_raw = file_get_contents($lx_team_file);
        if ($lx_raw === false || $lx_team_raw === false) {
            return array();
        }
        $lx_data = json_decode($lx_raw, true);
        $lx_team_data = json_decode($lx_team_raw, true);
        if (!is_array($lx_data) || !isset($lx_data['hero_slides']) || !is_array($lx_data['hero_slides'])) {
            return array();
        }
        $lx_members = array();
        if (is_array($lx_team_data) && isset($lx_team_data['members']) && is_array($lx_team_data['members'])) {
            $lx_members = $lx_team_data['members'];
        }
        $lx_out = array();
        foreach ($lx_data['hero_slides'] as $lx_slide) {
            if (empty($lx_slide['name']) || empty($lx_slide['photo'])) {
                continue;
            }
            $lx_photo_rel = ltrim((string) $lx_slide['photo'], '/');
            $lx_photo_abs = realpath($service_dir . '/' . $lx_photo_rel);
            if ($lx_photo_abs === false || !is_file($lx_photo_abs)) {
                continue;
            }
            $lx_out[] = array(
                'name' => (string) $lx_slide['name'],
                'role' => lireate_spory_team_role_for_name($lx_slide['name'], $lx_members),
                'photo' => $lx_photo_rel,
                'img_width' => isset($lx_slide['img_width']) ? (int) $lx_slide['img_width'] : 453,
                'img_height' => isset($lx_slide['img_height']) ? (int) $lx_slide['img_height'] : 378,
                'media_modifier' => isset($lx_slide['media_modifier']) ? (string) $lx_slide['media_modifier'] : '',
            );
        }
        return $lx_out;
    }
}

if (!function_exists('lireate_spory_load_contact_strip_faces')) {
    function lireate_spory_load_contact_strip_faces($service_dir)
    {
        $lx_manifest = $service_dir . '/data/hero-team-slides.json';
        if (!is_file($lx_manifest)) {
            return array();
        }
        $lx_raw = file_get_contents($lx_manifest);
        if ($lx_raw === false) {
            return array();
        }
        $lx_data = json_decode($lx_raw, true);
        if (!is_array($lx_data) || !isset($lx_data['contact_strip_names']) || !is_array($lx_data['contact_strip_names'])) {
            return array();
        }
        $lx_slides = lireate_spory_load_hero_team_slides($service_dir);
        if (count($lx_slides) === 0) {
            return array();
        }
        $lx_by_name = array();
        foreach ($lx_slides as $lx_slide) {
            $lx_by_name[$lx_slide['name']] = $lx_slide;
        }
        $lx_faces = array();
        foreach ($lx_data['contact_strip_names'] as $lx_name) {
            if (!isset($lx_by_name[$lx_name])) {
                continue;
            }
            $lx_faces[] = $lx_by_name[$lx_name];
            if (count($lx_faces) >= 3) {
                break;
            }
        }
        return $lx_faces;
    }
}