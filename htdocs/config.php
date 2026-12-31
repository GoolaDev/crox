<?php declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

define ('HTTPHOST', (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== '') ? $_SERVER['HTTP_HOST'] : "crox.me");

const ROOTFOLDER = __DIR__.DIRECTORY_SEPARATOR;
const LIBFOLDER = ROOTFOLDER.'lib'.DIRECTORY_SEPARATOR;
/*
    Path to the log file with log file itself .
    Don't forget to create the logs folder and give it write permissions.
    Log rotation should be handled by the server itself or a cron job. 
    This is just a simple logging mechanism for debugging and monitoring purposes.
    To disable logging, just change true to false, below .
*/
const LOGS_FOLDER = 'logs';
const LOG_FILE = (false) ? ROOTFOLDER.LOGS_FOLDER.DIRECTORY_SEPARATOR.'croxlog.txt' : '';

const SITE_NAME = 'CROX.Me - Yet another Free URL Shortener';
const HTTP_S = 'https://'; // For TLS enabled sites put 'https://';
const SITE_URL = HTTP_S.HTTPHOST;

const DBMS = 'MariaDB'; // DBMS to use.  DMBS is one from the $dbSetups 
const DB_HOST = 'sql209.byethost15.com';
const DB_PORT = '3306';
const DB_NAME = 'hoster_crox_db';
const DB_USER = 'dbusername';
const DB_PASS = 'dbpassword';
const DB_TABLE_URLS = 'crox_dbt_urls';    // table:  urls and metrics 
const DBTIMEOUT = 5;

const B64ENCODEDURLSIZE = 3*1024; //URL: ~2,000 chars
const PASSWORDHASHSIZE = 64;

const dbSetups = [
    'MySQL' => [
                'setupInfoClass' => 'MySQLSetupInfo',
                'setupDsn' => 'mysql:host='.DB_HOST.';port='.DB_PORT.';charset=utf8mb4',
                'dsn' => 'mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',
                'dsn2' => 'mysql:unix_socket=/var/run/mysqld/mysqld.sock;dbname='.DB_NAME.';charset=utf8mb4'
               ],
    'MariaDB' => [
                  'setupInfoClass' => 'MariaDBSetupInfo',
                  'setupDsn' => 'mysql:host='.DB_HOST.';port='.DB_PORT.';charset=utf8mb4',
                  'dsn' => 'mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',                  
                  'dsn2' => 'mysql:unix_socket=/var/run/mysqld/mysqld.sock;dbname='.DB_NAME.';charset=utf8mb4'
                 ],
    'PostgreSQL' => [
                     'setupInfoClass' => 'PostgreSQLSetupInfo',
                     'setupDsn' => 'pgsql:host='.DB_HOST.';port='.DB_PORT,
                     'dsn' => 'pgsql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME
                    ]
];


if (!defined('EXEC_ENV_LOCATION')) // Are we testing ?
{
    set_exception_handler('globalExceptionHandler');
    set_error_handler('globalErrorHandler');
}
loadDependencies();

function loadDependencies(string $path = LIBFOLDER)
{
   
    if (is_dir($path)) 
    {
        $files = 
        [
                'DbLogic.php',
                'AliasOps.php',
                'RequestInfo.php',
                'Responses.php',
                'UtilityFunctions.php',
                'CroxRouter.php'
        ];
        
        foreach ($files as $file) 
        {
            $file = $path.$file;
            if (is_file($file)) 
            {
                require_once ($file);
            }
            else
            {
                echo "File [$file] does not exist.";
                die(1);    
            }
        }
    } 
    else 
    {
        echo "The directory [$path] does not exist.";
        die(1);
    }

}

function globalExceptionHandler(Throwable $e)
{
    
    UtilityFunctions::logExceptionToFile($e, $e->getFile());
    Responses::code500(ResponseTypes::Long);

}

function globalErrorHandler(int $errno, string $errstr, string $errfile, int $errline)
{
    
    UtilityFunctions::logExceptionToFile($errstr, $errfile.'.# Line number: '.((string) $errline));
    Responses::code500(ResponseTypes::Long);

}

?>