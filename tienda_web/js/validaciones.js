function validarProducto() {
    let nombre = document.getElementsByName("nombre")[0].value;
    let precio = document.getElementsByName("precio")[0].value;

    if (nombre.length < 3) {
        alert("El nombre del producto es muy corto.");
        return false;
    }
    if (precio <= 0) {
        alert("El precio debe ser mayor a 0.");
        return false;
    }
    return true;
}