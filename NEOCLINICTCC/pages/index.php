<?php
$host = 'localhost';
$dbname = 'neoclinica'; // altere se o banco tiver outro nome
$user = 'root';
$pass = ''; // senha do XAMPP ou WAMP, se houver

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>NeoClínica — Atendimento Médico</title>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Style -->
  <link rel="stylesheet" href="../css/style.css">

  <link rel="icon" href="../img/logo.png">
</head>
<body>

<!-- MAIN -->
<main class="main-content">
  <!-- Aqui vai todo o conteúdo que estava na página -->
</main>

<!-- HEADER -->
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php">
      <img src="img/logo.png" alt="NeoClínica" class="brand-img">
      <span class="brand-text">NeoClínica</span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Abrir menu">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav" id="mainNav">
      <ul class="nav-list">
        <li><a href="#sobre">Sobre</a></li>
        <li><a href="#especialidades">Especialidades</a></li>
        <li><a href="#beneficios">Benefícios</a></li>
        <li><a href="#planos">Planos</a></li>
        <li><a href="#agendamento">Consulta Online</a></li>
        <li><a href="#contato">Contato</a></li>
        <li><a href="cadastro.php" class="btn btn-outline">Cadastre-se</a></li>
        <li><a href="login.php" class="btn btn-outline">Login</a></li>
      </ul>
    </nav>
  </div>
</header>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-overlay"></div>
  <div class="container hero-inner">
    <div class="hero-content">
      <p class="eyebrow">Telemedicina 24 horas</p>
      <h1>Atendimento Médico a <span>Qualquer Hora</span>, em Qualquer Lugar</h1>
      <p class="lead">Consultas online, agendamento e acompanhamento com especialistas — cuidado humano e tecnologia.</p>
      <div class="hero-ctas">
        <a href="#planos" class="btn btn-primary">Conheça nossos planos</a>
        <a href="#agendamento" class="btn btn-secondary">Agende sua consulta online</a>
      </div>
    </div>

    <div class="hero-visual">
      <div class="price-badge">Planos a partir de <strong>R$ 29,90</strong></div>
    </div>
  </div>
</section>

<!-- SOBRE -->
<section id="sobre" class="section">
  <div class="container">
    <div class="section-grid about-grid">
      <div>
        <h2>Sobre a NeoClínica</h2>
        <p>A NeoClínica combina atendimento humanizado com tecnologia. Nossa missão é oferecer
        cuidado integral com profissionais qualificados e processos seguros.</p>

        <div class="values">
          <div>
            <h4>Missão</h4>
            <p>Atender com excelência e empatia.</p>
          </div>
          <div>
            <h4>Visão</h4>
            <p>Ser referência em saúde digital e presencial.</p>
          </div>
          <div>
            <h4>Valores</h4>
            <p>Ética, segurança, inovação e respeito.</p>
          </div>
        </div>
      </div>

      <div class="about-img">
        <img src="img/clinicageral.png" alt="Clínica">
      </div>
    </div>
  </div>
</section>


 <!-- ESPECIALIDADES MÉDICAS -->
<section id="especialidades" class="section section-dark">
  <div class="container">
    <h2 class="center">Especialidades Médicas</h2>

    <div class="specialties-grid">
      <div class="specialty-card">
        <img src="/img/Cardiologia.png" alt="Cardiologia">
        <div class="specialty-label">Cardiologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/demartologia.png" alt="Dermatologia">
        <div class="specialty-label">Dermatologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Endocrinologia.png" alt="Endocrinologia">
        <div class="specialty-label">Endocrinologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Gastroenterologia.png" alt="Gastroenterologia">
        <div class="specialty-label">Gastroenterologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/ortopedia.png" alt="Ortopedia">
        <div class="specialty-label">Ortopedia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Ginecologia.png" alt="Ginecologia">
        <div class="specialty-label">Ginecologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Neurologia.png" alt="Neurologia">
        <div class="specialty-label">Neurologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Oftalmologia.png" alt="Oftalmologia">
        <div class="specialty-label">Oftalmologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Ginecologia.png" alt="Ginecologia">
        <div class="specialty-label">Ginecologia</div>
      </div>
      <div class="specialty-card">
        <img src="/img/pediatria.png" alt="Pediatria">
        <div class="specialty-label">Pediatria</div>
      </div>
      <div class="specialty-card">
        <img src="/img/clinicogeral.png" alt="Clínico Geral">
        <div class="specialty-label">Clínico Geral</div>
      </div>
      <div class="specialty-card">
        <img src="/img/Nutricionista.png" alt="Nutricionista">
        <div class="specialty-label">Nutricionista</div>
      </div>
    </div>
  </div>
</section>

<!-- BENEFÍCIOS -->
<section id="beneficios" class="section">
  <div class="container">
    <h2 class="center">Conheça nossos benefícios</h2>
    <div class="grid benefits-grid">
      <div class="card benefit"><h4>Consulta Online</h4><p>Atendimento remoto com rapidez.</p></div>
      <div class="card benefit"><h4>Pronto Atendimento</h4><p>Equipe para atendimentos presenciais quando necessário.</p></div>
      <div class="card benefit"><h4>Receitas Digitais</h4><p>Emissão e download em PDF.</p></div>
      <div class="card benefit"><h4>Descontos e Planos</h4><p>Planos acessíveis com benefícios exclusivos.</p></div>
    </div>
  </div>
</section>

<!-- PLANOS -->
<section id="planos" class="section section-dark">
  <div class="container">
    <h2 class="center">Planos de Saúde Atendidos</h2>
    <p class="center subtext">A clínica realiza atendimentos pelos principais convênios do país</p>

    <div class="plan-grid">
      <div class="plano-saude"><img src="../img/unimed.png" alt="Unimed"></div>
      <div class="plano-saude"><img src="../img/amil.png" alt="Amil"></div>
      <div class="plano-saude"><img src="../img/bradesco.png" alt="Bradesco Saúde"></div>
      <div class="plano-saude"><img src="../img/sulamerica.png" alt="SulAmérica"></div>
      <div class="plano-saude"><img src="../img/notredame.png" alt="NotreDame Intermédica"></div>
      <div class="plano-saude"><img src="../img/cassi.png" alt="Cassi"></div>
    </div>

    <div class="voltar-topo">
      <a href="#especialidades" class="btn-voltar">↑ Voltar ao Início</a>
    </div>
  </div>
</section>

<!-- AGENDAMENTO -->
<section id="agendamento" class="section">
  <div class="container">
    <h2 class="center">Agende sua Consulta Online</h2>
    <form id="formAgendamento" class="form-agendamento" method="post" action="agendar.php">
      <div class="form-grid">
        <label>Especialidade
          <select name="especialidade" required>
            <option value="">Selecione</option>
            <option value="clinica">Clínica Geral</option>
            <option value="pediatria">Pediatria</option>
            <option value="cardio">Cardiologia</option>
            <option value="dermato">Dermatologia</option>
          </select>
        </label>

        <label>Médico
          <select name="medico" required>
            <option value="">Selecione o médico</option>
            <option value="ana-souza">Dra. Ana Souza — Cardiologia</option>
            <option value="felipe-mendes">Dr. Felipe Mendes — Dermatologia</option>
            <option value="camila-ribeiro">Dra. Camila Ribeiro — Endocrinologia</option>
            <option value="lucas-nogueira">Dr. Lucas Nogueira — Gastroenterologia</option>
            <option value="paulo-martins">Dr. Paulo Martins — Ortopedia</option>
            <option value="bruna-carvalho">Dra. Bruna Carvalho — Ginecologia</option>
            <option value="renato-alves">Dr. Renato Alves — Neurologia</option>
            <option value="larissa-pires">Dra. Larissa Pires — Oftalmologia</option>
            <option value="juliana-moreira">Dra. Juliana Moreira — Pediatria</option>
            <option value="rafael-costa">Dr. Rafael Costa — Clínico Geral</option>
            <option value="patricia-lima">Dra. Patrícia Lima — Nutricionista</option>
          </select>
        </label>

        <label>Data <input type="date" name="data" required></label>
        <label>Horário <input type="time" name="horario" required></label>

        <label class="full">Nome completo <input type="text" name="nome" placeholder="Seu nome" required></label>
        <label class="full">Telefone ou WhatsApp <input type="tel" name="telefone" placeholder="(xx) xxxxx-xxxx" required></label>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Confirmar Agendamento</button>
        <button type="reset" class="btn btn-outline">Limpar</button>
      </div>
    </form>
    <div id="agendamentoFeedback" class="feedback" aria-live="polite"></div>
  </div>
</section>

<!-- CONTATO -->
<section id="contato" class="section section-dark">
  <div class="container">
    <h2 class="center">Fale Conosco</h2>
    <div class="contact-grid">
      <form id="formContato" class="form-contact" method="post" action="contato.php">
        <input type="text" name="nome" placeholder="Seu nome" required>
        <input type="email" name="email" placeholder="Seu e-mail" required>
        <textarea name="mensagem" placeholder="Sua mensagem" rows="5" required></textarea>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
        </div>
        <div id="contatoFeedback" class="feedback" aria-live="polite"></div>
      </form>

      <div class="contact-info">
        <h4>Contato</h4>
        <p><strong>Telefone:</strong> (11) 99999-9999</p>
        <p><strong>E-mail:</strong> contato@neoclinica.com.br</p>
        <p><strong>Endereço:</strong> Rua da Saúde, 123 - São Paulo / SP</p>
      </div>
    </div>
  </div>
  <a href="cadastro.php" class="btn-voltar">← Voltar</a>
</section>

<!-- RODAPÉ -->
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <img src="img/logo.png" alt="NeoClínica" class="brand-img sm">
      <p>© 2025 NeoClínica. Todos os direitos reservados.</p>
    </div>

    <div>
      <h5>Links</h5>
      <ul>
        <li><a href="#especialidades">Especialidades</a></li>
        <li><a href="#planos">Planos</a></li>
        <li><a href="login.php">Área Restrita</a></li>
      </ul>
    </div>

    <div>
      <h5>Redes</h5>
      <p>WhatsApp / Instagram / Facebook</p>
    </div>
  </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
