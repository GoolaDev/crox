<?php declare(strict_types=1);

//define('CROXTESTOUTPUT','email@address.com' or 'path_to_file/file.txt'); // Where to log? logtype==1/email; logtype==3/file; default logtype==4/console; logtype==5/Web . See https://www.php.net/manual/en/function.error-log.php

define('LOGTYPE', 4); // Where to output test results. Values are 3 (for file), 4 (console/JSON API), 5 (web / when running it on web server). 
                     // IF you are testing json api use 4, even though you want web option. 
const DEFAULT_PASS = 'cr0Xed'; // Check out the readme about this one. Better to leave it alone.
const WEB_ROOT = 'htdocs';
const EXEC_ENV_LOCATION = 'LOCAL';// Where ara you testing, on local computer or remote server. Values use are 'REMOTE' / 'LOCAL';

/* ### config.php and testlog paths and files ### */
const LOCAL_CONFIG = __DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.WEB_ROOT.DIRECTORY_SEPARATOR.'config.php';
const REMOTE_CONFIG =  __DIR__.DIRECTORY_SEPARATOR.'config.php';
const LOCAL_CROXTESTOUTPUT = __DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.WEB_ROOT.DIRECTORY_SEPARATOR.'logs'.DIRECTORY_SEPARATOR.'testlog.txt';
const REMOTE_CROXTESTOUTPUT = __DIR__.DIRECTORY_SEPARATOR.'logs'.DIRECTORY_SEPARATOR.'testlog.txt';
/* #################################### */


if ( EXEC_ENV_LOCATION === 'LOCAL')
{
    define('CONFIG', LOCAL_CONFIG); 
    define('CROXTESTOUTPUT', LOCAL_CROXTESTOUTPUT);

}
else // 'REMOTE'
{
    define('CONFIG', REMOTE_CONFIG);
    define('CROXTESTOUTPUT', REMOTE_CROXTESTOUTPUT);
}

if (is_file(CONFIG))
{
    require_once (CONFIG);
}
else            
{ 
    echo "Configuration file is missing.".PHP_EOL; die; 
}            
require_once('croxUnitTest.php'); // UnitTest eval function
croxTest::WebLogStart();

/*
################################################
Function croxTestExpected(mixed $expectedValue, callable $callback, array $args = [], int $logtype=4, $dieOnFailedTest = false). 

Examples of a unit test of a arbitrary function that returns value using
croxTest::croxTestExpected(mixed $expectedValue, callable $callback, array $args, int $logtype=4, $dieOnFailedTest = false):bool.

Use cases for croxTestExpected:
(1) Ordinary function: "function calcMe(int $a, int $b):int { return ($a-$b)*($a+$b);}":

require_once('php_file_with_calcMe_function_in_it.php');
croxTest::croxTestExpected(callback: calcMe(...), args: [21,14], expectedValue:12, logtype:4, dieOnFailedTest:false); // [21,14] are calcMe's arguments

(2) Static class member function: "function isStringAllowed(string $str): bool":
require_once('php_file_with_isStringAllowed_function_in_it.php');
croxTest::croxTestExpected(callback: UtilityFunctions::isStringAllowed(...), args:["asdasddddds1223"], expectedValue:true, logtype:4, dieOnFailedTest:false);

(3) Memeber function 'getOrgUrl' that belongs to 'aliasOps' object:
croxTest::croxTestExpected(callback: $aliasOps->addAlias(...), args:['12345','pass'], expectedValue:201, logtype:LOGTYPE);

################################################
*/

/*** DbLogic class ***/


// ....

/***  RequestInfo class ***/


// ...

/***  Responses class ***/


// Responses::code303('http://crox.me');
// Responses::code1200(ResponseTypes::Json,'XXtitle','CCCmessage');




/*** UtilityFunctions class***/
//croxTest::croxTestExpected(callback:UtilityFunctions::isAliasAllowed(...), args:[''], expectedValue:true, logtype:LOGTYPE);
//croxTest::croxTestExpected(callback:UtilityFunctions::isStringAllowed(...), args:["asdas;:ddddds1223",'/^[A-Za-z0-9_.-]+$/'], expectedValue:false, logtype:LOGTYPE, dieOnFailedTest:false);
//croxTest::croxTestExpected(callback: UtilityFunctions::isStringAllowed(...), args:["@@@",'/^[A-Za-z0-9_.-]+$/'], expectedValue:false, logtype:LOGTYPE, dieOnFailedTest:false);



/*** AliasOps class***/

/* $aliasOps = new AliasOpsMariaDB();
croxTest::croxTestExpected(callback: $aliasOps->addAlias(...), args:['12345','pass','Y3JveC5tZQ=='], expectedValue:201, logtype:LOGTYPE);
croxTest::croxTestExpected(callback: $aliasOps->deleteAlias(...), args:['12345', 'pass' ], expectedValue:204, logtype:LOGTYPE, dieOnFailedTest:false);
croxTest::croxTestExpected(callback: $aliasOps->deleteAlias(...), args:['12345', 'pass1' ], expectedValue:403, logtype:LOGTYPE, dieOnFailedTest:false);
croxTest::croxTestExpected(callback: $aliasOps->getOrgUrl(...), args:['12345'], expectedValue:[403,''], logtype:LOGTYPE, dieOnFailedTest:false);
croxTest::croxTestExpected(callback: $aliasOps->addAlias(...), args:['12345','pass','Y3JveC5tZQ=='], expectedValue:201, logtype:LOGTYPE);
croxTest::croxTestExpected(callback: $aliasOps->getOrgUrl(...), args:['12345'], expectedValue:[200,'Y3JveC5tZQ=='], logtype:LOGTYPE, dieOnFailedTest:false);
croxTest::croxTestExpected(callback: $aliasOps->getOrgUrl(...), args:['12345'], expectedValue:[200,'Y3JveC5tZQ=='], logtype:LOGTYPE, dieOnFailedTest:false);
croxTest::croxTestExpected(callback: $aliasOps->getHitCount(...), args:['12345'], expectedValue:[200, '2'], logtype:LOGTYPE, dieOnFailedTest:false);
 */
croxTest::WebLogEnd();
?>
