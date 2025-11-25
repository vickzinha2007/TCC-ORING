<?php
// Exemplo de verificação de sessão (opcional, pode ativar depois)
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: login.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NeoClínica | Painel Administrativo</title>
  <link rel="stylesheet" href="/css/styleadmin.css" />
  <script defer src="js/admin.js"></script>
</head>
<body>
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="logo">
      <img src="img/logo.png" alt="NeoClínica">
      <h2>NeoClínica</h2>
      <p class="painel-label">Admin</p>
    </div>

    <nav class="menu">
      <ul>
        <li class="active" data-section="usuarios">👥 Usuários</li>
        <li data-section="agendamentos">📅 Agendamentos</li>
        <li data-section="relatorios">📊 Relatórios</li>
        <li><a href="../index.php" class="sair">🚪 Sair</a></li>
      </ul>
    </nav>
  </aside>

  <!-- CONTEÚDO PRINCIPAL -->
  <main>
    <header class="admin-header">
      <h1>Bem-vindo(a), Administrador</h1>
      <button class="btn btn-add" id="btnNovo">+ Novo Usuário</button>
    </header>

    <!-- SEÇÃO USUÁRIOS -->
    <section id="usuarios" class="secao ativa">
      <div class="card">
        <h2>👥 Gerenciar Usuários</h2>
        <table>
          <thead>
            <tr>
              <th>Nome</th>
              <th>Tipo</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody id="tabelaUsuarios">
            <?php
            // Exemplo de usuários (poderá vir do banco depois)
            $usuarios = [
              ["nome" => "Maria Silva", "tipo" => "Paciente"],
              ["nome" => "João Pereira", "tipo" => "Paciente"],
              ["nome" => "Dr. João Lima", "tipo" => "Médico"],
              ["nome" => "Dra. Ana Ribeiro", "tipo" => "Médico"]
            ];

            foreach ($usuarios as $u) {
              echo "<tr>
                      <td>{$u['nome']}</td>
                      <td>{$u['tipo']}</td>
                      <td><button class='btn btn-small remover'>Remover</button></td>
                    </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- SEÇÃO AGENDAMENTOS -->
    <section id="agendamentos" class="secao">
      <div class="card">
        <h2>📅 Agendamentos Recentes</h2>
        <div id="listaAgendamentos">
          <p class="vazio">Nenhum agendamento pendente.</p>
        </div>
      </div>
    </section>

    <!-- SEÇÃO RELATÓRIOS -->
    <section id="relatorios" class="secao">
      <div class="card relatorios">
        <h2>📊 Relatórios</h2>
        <div class="grid">
          <div class="box">
            <h3>Consultas do mês</h3>
            <p>120</p>
          </div>
          <div class="box">
            <h3>Médicos ativos</h3>
            <p>10</p>
            <ul class="lista-relatorio">
              <?php
              $medicos = ["Dr. João Lima", "Dra. Ana Ribeiro", "Dr. Carlos Mendes", "Dra. Júlia Costa", "Dr. Rafael Torres", "Dra. Patrícia Silva", "Dr. Pedro Oliveira", "Dra. Marina Freitas", "Dr. Gustavo Nunes", "Dra. Larissa Souza"];
              foreach ($medicos as $m) echo "<li>$m</li>";
              ?>
            </ul>
          </div>
          <div class="box">
            <h3>Pacientes cadastrados</h3>
            <p>350</p>
            <ul class="lista-relatorio">
              <?php
              $pacientes = ["Maria Silva", "João Pereira", "Ana Costa", "Bruno Carvalho", "Fernanda Alves", "Lucas Mendes", "Camila Torres", "Roberta Souza", "Felipe Lima", "Beatriz Gonçalves"];
              foreach ($pacientes as $p) echo "<li>$p</li>";
              ?>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
