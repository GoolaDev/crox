# C R O X

This is small url shorting service with API (JSON) support.

## *** Hot to set it up and configure ***

- Download or clone to your local folder.

- Do the server check:
- Make sure default_charset in php.ini is set to "utf-8". See below ./etc/phpcheckup.php.
- Check that IIS URL Rewrite Module or Apaches' mod_rewrite is installed.
- Copy web.config (for IIS) or .htaccess (for Apache) from ./etc folder to ./htdocs.
- Find the name of your web root folder. It will be htdocs/www/web or something.
- Find the database engine. Currently, only supported engines are MariaDB, MySQL and PostgreSQL. NOTE: PostgreSQL support has not been tested by the author.
- Edit config.php to adjust the following constants:

	**SITE_NAME** # Name that appears in title tag

  
	**HTTP_S** # For TLS enabled sites put 'https://', otherwise leave it to 'http://'

  
	**DB_HOST** # database hostname or ip

  
	**DB_PORT** # tcp port to use

  
	**DB_NAME** # database name to be used

  
	**DB_USER** # database username to be used for database above

  
	**DB_PASS** # database password

   
	**DBMS** # Type of database engine to use. Valid values are: 'MySQL', 'MariaDB', 'PostgreSQL'.

  

One can use Unix sockets as a connection scheme. In that case adjust $dbSetups[db_engine][dsn] to be like that of [dsn2]. [dsn2] is not used. Only [dsn] is referenced by the code.

- Copy the contents of ./htdocs to your web root folder.
- Run your_site.com/setup_db.php

If all goes well, you should see 'DB setup complete.'.
Never mind if it complains about not be able to create or access database. This means you've already done this step ;-)
You might want to alter database accordingly. You will find alter commands in ./etc/sql_setup_queries for corresponding
database engine. 

- Delete setup_db.php

***./etc/phpcheckup.php***

You can use phpcheckup.php to see default_charset, PDO drivers, open_basedir and check file permissions.
open_basedir and file permissions check can be used when one wants to put stuff outside of the 
web root folder. See the note on security below.
Script reports available open_basedir paths and check if file is readable. 
You will need to adjust const FILETOCHECK to point to the existing path/file. 
File should be put in one of the folders reported by open_basedir.
You can use what ever file you want. Just copy some empty txt or php file.

***Note on security***

For security purposes it is advisable to leave only **favicon.ico**, **index.php** and **web.cofig/.htaccess** in web root.
That means that '**config.php**', '**lib**' and '**logs**' folders will be outside of it, in some other folder, i.e. in web roots' parent folder.
That folder can only be one from the list provided by open_basedir.
If you move config.php out of web root, edit the CONFIG value in the line at the top of **index.php**:

    const CONFIG = __DIR__.DIRECTORY_SEPARATOR.'config.php';

In this case, following constants in config.php must be changed to suite the new (path)/file:
**LIBFOLDER**, **LOGS_FOLDER**, **LOG_FILE**. You don't need to use logging if you don't want. It is off by default.
To enable logging, in config.php change 'false' to 'true' in this line:

    const LOG_FILE = (**false**) ? ROOTFOLDER.LOGS_FOLDER.DIRECTORY_SEPARATOR.'croxlog.txt' : '';

***./bin***

This folder contains bash shell scripts for starting local php server instance with and without router(start_router.bsh and start_no_router.bsh).
Router.php is a small routing script, that handles incoming requests and processes them accordingly.
**./start_test.php** starts the server and uses ./test/test.php as a default router. This is used for unit testing. See below.

***./test***


**croxUnitTest.php** contains one function for unit testing: '*croxTest::croxTestExpected'*. 
**./test.php** is the file used for testing. All tests go inside it. Before running test.php, adjust **LOGTYPE** and other constants. For more info take a look at test.php. There you will find usage notes and examples how to use croxTest::croxTestExpected . 
**DEFAULT_PASS** is password used in case a client sends empty password field or does not send it at all. Back-end will treat such a condition as if a client sent DEFAULT_PASS himself. This is not just related to testing. You should just leave it be. If you do decide to change it, make sure to change the one in CroxRouter class too.
All test code inside test.php should be put between *croxTest::WebLogStart();* and *croxTest::WebLogEnd();*, no matter of the output chosen.
You can also run **test.php** without web server and start_test.bash, like this: 

    php -f ./test/test.php

In that case change LOGTYPE to 4. LOGTYPE can have any of the values below:
3 (email log), 4 (console output/JSON), 5 (web / when running it on web server).


***./etc/index_json_api.php***

This is JSON API demonstration using javascript and fetch api. To use it, copy this file inside your web root and rename it to index.php. Backup original first.
It works as original index.php, but uses PUT request method(instead of post), with application/json as content type.
It has one more command,'Resolve Alias'. It will resolve alias to original url. This only works via JSON/API.

***JSON API***

JSON API works only using PUT request method. This is how JSON object literal looks like: 

	{
		"Command":"Shorten", 
		"Alias":"myshorttag", 
		"OrgUrlB64ed":"bXlzaG9ydHRhZw==",
		"Password":"pass12334"
	}

"**Command**" can be any of these: 

- "**Shorten**". Converts long url to yoursite.com/alias. This command uses "Alias" (required),"OrgUrlB64ed" (required), and "Password" (optional). 
"OrgUrlB64ed" is Base64 encoded url. To find out more, see https://base64.guru/learn/base64-characters

- "**Delete**". Deletes alias. Uses "Alias" (required) and  "Password".  

- "**Stats**". This will report number of times a given short url have been accessed. You only supply "Alias" for this one.

- "**Resolve**". This is what happens internally when you try to open yoursite.com/Alias. It gives you original url for the alias provided.
This command is only supported by JSON API. 

For all commands that use it, "Password" property can be omitted. In that case, back-end will treat it as if you provided DEFAULT_PASS for password, as explained before.
If any other of the properties is/are omitted, it/they will be treated as empty string, ''.

JSON response looks like this:

	{
		"ApiStatusCode":403,
		"StatusTitle":"Alias Not Found",
		"StatusMessage":"Alias is not in use."
	}

Response properties can be found inside Response.php/class. Results of some functions are returned using "StatusMessage". 

## License

This project is dedicated to the public domain under [CC0 1.0 Universal](https://creativecommons.org/publicdomain/zero/1.0/).

To the fullest extent permitted by law, you may use, copy, modify, distribute, sell, sublicense, and otherwise do anything you wish with this code, without asking permission or providing attribution.

See the [CC0 1.0 legal text](https://creativecommons.org/publicdomain/zero/1.0/legalcode) for details.
