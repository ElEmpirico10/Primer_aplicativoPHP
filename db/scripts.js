function mostrar_registro() {
    document.getElementById("div_login").style.display = "none";
    document.getElementById("div_registro").style.display = "block";
}

function Regresar() {
    document.getElementById("div_registro").style.display = "none";
    document.getElementById("div_login").style.display = "block";
}


function eliminar() {
    var respuesta = confirm("¿Estas seguro que deseas eliminar?");
    return respuesta
}