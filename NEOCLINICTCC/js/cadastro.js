document.addEventListener("DOMContentLoaded", () => {
  // Seleciona os elementos
  const btnPaciente = document.getElementById("btnPaciente");
  const btnAdmin = document.getElementById("btnAdmin");
  const form = document.getElementById("cadastro-form");
  const extraFields = document.getElementById("extra-fields");
  const title = document.getElementById("cadastro-title");
  const roleField = document.getElementById("roleField");
  const btnCancelar = document.getElementById("btnCancelar");
  const msg = document.getElementById("msg");

  // Função para exibir o formulário conforme o tipo
  function mostrarFormulario(tipo) {
    form.classList.remove("hidden"); // mostra o formulário
    roleField.value = tipo; // define o tipo
    msg.textContent = ""; // limpa mensagens antigas

    if (tipo === "paciente") {
      title.textContent = "Cadastro de Paciente";
      extraFields.innerHTML = `
        <label>Data de Nascimento:
          <input type="date" id="nascimento" name="nascimento" required>
        </label>

        <label>CPF:
          <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required>
        </label>

        <label>Telefone:
          <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required>
        </label>

        <label>Endereço:
          <input type="text" id="endereco" name="endereco" placeholder="Rua, nº, bairro, cidade" required>
        </label>
      `;
    } else if (tipo === "admin") {
      title.textContent = "Cadastro de Administrador";
      extraFields.innerHTML = `
        <label>ID de Funcionário:
          <input type="text" id="idFuncionario" name="idFuncionario" required>
        </label>

        <label>Cargo:
          <input type="text" id="cargo" name="cargo" required>
        </label>

        <label>Chave de Acesso:
          <input type="password" id="chave" name="chave" placeholder="Digite a chave de administrador" required>
        </label>
      `;
    }

    // Rolagem suave até o formulário
    form.scrollIntoView({ behavior: "smooth" });
  }

  // Botões de seleção de tipo
  btnPaciente.addEventListener("click", () => mostrarFormulario("paciente"));
  btnAdmin.addEventListener("click", () => mostrarFormulario("admin"));

  // Botão Cancelar
  btnCancelar.addEventListener("click", () => {
    form.reset();
    form.classList.add("hidden");
    msg.textContent = "";
  });

  // Envio do formulário
  form.addEventListener("submit", (e) => {
    e.preventDefault();

    // Mensagem de sucesso
    msg.textContent = "✅ Cadastro realizado com sucesso! Redirecionando...";
    msg.style.color = "green";

    // Simula redirecionamento para login
    setTimeout(() => {
      window.location.href = "login.php";
    }, 1500);
  });
});
