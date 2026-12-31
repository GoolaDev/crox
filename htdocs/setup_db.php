<?php declare(strict_types=1);

const CONFIG = __DIR__.DIRECTORY_SEPARATOR.'config.php';
if (is_file(CONFIG))
{
    require_once (CONFIG);
}
else            
{ 
    echo "Configuration file is missing."; die; 
}            

setupDB(DBMS);

/*
#### definitions ####
*/

function setupDB(string $dbname = DBMS)
{
    
    $dbSetupInfoObj = new (dbSetups[$dbname]['setupInfoClass']);
    try
    {
        echo "<!DOCTYPE html><html lang=\"en\"><head><meta charset=\"UTF-8\"></head><body>";
        echo "<p>Setting up ...</p>".PHP_EOL;
        echo "<p>Creating DB: ".DB_NAME." ...</p>".PHP_EOL;
        $dbSetupInfoDsn = dbSetups[$dbname]['setupDsn'];
        $pdoDbase = $dbSetupInfoObj->dbConnection->connect($dbSetupInfoDsn); //no db_name inside $dsn
        
        try 
        { 
            $pdoDbase->execQuery($dbSetupInfoObj::SQL_CREATEDATABASE); 
        } 
        
        catch (PDOException $e) 
        { 
            echo "<p>Error message: {$e->getMessage()}"."</p>".PHP_EOL; 
        }
        
        unset($dbSetupInfoDsn); $pdoDbase = null;
        echo "<p>Creating table(s) ...</p>".PHP_EOL;
        $dbDsn = dbSetups[$dbname]['dsn'];
        $pdoDbase = $dbSetupInfoObj->dbConnection->connect($dbDsn); // db_name inside $dsn
        $pdoDbase->execQuery($dbSetupInfoObj::SQL_CREATETABLE1);
        echo "<p>DB setup complete.</p>";
        echo "<p style='font-weight: bold;'>Now, MASKE SURE YOU DO THE FOLLOWING:</p>";
        echo "<p>ERASE ".__FILE__."</p>";
    }

    catch (\PDOException $e)
    {
        echo "<p>Connection to server failed.</br></br>Error message: {$e->getMessage()}"."</p>".PHP_EOL;
        foreach ($info = $e->errorInfo as $error) echo "<p>Addition error message: {$error}</p>".PHP_EOL;
    }
    echo "</body></html>";
    
}

/* #### Data base specific queries for setting up database and creating tables. All inside SetupInfo classes. #### */
abstract class DbSetupInfo { public PDOBaseConnectionWrapper $dbConnection; }

class MySQLSetupInfo extends DbSetupInfo
{
    
    public const string SQL_CREATEDATABASE = 'CREATE DATABASE '.DB_NAME.' CHARACTER SET utf8mb4 COLLATE '.MySQLConnection::collation.';';
    public const string SQL_CREATETABLE1 =
    'CREATE TABLE '.DB_TABLE_URLS.'
    (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        hit_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
        alias VARCHAR(20) NOT NULL UNIQUE,
        original_url TEXT NOT NULL,
        passwordhash VARCHAR('.PASSWORDHASHSIZE.') NOT NULL
    );';
    public function __construct() { $this->dbConnection = new MySQLConnection(); } 
  
}


class MariaDBSetupInfo extends DbSetupInfo
{
    
    public const string SQL_CREATEDATABASE = 'CREATE DATABASE '.DB_NAME.' CHARACTER SET utf8mb4 COLLATE '.MariaDBConnection::collation.';';
    public const string SQL_CREATETABLE1 = MySQLSetupInfo::SQL_CREATETABLE1;
    public function __construct() { $this->dbConnection = new MariaDBConnection(); } 

}


class PostgreSQLSetupInfo extends DbSetupInfo
{
    
    public const string SQL_CREATEDATABASE ='CREATE DATABASE '.DB_NAME.' ENCODING \'UTF8\' LOCALE_PROVIDER icu ICU_LOCALE \'und-u-ks-level3\' TEMPLATE template0;';
    public const string SQL_CREATETABLE1 = 
    'CREATE TABLE public.'.DB_TABLE_URLS.'
    (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    hit_count BIGINT NOT NULL DEFAULT 0 CHECK (hit_count >= 0),
    alias VARCHAR(20) NOT NULL UNIQUE,
    original_url TEXT NOT NULL,
    passwordhash VARCHAR('.PASSWORDHASHSIZE.') NOT NULL
    );';
    public function __construct() { $this->dbConnection = new PostgreSQLConnection(); }     

}

?>