// ======== MOSTRAR SEÇÃO ======== //
function mostrarSecao(id) {
  const secoes = document.querySelectorAll(".secao");
  const itensMenu = document.querySelectorAll(".sidebar li");

  // Oculta todas as seções
  secoes.forEach(secao => secao.classList.remove("ativa"));

  // Mostra apenas a seção clicada
  document.getElementById(id).classList.add("ativa");

  // Atualiza o item ativo do menu
  itensMenu.forEach(li => li.classList.remove("active"));
  const itemAtivo = Array.from(itensMenu).find(li => li.textContent.includes(id.charAt(0).toUpperCase() + id.slice(1)));
  if (itemAtivo) itemAtivo.classList.add("active");
}

// ======== EVENTOS ======== //
document.addEventListener("DOMContentLoaded", () => {
  console.log("Painel de Administração da NeoClínica iniciado ✅");

  // Define a seção inicial (pacientes)
  mostrarSecao("pacientes");
});
