<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarea PHP - GET y POST</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 40px;
        }
        h1 { color: #0056b3; }
        nav { margin-bottom: 20px; }
        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: white;
            background-color: #0056b3;
            padding: 8px 15px;
            border-radius: 4px;
        }
        nav a:hover { background-color: #004494; }
        .resultado {
            background-color: #e8f4f8;
            padding: 15px;
            border-left: 4px solid #0056b3;
            margin-top: 20px;
            border-radius: 0 4px 4px 0;
        }
        form {
            margin-top: 20px;
            background: white;
            border: 1px solid #ddd;
            padding: 20px;
            width: 100%;
            max-width: 400px;
            border-radius: 5px;
        }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input {
            display: block;
            margin-bottom: 15px;
            width: 90%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

    <h1>Navegación (Método GET)</h1>
    <p>Haz clic en los enlaces para enviar datos por la URL.</p>
    
    <nav>
        <a href="index.php?seccion=Inicio">Inicio</a>
        <a href="index.php?seccion=Unidades">Unidades</a>
        <a href="index.php?seccion=Contacto">Contacto</a>
    </nav>

    <?php
    // El servidor recibe y muestra la sección seleccionada por GET
    if (isset($_GET['seccion'])) {
        // htmlspecialchars() evita vulnerabilidades de seguridad básicas
        $seccion = htmlspecialchars($_GET['seccion']);
        echo "<div class='resultado'><h3>Has seleccionado la sección: $seccion</h3></div>";
    }
    ?>

    <hr style="margin: 40px 0; border: 1px solid #ddd;">

    <h1>Formulario de Contacto (Método POST)</h1>
    <p>Ingresa tus datos para enviarlos de forma oculta al servidor.</p>

    <form action="index.php" method="POST">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Ej. William Barroso" required>
        
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
        
        <button type="submit">Enviar Datos</button>
    </form>

    <?php
    // El servidor recibe y muestra los datos ingresados por POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = htmlspecialchars($_POST['nombre']);
        $correo = htmlspecialchars($_POST['correo']);
        
        echo "<div class='resultado'>";
        echo "<h3>Datos recibidos correctamente:</h3>";
        echo "<p><strong>Nombre:</strong> $nombre</p>";
        echo "<p><strong>Correo electrónico:</strong> $correo</p>";
        echo "</div>";
    }
    ?>

</body>
</html>