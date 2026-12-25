
<?php

$dbname     = '';
$usernamedb = '';
$passworddb = '';
$dbhost     = '';

$dbport = 3306;

$connect = null;
$pdo     = null;
$dsn     = '';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
];

if ($dbname !== '' && $usernamedb !== '' && $dbhost !== '') {

    if (function_exists('mysqli_report')) {
        @mysqli_report(MYSQLI_REPORT_OFF);
    }

    try {
        $connect = @mysqli_connect(
            $dbhost,
            $usernamedb,
            $passworddb,
            $dbname,
            $dbport
        );

        if ($connect instanceof mysqli) {
            @mysqli_set_charset($connect, 'utf8mb4');
        } else {
            $connect = null;
        }
    } catch (Throwable $e) {
        $connect = null;
        error_log('MySQLi connection failed: ' . $e->getMessage());
    }

    $dsn = "mysql:host={$dbhost};port={$dbport};dbname={$dbname};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $usernamedb, $passworddb, $options);
    } catch (PDOException $e) {
        $pdo = null;
        error_log('PDO connection failed: ' . $e->getMessage());
    }
}
    
$APIKEY                     = '';
$adminnumber                = '';
$domainhosts                = '';
$usernamebot                = '';
$telegramCurlTimeout        = 10;
$telegramStrictIpValidation = true;
$domainhosts                = rtrim(preg_replace('#^https?://#', '', $domainhosts), '/');

if (!defined('APP_ORIGIN') && $domainhosts !== '') {
    define('APP_ORIGIN', 'https://' . $domainhosts);
}

$GLOBALS['dbname']                     = $dbname;
$GLOBALS['usernamedb']                 = $usernamedb;
$GLOBALS['passworddb']                 = $passworddb;
$GLOBALS['dbhost']                     = $dbhost;
$GLOBALS['redis_host']                 = $redis_host;
$GLOBALS['redis_port']                 = $redis_port;
$GLOBALS['redis_password']             = $redis_password;
$GLOBALS['redis_database']             = $redis_database;
$GLOBALS['dsn']                        = $dsn;
$GLOBALS['options']                    = $options;
$GLOBALS['pdo']                        = $pdo;
$GLOBALS['connect']                    = $connect;
$GLOBALS['APIKEY']                     = $APIKEY;
$GLOBALS['adminnumber']                = $adminnumber;
$GLOBALS['domainhosts']                = $domainhosts;
$GLOBALS['usernamebot']                = $usernamebot;
$GLOBALS['telegramCurlTimeout']        = $telegramCurlTimeout;
$GLOBALS['telegramStrictIpValidation'] = $telegramStrictIpValidation;
