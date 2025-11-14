//Ocultar el input del núm. de locker asignado antes si se solicita uno por primera vez
$(document).ready(function(){
    $("div#locker").hide();
    $("input#renovacion").click(function(){
        $("div#locker").show();
    });
    $("input#primeraVez").click(function(){
        $("div#locker").hide();
    });
});
//Evitar que al pulsar ENTER, el la página se cambie al index.html o se envíe el form
document.getElementById('volverInicio').addEventListener("click", function(event){
    event.preventDefault();
    window.location.href="index.html";
});
document.getElementById('formSolicitud').addEventListener('submit', function(event){
    event.preventDefault();
});
document.querySelectorAll('input').forEach(function(input){
    input.addEventListener('keydown', function(event){
        if(event.key==='Enter')
            event.preventDefault();
    });
});
//Función para validar los datos del formulario de solicitud
function validarSolcitud(event){
    const renovacion=document.getElementById('renovacion').checked;
    const primeraVez=document.getElementById('primeraVez').checked;
    const apartadoTramite=document.getElementById('tramite');
    const nombre=document.getElementById('nombre');
    const apellido1=document.getElementById('apellido1');
    const apellido2=document.getElementById('apellido2');
    const numTel=document.getElementById('numTel');
    const correo=document.getElementById('correo');
    const boleta=document.getElementById('boleta');
    const estatura=document.getElementById('estatura');
    const noLocker=document.getElementById('noLocker');
    const credencial=document.getElementById('credencial');
    const horario=document.getElementById('horario');
    const usuario=document.getElementById('usuario');
    const pwd=document.getElementById('pwd');

    let validez=true;
    if(!renovacion && !primeraVez){
        muestraErrorRadio(apartadoTramite, "Debes seleccionar un tipo de trámite.");
        validez=false;
    }
    else
        limpiarErrorRadio(apartadoTramite);

    if(!validarNombre(nombre.value.trim())){
        mostrarError(nombre,"Nombre ingresado no válido.");
        validez=false;
    }
    else
        limpiarError(nombre);

    if(!validarApellido1(apellido1.value.trim())){
        mostrarError(apellido1, "Apellido ingresado no válido.");
        validez=false;
    }
    else
        limpiarError(apellido1);

    if(apellido2.value.trim() && !validarApellido2(apellido2.value.trim())){
        mostrarError(apellido2, "Apellido no válido.");
        validez=false;
    }
    else
        limpiarError(apellido2);

    if(!validarNumTel(numTel.value.trim())){
        mostrarError(numTel, "Número telefónico no válido.");
        validez=false;
    }
    else
        limpiarError(numTel);

    if(!validarCorreo(correo.value.trim())){
        mostrarError(correo, "Correo electrónico no válido.");
        validez=false;
    }
    else
        limpiarError(correo);

    if(!validarBoleta(boleta.value.trim())){
        mostrarError(boleta, "Número de boleta no válido.");
        validez=false;
    }
    else
        limpiarError(boleta);

    if(!validarEstatura(estatura.value.trim())){
        mostrarError(estatura, "Valor ingresado no válido.");
        validez=false;
    }
    else
        limpiarError(estatura);

    if(!validarPDF(credencial)){
        mostrarError(credencial, "Debes subir un archivo PDF.");
        validez=false;
    }
    else
        limpiarError(credencial);

    if(!validarPDF(horario)){
        mostrarError(horario, "Debes subir un archivo PDF.");
        validez=false;
    }
    else
        limpiarError(horario);

    if(!validarUsuario(usuario.value.trim())){
        mostrarError(usuario, "Tu nombre de usuario debe contener al menos 5 letras.");
        validez=false;
    }
    else
        limpiarError(usuario);

    if(!validarPwd(pwd.value.trim())){
        mostrarError(pwd, "Tu contraseña debe contener al menos 5 caracteres.");
        validez=false;
    }
    else
        limpiarError(pwd);

    if(renovacion){
        if(!validarNoLocker(noLocker.value.trim())){
            mostrarError(noLocker, "Número de locker no válido.");
            validez=false;
        }
        else
            limpiarError(noLocker);
    }

    if(validez && primeraVez){
        let nombreCredencial=credencial.files[0].name;
        let nombreHorario=horario.files[0].name;
        const modalBody=document.getElementById("cuerpoModal");
        modalBody.innerHTML = `
            <p><strong>Nombre:</strong> ${nombre.value}</p>
            <p><strong>Apellido 1:</strong> ${apellido1.value}</p>
            <p><strong>Apellido 2:</strong> ${apellido2.value}</p>
            <p><strong>Teléfono:</strong> ${numTel.value}</p>
            <p><strong>Correo:</strong> ${correo.value}</p>
            <p><strong>Boleta:</strong> ${boleta.value}</p>
            <p><strong>Estatura:</strong> ${estatura.value} cm</p>
            <p><strong>PDF de credencial:</strong> ${nombreCredencial}</p>
            <p><strong>PDF de horario:</strong> ${nombreHorario}</p>
            <p><strong>Usuario:</strong> ${usuario.value}</p>
            <p><strong>Contraseña:</strong> ${pwd.value}</p>
        `;
    }
    if(validez && renovacion){
        let nombreCredencial=credencial.files[0].name;
        let nombreHorario=horario.files[0].name;
        const modalBody=document.getElementById("cuerpoModal");
        modalBody.innerHTML = `
            <p><strong>Nombre:</strong> ${nombre.value}</p>
            <p><strong>Apellido 1:</strong> ${apellido1.value}</p>
            <p><strong>Apellido 2:</strong> ${apellido2.value}</p>
            <p><strong>Teléfono:</strong> ${numTel.value}</p>
            <p><strong>Correo:</strong> ${correo.value}</p>
            <p><strong>Boleta:</strong> ${boleta.value}</p>
            <p><strong>Estatura:</strong> ${estatura.value} cm</p>
            <p><strong>PDF de credencial:</strong> ${nombreCredencial}</p>
            <p><strong>PDF de horario:</strong> ${nombreHorario}</p>
            <p><strong>No. Locker (semestre anterior):</strong> ${noLocker.value}</p>
            <p><strong>Usuario:</strong> ${usuario.value}</p>
            <p><strong>Contraseña:</strong> ${pwd.value}</p>
        `;
    }
}
function validarAcuerdoResp(){
    const aceptarTerminos=document.getElementById('acuerdo').checked;
    const apartadoAcuerdo=document.getElementById('apartadoAcuerdo');
    const comprobante=document.getElementById('pago');
    let validez=true;
    if(!aceptarTerminos){
        muestraErrorRadio(apartadoAcuerdo, "Debes aceptar los acuerdos de uso de locker.");
        validez=false;
    }
    else
        limpiarErrorRadio(apartadoAcuerdo);

    if(!validarPDF(comprobante)){
        mostrarError(comprobante, "Debes subir un archivo PDF.");
        validez=false;
    }
    else
        limpiarError(comprobante);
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
const validarNombre=(nombre)=>{
    const validez=/^[A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+( [A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+)*$/;
    return validez.test(nombre);
}
const validarApellido1=(apellido1)=>{
    const validez=/^[A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+( [A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+)*$/;
    return validez.test(apellido1);
}
const validarApellido2=(apellido2)=>{
    const validez=/^[A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+( [A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+)*$/;
    return validez.test(apellido2);
}
const validarNumTel=(numTel)=>{
    const validez=/^\d{10}$/;
    return validez.test(numTel);
}
const validarCorreo=(correo)=>{
    const validez=/^[a-z]+[0-9]{4}@alumno\.ipn\.mx$/;
    return validez.test(correo);
}
const validarEstatura=(estatura)=>{
    const validez=/^\d{3}$/;
    return validez.test(estatura);
}
const validarBoleta=(boleta)=>{
    const validez=/^\d{10}$/;
    return validez.test(boleta);
}
const validarPDF=(input)=>{
    if(!input.files||input.files.length===0){
        return false;
    }
    const archivo=input.files[0];
    return archivo.type==="application/pdf";
}
const validarNoLocker=(noLocker)=>{
    const validez=/^(100|[1-9][0-9]?)$/;
    return validez.test(noLocker);
}
const validarUsuario=(usuario)=>{
    const validez=/([A-Za-z].*?){5,}/;
    return validez.test(usuario);
}
const validarPwd=(pwd)=>{
    const validez=/^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).{5,}$/;
    return validez.test(pwd);
}
function evaluarTipoTramite(){
    const tipoTramite=document.getElementsByName('tipoTramite');
    let seleccion=null;
    for(let i=0; i<tipoTramite.length; i++){
        if(tipoTramite[i].checked){
            seleccion=tipoTramite[i].value;
            break;
        }
    }
    return seleccion;
}
function procesarFormulario(event){
    const renovacion=document.getElementById('renovacion').checked;
    const primeraVez=document.getElementById('primeraVez').checked;
    event.preventDefault();
    const errores=document.querySelectorAll(".errorMensaje, .textoErrorRadio");
    if(errores.length!=0){
        const modalBody=document.getElementById("cuerpoModal");
            modalBody.innerHTML = `
                <p>Corrige los errores antes de continuar.</p>
            `;
    }
    else{
        if(renovacion)
            alert("Para que se te respete tu número de casillero tienes 24 horas para iniciar sesión y subir el comprobante de pago.");
        else if(primeraVez)
            alert("Después de 48 hrs., deberás ingresar al sistema para ver el resultado de tu solicitud.");
        document.solicitud.submit();
    }
}