<?php
/**
 * Data loaders for /en/ only (preview JSON + production MySQL). PHP 5.6.
 */
if (!defined('LIREATE_COM_HOME')) {
    return;
}

function lcom_en_preview_data_dir()
{
    if (getenv('LIREATE_COM_PREVIEW') !== '1') {
        return '';
    }
    return dirname(dirname(dirname(dirname(__FILE__)))) . '/lireate-com/preview/data';
}

function lcom_en_load_review_rows()
{
    $rows = array();
    if (function_exists('connectDBOptional')) {
        $db = connectDBOptional();
        if ($db) {
            $result = $db->query('SELECT * FROM rewievs');
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
            }
            $db->close();
            return $rows;
        }
    }
    $json = '';
    $previewDir = lcom_en_preview_data_dir();
    if ($previewDir !== '') {
        $json = $previewDir . '/reviews-export.json';
    }
    if ($json === '' || !is_file($json)) {
        $json = dirname(dirname(dirname(LIREATE_COM_HOME))) . '/lireate-com/data/reviews-export.json';
    }
    if (is_file($json)) {
        $decoded = json_decode(file_get_contents($json), true);
        if (is_array($decoded)) {
            $rows = $decoded;
        }
    }
    return $rows;
}

function lcom_en_load_trademark_rows()
{
    $rows = array();
    if (function_exists('connectDBOptional')) {
        $db = connectDBOptional();
        if ($db) {
            $result = $db->query('SELECT * FROM trademarks');
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
            }
            $db->close();
            return $rows;
        }
    }
    /* Preview parity with /: main-site portfolio2.php is unchanged and has no JSON fallback. */
    if (getenv('LIREATE_COM_PREVIEW') === '1' && getenv('LIREATE_EN_PREVIEW_PORTFOLIO_FIXTURE') !== '1') {
        return $rows;
    }
    $json = lcom_en_preview_data_dir() . '/trademarks-export.json';
    if (!is_file($json)) {
        return $rows;
    }
    $decoded = json_decode(file_get_contents($json), true);
    if (is_array($decoded)) {
        $rows = $decoded;
    }
    return $rows;
}

function lcom_en_build_trademark_array()
{
    $array = array();
    foreach (lcom_en_load_trademark_rows() as $row) {
        if (!is_array($row)) {
            continue;
        }
        if (!array_key_exists($row['region'], $array)) {
            $array[$row['region']] = array();
            $array[$row['region']][$row['city']] = array();
            $array[$row['region']][$row['city']][$row['name']] = array(
                'title' => $row['name'],
                'time' => $row['time'],
                'start_date' => $row['start_date'],
                'finish_date' => $row['finish_date'],
                'img' => $row['folder'],
                'img_exp' => $row['img_exp'],
                'adress' => $row['address'],
                'activity' => $row['kind'],
                'fips_link' => $row['fips_link'],
            );
        } elseif (!array_key_exists($row['city'], $array[$row['region']])) {
            $array[$row['region']][$row['city']] = array();
            $array[$row['region']][$row['city']][$row['name']] = array(
                'title' => $row['name'],
                'time' => $row['time'],
                'start_date' => $row['start_date'],
                'finish_date' => $row['finish_date'],
                'img' => $row['folder'],
                'img_exp' => $row['img_exp'],
                'adress' => $row['address'],
                'activity' => $row['kind'],
                'fips_link' => $row['fips_link'],
            );
        } else {
            $array[$row['region']][$row['city']][$row['name']] = array(
                'title' => $row['name'],
                'time' => $row['time'],
                'start_date' => $row['start_date'],
                'finish_date' => $row['finish_date'],
                'img' => $row['folder'],
                'img_exp' => $row['img_exp'],
                'adress' => $row['address'],
                'activity' => $row['kind'],
                'fips_link' => $row['fips_link'],
            );
        }
    }
    return $array;
}