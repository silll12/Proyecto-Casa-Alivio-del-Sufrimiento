//Función para validar que el usuario introduzca datos en el formulario de inicio de sesión
function validarLogin(event){
    const usuario=document.getElementById('usuario');
    const pwd=document.getElementById('pwd');
    let validez=true;
    event.preventDefault();
    if(!validarUsuario(usuario.value.trim())){
        mostrarError(usuario, "Tu nombre de usuario debe contener al menos 5 letras.");
        validez=false;
    }
    else
        limpiarError(usuario);

    if(!validarPwd(pwd.value.trim())){
        mostrarError(pwd, "Tu contraseña debe incluir letras, números y caracteres especiales (al menos 5).");
        validez=false;
    }
    else
        limpiarError(pwd);
    const errores=document.querySelectorAll(".errorMensaje, .textoErrorRadio");
    if(errores.length==0){
        document.solicitud.submit();
    }
    
}
function muestraErrorRadio(contenedor, mensaje){
    let error=contenedor.querySelector('.textoErrorRadio');
    if (!error){
        error=document.createElement('div');
        error.classList.add("textoErrorRadio");
        contenedor.appendChild(error);
    }
    error.textContent=mensaje;
}
function limpiarErrorRadio(contenedor){
    let error=contenedor.querySelector('.textoErrorRadio');
    if(error){
        error.remove();
    }
}
//Funciones para editar el estilo del formulario si hay algún dato no válido
const mostrarError=(input, mensaje)=>{
    input.classList.add("errorInput");
    let errorMensaje=input.nextElementSibling;
    if(!errorMensaje || !errorMensaje.classList.contains("errorMensaje")) {
        errorMensaje=document.createElement("div");
        errorMensaje.classList.add("errorMensaje");
        input.parentNode.appendChild(errorMensaje);
    }
    errorMensaje.innerHTML=mensaje;
};
const limpiarError=(input)=>{
    input.classList.remove("errorInput");
    const errorMensaje=input.nextElementSibling;
    if(errorMensaje && errorMensaje.classList.contains("errorMensaje"))
        errorMensaje.remove();
};
//Funciones de validación de cada dato con expresiones regulares
const validarUsuario=(usuario)=>{
    const validez=/([A-Za-z].*?){5,}/;
    return validez.test(usuario);
}
const validarPwd=(pwd)=>{
    const validez=/^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).{5,}$/;
    return validez.test(pwd);
}