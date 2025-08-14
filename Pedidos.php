<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("conexion.php");

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"] ?? '';
    $producto = $_POST["producto"] ?? '';
    $cantidad = $_POST["cantidad"] ?? '';
    $direccion = $_POST["direccion"] ?? '';

    if (!empty($nombre) && !empty($producto) && !empty($cantidad) && !empty($direccion)) {
        $stmt = $conn->prepare("INSERT INTO pedidos (nombre, producto, cantidad, direccion) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nombre, $producto, $cantidad, $direccion);
        $stmt->execute();
        $stmt->close();
        header("Location: Pedidos.php");
        exit();
    }
}

// Obtener pedidos
$resultado = $conn->query("SELECT * FROM pedidos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Pedidos - Proyecto Integrador</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="icon.png">

    <style>
        /*Encabezado*/
        .header {
            background-image: url(Portada_new.png);
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 100px 0;
        }

            .header h1 {
                font-size: 48px;
                margin: 0;
            }

        /*Nav barr*/
        .nav {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #111;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }

            .nav a {
                cursor: pointer;
                padding: 10px 15px;
                text-decoration: none;
                font-size: 20px;
                color: #818181;
                display: block;
                transition: 0.3s;
            }
                .nav a:hover {
                    color: #ffffff;
                }

        .main {
            transition: margin-left .5s;
            padding: 16px;
        }

        .closebtn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }

        /*footer*/
        .footer {
            background-color: #f8f8f8;
            padding: 20px 0;
            color: #333;
            text-align: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-column {
            flex: 1;
        }

        .img {
            max-width: 500px;
        }

        /*Contenedores*/
        .container {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .column {
            flex: 1;
            text-align: center;
            padding: 20px;
        }

            .column h2 {
                margin-bottom: 10px;
            }

            .column p {
                margin-bottom: 20px;
            }

            .column img {
                max-width: 100%;
            }

        .formulario, .tabla-pedidos {
            background-color: white;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .formulario h2, .tabla-pedidos h2 {
            margin-top: 0;
        }

        form input, form textarea, form select {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        form input[type="submit"] {
            background-color: #005f99;
            color: white;
            border: none;
            cursor: pointer;
            padding: 10px;
        }

        form input[type="submit"]:hover {
            background-color: #004777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        table th {
            background-color: #005f99;
            color: white;
        }
    </style>
</head>

<body style="background-color: #E9F1FA">

    <div class="nav" id="mynav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="Integradora.html">Inicio</a>
        <a href="Servicios.html">Servicios</a>
        <a href="RS.html">Redes Sociales</a>
        <a href="Pedidos.php">Pedidos</a>
    </div>

    <div class="main">
        <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776;</span>
    </div>

    <script>
        function openNav() {
            document.getElementById("mynav").style.width = "250px";
            document.getElementsByClassName("main")[0].style.marginLeft = "250px";
        }

        function closeNav() {
            document.getElementById("mynav").style.width = "0";
            document.getElementsByClassName("main")[0].style.marginLeft = "0";
        }
    </script>

    <header class="header">
        <h1>Pedidos</h1>
    </header>

    <div class="container" style="display: block; max-width: 800px;">

        <div class="formulario">
            <h2>Realizar Pedido</h2>
            <form method="POST" action="">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>

                <label>Producto:</label>
                <input type="text" name="producto" required>

                <label>Cantidad:</label>
                <input type="number" name="cantidad" min="1" required>

                <label>Dirección:</label>
                <textarea name="direccion" rows="3" required></textarea>

                <input type="submit" value="Enviar Pedido">
            </form>
        </div>

        <div class="tabla-pedidos">
            <h2>Pedidos Registrados</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Dirección</th>
                </tr>
                <?php
                if ($resultado->num_rows > 0) {
                    while ($fila = $resultado->fetch_assoc()) {
                        echo "<tr>
                            <td>{$fila['id']}</td>
                            <td>{$fila['nombre']}</td>
                            <td>{$fila['producto']}</td>
                            <td>{$fila['cantidad']}</td>
                            <td>{$fila['direccion']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay pedidos aún</td></tr>";
                }
                ?>
            </table>
        </div>

    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <img src="Footer2.png" alt="img" class="img">
                </div>
                <div class="footer-column">
                    <h3>Contacto</h3>
                    <p>Teléfono: ## #### ####</p>
                    <p>Correo: equipo7@gmail.com</p>
                    <p>Horario: Lunes-Viernes, 9am - 5pm</p>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
