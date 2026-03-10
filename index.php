<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mercado</title>

<style>
body{
    font-family: Arial;
    background:#ffe6f0;
    margin:0;
}

header{
    background:#ff99cc;
    padding:20px;
    text-align:center;
    color:white;
    font-size:28px;
}

.container{
    display:flex;
}

nav{
    width:220px;
    background:#ffb3d9;
    padding:20px;
}

main{
    flex:1;
    padding:40px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#ffcce6;
}

.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
}

.modal-content{
    background:white;
    width:350px;
    margin:120px auto;
    padding:20px;
}
</style>
</head>

<body>

<header>Mercado</header>

<div class="container">

<nav>
    <h3>Menú</h3>

    <input type="text" id="nombre" placeholder="Nombre"><br><br>
    <input type="number" id="precio" placeholder="Precio"><br><br>
    <input type="number" id="cantidad" placeholder="Cantidad"><br><br>

    <button onclick="agregarProducto()">Agregar</button>
</nav>

<main>
    <h2>Lista de Productos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tablaProductos"></tbody>
    </table>
</main>

</div>

<script>

//Cargar productos al iniciar
document.addEventListener("DOMContentLoaded", listarProductos);

function listarProductos(){
    fetch("api_productos.php?accion=listar")
    .then(res => res.json())
    .then(data => {
        let html = "";
        data.forEach(p => {
            html += `
                <tr>
                    <td>${p.id}</td>
                    <td>${p.nombre}</td>
                    <td>${p.precio}</td>
                    <td>${p.cantidad}</td>
                    <td>
                        <button onclick="editarProducto(${p.id})">✏️</button>
                        <button onclick="eliminarProducto(${p.id})">🗑️</button>
                    </td>
                </tr>
            `;
        });
        document.getElementById("tablaProductos").innerHTML = html;
    });
}

function agregarProducto(){
    const datos = new FormData();
    datos.append("accion", "agregar");
    datos.append("nombre", document.getElementById("nombre").value);
    datos.append("precio", document.getElementById("precio").value);
    datos.append("cantidad", document.getElementById("cantidad").value);

    fetch("api_productos.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(() => {
        listarProductos();
    });
}

function editarProducto(id){
    const nombre = prompt("Nuevo nombre:");
    const precio = prompt("Nuevo precio:");
    const cantidad = prompt("Nueva cantidad:");

    const datos = new FormData();
    datos.append("accion", "editar");
    datos.append("id", id);
    datos.append("nombre", nombre);
    datos.append("precio", precio);
    datos.append("cantidad", cantidad);

    fetch("api_productos.php", {
        method:"POST",
        body:datos
    })
    .then(res => res.json())
    .then(() => listarProductos());
}

function eliminarProducto(id){
    if(!confirm("¿Seguro que deseas eliminar?")) return;

    const datos = new FormData();
    datos.append("accion", "eliminar");
    datos.append("id", id);

    fetch("api_productos.php", {
        method:"POST",
        body:datos
    })
    .then(res => res.json())
    .then(() => listarProductos());
}

</script>

</body>
</html>