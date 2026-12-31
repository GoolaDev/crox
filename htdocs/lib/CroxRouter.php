<?php declare(strict_types=1);

//use Dom\CharacterData;

class CroxRouter
{
    private const DEFAULT_PASS = 'cr0Xed';
    private AliasOps $aliasOps;
    public function __construct (string $aOpsClassName)
    { 

        $this->aliasOps = new $aOpsClassName; // globalExceptionHandler will catch anything PDOExceptions
        /* try 
        { 
            $this->aliasOps = new $aOpsClassName;
            $table = DB_TABLE_URLS; 
            {
                $querystr = 'SELECT 1 FROM '.htmlspecialchars($table, ENT_QUOTES, 'UTF-8').' LIMIT 1;';
                $this->aliasOps->getPdoBase()->execQuery($querystr);
            }
        }
         
        catch (Throwable $e) 
        {
            UtilityFunctions::logExceptionToFile($e, $e->getFile(),(string) $e->getLine());
            Responses::code500(ResponseTypes::Long);
        }  */
    }  
    public function run()  // process request
    {

        match (strtoupper(RequestInfo::getRequestMethod()))
        {     
            'GET' => $this->processGETRequest(),
            'POST' => $this->processPOSTRequest(),
            'PUT' => $this->processPUTRequest(), // JSON API
            default => Responses::code405(),
        };

    }
    
    private function processGetRequest() //check input/output
    {
        
        $alias = RequestInfo::getUrn();
        if ($alias === false) Responses::code303(SITE_URL); // shows the front page, but address bar contains clean address, not ////whatever/stuff 
        if ($alias === '') return; // get out and shows front page;
        $orgUrl = $this->fetchOrgUrl($alias, isJsonApi:false); // returns: [404,''] (Alias not found) | [500,'']  | [200, base64 encoded url]
        Responses::code303($orgUrl);

    }
    //////////////////////////////
    private function processPUTRequest( ) // process JSON requst
    {
        
        $mediaType = RequestInfo::getMediaType();
        if ($mediaType !== 'application/json') Responses::code415();
        $rawinput = file_get_contents('php://input');
        if ($rawinput === false || $rawinput === '') Responses::code400();
        
        try
        {
            $jsonArray = json_decode($rawinput, associative: true, flags: JSON_THROW_ON_ERROR);
            if (!is_array($jsonArray)) throw new JsonException('JSON array convert failed.');
        } 
        
        catch (JsonException $e)
        {
            UtilityFunctions::logExceptionToFile($e->getMessage(), __FILE__, __METHOD__);
            Responses::code400(ResponseTypes::Json);    
        }
        $command = (is_string($jsonArray['Command'] ?? null) ? trim($jsonArray['Command']) : '');
        $alias = (is_string($jsonArray['Alias'] ?? null) ? trim($jsonArray['Alias']) : '');
        $password = (is_string($jsonArray['Password'] ?? null) ? trim($jsonArray['Password']) : ''); if ($password  === '') $password = self::DEFAULT_PASS; $password = substr($password,0,15); // cut at 15th char
        $orgUrlBase64encoded = (is_string($jsonArray['OrgUrlB64ed'] ?? null) ? trim($jsonArray['OrgUrlB64ed']) : '');
        $this->processCommand($command, $alias, $password, $orgUrlBase64encoded, isJsonApi:true);

    }
    
    private function processPOSTRequest()
    {
        
        $command = is_string($_POST['Command'] ?? null) ? trim($_POST['Command']) : '';
        $alias = is_string($_POST['Alias'] ?? null) ? trim($_POST['Alias']) : '';
        $password = is_string($_POST['Password'] ?? null) ? trim($_POST['Password']) : '';  if ($password  === '') $password = self::DEFAULT_PASS; $password = substr($password,0,15); // cut at 15th char
        $orgUrlBase64encoded = is_string($_POST['OrgUrlB64ed'] ?? null) ? trim($_POST['OrgUrlB64ed']) : '';
        $this->processCommand($command, $alias, $password, $orgUrlBase64encoded, isJsonApi:false);
          
    }
    
    private function processCommand(string $command, string $alias, string $password, string $orgUrlBase64encoded, bool $isJsonApi) 
    {
        
        $typeShortOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Short;
        $status = match ($command) 
        {
            'Shorten' => $this->shorten($alias, $password, $orgUrlBase64encoded, $isJsonApi) ,
            'Delete'  => $this->delete($alias, $password, $isJsonApi), 
            'Stats'   => $this->stats($alias, $isJsonApi),
            'Resolve' => $this->resolve($alias, $isJsonApi),
            default => Responses::code400($typeShortOrJson),
        };    

    }

    private function shorten(string $alias, string $password, string $orgUrlBase64ed, bool $isJsonApi)
    {
       
        $typeShortOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Short; 
        $typeLongOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Long;
        if (!$this->checkAlias($alias) || !$this->checkOrgUrl($orgUrlBase64ed) || !$this->checkPassword($password)) 
        {
            Responses::code422($typeShortOrJson);
        }
        $status = $this->aliasOps->addAlias($alias, $password, $orgUrlBase64ed);
        match ($status) 
        {
            201 => Responses::code201($typeShortOrJson), // Alias created (ShortResponse)
            409 => Responses::code409($typeShortOrJson), // Alias already in use (ShortResponse)
            413 => Responses::code413($typeShortOrJson),
            500 => Responses::code500($typeLongOrJson), // DB error (LongResponse)
            5000 => Responses::code5000($typeShortOrJson), //(ShortResponse)
            default => Responses::code5000($typeShortOrJson), // should be not reachable
        };

    }
    
    private function delete(string $alias, string $password, bool $isJsonApi)
    {
        
        $typeShortOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Short; 
        $typeLongOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Long;
        if (!$this->checkAlias($alias) || !$this->checkPassword($password))
        { 
            Responses::code422($typeShortOrJson);
        }
        $status = $this->aliasOps->deleteAlias($alias,$password);
        match ($status) 
        {
            204 => Responses::code204($typeShortOrJson), // deleted (ShortResponse)
            401 => Responses::code401($typeShortOrJson), // wrong passwod (ShortResponse)
            403 => Responses::code403($typeShortOrJson), // alias not found (ShortResponse)
            500 => Responses::code500($typeLongOrJson),  // (LongResponse)
            default => Responses::code5000($typeShortOrJson), // default should be not reachable
        };

    }
    
    private function stats(string $alias, bool $isJsonApi)
    {
        
        $typeShortOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Short; 
        $typeLongOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Long; 
        if (!$this->checkAlias($alias)) Responses::code422($typeShortOrJson);
        $status_array = $this->aliasOps->getHitCount($alias);
        $status = $status_array[0]; $hitCount = $status_array[1]; 
        match ($status) 
        {
            200 => Responses::code200($typeShortOrJson, 'Hit Count', $hitCount) ,
            403 => Responses::code403($typeShortOrJson), // Alias not found (ShortResponse)
            500 => Responses::code500($typeLongOrJson), // (LongResponse)
            default => Responses::code5000($typeShortOrJson), // default should be not reachable      
        };

    }

    private function resolve(string $alias, bool $isJsonApi) // Only JsonApi request handles 'resolve' command
    {
        
        if (!$isJsonApi) Responses::code400();   
        $orgUrl = $this->fetchOrgUrl($alias, isJsonApi:true);
        Responses::code200(ResponseTypes::Json, 'Original_URL', $orgUrl);
    
    }
    
    private function fetchOrgUrl(string $alias, bool $isJsonApi):string
    {
        
        $typeShortOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Short; 
        $typeLongOrJson = ($isJsonApi) ? ResponseTypes::Json : ResponseTypes::Long;
        if (!$this->checkAlias($alias)) ($isJsonApi) ? Responses::code422(ResponseTypes::Json) : Responses::code404(ResponseTypes::Long);
        $result = $this->aliasOps->getOrgUrl($alias); // returns: [403,''] (Alias not found) | [500,'']  | [200, base64 encoded url]
        $status = $result[0]; $orgUrl = $orgUrlBase64ed = $result[1];
        match ($status) 
        {
            200 => $orgUrl = base64_decode($orgUrlBase64ed, true),
            403 => (($isJsonApi) ? Responses::code403(ResponseTypes::Json) : Responses::code404(ResponseTypes::Long)), // 403 ('alias not found') for JSON; code404 (LongResponse) for GET
            500 => Responses::code500($typeLongOrJson),  // (LongResponse)
            default => Responses::code5000($typeShortOrJson) // should be not reachable
        };
        if ($orgUrl === false)
        {
            UtilityFunctions::logExceptionToFile('Base64_decode failed.', __FILE__, __METHOD__);
            Responses::code500($typeLongOrJson);  
        }
        return $orgUrl;

    }
    // input checks
    private function checkPassword(string $password):bool
    {
        
        $correct = true; $passlen = strlen($password);
        if (($password === '') || ($passlen > 15) || (!UtilityFunctions::isPassAllowed($password))) $correct = false;
        
        if (!$correct)
        {
            UtilityFunctions::logExceptionToFile("Malformed input for password field. strlen(password)==={$passlen}. Password: {$password}.", __FILE__, __METHOD__);
        }
        return $correct;

    }
    
    private function checkAlias(string $alias):bool
    {
        
        $correct = true; $aliaslen = strlen($alias);
        if (($alias === '') || ($aliaslen > 15) || (!UtilityFunctions::isAliasAllowed($alias))) $correct = false;
        
        if (!$correct)
        {
            UtilityFunctions::logExceptionToFile("Malformed input for alias field. strlen(alias)==={$aliaslen}. Alias: {$alias}.", __FILE__, __METHOD__);
        }
        return $correct;

    }
    
    private function checkOrgUrl(string $orgUrlBase64ed):bool
    {
        
        $correct = true; $orgUrlBase64edlen = strlen($orgUrlBase64ed);
        if (($orgUrlBase64ed === '') || ($orgUrlBase64edlen > B64ENCODEDURLSIZE) || (!UtilityFunctions::isBase64string($orgUrlBase64ed))) $correct = false;

        if (!$correct)
        {
            UtilityFunctions::logExceptionToFile("Invalid characters found in original url field. strlen(orgUrlBase64ed)==={$orgUrlBase64edlen}.", __FILE__, __METHOD__);
        }
        return $correct;

    }

}

?>