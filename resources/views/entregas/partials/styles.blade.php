<style>
    body { overflow-x: hidden; }

    #wrapper {
        display: flex;
        min-height: 100vh;
    }

    #sidebar {
        width: 250px;
        background: #1e293b;
        color: white;
        transition: 0.3s;
    }

    #sidebar.collapsed {
        margin-left: -250px;
    }

    #page-content {
        flex: 1;
        background: #f1f5f9;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        transition: 0.3s;
    }

    .badge-status {
        font-size: 0.8rem;
        padding: 6px 10px;
        border-radius: 20px;
    }

    /* Chevron animado */
    .gerencia-toggle .chevron{
        display: inline-block;
        transition: transform 0.25s ease;
        transform: rotate(0deg);
    }
    .gerencia-toggle[aria-expanded="true"] .chevron{
        transform: rotate(180deg);
    }
  
  

        /* Flecha tipo VS Code */
    .sidebar-toggle .arrow {
        width: 0;
        height: 0;
        border-left: 6px solid #fff;
        border-top: 5px solid transparent;
        border-bottom: 5px solid transparent;
        transition: transform 0.25s ease;
    }

    /* Cuando está abierto rota hacia abajo */
    .sidebar-toggle[aria-expanded="true"] .arrow {
        transform: rotate(90deg);
    }


        /* ===== HOVER ITEMS PRINCIPALES ===== */
    #sidebar .nav-link {
        transition: background 0.2s ease, color 0.2s ease;
        border-radius: 6px;
    }

    #sidebar .nav-link:hover {
        background-color: #334155; /* tono más claro */
        color: #ffffff !important;
    }

    /* ===== HOVER SUBMENU ===== */
    #sidebar .nav-link.text-white-50:hover {
        background-color: #475569;
        color: #ffffff !important;
    }

    /* ===== ITEM ACTIVO ===== */
    #sidebar .nav-link.active {
        background-color: #2563eb;
        color: #ffffff !important;
    }
   /* ===== BARRA AZUL ===== */
    #sidebar .nav-link {
    position: relative;
    }

    #sidebar .nav-link::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: #2563eb;
        transform: scaleY(0);
        transition: transform 0.2s ease;
    }

    #sidebar .nav-link:hover::before {
        transform: scaleY(1);
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
        border-color: #2563eb;
        }
</style>