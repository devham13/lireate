<?php
/**
 * Paths outside the FTP docroot (~/lireate-private on reg.ru).
 * OAuth tokens must never be stored under www/lcom-snapshot.
 */
if (!defined('LIREATE_PRIVATE_PATH')) {
    define('LIREATE_PRIVATE_PATH', 1);

    function lireatePrivateDir() {
        static $dir = null;
        if ($dir !== null) {
            return $dir;
        }
        $dir = dirname(dirname(dirname(__DIR__))) . '/lireate-private'; // home/lireate-private (outside www)
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        return $dir;
    }

    /** Primary OAuth token file (outside webroot). */
    function lireateAmoOAuthTokensPath() {
        $env = getenv('LIREATE_AMO_TOKENS_FILE');
        if ($env !== false && $env !== '') {
            return $env;
        }
        return lireatePrivateDir() . '/amo-oauth-tokens.json';
    }

    /**
     * Legacy webroot path — read-only fallback for one migration deploy; never write here.
     */
    function lireateAmoOAuthTokensLegacyPath() {
        return __DIR__ . '/amoApi/amo/tokens.json';
    }

    function lireateAmoOAuthTokensReadablePath() {
        $primary = lireateAmoOAuthTokensPath();
        if (is_file($primary) && is_readable($primary)) {
            return $primary;
        }
        $legacy = lireateAmoOAuthTokensLegacyPath();
        if (is_file($legacy) && is_readable($legacy)) {
            return $legacy;
        }
        return $primary;
    }
}
