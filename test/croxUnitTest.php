<?php declare(strict_types=1);

const EMAILOG = 1;
const FILELOG = 3;
const CONSOLELOG = 4;
const WEBLOG = 5;

class croxTest
{
    
    public static function WebLogStart()
    {
        
        if (LOGTYPE !== 5) return;
        echo '<!DOCTYPE html>'.PHP_EOL;
        echo '<html lang="en">'.PHP_EOL;
        echo '<body>'.PHP_EOL;

    }


    public static function WebLogEnd()
    {
        
        if (LOGTYPE !== 5) return;
        echo '</body>'.PHP_EOL;
        echo '</html>';

    }


    private static function croxTestlog(string $message="", int $logtype = CONSOLELOG, string $logDest = CROXTESTOUTPUT):bool // logtypes: 1-email, 3-file, 4-console, 5-Web
    {

        $isLogged = false;
        if ($logtype !== CONSOLELOG) $message ='<p>'.$message.'</p>'.PHP_EOL;
        if ($logtype === WEBLOG)
        {
            echo $message;
            $isLogged = true;
        }
        else
        {    
            $isLogged = error_log($message, $logtype, $logDest); // EMAIL,FILE,CONSOLE
        }
        return $isLogged;

    }


    public static function croxTestExpected(mixed $expectedValue, callable $callback, array $args = [], int $logtype=4, $dieOnFailedTest = false): bool
    {   

        $redColor = $greenColor = $whiteColor = $resetColor = "";
        
        if ($logtype === CONSOLELOG)
        {
            $redColor = "\033[31m";
            $greenColor = "\033[32m";
            $whiteColor = "\x1b[97m";
            $resetColor = "\033[0m";
        }
        
        if ($logtype === WEBLOG)
        {
            
            $redColor =   '<span style="color: red;font-weight: bolder;">';
            $greenColor = '<span style="color: green;font-weight: bolder;">';
            $whiteColor = '<span style="color: white;font-weight: bolder;">';
            $resetColor = '</span>';

        }

        $reflection = is_array($callback) // For gettng method/function name. Best to use first-class callable option: $Obj->method(...), Class::method(...), somefunction(...)
        ? new ReflectionMethod($callback[0], $callback[1]) // OBJ::method. Pass the method as an array: [ClassName, 'MethodName']
        : new ReflectionFunction($callback); // Passed as a string or a closure
        $arguments = empty($args) ? "" : implode(', ', $args);
        $callbackRetVal = $callback(...$args);
        $callbackRetValEQexpected = ($expectedValue === $callbackRetVal); // The gist of the function  
        $logText = "# Crox Unit Test: Function name: ".$reflection->getName()."; Args: ".$arguments."; Returned value: ".json_encode($callbackRetVal, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK)."; Expected value: ".json_encode($expectedValue, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
        self::croxTestlog(message: $logText, logtype: $logtype);
        $logText = $callbackRetValEQexpected ? ($greenColor."TEST PASSED.".$resetColor) : ($redColor."TEST FAILED !!!".$resetColor);   
        self::croxTestlog(message: $logText, logtype: $logtype);
        if ($dieOnFailedTest && !$callbackRetValEQexpected) { self::croxTestlog($whiteColor."User requested test abortion.".$resetColor, $logtype); exit; }
        return $callbackRetValEQexpected;

    }

}
?>