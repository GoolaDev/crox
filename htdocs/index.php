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
<!-- Primary Meta Tags -->
<meta name="title" content="Free URL Shortener, Custom Aliases & Click Analytics">
<meta name="description" content="Shorten long URLs instantly with <?= HTTPHOST ?>. Create custom aliases, track real-time hit counts and delete links easily.">
<meta name="keywords" content="url shortener, shorten link, custom url alias, link tracker, hit counter, free link shortener, <?= HTTPHOST ?>">
<meta name="author" content="gooladev">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= SITE_URL ?>">
<link rel="icon" type="image/x-icon" href="./favicon.ico">
<title><?= SITE_NAME ?></title>
<!-- Open Graph / Facebook / LinkedIn -->
<meta property="og:site_name" content="<?= HTTPHOST ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= SITE_URL ?>">
<meta property="og:title" content="Free URL Shortener & Link Analytics">
<meta property="og:description" content="Shorten long URLs with custom aliases and password-protected link deletion.">
<meta property="og:image" content="<?= SITE_URL ?>/og-image.png">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Free URL Shortener banner">
<!-- Twitter / X -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="<?= SITE_URL ?>">
<meta property="twitter:title" content="Free URL Shortener & Link Analytics">
<meta property="twitter:description" content="Shorten long URLs with custom aliases and password-protected link deletion.">
<meta property="twitter:image" content="<?= SITE_URL ?>/og-image.png">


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
  letter-spacing: 0.25em;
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
  display: inline-block;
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
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "<?= SITE_NAME ?>",
  "url": "<?= SITE_URL ?>",
  "description": "A fast, free URL shortener supporting custom aliases, password-protected link deletion, and hit count statistics.",
  "applicationCategory": "UtilitiesApplication",
  "operatingSystem": "All",
  "author": {
    "@type": "Person",
    "name": "gooladev"
  },
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  }
}
</script>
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
    statusElement.style.display = 'inline-block'; // show statusElement
    statusElement.textContent = 'How are you doin\' ?';
    copyBtn.style.display = 'none'; // hide copyBtn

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

async function execCommand(command, alias = '', orgUrlElementB64ed = '', pass = '')
{
    
    statusElement.style.display = 'none'; copyBtn.style.display = 'none';
    const body =  new URLSearchParams(
    {
        Command: command, 
        Alias: alias,
        OrgUrlB64ed: orgUrlElementB64ed,
        Password: pass
    });
    
    try
    {
        const sendItResponse = await sendIt(body, 'POST', 'application/x-www-form-urlencoded; charset=UTF-8');
        const contentType = sendItResponse.headers.get('Content-Type') || '';
        if (contentType.split(';')[0].trim().toLowerCase() !== 'text/html') 
        {
            statusElement.style.display = 'inline-block';
            statusElement.textContent = 'Response of unknown content type. This web app uses plain post method and handles text/html content type for reponse. Check the source code on github.';
            console.log('Response is NOT HTML');
            const responseText = await sendItResponse.text();
            console.log(responseText);
            return;
        }
        const responseText = await sendItResponse.text();
        const domParser = new DOMParser();
        const htmlResponse = domParser.parseFromString(responseText, 'text/html');
        const htmlTag = htmlResponse.querySelector('html');
        const statusCodeTxt = htmlResponse.getElementById('statusCode').innerHTML;
        const statusTitle = htmlResponse.getElementById('statusTitle').innerHTML;
        const statusMessage = htmlResponse.getElementById('statusMessage').innerHTML;
        const responseFormat = htmlResponse.querySelector('html').id; //long/short Reponse
        if ((statusCodeTxt !== null) && (htmlTag !== null) && (htmlTag.id === 'shortResponse'))
        {
            resetFormFields();
            let displayMessage = '';
            switch (Number.parseInt(statusCodeTxt))
            {
                case 200: displayMessage = statusTitle + ': ' + statusMessage; break;
                case 201: 
                        copyBtn.style.display = ''; // display copyBtn
                        const shortUrl = siteUrl + alias;
                        displayMessage = 'Alias: ' + shortUrl + ' created.'; 
                        copyToClipboard(shortUrl);
                        break; 
                default:  displayMessage = statusMessage; break;
            }
            statusElement.textContent = displayMessage;
            return; // report and exit
        }
        document.open(); // longResponse or unhandled server response
        document.write(responseText);
        document.close();

    }
    
    catch (error)
    {
        document.open();
        document.write('<!DOCTYPE html><html><body>');
        document.writeln('<strong>500 Internal Error.<br> (Inspect console log.)<strong>');
        document.writeln('</body></html>');
        document.close();
        const message = error instanceof Error ? error.message : String(error);
        const stack = error instanceof Error ? error.stack : '';
        console.log('Exception :(')
        console.log(message);
        console.log(stack);
    }

}

async function shortenAlias()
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


async function deleteAlias()
{
    
    if (!aliasElement.checkValidity()) { aliasElement.reportValidity(); return; }
    if (!passwordElement.checkValidity()) { passwordElement.reportValidity(); return; }
    
    const command = 'Delete';
    const alias = aliasElement.value;
    const pass = passwordElement.value;
    await execCommand(command, alias, '', pass);
       
}

async function stats4Alias()
{
    
    if (!aliasElement.checkValidity()) { aliasElement.reportValidity(); return; }
    
    const command = 'Stats';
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
    <label for="AliasFormField"><?= SITE_URL ?>/Alias</label>
    <input type="text" id="AliasFormField" name="AliasFormFieldName" placeholder="Alias  ..." pattern="[A-Za-z0-9_.\-]+" title="Allowed are only alphanumeric characters, underscores, periods and hyphens." required>
    <label for="PasswordFormField">Password for accessing url usage statistics</label>
    <input type="text" id="PasswordFormField" name="PasswordFormFieldName" placeholder="Password for stats  ..." pattern="[A-Za-z0-9_.\-]*" title="Allowed are only alphanumeric characters, underscores, periods and hyphens.">
    <div id="StatusMsg"></div><button id="clipbrdCopyBtn" type="button" onclick="clipbrdCopy();">📋</button>
    <button type="submit" name="command" value="Shorten" onclick="shortenAlias();">Shorten</button>
    <button type="submit" name="command" value="Delete" onclick="deleteAlias();">Delete</button>
    <button type="submit" name="command" value="Stats" onclick="stats4Alias();">Show Alias Hit Count</button>
    </form>
</div>
<footer id="copyright">
  <p>Author: gooladev<br>
  <a href="/crox">© 2026 C R O X. Me</a></p>
</footer>
</body>
</html>