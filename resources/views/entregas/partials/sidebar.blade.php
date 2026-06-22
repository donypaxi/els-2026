<div id="sidebar" class="p-3">
    <h5 class="text-center mb-4">⚡ Seguridad & Riesgos</h5>
    <hr>

    <ul class="nav flex-column" id="sidebarMenu">

        <!-- DASHBOARD -->
        <li class="nav-item mb-2">
            <a href="{{route('dashboard')}}" class="nav-link text-white">📊 Dashboard</a>
        </li>

        <!-- GERENCIA (DESPLEGABLE) -->
        <li class="nav-item mb-2">
            <a class="nav-link text-white d-flex justify-content-between align-items-center sidebar-toggle"
               data-bs-toggle="collapse"
               href="#submenuGerencia"
               role="button"
               aria-expanded="false"
               aria-controls="submenuGerencia">
                <span>📑 Gerencia</span>
                <span class="arrow ms-2"></span>
            </a>

            <div class="collapse ps-3 {{ request()->routeIs('gerencia.*') ? 'show' : '' }}" id="submenuGerencia">
                <ul class="nav flex-column mt-1">
                    <li class="nav-item">
                        <a href="{{ route('gerencia.personal', ['gerencia' => 'tecnica']) }}" class="nav-link text-white-50 py-1">
                            • G. Técnica
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('gerencia.personal', ['gerencia' => 'comercial']) }}" class="nav-link text-white-50 py-1">
                            • G. Comercial
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('gerencia.personal', ['gerencia' => 'operaciones']) }}" class="nav-link text-white-50 py-1">
                            • G. Operaciones
                        </a>
                    </li>

                </ul>
            </div>
        </li>

        <!-- ESTADO (DESPLEGABLE) -->
        <li class="nav-item mb-2">
            <a class="nav-link text-white d-flex justify-content-between align-items-center sidebar-toggle"
               data-bs-toggle="collapse"
               href="#submenuEstado"
               role="button"
               aria-expanded="false"
               aria-controls="submenuEstado">
                <span>✅ Estado</span>
                <span class="arrow ms-2"></span>
            </a>

            <div class="collapse ps-3" id="submenuEstado" data-bs-parent="#sidebarMenu">
                <ul class="nav flex-column mt-1">
                    <li class="nav-item">
                        <a href="{{route('estado.index',['estado' => 'entregado']) }}" class="nav-link text-white-50 py-1">• Entregado</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-white-50 py-1">• Pendiente</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-white-50 py-1">• Faltante</a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- REPORTES -->
        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">📈 Reportes</a>
        </li>

    </ul>

    <hr class="mt-4">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger w-100">Cerrar sesión</button>
    </form>
</div>