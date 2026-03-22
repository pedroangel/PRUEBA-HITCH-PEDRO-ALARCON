@extends('layout')
@section('content')
<div class="p-2 p-sm-3 p-md-4" style="overflow-x: hidden;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
        <h4 class="text-uppercase mb-0 fw-bold fs-5 fs-md-4">
            <i class="fas fa-plus-circle me-2 text-success"></i>Crear Nuevo Pago
        </h4>
        <a href="{{ route('payments') }}" class="btn btn-secondary rounded-pill px-3 px-md-4 py-1 py-md-2">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <hr class="my-2 my-md-3">

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Error de validación:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <form action="{{ route('payments-store') }}" method="POST" class="mt-3 mt-md-4">
        @csrf

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">
                        <i class="fas fa-pencil-alt me-2 text-muted"></i>Descripción
                    </label>
                    <input type="text"
                        class="form-control rounded-3 @error('description') is-invalid @enderror"
                        id="description"
                        name="description"
                        value="{{ old('description') }}"
                        placeholder="Ej: Pago de servicios de internet"
                        required
                        autofocus>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="price" class="form-label fw-bold">
                        <i class="fas fa-dollar-sign me-2 text-muted"></i>Precio
                    </label>
                    <div class="input-group">
                        <span class="input-group-text rounded-3">$</span>
                        <input type="number"
                            class="form-control rounded-3 @error('price') is-invalid @enderror"
                            id="price"
                            name="price"
                            value="{{ old('price') }}"
                            placeholder="0"
                            step="1"
                            min="0"
                            required>
                    </div>
                    @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-info-circle"></i> Ingresa solo números, sin puntos ni comas
                    </small>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="d-flex flex-column flex-sm-row gap-3 mt-2 pt-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 px-md-5 py-2">
                        <i class="fas fa-save me-2"></i>Guardar Pago
                    </button>
                    <a href="{{ route('payments') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 text-center">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection