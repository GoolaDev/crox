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

$router = new CroxRouter('AliasOps'.DBMS);
$router->run();
Responses::outPutHeader(200, 'Content-Type: text/html; charset=UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= SITE_NAME ?></title>
<link rel="icon" type="image/x-icon" href="./favicon.ico">
<style>
body {
  background: linear-gradient(135deg, #ce6840, #98db1b);
  font-family: Arial;
  box-sizing: border-box;
  min-height: 100vh;
  min-height: 100dvh;
  margin: 0;
  padding: 20px;
  display: flex;
  flex-direction: column;
}

h1#h1_sitename {
  text-align: center;
  color: #bee05f;
  font-size: 48px;
  margin-top: 24px;
  margin-bottom: 24px;
}

input[type=text] {
  background-color: #b6d3c8;
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

button[type=submit] {
  width: 100%;
  background-color: #7fb123;
  color: rgb(71, 60, 60);
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 1000;
  font-size: 16px;
}

button[type=submit]:hover {
  background-color: #45a049;
}

button#clipbrdCopyBtn {
  border-radius: 4px;
}

div.container {
  background: linear-gradient(135deg, #98db1b, #ce6840);
  border-radius: 30px;
  padding: 20px;
}

div#StatusMsg {
  margin: 15px 8px 15px auto;
  font-style: italic;
  font-weight: bold;
  color: rgb(82, 39, 39);
  max-width: 100%;
  overflow-wrap: anywhere;
}

footer#copyright {
  margin-top: auto;
  padding: 22px 24px;
  border-radius: 18px;
  background: linear-gradient(135deg, #0f172a, #1e3a8a);
  color: #e2e8f0;
  text-align: center;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.18);
}

footer#copyright p {
  margin: 0;
  line-height: 1.7;
}

footer#copyright a {
  color: #a7f3d0;
  text-decoration: none;
  font-weight: 600;
  transition: color 0.2s ease;
}

footer#copyright a:hover {
  color: #ffffff;
}

footer#copyright a:focus-visible {
  outline: 2px solid #ffffff;
  outline-offset: 4px;
}

@media (max-width: 600px) {
  footer#copyright {
    padding: 18px;
  }

  footer#copyright p {
    line-height: 1.5;
  }

}
</style>
<script type="text/javascript">
"use strict";

let aliasElement = null;
let passwordElement = null;
let orgUrlElement = null;
let statusElement = null;
let copyBtn = null;
let siteUrl = '<?= SITE_URL ?>' + '/';

function resetFormFields()
{
    
    aliasElement.value = passwordElement.value = orgUrlElement.value = ''; 
    statusElement.style.display = 'inline-block';
    statusElement.textContent = 'How are you doin\' ?';
    copyBtn.style.display = 'none';

}

function init()
{
    
    aliasElement = document.getElementById('AliasFormField');
    passwordElement = document.getElementById('PasswordFormField');
    orgUrlElement = document.getElementById('OrgUrlFormField');
    statusElement = document.getElementById('StatusMsg');
    copyBtn = document.getElementById('clipbrdCopyBtn');
    resetFormFields();
    
}

function copyToClipboard(copyMe)
{
    navigator.clipboard.writeText(copyMe);
}

function base64Encoder(str) //Base 64 text encoder
{
    
    const bytes = new TextEncoder().encode(str);
    const chunkSize = 8192;
    let binary = "";

    for (let i = 0; i < bytes.length; i += chunkSize)
    {
        const slice = bytes.subarray(i, i + chunkSize);
        binary += String.fromCharCode.apply(null, slice);
    }
    return btoa(binary);

}

async function sendIt(body, method, contentTypeHeaders)
{
    
    const sendItRequest = new Request('/',
    {
        method: method,
        body: body,
        headers: {
        'Content-Type': contentTypeHeaders,
    }, // redirect: "follow"
  });

  const sendItResponse = await fetch(sendItRequest);
  return sendItResponse;
 
}
// ------------------------ PUT method/Json API ------------------------------------------------------------------
async function execCommand(command, alias = '', orgUrlElementB64ed = '', pass = '')
{
    
    statusElement.style.display = 'none'; copyBtn.style.display = 'none';

    const body = JSON.stringify({Command:command, Alias: alias, OrgUrlB64ed: orgUrlElementB64ed, Password: pass});
    try
    {
        const sendItResponse = await sendIt(body, 'PUT', 'application/json; charset=UTF-8');
        const contentType = sendItResponse.headers.get('Content-Type') || '';
        if (contentType.split(';')[0].trim().toLowerCase() !== 'application/json') 
        {
            const responseText = await sendItResponse.text();
            document.open(); // longResponse or unhandled server response
            document.write(responseText);
            document.close();
            return;
        }
        const jsonResponseObj = await sendItResponse.json(); // ['statusTitle' => $statusTitle,  'statusMessage' => $statusMessage];
        const statusCodeTxt = jsonResponseObj.ApiStatusCode;
        const statusTitle = jsonResponseObj.StatusTitle;
        const statusMessage = jsonResponseObj.StatusMessage;
        resetFormFields();
        let displayMessage = '';
        switch (Number.parseInt(statusCodeTxt))
        {
            case 200: displayMessage = statusTitle + ': ' + statusMessage; break;
            case 201:
                    copyBtn.style.display = ''; // display copy button
                    const shortUrl = siteUrl + alias;
                    displayMessage = 'Alias: ' + shortUrl + ' created.'; 
                    copyToClipboard(shortUrl);
                    break; 
            default:  displayMessage = statusMessage; break;
        }
        statusElement.textContent = displayMessage;
        return; // report and exit
       
    }
    
    catch (error)
    {
        document.open();
        document.write('<strong>500 Internal Error.<br> (Inspect console log.)<strong>');
        document.close();
        const message = error instanceof Error ? error.message : String(error);
        const stack = error instanceof Error ? error.stack : '';
        console.log('Exception :(')
        console.log(message);
        console.log(stack);
    }

}

async function shortenAliasJson()
{
    
    if (!orgUrlElement.checkValidity()) { orgUrlElement.reportValidity(); return; }
    if (!aliasElement.checkValidity()) { aliasElement.reportValidity(); return; }
    if (!passwordElement.checkValidity()) { passwordElement.reportValidity(); return; }
    
    const command = 'Shorten';
    const alias = aliasElement.value;
    const orgUrlElementBase64ed = base64Encoder(orgUrlElement.value);
    const pass = passwordElement.value;
    await execCommand(command, alias, orgUrlElementBase64ed, pass);
    
}

async function deleteAliasJson()
{
    
    if (!aliasElement.checkValidity()) { aliasElement.reportValidity(); return; }
    if (!passwordElement.checkValidity()) { passwordElement.reportValidity(); return; }
    
    const command = 'Delete';
    const alias = aliasElement.value;
    const pass = passwordElement.value;
    await execCommand(command, alias, '', pass);
       
}

async function stats4AliasJson()
{
    
    if (!aliasElement.checkValidity()) { aliasElement.reportValidity(); return; }
    
    const command = 'Stats';
    const alias = aliasElement.value;
    await execCommand(command, alias, '', '');

}

async function resolveJson()
{
    
    if (!aliasElement.checkValidity()) { aliasElement.reportValidity(); return; }
    
    const command = 'Resolve';
    const alias = aliasElement.value;
    await execCommand(command, alias, '', '');

}

document.addEventListener('DOMContentLoaded', init);

</script>
</head>
<body>
<header>
  <h1 id="h1_sitename"><?= SITE_NAME ?></h1>
</header>
<div class="container">
    <form id="frontPageForm"></form>
    <label for="OrgUrlFormField">Long URL</label>
    <input type="text" id="OrgUrlFormField" name="OrgUrlFormFieldName" placeholder="URL ..." pattern=".+" title="Original Url missing." required>
    <label for="AliasFormField"><?= SITE_URL ?>/</label>
    <input type="text" id="AliasFormField" name="AliasFormFieldName" placeholder="Alias  ..." pattern="[A-Za-z0-9_.\-]+" title="Allowed are only alphanumeric characters, underscores, periods and hyphens." required>
    <label for="PasswordFormField">Password for accessing url usage statistics</label>
    <input type="text" id="PasswordFormField" name="PasswordFormFieldName" placeholder="Password for stats  ..." pattern="[A-Za-z0-9_.\-]*" title="Allowed are only alphanumeric characters, underscores, periods and hyphens.">
    <div id="StatusMsg"></div><button id="clipbrdCopyBtn" type="button" onclick="clipbrdCopy();">📋</button>
    <button type="submit" name="command" value="Shorten" onclick="shortenAliasJson();">Shorten</button>
    <button type="submit" name="command" value="Delete" onclick="deleteAliasJson();">Delete</button>
    <button type="submit" name="command" value="Stats" onclick="stats4AliasJson();">Show Alias Hit Count</button>
    <button type="submit" name="command" value="Resolve" onclick="resolveJson();">Resolve Alias</button>
    </form>
</div>
<footer id="copyright">
  <p>Author: gooladev<br>
  <a href="mailto:gooladev@g m a i l.c o m">© 2026 C R O X. Me</a></p>
</footer>
</body>
</html>