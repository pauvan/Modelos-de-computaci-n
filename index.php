<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mercado</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #fffcfd;
      min-height: 100vh;
    }
    header.app-header {
      background: linear-gradient(135deg, #e91e8ecb, #ff6eb4);
      padding: 18px 30px;
      color: white;
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 1px;
      box-shadow: 0 2px 8px rgba(233,30,140,0.3);
    }
    .sidebar {
      min-height: calc(100vh - 70px);
      background: #ffd6ec;
      border-right: 2px solid #ffb3d9;
      padding: 24px 16px;
    }
    .sidebar .nav-link {
      color: #a0005a;
      border-radius: 8px;
      font-weight: 500;
      padding: 10px 14px;
      transition: background 0.2s;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: #ff80bf;
      color: white;
    }
    .sidebar .nav-link i {
      margin-right: 6px;
    }
    .sidebar hr {
      border-color: #ffb3d9;
    }
    .table thead th {
      background: #ffcce6;
      color: #7a0040;
    }
    .table-wrapper {
      background: white;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 2px 12px rgba(233,30,140,0.08);
    }
    .btn-pink {
      background: #e91e8c;
      color: white;
      border: none;
    }
    .btn-pink:hover {
      background: #c2177a;
      color: white;
    }
    .form-control:focus {
      border-color: #e91e8c;
      box-shadow: 0 0 0 0.2rem rgba(233,30,140,0.2);
    }
  </style>
</head>

<body>

<!-- HEADER -->
<header class="app-header">
  <i class="bi bi-shop-window me-2"></i>Mercado
</header>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <aside class="col-12 col-md-3 col-lg-2 sidebar">
      <h6 class="text-uppercase text-muted mb-3" style="font-size:12px; letter-spacing:1px;">Menú</h6>

      <!-- Formulario agregar -->
      <div class="mb-4">
        <div class="mb-2">
          <input type="text" id="nombre" class="form-control form-control-sm" placeholder="Nombre del producto">
        </div>
        <div class="mb-2">
          <input type="text" id="descripcion" class="form-control form-control-sm" placeholder="Descripción (opcional)">
        </div>
        <div class="mb-2">
          <input type="number" id="precio" class="form-control form-control-sm" placeholder="Precio">
        </div>
        <div class="mb-3">
          <input type="number" id="cantidad" class="form-control form-control-sm" placeholder="Cantidad">
        </div>
        <button class="btn btn-pink btn-sm w-100" onclick="agregarProducto()">
          <i class="bi bi-plus-circle me-1"></i>Agregar Producto
        </button>
      </div>

      <hr>

      <!-- Navegación de vistas -->
      <h6 class="text-uppercase text-muted mb-2" style="font-size:12px; letter-spacing:1px;">Vistas</h6>
      <ul class="nav flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link active" id="btn-tabla1" href="#" onclick="mostrarTabla(1, this)">
            <i class="bi bi-table"></i> Tabla 1 — General
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="btn-tabla2" href="#" onclick="mostrarTabla(2, this)">
            <i class="bi bi-list-columns-reverse"></i> Tabla 2 — Descripción
          </a>
        </li>
      </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="col-12 col-md-9 col-lg-10 p-4">

      <!-- TABLA 1: Vista general -->
      <div id="vista-tabla1" class="table-wrapper">
        <h4 class="mb-4" style="color:#a0005a;">
          <i class="bi bi-box-seam me-2"></i>Lista de Productos
        </h4>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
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
        </div>
      </div>

      <!-- TABLA 2: Nombre y Descripción -->
      <div id="vista-tabla2" class="table-wrapper d-none">
        <h4 class="mb-4" style="color:#a0005a;">
          <i class="bi bi-card-text me-2"></i>Productos — Nombre y Descripción
        </h4>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Descripción</th>
              </tr>
            </thead>
            <tbody id="tablaProductos2"></tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>


<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background:#ffcce6;">
        <h5 class="modal-title" id="modalEditarLabel" style="color:#7a0040;">
          <i class="bi bi-pencil-square me-2"></i>Editar Producto
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editId">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nombre</label>
          <input type="text" id="editNombre" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Descripción</label>
          <input type="text" id="editDescripcion" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Precio</label>
          <input type="number" id="editPrecio" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Cantidad</label>
          <input type="number" id="editCantidad" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-pink" onclick="guardarEdicion()">
          <i class="bi bi-check-circle me-1"></i>Guardar Cambios
        </button>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Cargar al iniciar
  document.addEventListener("DOMContentLoaded", listarProductos);

  // ── Cambiar vista de tabla ──────────────────────────────────────
  function mostrarTabla(numero, linkEl) {
    document.getElementById("vista-tabla1").classList.add("d-none");
    document.getElementById("vista-tabla2").classList.add("d-none");
    document.getElementById("btn-tabla1").classList.remove("active");
    document.getElementById("btn-tabla2").classList.remove("active");

    document.getElementById("vista-tabla" + numero).classList.remove("d-none");
    linkEl.classList.add("active");

    if (numero === 2) listarProductos2();
  }

  // ── Listar Tabla 1 (completa) ───────────────────────────────────
  function listarProductos() {
    fetch("api_productos.php?accion=listar")
      .then(res => res.json())
      .then(data => {
        let html = "";
        data.forEach(p => {
          html += `
            <tr>
              <td><span class="badge" style="background:#ffb3d9;color:#7a0040;">${p.id}</span></td>
              <td class="fw-semibold">${p.nombre}</td>
              <td>$${parseFloat(p.precio).toFixed(2)}</td>
              <td>
                <span class="badge bg-success">${p.cantidad}</span>
              </td>
              <td>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar(${p.id},'${escHtml(p.nombre)}','${escHtml(p.descripcion||'')}',${p.precio},${p.cantidad})" title="Editar">
                  <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="eliminarProducto(${p.id})" title="Eliminar">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>`;
        });
        document.getElementById("tablaProductos").innerHTML = html || '<tr><td colspan="5" class="text-center text-muted">Sin productos</td></tr>';
      });
  }

  // ── Listar Tabla 2 (nombre + descripción) ──────────────────────
  function listarProductos2() {
    fetch("api_productos.php?accion=listar")
      .then(res => res.json())
      .then(data => {
        let html = "";
        data.forEach(p => {
          html += `
            <tr>
              <td class="fw-semibold">${p.nombre}</td>
              <td class="text-muted">${p.descripcion ?? '<em>Sin descripción</em>'}</td>
            </tr>`;
        });
        document.getElementById("tablaProductos2").innerHTML = html || '<tr><td colspan="2" class="text-center text-muted">Sin productos</td></tr>';
      });
  }

  // ── Agregar ────────────────────────────────────────────────────
  function agregarProducto() {
    const nombre   = document.getElementById("nombre").value.trim();
    const descripcion = document.getElementById("descripcion").value.trim();
    const precio   = document.getElementById("precio").value;
    const cantidad = document.getElementById("cantidad").value;

    if (!nombre || !precio || !cantidad) {
      alert("Por favor completa todos los campos.");
      return;
    }

    const datos = new FormData();
    datos.append("accion", "agregar");
    datos.append("nombre", nombre);
    datos.append("descripcion", descripcion);
    datos.append("precio", precio);
    datos.append("cantidad", cantidad);

    fetch("api_productos.php", { method: "POST", body: datos })
      .then(res => res.json())
      .then(resp => {
        if (resp.error) {
          console.error('API error:', resp.error);
          alert('Error al agregar producto: ' + resp.error);
          return;
        }
        document.getElementById("nombre").value = "";
        document.getElementById("descripcion").value = "";
        document.getElementById("precio").value = "";
        document.getElementById("cantidad").value = "";
        listarProductos();
      })
      .catch(err => console.error('Fetch failed:', err));
  }

  // ── Abrir modal editar ─────────────────────────────────────────
  function abrirModalEditar(id, nombre, descripcion, precio, cantidad) {
    document.getElementById("editId").value        = id;
    document.getElementById("editNombre").value    = nombre;
    document.getElementById("editDescripcion").value = descripcion;
    document.getElementById("editPrecio").value    = precio;
    document.getElementById("editCantidad").value  = cantidad;
    new bootstrap.Modal(document.getElementById("modalEditar")).show();
  }

  // ── Guardar edición desde modal ────────────────────────────────
  function guardarEdicion() {
    const datos = new FormData();
    datos.append("accion",   "editar");
    datos.append("id",       document.getElementById("editId").value);
    datos.append("nombre",   document.getElementById("editNombre").value);
    datos.append("descripcion", document.getElementById("editDescripcion").value);
    datos.append("precio",   document.getElementById("editPrecio").value);
    datos.append("cantidad", document.getElementById("editCantidad").value);

    fetch("api_productos.php", { method: "POST", body: datos })
      .then(res => res.json())
      .then(resp => {
        if (resp.error) {
          console.error('API error:', resp.error);
          alert('Error al editar producto: ' + resp.error);
          return;
        }
        bootstrap.Modal.getInstance(document.getElementById("modalEditar")).hide();
        listarProductos();
      })
      .catch(err => console.error('Fetch failed:', err));
  }

  // ── Eliminar ───────────────────────────────────────────────────
  function eliminarProducto(id) {
    if (!confirm("¿Seguro que deseas eliminar este producto?")) return;

    const datos = new FormData();
    datos.append("accion", "eliminar");
    datos.append("id", id);

    fetch("api_productos.php", { method: "POST", body: datos })
      .then(res => res.json())
      .then(() => listarProductos());
  }

  // ── Utilidad escape HTML ───────────────────────────────────────
  function escHtml(str) {
    return String(str).replace(/'/g, "\\'");
  }
</script>
</body>
</html>