<?php declare(strict_types=1);

class UtilityFunctions
{  
    
    private const aliasRegex = '/^[A-Za-z0-9_.-]+$/'; // Allowed only alphanumeric characters, underscores, periods and hyphens.
    
    public static function isStringAllowed(string $str, string $regex): bool // utility function to screen for allowed characters allowed.
    {
        return preg_match($regex, $str) === 1; 
    }

    public static function isPassAllowed(string $str): bool
    {
        return self::isStringAllowed($str,self::aliasRegex);
    }
    
    public static function isAliasAllowed(string $str): bool 
    {
        return self::isStringAllowed($str,self::aliasRegex);
    }

    public static function isBase64string(string $B64str): bool
    {
        if (($B64str === '') or (base64_decode($B64str, true) === false)) return false; else return true;
    }

    public static function exitScript(string $message = "")
    {
        
        echo "<!DOCTYPE html><html><body>";
        if ($message === "") { echo "<p>Script exited</p>"; } else { echo "<p>Script exited: ".$message."</p>"; }
        echo "</body></html>";
        die(1);
        return "null";

    }

    public static function logToConsole(string $message = ""):bool
    {
        
        $isSuccess = error_log("LOGGER: ".$message.PHP_EOL, 4);  // 4 is the log type for console logging
        return $isSuccess;

    }

    public static function logToFile(string $message = "", string $filePath = LOG_FILE):bool 
    {   
        
        if (!isset($filePath) || $filePath === '') return false;
        $isSuccess = error_log($message.PHP_EOL, 3, $filePath);
        return $isSuccess;

    }

    public static function logToWeb(string $message = "", bool $dieNow = false)
    {   
        
        $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        echo "<!DOCTYPE html><html><body>";
        echo "<p>{$message}</p>";
        echo "</body></html>";
        
    }

    public static function logExceptionToFile(string | Throwable $e, string $file = 'unknown', string $func = 'unknown')
    {   
        
        $ip = UtilityFunctions::getVisitorIp();
        self::logToFile("# -> Exception inside file: {$file}, function/method: {$func}. IP address: {$ip}.");
        if ($e instanceof Throwable) { self::logToFile('##-> Exception Message: '.$e->getMessage().' # Line number: '.((string)$e->getLine())); return; }
        if      (is_string($e))      { self::logToFile('##-> Exception Message: '.$e);               return; }
        self::logToFile('###-> logExceptionToFile failed. <-###');

    }

    public static function getVisitorIp(): string 
    {
        // Use ONLY if you trust your proxy/CDN to set these headers
        $headers = [
            'HTTP_CF_CONNECTING_IP', // Cloudflare
            'HTTP_X_FORWARDED_FOR',  // Standard proxy/load balancer header
            'REMOTE_ADDR'            // Direct connection fallback
        ];

        foreach ($headers as $header)
        {
            if (!empty($_SERVER[$header])) 
            {
                // HTTP_X_FORWARDED_FOR can contain a comma-separated list of IPs
                $ips = explode(',', $_SERVER[$header]);
                $ip = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) { return $ip; }
            }
        }

        return 'unknown';
    }

    public static function testDBConnection(string $dsn, string|null $username = null, string|null $password = null, array|null $options = null, string $table = ''):bool
    {
        
        $testConn = null;
        try 
        { 
            $testConn = new \PDO($dsn, $username, $password, $options);
            if ($table !== '') 
            {
                $querystr = 'SELECT 1 FROM '.htmlspecialchars($table, ENT_QUOTES, 'UTF-8').' LIMIT 1;';
                $testConn->query($querystr);
            }
            $testConn = null; // close it;
            return true;
        }
         
        catch (\PDOException $e) 
        {
            self::logToConsole($e->getMessage().PHP_EOL);
            self::logToWeb($e->getMessage().PHP_EOL);
            //echo $e->getMessage().PHP_EOL;
            return false;
        }
        
    }

}

?>
