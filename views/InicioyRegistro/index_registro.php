<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="../../assets/styles/login_style.css">
  <title>HASH TECHIE OFFICIAL</title>
</head>
<body>
    <section>
        <div class="form-box">
            <div class="form-value">
                <form action="registro.php" method="POST">
                    <h2>Registro</h2>
                    <?php
    if (isset($_GET['error'])) {
    ?>
        <p class="error">
            <?php
        echo $_GET['error']
                    ?>

        </p>
        <?php
    }

    if (isset($_GET['exito'])) {
        ?>
        <p class="exito">
            <?php
                echo $_GET['exito'];
                    
                header("refresh:1.5; url=index_sesion.php");
            ?>

        </p>
        <?php
    }
        ?>
                    
                    <div class="inputbox">
                        <ion-icon name="person-outline"></ion-icon>
                        <input type="text" name= "user" required>
                        <label for="">Usuario</label>
                    </div>

                    <div class="inputbox">
                        <ion-icon name="person-outline"></ion-icon>
                        <input type="text" name= "nombre" required>
                        <label for="">Nombre</label>
                    </div>

                    <!--correo -->
                    <div class="inputbox">
                        <ion-icon name="mail-outline"></ion-icon>
                        <input type="text" name= "correo" required>
                        <label for="">Correo</label>
                    </div>

                    <div class="inputbox">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input type="password" name= "clave"required>
                        <label for="">Contraseña</label>
                    </div>
                    <button>Registrarse</button>

                </form>
            </div>
        </div>
    </section>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>