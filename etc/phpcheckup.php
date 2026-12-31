
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Small script to gather server info</title>
</head>
<body>
<header>
 <h1>PHP server check </h1>
</header>
<div class="container">
<?php
echo "PHP Version: ".phpversion();echo '<br />';
echo "##############################"; echo '<br />';
echo "List of supported PDO drivers:";echo '<br />';

print_r(PDO::getAvailableDrivers()); echo '<br />';

echo "##############################"; echo '<br />';
$current_charset = ini_get('default_charset');
// Check if it's set and display the result
if ($current_charset !== false)
{
 echo "The default_charset in php.ini is currently set to: **" . htmlspecialchars($current_charset) . "**";
}
else
{
    echo "The default_charset directive could not be retrieved.";
}
echo '<br />';
echo "###########################"; echo '<br />';
const FILETOCHECK = '..'.DIRECTORY_SEPARATOR.'lib'.DIRECTORY_SEPARATOR.'config.php';
echo 'open_basedir: '; echo '<br />';
var_dump(ini_get('open_basedir')); echo '<br />';echo '<br />';
echo 'Path/File exists: ';var_dump(file_exists(FILETOCHECK)); echo '<br />';
echo 'Parent file readable: '; var_dump(is_readable(FILETOCHECK));echo '<br />';
echo 'Resolved path: '; var_dump(realpath(FILETOCHECK)); echo '<br />';
?>
</div>
</body>
</html>
