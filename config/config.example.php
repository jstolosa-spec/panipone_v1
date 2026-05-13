<?php
/**
 * PanipOne configuration template.
 * Copy this file to config/config.php and edit the values for your environment.
 * config/config.php is ignored by git so credentials never get committed.
 */

return [
    'app' => [
        'name'        => 'PanipOne',
        'env'         => 'production', // 'production' or 'development'
        'debug'       => false,
        'base_path'   => '',           // e.g. '/panipone' if served from a subdirectory
        'timezone'    => 'Asia/Manila',
        'session_name'=> 'panipone_sess',
    ],

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'panipone',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],

    // Optional Gemini API key. Leave blank to disable the AI assistant.
    'gemini' => [
        'api_key' => '',
        'model'   => 'gemini-2.0-flash',
    ],
];
