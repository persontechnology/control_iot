<div class="sidebar sidebar-dark sidebar-main sidebar-expand-lg">

	<!-- Sidebar content -->
	<div class="sidebar-content">

		<!-- Sidebar header -->
		<div class="sidebar-section">
			<div class="sidebar-section-body d-flex justify-content-center">
				<h5 class="sidebar-resize-hide flex-grow-1 my-auto">Navegación</h5>

				<div>
					<button type="button" class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-control sidebar-main-resize d-none d-lg-inline-flex">
						<i class="ph-arrows-left-right"></i>
					</button>

					<button type="button" class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-mobile-main-toggle d-lg-none">
						<i class="ph-x"></i>
					</button>
				</div>
			</div>
		</div>
		<!-- /sidebar header -->

		<!-- Main navigation -->
		<div class="sidebar-section">
			<ul class="nav nav-sidebar" data-nav-type="accordion">

				<!-- Main -->
				<li class="nav-item-header pt-0">
					<div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Principal</div>
					<i class="ph-dots-three sidebar-resize-show"></i>
				</li>
				<li class="nav-item">
					<a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard')?'active': '' }}">
						<i class="ph-house"></i>
						<span>
							Dashboard
						</span>
					</a>
				</li>


				{{-- Seguridad y acceso --}}
		{{-- 		@canany(['usuarios.ver', 'roles.ver', 'accesos.ver'])
				<li class="nav-item nav-item-submenu {{ Route::is(['usuarios.*', 'roles.*']) ? 'nav-item-expanded nav-item-open' : '' }}">
					<a href="#" class="nav-link">
						<i class="ph-users"></i>
						<span>Seguridad y acceso</span>
					</a>
					<ul class="nav-group-sub collapse {{ Route::is(['usuarios.*', 'roles.*']) ? 'show' : '' }}">
						@can('usuarios.ver')
							<li class="nav-item"><a href="{{ route('usuarios.index') }}" class="nav-link {{ Route::is('usuarios.*') ? 'active' : '' }}">Usuarios</a></li>
						@endcan
						@can('roles.ver')
							<li class="nav-item"><a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">Roles y permisos</a></li>
						@endcan
					</ul>
				</li>
				@endcanany --}}

			

				

			</ul>
		</div>
		<!-- /main navigation -->
	</div>
	<!-- /sidebar content -->
</div>
