let selectedRole = "";

function selectRole(role) {
  selectedRole = role;
  document.getElementById("roleField").value = role;
  document.getElementById("role-title").textContent =
    role === "paciente" ? "Login do Paciente" : "Login do Administrador";
  document.getElementById("login-form").classList.remove("hidden");
}

// Intercepta o envio do formulário
document.getElementById("login-form").addEventListener("submit", function (e) {
  e.preventDefault();

  if (selectedRole === "paciente") {
    window.location.href = "areapaciente.php";
  } else if (selectedRole === "admin") {
    window.location.href = "admin.php";
  } else {
    alert("Por favor, selecione o tipo de acesso antes de entrar.");
  }
});
