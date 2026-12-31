<?php declare(strict_types=1);

interface iAliasOPS
{ 
    // When implemented using database, these func are PDO-SQL queries and in general, are engine specific.
    // insert new row entry table
    public function addAlias(string $alias, string $password, string $orgUrlB64): int;// 201 (Alias Created) | 413 (Password hash size limit breached) 409 (That alias is already in use.)| 500 (Password hashing failed) |  5000 (Something went wrong. Try again.)
    //Delete Alias
    public function deleteAlias(string $alias, string $password): int; // returns 204 (alias deleted) | 401 ('Wrong password') | 403 (Alias not found) | 500
    //  convert short url to long url
    public function getOrgUrl(string $alias): array; // [200, base64 encoded url] | returns: [403,''] (Alias not found) | [500,'']  
    // get number of times an Alias Url has been opened
    public function getHitCount(string $alias): array; // returns:  [403,''] (Alias not found) | [200,$hitCount] | [500,'']
   
}
/* 
#################################
    SANITIZE ALL INPUT BEFORE USE
#################################
*/
   abstract class AliasOps implements iAliasOPS {}

abstract class AliasOpsDBase extends AliasOps
{
    protected PDO_DBase $pdoBase;
    public function getPdoBase():PDO_DBase { return $this->pdoBase; }
}


trait iAliasDBOpsTrait
{
    
    public function addAlias(string $alias, string $password, string $orgUrlB64): int // 413 (Password hash size limit breached) 409 (That alias is already in use.)| 201 (Alias Created) | 500 |  5000 (Something went wrong. Try again.)
    {   
        
        $passwordhash = password_hash($password, PASSWORD_BCRYPT); // PASSWORD_BCRYPT (60 chars) < varchar(128)
        if ($passwordhash === false)
        { 
            UtilityFunctions::logExceptionToFile('Password hashing failed.', __FILE__, __METHOD__);
            return 500;
        }
        if (strlen($passwordhash) > PASSWORDHASHSIZE) 
        { 
            UtilityFunctions::logExceptionToFile('Password hash size limit breached. strlen($passwordhash) > '.PASSWORDHASHSIZE, __FILE__, __METHOD__);
            return 413;
        }
        try 
        { 
            $addAliasSelectSQL = "SELECT 1 FROM ".DB_TABLE_URLS." WHERE alias = :alias LIMIT 1";
            $selectArgs = array( [':alias', $alias, \PDO::PARAM_STR] ); // $args = [ [placeholder1,value1,type1], [placeholder2,value2,type2], ... ]
            $stmt = $this->pdoBase->execQuery($addAliasSelectSQL, $selectArgs);
            if ($stmt->fetchColumn() !== false) { return 409; } // "Alias is already taken."
            $addAliasInsertSQL = "INSERT INTO ".DB_TABLE_URLS." (alias, original_url, passwordhash) VALUES (:alias, :orgurl, :passwordhash)";
            $insertArgs = array( [':alias', $alias, \PDO::PARAM_STR], [':orgurl', $orgUrlB64, \PDO::PARAM_STR], [':passwordhash', $passwordhash, \PDO::PARAM_STR] );
            $stmt = $this->pdoBase->execQuery($addAliasInsertSQL, $insertArgs); 
            $lastInsertId = $this->pdoBase->getPdoConnection()->lastInsertId();
            if ($lastInsertId > 0) return 201; // Created
            throw new \RuntimeException('Error: Something went wrong. Try again.');
        }
        
        catch (\PDOException $e)
        { 
            UtilityFunctions::logExceptionToFile($e, __FILE__, __METHOD__);
            return 500; // internal server error
        } 
        
        catch (\RuntimeException $e)
        {
            UtilityFunctions::logExceptionToFile($e, __FILE__, __METHOD__);
            return 5000; // Something went wrong. Try again.
        }
    }

    public function deleteAlias(string $alias, string $password): int // returns 204 (alias deleted) | 401 ('Wrong password') | 403 (Alias not found) | 500
    {
        
        try
        {
            $passhashCheckSQL = "SELECT passwordhash FROM ".DB_TABLE_URLS." WHERE alias = :alias";
            $selectArgs = array( [':alias', $alias, \PDO::PARAM_STR] );
            $stmt = $this->pdoBase->execQuery($passhashCheckSQL, $selectArgs);
            $result = $stmt->fetchColumn();
            if ($result === false) { return 403; } 
            $passwordhash = $result;
            if (password_verify($password, $passwordhash)) 
            {
                $deleteAliasSQL = "DELETE FROM ".DB_TABLE_URLS." WHERE alias = :alias AND passwordhash = :passwordhash";
                $deleteArgs = array( [':alias', $alias, \PDO::PARAM_STR], [':passwordhash', $passwordhash, \PDO::PARAM_STR] ); // $args = [ [placeholder1,value1,type1], [placeholder2,value2,type2], ... ]
                $stmt = $this->pdoBase->execQuery($deleteAliasSQL, $deleteArgs);
                if ($stmt->rowCount() > 0) 
                { 
                    return 204;  // alias deleted
                } 
                else 
                { 
                    return 403;  // alias not found/maybe Race
                }
            }
            return 401; // 'Wrong password'
        }
        
        catch (\PDOException $e)
        { 
            UtilityFunctions::logExceptionToFile($e, __FILE__, __METHOD__);
            return 500; // internal server error
        } 
        //return 5000;
    }

    public function getOrgUrl(string $alias): array // [200, base64 encoded url] | returns: [403,''] (Alias not found) | [500,'']
    {
        
        try
        {
            $getOrgUrlSelectSQL = "SELECT original_url FROM ".DB_TABLE_URLS." WHERE alias = :alias LIMIT 1";
            $selectArgs = array( [':alias', $alias, \PDO::PARAM_STR] ); //$args = [ [placeholder1,value1,type1], [placeholder2,value2,type2], ... ]
            $stmt = $this->pdoBase->execQuery($getOrgUrlSelectSQL, $selectArgs);
            $result = $stmt->fetchColumn();
            if ($result === false) { return [403, '']; } // 403 Alias not found
             // ++hit_count;
            $getOrgUrlUpdateIncHitCountSQL = "UPDATE ".DB_TABLE_URLS." SET hit_count = hit_count + 1 WHERE alias = :alias";
            $updateArgs = array( [':alias', $alias, \PDO::PARAM_STR] ); 
            $stmt = $this->pdoBase->execQuery($getOrgUrlUpdateIncHitCountSQL, $updateArgs);
            return [200, $result]; // return [200, should be base64 encoded url]
        }
        
        catch (\PDOException $e)
        { 
            UtilityFunctions::logExceptionToFile($e, __FILE__, __METHOD__);
            return [500, '']; // PDO hick up. 
        }
        
        //return 5000; 

    }
       
    public function getHitCount(string $alias): array // returns:  [403,''] (Alias not found) | [200,$hitCount] | [500,'']
    { 
        
        try
        {
            $getHitCountSelectSQL = "SELECT hit_count FROM ".DB_TABLE_URLS." WHERE alias = :alias LIMIT 1";
            $selectArgs = array( [':alias', $alias, \PDO::PARAM_STR] ); //$args = [ [placeholder1,value1,type1], [placeholder2,value2,type2], ... ]
            $stmt = $this->pdoBase->execQuery($getHitCountSelectSQL , $selectArgs);
            $hitCount = $stmt->fetchColumn();
            if ($hitCount === false) { return [403, '']; } // Alias not found
            return [200, $hitCount]; //string
        }
        
        catch (\PDOException $e)
        { 
            UtilityFunctions::logExceptionToFile($e, __FILE__, __METHOD__);
            return [500, ''];  
        }
        //return 5000; 
    }

} 


class AliasOpsMariaDB extends AliasOpsDBase
{
    
    use iAliasDBOpsTrait; 
    public function __construct()
    {
        $this->pdoBase = MariaDBConnection::connect();  // '' defaults to $dsn from $dbSetups.
    }
   
}


class AliasOpsMySQL extends AliasOpsDBase 
{
    
    use iAliasDBOpsTrait;
    public function __construct()
    {
        $this->pdoBase = MySQLConnection::connect();
    } 
    
}


class AliasOpsPostgreSQL extends AliasOpsDBase
{
    
    use iAliasDBOpsTrait;
    public function __construct()
    {
        $this->pdoBase = PostgreSQLConnection::connect();
    }

}
?>