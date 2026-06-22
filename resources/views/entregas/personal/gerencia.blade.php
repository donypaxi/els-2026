@extends('entregas.layout')

@section('page-content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Listado de Personal</h4>
        <small class="text-muted">Gerencia - {{$gerencia}}</small>
    </div>

    <button class="btn btn-primary rounded-3 shadow-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalAgregarPersonal">
        + Agregar personal
    </button>
</div>

<div class="card border-0 shadow rounded-4">
    <div class="card-body">

        @if(session('success'))
            <div id="alertSuccess" class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>DNI</th>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>Cargo</th>
                        <th>Tipo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($personal as $persona)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $persona->dni }}</td>
                        <td>{{ $persona->apellido }}</td>
                        <td>{{ $persona->nombre }}</td>
                        <td>{{ $persona->cargo }}</td>
                        <td>{{ $persona->tipo }}</td>

                        <td class="text-end">

                            <!-- BOTÓN REGISTRAR ENTREGA (abre modal de ítems) -->
                            <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEntregas"
                                    data-personal-id="{{ $persona->id }}"
                                    data-personal-nombre="{{ $persona->apellido }} {{ $persona->nombre }}">
                                + Entrega
                            </button>

                            <a href="#" class="btn btn-sm btn-outline-secondary">Ver</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Editar</a>

                            @if($persona->estado === 'activo')
                                <form action="{{ route('personal.desactivar', $persona->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Desactivar</button>
                                </form>
                            @else
                                <form action="{{ route('personal.activar', $persona->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-success">Activar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

<!-- ===========================
     MODAL: AGREGAR PERSONAL
=========================== -->
<div class="modal fade" id="modalAgregarPersonal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-header border-0 px-4 py-3" style="background:#0f172a;">
                <div>
                    <h5 class="modal-title text-white fw-bold mb-0">Agregar Personal</h5>
                    <small class="text-white-50">Complete los datos del trabajador</small>
                </div>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <form method="POST" action="{{ route('personal.store') }}">
                @csrf
                <input type="hidden" name="gerencia_id" value="{{ $gerenciaModel->id }}">
                <div class="modal-body px-4 py-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Apellido</label>
                            <input type="text" name="apellido" class="form-control rounded-3"
                                   placeholder="Ej: Pérez" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nombre</label>
                            <input type="text" name="nombre" class="form-control rounded-3"
                                   placeholder="Ej: Juan" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">DNI</label>
                            <input type="text" name="dni" class="form-control rounded-3" placeholder="8 dígitos"
                                   inputmode="numeric" pattern="[0-9]{8}" maxlength="8" required>
                            <small class="text-muted">Debe contener 8 números.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cargo</label>
                            <select name="cargo" class="form-select rounded-3" required>
                                <option value="" selected disabled>Seleccione...</option>
                                <option value="Gerente">Gerente</option>
                                <option value="Asistente">Asistente</option>
                                <option value="Técnico">Técnico</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Tipo</label>
                            <select name="tipo" class="form-select rounded-3" required>
                                <option value="" selected disabled>Seleccione...</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Técnico Operación">Técnico Operación</option>
                                <option value="Técnico administrativo">Técnico administrativo</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-3">Guardar</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ===========================
     MODAL: REGISTRAR NUEVA ENTREGA (estilo ÍTEMS)
=========================== -->
<div class="modal fade" id="modalEntregas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

            <div class="modal-header border-0 px-4 py-3 text-white"
                 style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                <div>
                    <h5 class="modal-title fw-bold mb-0">REGISTRAR NUEVA ENTREGA DE EPP</h5>
                </div>

                <button type="button" class="btn btn-sm btn-light rounded-circle"
                        data-bs-dismiss="modal" style="width:36px;height:36px;">
                    ✕
                </button>
            </div>

            <form id="formEntregas" method="POST" action="{{ route('entregas.create') }}">
                @csrf
                <input type="hidden" id="entregasPersonalId" name="personal_id">

               <div class="modal-body px-4 py-4">
                    <!-- ENTREGAS EXISTENTES -->
                    <h6 class="fw-bold mb-3">Entregas registradas</h6>
                    <div id="entregasExistentesContainer" class="mb-4"></div>
                    <hr>
                    <!-- NUEVAS ENTREGAS -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Agregar nuevas entregas</h6>
                        <button type="button"
                                class="btn btn-primary rounded-pill px-4"
                                id="btnAddEntregaItem">
                            AGREGAR OTRO ARTÍCULO
                        </button>
                    </div>

                    <div id="entregaItemsContainer"></div>

                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        CANCELAR
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        GUARDAR ENTREGAS
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Pasar artículos a JS --}}
<script>
    window.ARTICULOS = @json($articulos);
</script>


@push('scripts')
    @include('entregas.partials.scripts')
@endpush
@endsection