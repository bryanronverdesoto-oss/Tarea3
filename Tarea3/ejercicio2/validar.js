// Capturamos el formulario y el párrafo de estado
const form = document.getElementById('contactForm');
const estado = document.getElementById('estado');

form.addEventListener('submit', function(evento) {
  evento.preventDefault(); // Evita que se recargue la página

  // Tomamos los valores de los campos
  const nombre = document.getElementById('nombre').value.trim();
  const email = document.getElementById('email').value.trim();
  const mensaje = document.getElementById('mensaje').value.trim();

  // Validaciones
  if (!nombre || !email || !mensaje) {
    estado.textContent = "⚠️ Por favor completa todos los campos.";
    estado.style.color = "red";
    return;
  }

  // Validar formato de correo con expresión regular
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!regex.test(email)) {
    estado.textContent = "❌ El correo no tiene un formato válido.";
    estado.style.color = "red";
    return;
  }

  // Si todo está bien:
  estado.textContent = "✅ Mensaje enviado correctamente (simulado).";
  estado.style.color = "green";
  form.reset();
});
