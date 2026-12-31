<?php declare(strict_types=1);
/*
    Original minimalistic PDO wrapper example taken from https://phpdelusions.net/pdo/common_mistakes#example
*/
global $dbSetups;

class PDO_DBase
{
    
    private ?\PDO $pdoConnection = null;
    
    public function __construct(string $dsn, string|null $username = null, string|null $password = null, array|null $options = null)
    {
        
        $default_options = 
        [
            \PDO::ATTR_EMULATE_PREPARES => false,
            \PDO::ATTR_TIMEOUT => DBTIMEOUT,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_CASE => \PDO::CASE_NATURAL,
            \PDO::ATTR_ORACLE_NULLS => \PDO::NULL_TO_STRING,
            \PDO::ATTR_STRINGIFY_FETCHES => true // Forces all values fetched to be treated as strings.
        ];
       
        $options = array_replace($default_options, $options ?? [] );
        $this->pdoConnection = new \PDO($dsn, $username, $password, $options);

    }
    
    public function __destruct() { $this->pdoConnection = null; }
    
    public function getPdoConnection() { return $this->pdoConnection; }
    
    /**
     * Executes an SQL query, optionally preparing and binding parameters.
     *
     * @param string $sql The SQL query string to execute.
     * @param array<int, array{0: string|int, 1: mixed, 2?: int}>|null $args 
     *        Optional array of parameters for prepared statements. 
     *        Formatted as an array of rows: [ [param, value, type], ... ]
     *        - Index 0: Parameter identifier (string name like ':id' or integer position).
     *        - Index 1: The value to bind.
     *        - Index 2: Optional PDO parameter type (e.g., \PDO::PARAM_INT). See: https://www.php.net/manual/en/pdo.constants.php#pdo.constants.param-bool
     *        Example: array( [':alias', 'supeman', \PDO::PARAM_STR] , [...], [...])
     * @return \PDOStatement|false Returns a PDOStatement on success, or false on failure.
     */
    public function execQuery(string $sql, ?array $args = NULL)
    {
       
        if (!$args)
        {
            return $this->pdoConnection->query($sql);
        }
        $stmt = $this->pdoConnection->prepare($sql);
        foreach ($args as $row)
        {
            $param = $row[0];
            $value = $row[1];
            $type = $row[2];
            $stmt->bindValue($param, $value, $type);
        }
        $stmt->execute();
        return $stmt; 

    }

}


abstract class PDOBaseConnectionWrapper
{
    abstract public static function connect(string $dsn):PDO_DBase;
}


class MariaDBConnection extends PDOBaseConnectionWrapper
{
    
    public const string collation = 'utf8mb4_uca1400_nopad_as_cs';
    public static function connect(string $dsn = dbSetups['MariaDB']['dsn']):PDO_DBase
    {
       
        $bufferedQueryAttr = defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')? \Pdo\Mysql::ATTR_USE_BUFFERED_QUERY : \PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;
        $collationAttr = defined('Pdo\Mysql::ATTR_INIT_COMMAND')? \Pdo\Mysql::ATTR_INIT_COMMAND : \PDO::MYSQL_ATTR_INIT_COMMAND;
        $username = DB_USER;
        $password = DB_PASS;
        $options = 
        [
            $bufferedQueryAttr => true,
            $collationAttr => "SET SESSION collation_connection = '".self::collation."'"
        ];
        return new PDO_DBase($dsn, $username, $password, $options);

    }
    
}


class MySQLConnection extends PDOBaseConnectionWrapper
{
    
    public const string collation = 'utf8mb4_0900_as_cs';
    public static function connect(string $dsn = dbSetups['MySQL']['dsn']):PDO_DBase
    {   
        
        $bufferedQueryAttr = defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')? \Pdo\Mysql::ATTR_USE_BUFFERED_QUERY : \PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;
        $collationAttr = defined('Pdo\Mysql::ATTR_INIT_COMMAND')? \Pdo\Mysql::ATTR_INIT_COMMAND : \PDO::MYSQL_ATTR_INIT_COMMAND;
        $username = DB_USER;
        $password = DB_PASS;
        $options = 
        [
            $bufferedQueryAttr => true,
            $collationAttr => "SET SESSION collation_connection = '".self::collation."'"
        ];
        return new PDO_DBase($dsn, $username, $password, $options);

    }
    
}


class PostgreSQLConnection extends PDOBaseConnectionWrapper
{
       
    public static function connect(string $dsn = dbSetups['PostgreSQL']['dsn']):PDO_DBase
    {
        
        $username = DB_USER;
        $password = DB_PASS;
        $options = null;
        $pdoDBase = new PDO_DBase($dsn, $username, $password, $options);
        $pdoDBase->execQuery("SET CLIENT_ENCODING TO 'UTF8'");
        return $pdoDBase;

    }
    
}

?>
