// Navegação entre seções
const menuItems = document.querySelectorAll(".menu li[data-section]");
const sections = document.querySelectorAll(".secao");

menuItems.forEach(item => {
  item.addEventListener("click", () => {
    menuItems.forEach(i => i.classList.remove("active"));
    item.classList.add("active");

    const target = item.getAttribute("data-section");
    sections.forEach(sec => {
      sec.classList.toggle("ativa", sec.id === target);
    });
  });
});

// Formulário de nova consulta
document.getElementById("formConsulta").addEventListener("submit", e => {
  e.preventDefault();
  const especialidade = document.getElementById("especialidade").value;
  const medico = document.getElementById("medico").value;
  const data = document.getElementById("dataConsulta").value;

  if (especialidade && medico && data) {
    alert(`Consulta agendada para ${data} com ${medico} (${especialidade}).`);
  }
});
