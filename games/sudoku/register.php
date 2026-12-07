<?php
require 'db.php';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $profilePicName = null;

    // Manejar imagen
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['profile_pic']['tmp_name'];
        $originalName = basename($_FILES['profile_pic']['name']);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $profilePicName = uniqid() . "." . $extension;
        $uploadPath = 'uploads/' . $profilePicName;

        if (!move_uploaded_file($tmpName, $uploadPath)) {
            die("Error al subir la imagen.");
        }
    }

    // Insertar usuario
    $stmt = $pdo->prepare("INSERT INTO users (username, password, profile_pic) VALUES (?, ?, ?)");
    if ($stmt->execute([$username, $password, $profilePicName])) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error al registrar el usuario.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Sudoku - Registro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #f0f0f0;
            border-radius: 8px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        input[type=text], input[type=password] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #27ae60;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background: #219150;
        }
        .message {
            margin-bottom: 15px;
            color: red;
        }
        .login-link {
            margin-top: 20px;
            display: block;
            font-size: 16px;
            color: #27ae60;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Registro de usuario</h2>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" action="register.php">
    <label>Usuario:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Foto de perfil:</label><br>
    <input type="file" name="profile_pic" accept="image/*"><br><br>

    <button type="submit" name="register">Registrar</button>
</form>


<a href="index.php" class="login-link">¿Ya tienes cuenta? Inicia sesión aquí</a>

</body>
</html>
