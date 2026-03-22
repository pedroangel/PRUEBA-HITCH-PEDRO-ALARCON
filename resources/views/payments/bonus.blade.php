@extends('layout')
@section('content')
<div class="p-2 p-sm-3 p-md-4" style="overflow-x: hidden;">
    <h4 class="text-uppercase mb-3 fw-bold fs-5 fs-md-4">
        <i class="fas fa-code me-2 text-info"></i>BONUS REST API
    </h4>

    <div class="alert alert-info rounded-3 mb-3">
        <h5 class="alert-heading fw-bold">
            <i class="fas fa-bullseye me-2"></i>Objetivo
        </h5>
        <p class="mb-0">El objetivo de este punto es desarrollar una ruta que obtenga datos desde una API pública y los muestre en una tabla dentro de una vista Blade.</p>
    </div>

    <div class="alert alert-secondary rounded-3 mb-3">
        <h5 class="alert-heading fw-bold">
            <i class="fas fa-tasks me-2"></i>Descripción
        </h5>
        <p>Utilizando el controlador <code class="bg-dark text-white px-2 py-1 rounded">BonusController</code>, se implementa la lógica para obtener los datos desde la API externa.</p>
        <h6 class="mt-3">Requisitos cumplidos:</h6>
        <ul class="mb-0">
            <li><i class="fas fa-check-circle text-success me-2"></i>Cliente HTTP de Laravel para consumir la API</li>
            <li><i class="fas fa-check-circle text-success me-2"></i>Endpoint: <a href="https://jsonplaceholder.typicode.com/users" target="_blank" class="text-decoration-none">jsonplaceholder.typicode.com/users</a></li>
            <li><i class="fas fa-check-circle text-success me-2"></i>Tabla con campos: ID, Nombre, Email, Teléfono y Compañía</li>
        </ul>
    </div>

    <div class="mt-3">
        <h5 class="fw-bold mb-2">
            <i class="fas fa-database me-2 text-primary"></i>Resultado API Externa
        </h5>
        <hr class="my-2">

        @if (session()->has('alert-success'))
            @php
                $successMessage = session()->get('alert-success');
                session()->forget('alert-success');
            @endphp
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>{!! $successMessage !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('alert-error'))
            @php
                $errorMessage = session()->get('alert-error');
                session()->forget('alert-error');
            @endphp
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{!! $errorMessage !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="usersTable">
                <thead class="bg-dark text-white">
                    <tr class="text-center">
                        <th style="width: 80px" class="rounded-start">ID</th>
                        <th>NOMBRE</th>
                        <th>EMAIL</th>
                        <th>TELÉFONO</th>
                        <th style="width: 200px" class="rounded-end">COMPAÑÍA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="border-bottom">
                        <td class="text-center fw-bold text-primary">{{ $user['id'] }}</td>
                        <td>
                            <i class="fas fa-user me-2 text-secondary"></i>
                            {{ $user['name'] }}
                        </td>
                        <td>
                            <i class="fas fa-envelope me-2 text-secondary"></i>
                            {{ $user['email'] }}
                        </td>
                        <td>
                            <i class="fas fa-phone me-2 text-secondary"></i>
                            {{ $user['phone'] }}
                        </td>
                        <td>
                            <i class="fas fa-building me-2 text-secondary"></i>
                            {{ $user['company']['name'] ?? 'N/A' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-exclamation-triangle fa-3x mb-3 d-block text-warning"></i>
                            <p class="mb-0">No se pudieron cargar los datos de la API externa.</p>
                            <small>Verifica tu conexión a internet o que el endpoint esté disponible.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .table thead th {
        background: linear-gradient(135deg, #1e2a3a 0%, #0f1724 100%);
        color: #fff;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 14px 12px;
        border-bottom: none;
    }

    .table thead th:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .table thead th:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
        background-color: #fff;
    }

    .table tbody tr:hover {
        background-color: #f8f9ff;
    }

    .table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #eef2f6;
        font-size: 0.9rem;
        color: #2c3e50;
    }

    .dataTables_wrapper {
        margin-top: 20px;
        width: 100%;
        overflow-x: visible;
        clear: both;
    }

    .dataTables_length {
        float: left;
        margin-bottom: 15px;
    }

    .dataTables_filter {
        float: right;
        margin-bottom: 15px;
    }

    .dataTables_info {
        float: left;
        margin-top: 20px;
        font-size: 0.85rem;
        color: #6b7280;
        clear: both;
    }

    .dataTables_paginate {
        float: right;
        margin-top: 20px;
        display: block;
    }

    .dataTables_length label,
    .dataTables_filter label {
        font-size: 0.9rem;
        color: #4b5563;
        font-weight: 500;
    }

    .dataTables_length select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 10px;
        margin: 0 6px;
        transition: all 0.2s ease;
        background-color: #fff;
    }

    .dataTables_filter input {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        margin-left: 8px;
        transition: all 0.2s ease;
        width: 250px;
        background-color: #fff;
    }

    .dataTables_length select:focus,
    .dataTables_filter input:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .dataTables_paginate .paginate_button {
        display: inline-block;
        padding: 8px 14px;
        margin: 0 2px;
        border-radius: 8px;
        background-color: #fff;
        border: 1px solid #e2e8f0;
        color: #4b5563;
        font-weight: 500;
        transition: all 0.2s ease;
        cursor: pointer;
        text-decoration: none;
    }

    .dataTables_paginate .paginate_button:hover {
        background-color: #f3f4f6;
        border-color: #cbd5e1;
        transform: translateY(-1px);
    }

    .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #1e2a3a 0%, #0f1724 100%);
        color: #fff;
        border-color: #1e2a3a;
    }

    .dataTables_paginate .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background-color: #f9fafb;
    }

    .dataTables_paginate .paginate_button.disabled:hover {
        transform: none;
    }

    @media (max-width: 768px) {
        .table thead th {
            font-size: 0.7rem;
            padding: 10px 8px;
        }

        .table tbody td {
            padding: 12px 8px;
            font-size: 0.8rem;
        }

        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            float: none;
            text-align: center;
        }

        .dataTables_filter input {
            width: 100%;
            margin: 8px 0 0 0;
        }

        .dataTables_length select {
            margin: 0 4px;
        }

        .dataTables_paginate {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .dataTables_paginate .paginate_button {
            padding: 6px 10px;
            font-size: 0.8rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        if ($('#usersTable').length && !$.fn.DataTable.isDataTable('#usersTable')) {
            var table = $('#usersTable').DataTable({
                language: {
                    "decimal": "",
                    "emptyTable": "No hay datos disponibles en la tabla",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "No se encontraron resultados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    },
                    "aria": {
                        "sortAscending": ": activar para ordenar la columna de manera ascendente",
                        "sortDescending": ": activar para ordenar la columna de manera descendente"
                    }
                },
                autoWidth: false,
                pageLength: 5,
                lengthMenu: [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "Todos"]
                ],
                order: [
                    [0, 'asc']
                ],
                drawCallback: function() {
                    $(this).css('width', '100%');
                }
            });

            window.addEventListener('resize', function() {
                table.columns.adjust();
            });

            $(document).on('click', '#mobileMenuBtn', function() {
                setTimeout(function() {
                    table.columns.adjust();
                }, 300);
            });
        }
    });
</script>
@endsection