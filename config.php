
<?php
//$hote = '127.0.0.1';
//$port = '1521'; // port par défaut
//$service = 'orcl';
//$utilisateur = 'root';
//$motdepasse = '';
//define("DSN", "mysql:host=localhost;charset=utf8;dbname=c1451538c_senelec");
define("DSN", "mysql:host=localhost;charset=utf8;dbname=gestion_produits");
//define("DSN", "oci:dbname=//localhost:1521/gestionformation");
/*
$tns = "
(DESCRIPTION =
    (ADDRESS_LIST =
      (ADDRESS = (PROTOCOL = TCP)(HOST = localhost)(PORT = 1521))
    )
    (CONNECT_DATA =
      (SERVICE_NAME = orcl)
    )
  )
       ";
define("DB_USER", "fred");
define("DB_PASS", "flintstone");
define("DSN","oci:dbname= ".$tns);
*/
// define("DB_USER", "c1451538c_eiffage");
// define("DB_PASS", "passer123@*#");

define("DB_USER", "root");
define("DB_PASS", "");
?>
