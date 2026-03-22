<nav class="p-3">
    <div class="text-center mb-4">
        <img src="https://hitch.cl/assets/img/logo/favicon.webp" alt="Logo" width="60" class="mb-2">
        <h5 class="text-white mb-0">{{ env('APP_NAME') }}</h5>
        <small class="text-light opacity-75">Sistema de Pagos</small>
    </div>

    <hr class="bg-light opacity-25">

    <ul class="nav nav-pills flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('introduction') }}" class="nav-link text-white {{ request()->routeIs('introduction') ? 'active bg-primary' : '' }}">
                <i class="fas fa-home me-2"></i>
                Inicio
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('payments') }}" class="nav-link text-white {{ request()->routeIs('payments*') && !request()->routeIs('bonus*') && !request()->routeIs('payments-create') ? 'active bg-primary' : '' }}">
                <i class="fas fa-list me-2"></i>
                Listado de Pagos
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('payments-create') }}" class="nav-link text-white {{ request()->routeIs('payments-create') ? 'active bg-primary' : '' }}">
                <i class="fas fa-plus-circle me-2"></i>
                Crear Pago
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('extra-point') }}" class="nav-link text-white {{ request()->routeIs('extra-point') ? 'active bg-primary' : '' }}">
                <i class="fas fa-code me-2"></i>
                Bonus API
            </a>
        </li>
    </ul>

    <hr class="bg-light opacity-25">

    <div class="mt-auto pt-3">
        <small class="text-light opacity-50 d-block text-center">
            <i class="fas fa-user me-1"></i>
            Pedro Alarcon
        </small>
    </div>
</nav>

<style>
    .nav-link {
        border-radius: 10px;
        transition: all 0.3s ease;
        padding: 10px 15px;
    }

    .nav-link:hover:not(.active) {
        background-color: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }

    .nav-link.active {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }
</style>