// main.js - comportamento do site
document.addEventListener('DOMContentLoaded', function () {
  // Nav toggle
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');

  navToggle.addEventListener('click', () => {
    mainNav.classList.toggle('open');
  });

  // Smooth scroll for internal links
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href.length > 1) {
        e.preventDefault();
        document.querySelector(href).scrollIntoView({ behavior: 'smooth', block: 'start' });
        // close mobile nav if open
        if (mainNav.classList.contains('open')) mainNav.classList.remove('open');
      }
    });
  });

  // Populate doctor select depending on specialty
  const medicosPorEspecialidade = {
    clinica: ['Dr. João Silva','Dra. Maria Pereira'],
    pediatria: ['Dra. Ana Souza','Dr. Lucas Almeida'],
    cardio: ['Dr. Carlos Lima','Dra. Fernanda Rocha']
  };
  const especialidadeEl = document.getElementById('especialidade');
  const medicoEl = document.getElementById('medico');

  function atualizarMedicos(){
    const chave = especialidadeEl.value;
    medicoEl.innerHTML = '<option value="">Selecione</option>';
    if (medicosPorEspecialidade[chave]) {
      medicosPorEspecialidade[chave].forEach(nome => {
        const opt = document.createElement('option');
        opt.value = nome;
        opt.textContent = nome;
        medicoEl.appendChild(opt);
      });
    } else {
      medicoEl.innerHTML = '<option value="">Selecione a especialidade</option>';
    }
  }
  especialidadeEl.addEventListener('change', atualizarMedicos);

  // Agendamento form
  const formAg = document.getElementById('formAgendamento');
  const feedbackAg = document.getElementById('agendamentoFeedback');
  formAg.addEventListener('submit', function(e){
    e.preventDefault();
    // simple validation
    const nome = document.getElementById('nomeAg').value.trim();
    const telefone = document.getElementById('telefoneAg').value.trim();
    const especialidade = especialidadeEl.value;
    const medico = medicoEl.value;
    const data = document.getElementById('data').value;
    const horario = document.getElementById('horario').value;

    if (!nome || !telefone || !especialidade || !medico || !data || !horario) {
      feedbackAg.textContent = 'Por favor, preencha todos os campos.';
      feedbackAg.style.color = '#b00020';
      return;
    }

    // simulate booking (in real app send to server)
    feedbackAg.style.color = '#0078d7';
    feedbackAg.textContent = `Agendamento confirmado: ${data} às ${horario} com ${medico}. Entraremos em contato via ${telefone}.`;
    formAg.reset();
    medicoEl.innerHTML = '<option value="">Selecione a especialidade</option>';
    setTimeout(()=> feedbackAg.textContent = '', 10000);
  });

  // Contact form
  const formContato = document.getElementById('formContato');
  const contatoFeedback = document.getElementById('contatoFeedback');
  formContato.addEventListener('submit', function(e){
    e.preventDefault();
    const nome = document.getElementById('nomeContato').value.trim();
    const email = document.getElementById('emailContato').value.trim();
    const msg = document.getElementById('mensagemContato').value.trim();
    if (!nome || !email || !msg) {
      contatoFeedback.textContent = 'Preencha todos os campos.';
      contatoFeedback.style.color = '#b00020';
      return;
    }
    contatoFeedback.style.color = '#0078d7';
    contatoFeedback.textContent = 'Mensagem enviada! Em breve entraremos em contato.';
    formContato.reset();
    setTimeout(()=> contatoFeedback.textContent = '', 8000);
  });

  // small UX: sticky header shadow when scroll
  const header = document.querySelector('.site-header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 8) header.style.boxShadow = '0 6px 18px rgba(11,37,64,0.08)';
    else header.style.boxShadow = 'none';
  });
});
// ---- LOGIN ----
function selectRole(role) {
  const form = document.getElementById("login-form");
  const title = document.getElementById("role-title");
  form.classList.remove("hidden");
  title.textContent = "Login como " + role.charAt(0).toUpperCase() + role.slice(1);
}

// ---- CADASTRO ----
function selectCadastro(tipo) {
  const form = document.getElementById("cadastro-form");
  const title = document.getElementById("cadastro-title");
  const extra = document.getElementById("extra-fields");

  form.classList.remove("hidden");
  title.textContent = "Cadastro de " + tipo.charAt(0).toUpperCase() + tipo.slice(1);

  // campos específicos
  if (tipo === "paciente") {
    extra.innerHTML = `
      <label>Telefone:<input type="tel" required></label>
      <label>Convênio:<input type="text"></label>
    `;
  } else if (tipo === "medico") {
    extra.innerHTML = `
      <label>CRM:<input type="text" required></label>
      <label>Especialidade:<input type="text" required></label>
    `;
  } else if (tipo === "admin") {
    extra.innerHTML = `
      <label>Código de acesso:<input type="password" required></label>
    `;
  }
}
// ====== CADASTRO DE PACIENTES ======
const formCadastro = document.getElementById('formCadastro');
const cadastroFeedback = document.getElementById('cadastroFeedback');

if (formCadastro) {
  formCadastro.addEventListener('submit', function(e) {
    e.preventDefault();

    const senha = document.getElementById('senhaCadastro').value;
    const confirmarSenha = document.getElementById('confirmarSenhaCadastro').value;

    if (senha !== confirmarSenha) {
      cadastroFeedback.textContent = 'As senhas não coincidem.';
      cadastroFeedback.style.color = 'red';
      return;
    }

    // Aqui você pode adicionar integração com backend para salvar o paciente
    cadastroFeedback.textContent = 'Cadastro realizado com sucesso! Redirecionando para login...';
    cadastroFeedback.style.color = 'green';

    setTimeout(() => {
      window.location.href = 'pages/login.php';
    }, 2000); // Redireciona após 2 segundos
  });
}



