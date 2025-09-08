
document.addEventListener("DOMContentLoaded", () => {

  const visitas = [];
  const accesos = [];
  const eventos = [];
  const usuarios = []; 


  const loginForm = document.querySelector("#login form");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const usuario = document.querySelector("#usuario").value;
      const password = document.querySelector("#password").value;

   
      if (usuario === "admin" && password === "1234") {
        alert("Bienvenido, administrador");
      } else {
        alert("Credenciales incorrectas");
      }
    });
  }


  const crearCuentaForm = document.querySelector("#crear-cuenta form");
  if (crearCuentaForm) {
    crearCuentaForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const usuario = document.querySelector("#nuevo_usuario").value.trim();
      const password = document.querySelector("#nueva_password").value.trim();

      if (!usuario || !password) {
        alert("Por favor llene todos los campos");
        return;
      }


      usuarios.push({ usuario, password });
      alert(`✅ Usuario "${usuario}" creado correctamente`);
      crearCuentaForm.reset();
    });
  }

  const kioscoForm = document.querySelector("#kiosco form");
  if (kioscoForm) {
    kioscoForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const id = document.querySelector("#identificador").value.trim();
      if (id) {
        const registro = {
          id,
          fecha: new Date().toLocaleString(),
        };
        accesos.push(registro);
        alert(`Acceso registrado para ID: ${id}`);
        kioscoForm.reset();
      } else {
        alert("Por favor ingrese un ID válido");
      }
    });
  }

  
  const visitasForm = document.querySelector("#visitas form");
  if (visitasForm) {
    visitasForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const nombre = document.querySelector("#nombreVisita").value;
      const motivo = document.querySelector("#motivo").value;
      const area = document.querySelector("#area").value;

      if (nombre && motivo && area) {
        const visita = {
          nombre,
          motivo,
          area,
          fecha: new Date().toLocaleString(),
        };
        visitas.push(visita);
        alert(`Visita registrada: ${nombre}`);
        visitasForm.reset();
      } else {
        alert("Por favor complete todos los campos");
      }
    });
  }


  const eventosForm = document.querySelector("#eventos form");
  if (eventosForm) {
    eventosForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const nombreEvento = document.querySelector("#nombre_evento").value;
      const nombreInvitado = document.querySelector("#invitado").value;

      if (nombreEvento && nombreInvitado) {
        const invitado = {
          evento: nombreEvento,
          invitado: nombreInvitado,
          fecha: new Date().toLocaleString(),
        };
        eventos.push(invitado);
        alert(`Invitado registrado en ${nombreEvento}: ${nombreInvitado}`);
        eventosForm.reset();
      } else {
        alert("Complete todos los campos");
      }
    });
  }


  const ocupacionSection = document.querySelector("#ocupacion p");
  if (ocupacionSection) {
    setInterval(() => {
      ocupacionSection.textContent = `Personas dentro: ${accesos.length + visitas.length + eventos.length}`;
    }, 2000);
  }


  const reportesSection = document.querySelector("#reportes");
  if (reportesSection) {
    const btnReportes = document.createElement("button");
    btnReportes.textContent = "Ver Reporte de Accesos";
    btnReportes.addEventListener("click", () => {
      let reporte = "--- Reporte de Accesos ---\n";
      accesos.forEach((a, i) => {
        reporte += `${i + 1}. ID: ${a.id}, Fecha: ${a.fecha}\n`;
      });
      alert(reporte);
    });
    reportesSection.appendChild(btnReportes);
  }
});
