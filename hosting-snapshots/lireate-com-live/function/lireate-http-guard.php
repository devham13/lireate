<?php
/**
 * Block direct HTTP access to include-only / maintenance PHP (nginx may still serve static JSON — move secrets out of docroot).
 */
if (!function_exists('lireateDenyDirectHttp')) {
    function lireateDenyDirectHttp() {
        if (PHP_SAPI === 'cli') {
            return;
        }
        $script = isset($_SERVER['SCRIPT_FILENAME']) ? $_SERVER['SCRIPT_FILENAME'] : '';
        if ($script === '' || !is_file($script)) {
            return;
        }
        if (realpath($script) !== realpath(__FILE__)) {
            return;
        }
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        exit;
    }

    function lireateDenyUnlessIncluded($callerFile) {
        if (PHP_SAPI === 'cli') {
            return;
        }
        $main = isset($_SERVER['SCRIPT_FILENAME']) ? $_SERVER['SCRIPT_FILENAME'] : '';
        if ($main !== '' && realpath($main) === realpath($callerFile)) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            exit;
        }
    }
}
