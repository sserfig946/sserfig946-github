// Validación del formulario de registro con JavaScript
// Sergio Serrano Figueroa - 2º SMR Aplicaciones Web

const formulario = document.getElementById("formulario");

// Expresiones regulares
const regexMovil = /^[67]\d{8}$/;                       // 9 cifras empezando por 6 o 7 (ej: 666666666)
const regexCorreo = /^[\w.+-]+@[\w-]+(\.[\w-]+)*\.[a-zA-Z]{2,}$/; // correo@dominio.com

// Cada función devuelve "" si el valor es correcto o el mensaje de error
const reglas = {
    nombre: (v) => v.trim() === "" ? "El nombre no puede estar vacío." : "",
    apellidos: (v) => v.trim() === "" ? "Los apellidos no pueden estar vacíos." : "",
    edad: (v) => {
        if (v.trim() === "") return "La edad no puede estar vacía.";
        const edad = Number(v);
        if (!Number.isInteger(edad)) return "La edad tiene que ser un número entero.";
        if (edad < 18 || edad >= 100) return "La edad tiene que ser mayor o igual a 18 y menor de 100.";
        return "";
    },
    movil: (v) => regexMovil.test(v.trim()) ? "" : "El móvil debe tener 9 cifras y empezar por 6 o 7 (ej: 666666666).",
    correo: (v) => regexCorreo.test(v.trim()) ? "" : "El correo debe tener la forma correo@dominio.com."
};

// Valida un campo, muestra u oculta su mensaje y devuelve true si es correcto
function validarCampo(id) {
    const input = document.getElementById(id);
    const mensaje = reglas[id](input.value);
    document.getElementById("error-" + id).textContent = mensaje;
    input.classList.toggle("invalido", mensaje !== "");
    input.classList.toggle("valido", mensaje === "");
    return mensaje === "";
}

// Validar cada campo al salir de él y mientras se corrige
for (const id in reglas) {
    const input = document.getElementById(id);
    input.addEventListener("blur", () => validarCampo(id));
    input.addEventListener("input", () => {
        if (input.classList.contains("invalido")) validarCampo(id);
    });
}

// Al enviar: si algún campo no es correcto, se cancela el envío
formulario.addEventListener("submit", (evento) => {
    let todoCorrecto = true;
    for (const id in reglas) {
        if (!validarCampo(id)) todoCorrecto = false;
    }
    if (!todoCorrecto) {
        evento.preventDefault();
        formulario.querySelector(".invalido").focus();
    }
});

// Al borrar: quitar mensajes y colores
formulario.addEventListener("reset", () => {
    for (const id in reglas) {
        document.getElementById("error-" + id).textContent = "";
        document.getElementById(id).classList.remove("valido", "invalido");
    }
});
