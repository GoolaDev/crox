<?php declare(strict_types=1);

class RequestInfo
{
    
    public static function getRequestMethod(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? '';
    }
    
    public static function isHttps():bool // utility function to check if the request is over HTTPS. In some setups this might give you false reading.
    {
        
        $isHttps = false;
        if (!(empty($_SERVER['HTTPS'])) && $_SERVER['HTTPS'] !== 'off') 
        {
            $isHttps = true;
        } 
        else if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') 
        {
            $isHttps = true;
        }
        return ($isHttps);

    }

    public static function getUrn(): string | false //shortTag
    {
                /* ## path + query string ## */
        $urn = $_SERVER['REQUEST_URI'] ?? null;
        if (!isset($urn) || !is_string($urn)) return false;        
        $urn = parse_url($urn, PHP_URL_PATH);
        if (!is_string($urn)) return false;
        $urn = ltrim($urn, '/');
        return $urn;

    }

    public static function getUrl(bool $useHardCodedHTTPS = true): string
    {
        
        $scheme='';
        if ($useHardCodedHTTPS) 
            { if (str_ends_with(HTTP_S ,'://')) { $scheme = substr(HTTP_S, 0, -3); } }
        else
            { $scheme = self::isHttps() ? 'https' : 'http'; }
        $host = HTTPHOST;
        $fullUrl = $scheme . '://' . $host .'/' . self::getUrn();
        return $fullUrl;
        
    }

    public static function getMediaType(): string
    {
        
        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
        $mediaType   = strtolower(trim(explode(';', $contentType, 2)[0]));
        return $mediaType;

    }

}