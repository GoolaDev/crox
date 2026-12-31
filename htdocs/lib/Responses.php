<?php declare(strict_types=1);

enum ResponseTypes
{
    
    case Json;
    case Short;
    case Long;

}


class Responses
{
    
    private const array apiStatusCode =
    [ 
     // 200 => see code200(...) function below
        201 => [ 'statusTitle' => 'Created', 'statusMessage' => 'Alias created.' ],
        204 => [ 'statusTitle' => 'Deleted', 'statusMessage' => 'Alias deleted.' ], // 200 OK
     // 303 => see code303(string $url) function below  
        400 => [ 'statusTitle' => 'Bad request', 'statusMessage' => 'You\'ve sent an invalid request.' ],
        401 => [ 'statusTitle' => 'Wrong password', 'statusMessage' => 'Password does not match the alias provided.' ],
        403 => [ 'statusTitle' => 'Alias Not Found', 'statusMessage' => 'Alias is not in use.' ], // 200 OK
        404 => [ 'statusTitle' => 'Page Not Found', 'statusMessage' => 'Sorry, the page you are looking for does not exist.' ],
        405 => [ 'statusTitle' => 'Method Not Allowed', 'statusMessage' => 'The HTTP method you utilized is not supported. Allowed methods are GET,POST and PUT(json).' ],
        409 => [ 'statusTitle' => 'Conflict', 'statusMessage' => 'That alias is already in use.' ],
        413 => [ 'statusTitle' => 'Content Too Large', 'statusMessage' => 'Submited form field exceeds allowable maximum size.' ],
        415 => [ 'statusTitle' => 'PUT method should be used with application/json', 'statusMessage' => 'Unsupported Media Type; expected application/json.' ],
        422 => [ 'statusTitle' => 'Bad input', 'statusMessage' => 'One of the input fields contains invalid characters,is empty or exceeds size limit.' ],
        500 => [ 'statusTitle' => 'Internal Server Error', 'statusMessage' => 'The server encountered an internal error or misconfiguration and was unable to complete your request.' ],
       5000 => [ 'statusTitle' => 'Fatal Error', 'statusMessage' => 'Something went terribly wrong.' ],
    ];
     
    public static function outPutHeader (int $statusCode, string $contentTypeString)
    {
        
        http_response_code($statusCode);
        header($contentTypeString);

    }
    
    private static function apiToHttpStatusCode(int $apiStatusCode)
    {
        
        return match ($apiStatusCode)
        {
            204,403 => 200,
            5000 => 500,
            default => $apiStatusCode
        };

    }
    
    public static function response(ResponseTypes $type, int $apiStatusCode, string $statusTitle = "", string $statusMessage = "")
    {
        $httpStatusCode = self::apiToHttpStatusCode($apiStatusCode); 
        match ($type) 
        {
            ResponseTypes::Json => self::jsonResponse($httpStatusCode, $apiStatusCode, $statusTitle, $statusMessage),
            ResponseTypes::Short => self::shortResponse($httpStatusCode, $apiStatusCode, $statusTitle, $statusMessage),
            ResponseTypes::Long => self::longResponse($httpStatusCode, $apiStatusCode, $statusTitle, $statusMessage), 
            default => Responses::code5000(ResponseTypes::Long) // should be not reachable
        };
        exit;

    }
    
    private static function jsonResponse(int $httpStatusCode, int $apiStatusCode, string $statusTitle = "", string $statusMessage = "")
    {
        
        $data = ['ApiStatusCode' => $apiStatusCode, 'StatusTitle' => $statusTitle,  'StatusMessage' => $statusMessage];
        try
        { $jsonData = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK); }
        catch (\JsonException $e)
        {
            UtilityFunctions::logExceptionToFile($e, __FILE__, __METHOD__);
            $httpStatusCode = 500;
            $jsonData = json_encode(['StatusTitle' => 'Internal Server Error',  'StatusMessage' => 'Encoding of '.$statusTitle.' failed.'], JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
        }
        self::outPutHeader($httpStatusCode,'Content-Type: application/json; charset=UTF-8');
        echo $jsonData;
        exit;

    }
        
    private static function shortResponse(int $httpStatusCode, int $apiStatusCode, string $statusTitle = "", string $statusMessage = "") 
    {
        
        $goBack = SITE_URL;
        self::outPutHeader($httpStatusCode,'Content-Type: text/html; charset=UTF-8');
              
        $shortResponseTemplate = <<<HTML
<!DOCTYPE html>
<html lang="en" id="shortResponse">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{$apiStatusCode} - {$statusTitle}</title>
</head>
<body>
<div class="container">
<h1 id="statusCode">{$apiStatusCode}</h1>
<h2 id="statusTitle">{$statusTitle}</h2>
<p id="statusMessage">{$statusMessage}</p>
</div>
<footer id="shortResponseFooter">
<p>
<a href="{$goBack}">GO BACK</a>
</p>
</footer>
</body>
</html>
HTML;       
    
        echo $shortResponseTemplate;    
        exit;
    
    }


    private static function longResponse(int $httpStatusCode, int $apiStatusCode, string $statusTitle = "", string $statusMessage = "")
    {   
        
        $goBack = SITE_URL;
        self::outPutHeader($httpStatusCode,'Content-Type: text/html; charset=UTF-8');
    
        $longResponseTemplate = <<<HTML
<!DOCTYPE html>
<html lang="en" id="longResponse">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$apiStatusCode} - {$statusTitle}</title>
    <link rel="icon" type="image/x-icon" href="./favicon.ico">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
            text-align: center;
            padding: 80px 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        h1 {
            font-size: 72px;
            margin: 0;
        }

        h2 {
            font-size: 28px;
            margin: 10px 0 20px;
        }

        p {
            font-size: 18px;
            color: #666;
        }

        a {
            color: #0066cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
    <body>
    <div class="container">
        <h1 id="statusCode">{$apiStatusCode}</h1>
        <h2 id="statusTitle">{$statusTitle}</h2>
        <p id="statusMessage">{$statusMessage}</p>
    </div>
    <footer id="longResponseFooter">
        <p>
        <a href="{$goBack}">GO BACK</a>
        </p>
    </footer>
    </body>
</html>
HTML;

        echo $longResponseTemplate;
        exit;

    }

    public static function code200(ResponseTypes $type, string $statusTitle, string $statusMessage) 
    {
        
        $apiStatusCode = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, $statusTitle, $statusMessage); // $statusMessage is Base64ed orgUrl
        exit;

    }
    
    public static function code201(ResponseTypes $type = ResponseTypes::Short) 
    {
        
        $apiStatusCode = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode , self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code204(ResponseTypes $type = ResponseTypes::Short) 
    {
        
        $apiStatusCode = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode , self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code303(string $url) //header('Location: https://www.crox.me/', true, 303);exit;
    {

        header('Location: ' . $url, true, 303);
        exit;

    }
    
    public static function code400(ResponseTypes $type = ResponseTypes::Short) 
    {   
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;


    }

    public static function code401(ResponseTypes $type = ResponseTypes::Short) 
    {   
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code403(ResponseTypes $type = ResponseTypes::Short) 
    {   
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code404(ResponseTypes $type = ResponseTypes::Long) 
    {

        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;
        
    }

    public static function code405(ResponseTypes $type = ResponseTypes::Long)
    {
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code409(ResponseTypes $type = ResponseTypes::Short) 
    {
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code413(ResponseTypes $type = ResponseTypes::Short) 
    {
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }

    public static function code415(ResponseTypes $type = ResponseTypes::Short) 
    {
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;

    }


    public static function code422(ResponseTypes $type = ResponseTypes::Short) // Malformat input
    {
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;
        
    }

    public static function code500(ResponseTypes $type = ResponseTypes::Long) // DBops error
    {
        
        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;
        
    }

    public static function code5000(ResponseTypes $type = ResponseTypes::Short) // DBops error
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 4);
        UtilityFunctions::logExceptionToFile('FATAL ERROR 5000 !!!');
        foreach ($trace as $entry) 
        {
            $bugSrc = 'Class: '.($entry['class'] ?? '').', Function: '.($entry['function'] ?? '').PHP_EOL;
            UtilityFunctions::logExceptionToFile($bugSrc);
        }

        $apiStatusCode  = ((int) substr(__FUNCTION__, 4));
        self::response($type, $apiStatusCode, self::apiStatusCode[$apiStatusCode]['statusTitle'], self::apiStatusCode[$apiStatusCode]['statusMessage']);
        exit;
        
    }

}

?>