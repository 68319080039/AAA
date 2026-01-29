<?php
$conn = new PDO(
  "mysql:host=localhost;port=3307;dbname=aaa_db",
  "root",
  ""
);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>