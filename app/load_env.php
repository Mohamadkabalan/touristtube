<?php
/*
 * Loads KEY=VALUE pairs from the project's .env file into the environment, so getenv() works for
 * the Symfony app, the console and the legacy web/social pages alike. Variables already set by the
 * web server or the shell win over the file. .env is git-ignored; copy .env.example to create it.
 */
if (!function_exists('tt_load_env')) {
    function tt_load_env($file)
    {
        if (!is_readable($file)) {
            return;
        }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            list($key, $value) = array_map('trim', explode('=', $line, 2));
            $value = trim($value, "\"'");
            if (getenv($key) === false) {
                putenv($key . '=' . $value);
            }
        }
    }

    tt_load_env(dirname(__DIR__) . '/.env');
}
