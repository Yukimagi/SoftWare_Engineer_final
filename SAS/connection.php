<?php
$DB_severname = 'localhost';
$DB_username = 'root';
$DB_password = getenv("DB_PASSWORD");
if ($DB_password === false || $DB_password === "") {
    throw new RuntimeException("Set DB_PASSWORD in the server environment; see README.md");
}
$DB_database = 'rentsystem';
try{
    $conn = new PDO("mysql:host=$DB_severname;dbname=$DB_database", $DB_username, $DB_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch (PDOException $e){
    error_log("Database connection failed");
    http_response_code(500);
    echo "資料庫連接失敗";
}

