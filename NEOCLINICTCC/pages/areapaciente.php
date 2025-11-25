<?php
require 'conexao.php'; // conexão com o banco

$msg = '';
// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuarioId = $_SESSION['usuario_id'];
$nomePaciente = $_SESSION['usuario_nome'] ?? "Paciente";

// AGENDAR NOVA CONSULTA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $especialidade = $_POST['especialidade'];
    $medico = $_POST['medico'];
    $dataConsulta = $_POST['dataConsulta'];

    // Horário fictício (você pode deixar o usuário escolher)
    $horaConsulta = '09:00:00';

    $stmt = $pdo->prepare("INSERT INTO consultas (id_paciente, nome_medico, especialidade, data_consulta, hora_consulta) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$usuarioId, $medico, $especialidade, $dataConsulta, $horaConsulta]);
}

// BUSCAR CONSULTAS DO PACIENTE
$stmt = $pdo->prepare("SELECT * FROM consultas WHERE id_paciente = ? ORDER BY data_consulta DESC");
$stmt->execute([$usuarioId]);
$consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NeoClínica | Área do Paciente</title>
  <link rel="stylesheet" href="../css/styleareapaciente.css" />
  <script defer src="../js/paciente.js"></script>
</head>
<body>
  <aside class="sidebar">
    <div class="logo">
      <img src="../img/logo.png" alt="NeoClínica" />
      <h2>NeoClínica</h2>
      <p class="painel-label">Área do Paciente</p>
    </div>

    <nav class="menu">
      <ul>
        <li class="active" data-section="consultas">📅 Consultas</li>
        <li data-section="historico">📖 Histórico</li>
        <li data-section="exames">🧾 Resultados Exames</li>
        <li data-section="nova-consulta">🩺 Nova Consulta</li>
        <li><a href="../index.php" class="sair">🚪 Sair</a></li>
      </ul>
    </nav>
  </aside>

  <main>
    <header class="admin-header">
      <h1>Bem-vindo(a), <span id="nomePaciente"><?= htmlspecialchars($nomePaciente) ?></span>!</h1>
    </header>

    <!-- CONSULTAS -->
    <section id="consultas" class="secao ativa">
      <div class="card">
        <h2>📅 Consultas Agendadas</h2>
        <table>
          <thead>
            <tr>
              <th>Data</th>
              <th>Horário</th>
              <th>Médico</th>
              <th>Especialidade</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($consultas) === 0): ?>
              <tr><td colspan="5">Nenhuma consulta agendada.</td></tr>
            <?php else: ?>
              <?php foreach ($consultas as $c): ?>
                <tr>
                  <td><?= date('d/m/Y', strtotime($c['data_consulta'])) ?></td>
                  <td><?= date('H:i', strtotime($c['hora_consulta'])) ?></td>
                  <td><?= htmlspecialchars($c['nome_medico']) ?></td>
                  <td><?= htmlspecialchars($c['especialidade']) ?></td>
                  <td><?= htmlspecialchars($c['status']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- NOVA CONSULTA -->
    <section id="nova-consulta" class="secao">
      <div class="card">
        <h2>🩺 Marcar Nova Consulta</h2>
        <form id="formConsulta" class="formulario" method="POST" action="">
          <label>Especialidade:
            <select id="especialidade" name="especialidade" required>
              <option value="">Selecione</option>
              <option>Clínico Geral</option>
              <option>Cardiologia</option>
              <option>Dermatologia</option>
              <option>Ortopedia</option>
              <option>Pediatria</option>
            </select>
          </label>

          <label>Médico:
            <select id="medico" name="medico" required>
              <option value="">Selecione</option>
              <option>Dr. João Lima</option>
              <option>Dra. Maria Alves</option>
              <option>Dr. Paulo Santos</option>
            </select>
          </label>

          <label>Data:
            <input type="date" id="dataConsulta" name="dataConsulta" required />
          </label>

          <button type="submit" class="btn">Agendar Consulta</button>
        </form>
      </div>
    </section>
  </main>
</body>
</html>
