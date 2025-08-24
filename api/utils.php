<?php
// Archivo: api/utils.php (NUEVO ARCHIVO)
// Crea este archivo dentro de tu carpeta 'api/'.

function handle_file_upload($file_input_name) {
    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $file_name = uniqid() . '-' . basename($_FILES[$file_input_name]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validaciones
        $check = getimagesize($_FILES[$file_input_name]["tmp_name"]);
        if ($check === false) {
            return ["error" => "El archivo no es una imagen válida."];
        }
        if ($_FILES[$file_input_name]["size"] > 5000000) { // 5MB
            return ["error" => "El archivo es demasiado grande (máx 5MB)."];
        }
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
            return ["error" => "Solo se permiten archivos JPG, JPEG, PNG y GIF."];
        }

        if (move_uploaded_file($_FILES[$file_input_name]["tmp_name"], $target_file)) {
            // Devolver la ruta relativa para guardarla en la BD
            return ["url" => "uploads/" . $file_name];
        } else {
            return ["error" => "Hubo un error al subir el archivo."];
        }
    }
    return null; // No se subió ningún archivo nuevo
}
?>