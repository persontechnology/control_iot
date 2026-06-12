
@extends('layouts.app')

@section('breadcrumb')
    {{ Breadcrumbs::render('dashboard') }}
@endsection

@section('breadcrumb_elements')
    <div class="d-lg-flex mb-2 mb-lg-0">
        <a href="#" class="d-flex align-items-center text-body py-2">
            <i class="ph-lifebuoy me-2"></i>
            Support
        </a>

        <div class="dropdown ms-lg-3">
            <a href="#" class="d-flex align-items-center text-body dropdown-toggle py-2" data-bs-toggle="dropdown">
                <i class="ph-gear me-2"></i>
                <span class="flex-1">Settings</span>
            </a>

            <div class="dropdown-menu dropdown-menu-end w-100 w-lg-auto">
                <a href="#" class="dropdown-item">
                    <i class="ph-shield-warning me-2"></i>
                    Account security
                </a>
                <a href="#" class="dropdown-item">
                    <i class="ph-chart-bar me-2"></i>
                    Analytics
                </a>
                <a href="#" class="dropdown-item">
                    <i class="ph-lock-key me-2"></i>
                    Privacy
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="ph-gear me-2"></i>
                    All settings
                </a>
            </div>
        </div>
    </div>
@endsection


@section('content')



    <div class="row g-3">

        {{-- Tarjeta bienvenida --}}
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5 card-title mb-1">
                        Hola, {{ Auth::user()->name ?? 'Invitado' }}
                    </h2>
                    @auth
                        <p class="text-muted small mb-2">
                            Rol:
                            <span class="badge bg-info">
                                {{ Auth::user()->roles->pluck('name')->map(fn($r) => \App\Enums\RolSistema::tryFrom($r)?->etiqueta() ?? $r)->join(', ') ?: 'Sin rol' }}
                            </span>
                        </p>
                        <p class="small mb-0 text-muted">
                            Última sesión: {{ Auth::user()->updated_at?->diffForHumans() ?? '—' }}
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    </div>


@endsection