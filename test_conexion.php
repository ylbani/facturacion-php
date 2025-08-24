<?php
// Archivo: test_conexion.php
// Propósito: Un script simple para probar únicamente la conexión a la base de datos.

echo "<h1>Prueba de Conexión a la Base de Datos</h1>";

// Incluir el archivo de configuración de la base de datos.
// La ruta '../config/database.php' no funcionará aquí porque estamos en la raíz.
// Debemos usar la ruta directa.
require_once 'config/database.php';

echo "<p>Intentando incluir 'config/database.php'...</p>";

// Verificar si la clase Database existe después de la inclusión.
if (class_exists('Database')) {
    echo "<p style='color: green;'>Éxito: El archivo 'config/database.php' y la clase 'Database' se cargaron correctamente.</p>";
} else {
    echo "<p style='color: red;'>Error Crítico: No se pudo encontrar la clase 'Database'. Verifica la ruta y el contenido de 'config/database.php'.</p>";
    exit;
}

echo "<p>Creando una nueva instancia de la clase Database...</p>";
$database = new Database();

echo "<p>Intentando obtener la conexión con getConnection()...</p>";
$db = $database->getConnection();

// Si el script llega hasta aquí, la conexión fue exitosa porque 
// la función getConnection() detiene la ejecución con die() si falla.
if ($db) {
    echo "<h2 style='color: green;'>¡CONEXIÓN EXITOSA!</h2>";
    echo "<p>La aplicación puede conectarse a la base de datos PostgreSQL sin problemas.</p>";
    echo "<p>Si sigues teniendo problemas en la aplicación, el error no está en las credenciales, sino en cómo los otros archivos de la API están incluyendo la configuración o manejando los datos.</p>";
} else {
    // Este bloque teóricamente no debería ejecutarse si la conexión falla,
    // debido al 'die()' en el archivo de configuración, pero lo dejamos por si acaso.
    echo "<h2 style='color: red;'>FALLO LA CONEXIÓN.</h2>";
    echo "<p>No se pudo establecer una conexión con la base de datos.</p>";
}

?>
