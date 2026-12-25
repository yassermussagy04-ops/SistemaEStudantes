<?php
require 'includes/auth.php';
require 'config/database.php';

$total_estudantes = $pdo->query("SELECT COUNT(*) FROM estudante")->fetchColumn();
$total_cursos     = $pdo->query("SELECT COUNT(*) FROM curso")->fetchColumn();
$total_matriculas = $pdo->query("SELECT COUNT(*) FROM matricula")->fetchColumn();
$total_pendentes  = $pdo->query("SELECT COUNT(*) FROM matricula WHERE estado = 'PENDENTE'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão Académica</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Agbalumo&family=Lilita+One&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body >

<a class="item-sair" href="Admin/logout.php">
    <img src="assets/images/seta.png" alt="Seta-saida">
    <span>Sair</span>
</a>
    <!-- navegação -->

   <div class="navbar-topo">
    <div class="icon-navbar">
        <a href="index.php"><img src="assets/images/home.png" alt="Home"></a>
    </div>
    <div class="icon-navbar">
        <a href="estudante.php"><img src="assets/images/estudante.png" alt="Estudantes"></a>
    </div>
    <div class="icon-navbar">
        <a href="curso.php"><img src="assets/images/curso.png" alt="Cursos"></a>
    </div>
    <div class="icon-navbar">
        <a href="matricula.php"><img src="assets/images/matricula.png" alt="Matrículas"></a>
    </div>
</div>

    <!-- Conteúdo principal -->
    <div class="main-content">
       
    <div>
      <div class = "slide-container">

        <div class="slide-content">
         <h2>Seja Bem-vindo! <br> Sr. <?= htmlspecialchars($_SESSION['admin']['nome']) ?>.</h2>
        </div>

      </div>
       
    </div>
        <!-- Barra superior--> 
      <div class="card-structure">

    
        <a href="estudante.php" class="card-header">
        <div class="card-center">
            <img src="assets/images/estudante.png" alt="Ir para Estudantes">
</div>
        <p class="card-legenda">Estudantes</p>
        <p class="card-legenda"><?= $total_estudantes ?></p>
</a>

    
        <a href="curso.php" class="card-header">
          <div class="card-center">
            <img src="assets/images/curso.png" alt="Ir para Cursos">
</div>
        <p class="card-legenda">Cursos</p>
       	<p class="card-legenda"><?= $total_cursos ?></p>
</a>

    
        <a href="matricula.php" class="card-header">
          <div class="card-center">
            <img src="assets/images/matricula.png" alt="Ir para Matrículas">
</div>
        <p class="card-legenda">Matrículas</p>
        <p class="card-legenda"><?= $total_matriculas ?></p>
</a>

   
        <a href="matricula_pendente.php" class="card-header">
          <div class="card-center">
            <img src="assets/images/matricula.png" alt="Ir para Matrículas">
</div>
        <p class="card-legenda">Matrículas Pendentes</p>
        <p class="card-legenda"><?= $total_pendentes ?></p>
</a>

</div>
        <!-- Conteúdo do Dashboard -->
      



    </div>
  
          <footer class="footer">

    <!-- Coluna 1: Identificação -->
    <div class="footer-col">
        <h2>Sistema de Gestão Académica</h2>
        <p>
            Uma plataforma para facilitar a gestão
            de estudantes, cursos e matrículas.
        </p>
    </div>

    <!-- Coluna 2: Informações -->
    <div class="footer-col">
        <h3>Informações do Sistema</h3>
        <p>
            Faz o gerenciamento de estudantes,
            cursos e matrículas de forma eficiente.
        </p>
    </div>

    <!-- Coluna 3: Serviços -->
    <div class="footer-col">
        <h3>Serviços disponíveis</h3>

        <div class="footer-item">
            <img src="assets/images/estudante.png" alt="">
            <span>Gerenciamento de estudantes</span>
        </div>

        <div class="footer-item">
            <img src="assets/images/curso.png" alt="">
            <span>Gerenciamento de cursos</span>
        </div>

        <div class="footer-item">
            <img src="assets/images/matricula.png" alt="">
            <span>Gerenciamento de matrículas</span>
        </div>
    </div>

    <!-- Coluna 4: Contactos -->
    <div class="footer-col">
        <h3>Contacto</h3>

        <div class="footer-item">
            <img src="assets/images/phone.png" alt="">
            <span>+258 84 4566 789</span>
        </div>

        <div class="footer-item">
            <img src="assets/images/email.png" alt="">
            <span>info@sistemaacademico.com</span>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© 2026 Sistema de Gestão Académica.Created by Yasser Mussagy.</p>
    </div>

</footer>
        
</body>
</html>