@extends('layout')
@section('content')
<div class="p-3 p-md-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <h4 class="text-uppercase fw-bold fs-5 fs-md-4">
            <i class="fas fa-list me-2 text-primary"></i>Listado de Pagos
        </h4>
        <a href="{{ route('payments-create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Crear Pago
        </a>
    </div>

    <hr class="my-3">

    @if (session()->has('alert-success'))
        @php
            $successMessage = session()->get('alert-success');
            session()->forget('alert-success');
        @endphp
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{!! $successMessage !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('alert-error'))
        @php
            $errorMessage = session()->get('alert-error');
            session()->forget('alert-error');
        @endphp
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{!! $errorMessage !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive-custom">
        <table class="table table-hover align-middle" id="table">
            <thead class="bg-dark text-white">
                <tr class="text-center">
                    <th style="width: 80px" class="rounded-start">ID</th>
                    <th>DESCRIPCIÓN</th>
                    <th style="width: 150px">PRECIO</th>
                    <th style="width: 100px" class="rounded-end">ACCIÓN</th>

            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr class="border-bottom">
                    <td class="text-center fw-bold text-primary">{{ $payment->id }}
                    <td>{{ $payment->description }}
                    <td class="text-center fw-bold">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                            <i class="fas fa-dollar-sign me-1"></i>{{ number_format($payment->price, 0, ',', '.') }}
                        </span>

                    <td class="text-center">
                        <div class="action-icons">
                            <a href="{{ route('payments-edit', $payment->id) }}"
                                class="action-icon edit"
                                title="Editar"
                                data-bs-toggle="tooltip">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button"
                                class="action-icon delete bg-transparent border-0 p-0"
                                title="Eliminar"
                                data-bs-toggle="tooltip"
                                data-bs-id="{{ $payment->id }}"
                                data-bs-description="{{ $payment->description }}"
                                onclick="showDeleteModal(this)">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-4x mb-3 d-block text-secondary"></i>
                        <p class="mb-0">No hay pagos registrados.</p>
                        <small class="text-muted">¡Crea el primer pago usando el botón superior!</small>

                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal de Confirmación de Eliminación -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pt-0">
                <div class="mb-3">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger"></i>
                    </div>
                </div>
                <h5 class="modal-title fw-bold mb-2" id="deleteModalLabel">Confirmar Eliminación</h5>
                <p class="text-muted mb-3">¿Estás seguro de que deseas eliminar el siguiente pago?</p>
                <div class="bg-light rounded-3 p-3 mb-3">
                    <p class="mb-1"><strong>ID:</strong> <span id="deletePaymentId" class="text-primary fw-bold"></span></p>
                    <p class="mb-0"><strong>Descripción:</strong> <span id="deletePaymentDescription"></span></p>
                </div>
                <p class="text-danger small mb-0">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer border-0 pt-0 pb-4 justify-content-center gap-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="fas fa-trash-alt me-2"></i>Sí, Eliminar
                    </button>
                </form>
            </div>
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

    .action-icons {
        display: inline-flex;
        gap: 12px;
        align-items: center;
        justify-content: center;
    }

    .action-icon {
        font-size: 1.2rem;
        transition: all 0.2s ease;
        text-decoration: none;
        padding: 6px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-icon.edit {
        color: #f59e0b;
        background-color: #fffbeb;
    }

    .action-icon.edit:hover {
        color: #d97706;
        background-color: #fef3c7;
        transform: translateY(-2px);
    }

    .action-icon.delete {
        color: #ef4444;
        background-color: #fef2f2;
    }

    .action-icon.delete:hover {
        color: #dc2626;
        background-color: #fee2e2;
        transform: translateY(-2px);
    }

    .badge.bg-success.bg-opacity-10 {
        background-color: rgba(34, 197, 94, 0.1) !important;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 6px 14px;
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

        .action-icon {
            font-size: 1rem;
            padding: 4px;
        }

        .badge.bg-success.bg-opacity-10 {
            font-size: 0.75rem;
            padding: 4px 10px;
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
    function showDeleteModal(button) {
        var id = button.getAttribute('data-bs-id');
        var description = button.getAttribute('data-bs-description');

        document.getElementById('deletePaymentId').textContent = id;
        document.getElementById('deletePaymentDescription').textContent = description;

        var form = document.getElementById('deleteForm');
        form.action = '/pagos/' + id;

        var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }

    $(document).ready(function() {
        if ($('#table').length && !$.fn.DataTable.isDataTable('#table')) {
            var table = $('#table').DataTable({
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
                pageLength: 10,
                lengthMenu: [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "Todos"]
                ],
                order: [
                    [0, 'desc']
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