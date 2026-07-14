<?php

$host = "mysql";
$user = "root";
$password = "0101013";
$database = "practica7";

$conn = new mysqli($host, $user, $password, $database);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Practica 7 Docker</title>
</head>

<body>

<h1>Hola Mundo</h1>

<?php

if ($conn->connect_error) {
    echo "<p>No se pudo conectar a MySQL.</p>";
} else {
    echo "<p>Conexión exitosa a MySQL.</p>";
}

?>

</body>

</html>