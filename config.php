<?php
define("DB_SERVER", "mysql-suryabusiness152-51fa.f.aivencloud.com");
define("DB_USERNAME", "avnadmin");
define("DB_PASSWORD", "AVNS_0k6JgSDkoQC0S2LicWW");
define("DB_NAME", "registered");
define("port", "26959");

# Connection
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME , port);

# Check connection
if (!$link) {
  die("Connection failed: " . mysqli_connect_error());
}
?>