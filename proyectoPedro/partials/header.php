<header>
    <img class="logo" src="./img/logo-gym.png" alt="logo">

    <nav>
        <a href="index.php">Inicio</a>
        
    <?php
    if (isset($_SESSION["user_loggeado"])):?>

    <a href="dashboard.php">Opciones</a>
    </nav>
    

    <a href="logout.php" class="capsula">Cerrar sesión</a>

    <?php else: ?>
    
    </nav>
    <a href="login.php" class="capsula">Iniciar sesión</a>
        
    <?php endif; ?>
</header>

