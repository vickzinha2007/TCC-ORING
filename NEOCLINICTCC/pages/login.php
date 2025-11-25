<?php
require 'conexao.php'; // conexão com o banco

$msg = '';
// Se já estiver logado, redireciona
if (isset($_SESSION['usuario'])) {
  header("Location: areapaciente.php");
  exit;
}

// ====== LOGIN ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $senha = $_POST['senha'];
  $role = $_POST['role'];

  // Consulta o usuário conforme o tipo
  $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND tipo_usuario = ?");
  $stmt->execute([$email, $role]);
  $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['usuario'] = [
      'id' => $usuario['id'],
      'nome' => $usuario['nome'],
      'email' => $usuario['email'],
      'tipo' => $usuario['tipo_usuario']
    ];

    // Redireciona para a página certa
    if ($role === 'admin') {
      header("Location: admin.php");
    } else {
      header("Location: areapaciente.php");
    }
    exit;
  } else {
    $erro = "E-mail ou senha incorretos.";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | NeoClínica</title>

  <link rel="stylesheet" href="../css/stylelogin.css">
  <link rel="stylesheet" href="../css/sidebar.css">
</head>

<body class="auth-page">

  <!-- ===== BARRA LATERAL ===== -->
  <aside class="sidebar">
    <a href="../index.php" class="logo">
      <img src="../img/logo.png" alt="NeoClínica">
      NeoClínica
    </a>
    <ul>
      <li><a href="../index.php">Home</a></li>
     
      <li><a href="../index.php#agendamento">Consulta Online</a></li>

      <li><a href="login.php" class="active">Login</a></li>
    </ul>
  </aside>

  <!-- ===== CONTEÚDO ===== -->
  <main class="main-content auth-container">
    <h1>Área de Login</h1>
    <p>Escolha o tipo de acesso:</p>

    <div class="role-buttons">
      <button class="role-btn" onclick="selectRole('paciente')">Paciente</button>
      <button class="role-btn" onclick="selectRole('admin')">Administrador</button>
    </div>

    <form id="login-form" class="hidden" method="POST" autocomplete="off">
      <input type="hidden" name="role" id="roleField" value="">
      <h2 id="role-title"></h2>

      <label>Email:
        <input type="email" id="email" name="email" required>
      </label>

      <label>Senha:
        <input type="password" id="senha" name="senha" required>
      </label>

      <button type="submit" class="btn">Entrar</button>

      <?php if (!empty($erro)): ?>
        <p class="error-msg"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>
    </form>

    <p style="margin-top: 1rem;">Não tem conta?
      <a href="cadastro.php" style="color:#14406b; text-decoration:none; font-weight:600;">Cadastre-se</a>
    </p>
  </main>

  <!-- ===== RODAPÉ ===== -->
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <img src="../img/logo.png" alt="NeoClínica" class="brand-img sm">
        <p>© 2025 NeoClínica. Todos os direitos reservados.</p>
      </div>

      <div>
        <h5>Links</h5>
        <ul>
          <li><a href="../index.php#especialidades">Especialidades</a></li>
          <li><a href="../index.php#planos">Planos</a></li>
          <li><a href="login.php">Área Restrita</a></li>
        </ul>
      </div>

      <div>
        <h5>Redes</h5>
        <p>WhatsApp / Instagram / Facebook</p>
      </div>
    </div>
  </footer>

  <script>
    let selectedRole = "";

    function selectRole(role) {
      selectedRole = role;
      document.getElementById("roleField").value = role;
      document.getElementById("role-title").textContent =
        role === "paciente" ? "Login do Paciente" : "Login do Administrador";
      document.getElementById("login-form").classList.remove("hidden");
    }
  </script>
</body>
</html>
