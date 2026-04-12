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
                <form action="inicio_sesion.php" method="POST">
                    <h2>Inicio de sesion</h2>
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
                    ?>
                    <div class="inputbox">
                        <ion-icon name="person-outline"></ion-icon>
                        <input type="text" name="user" required>
                        <label for="">Usuario</label>
                    </div>
                    <div class="inputbox">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input type="password" name= "clave" required>
                        <label for="">Contraseña</label>
                    </div>
                    <button>Iniciar</button>
                    <div class="register">
                        <p>No tienes cuenta? <a href="index_registro.php">Registrate</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>