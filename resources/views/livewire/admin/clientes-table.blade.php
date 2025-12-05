<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">

            <div class="breadcrumb-main user-member justify-content-sm-between ">
                <div class=" d-flex flex-wrap justify-content-center breadcrumb-main__wrapper">
                    <div class="d-flex align-items-center user-member__title justify-content-center me-sm-25">
                        <h4 class="text-capitalize fw-500 breadcrumb-title">Clientes</h4>
                        <span class="sub-title ms-sm-25 ps-sm-25">{{ $totalClientes }} {{ $totalClientes == 1 ? 'Cliente' : 'Clientes' }}</span>
                    </div>

                    <form wire:submit.prevent="$refresh" class="d-flex align-items-center user-member__form my-sm-0 my-2">
                        <span data-feather="search"></span>
                        <input wire:model="search" class="form-control me-sm-2 border-0 box-shadow-none" type="search" placeholder="Buscar..." aria-label="Search">
                    </form>

                </div>
                {{-- <div class="action-btn">

                    <a href="{{ route('dominios.create') }}" class="btn px-15 btn-primary">
                        <i class="las la-plus fs-16"></i>Crear cliente
                    </a>
                </div> --}}
            </div>

        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="userDatatable global-shadow border p-30 bg-white radius-xl w-100 mb-30">
                <div class="table-responsive">
                    <table class="table mb-0 table-borderless">
                        <thead>
                            <tr class="userDatatable-header">
                                <th>
                                    <span class="userDatatable-title">Tipo y número de documento</span>
                                </th>
                                <th>
                                    <span class="userDatatable-title">Nombre Y Apellidos</span>
                                </th>
                                <th>
                                    <span class="userDatatable-title">Teléfono</span>
                                </th>
                                <th>
                                    <span class="userDatatable-title">Correo electrónico</span>
                                </th>
                                <th>
                                    <span class="userDatatable-title float-right">Acciones</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td>
                                        <div class="userDatatable-content">
                                            {{ $cliente->tipo_documento }} - {{ $cliente->numero_documento }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="userDatatable-content">
                                            {{ $cliente->nombreCompleto }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="userDatatable-content">
                                            {{ $cliente->telefono }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="userDatatable-content">
                                            {{ $cliente->email }}
                                        </div>
                                    </td>
                                    <td>
                                        <ul class="orderDatatable_actions mb-0 d-flex flex-wrap">
                                            <li>
                                                <a href="#" class="view">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </a>
                                            </li>
                                            {{-- <li>
                                                <a href="{{ route('dominios.edit', $dominio) }}" class="edit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                    </svg>
                                                </a>
                                            </li> --}}
                                            <li>
                                                <a href="#" class="remove">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                                    </svg>
                                                </a>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- PAGINACION  Y TOTALES --}}
                <div class="d-flex justify-content-end pt-30">
                    <nav class="atbd-page ">
                        <ul class="atbd-pagination d-flex">
                            <li class="atbd-pagination__item">
                                @if ($clientes->onFirstPage())
                                    <span class="atbd-pagination__link pagination-control" style="opacity: 0.5; cursor: not-allowed;"><span class="la la-angle-left"></span></span>
                                @else
                                    <a wire:click="previousPage" class="atbd-pagination__link pagination-control" style="cursor: pointer;"><span class="la la-angle-left"></span></a>
                                @endif

                                @foreach ($clientes->getUrlRange(1, $clientes->lastPage()) as $page => $url)
                                    <a wire:click="gotoPage({{ $page }})" class="atbd-pagination__link {{ $page == $clientes->currentPage() ? 'active' : '' }}" style="cursor: pointer;"><span class="page-number">{{ $page }}</span></a>
                                @endforeach

                                @if ($clientes->hasMorePages())
                                    <a wire:click="nextPage" class="atbd-pagination__link pagination-control" style="cursor: pointer;"><span class="la la-angle-right"></span></a>
                                @else
                                    <span class="atbd-pagination__link pagination-control" style="opacity: 0.5; cursor: not-allowed;"><span class="la la-angle-right"></span></span>
                                @endif

                                <a href="#" class="atbd-pagination__option">
                                </a>
                            </li>
                            <li class="atbd-pagination__item">
                                <div class="paging-option">
                                    <select wire:model.live="perPage" name="page-number" class="page-selection">
                                        @foreach($perPageOptions as $option)
                                            <option value="{{ $option }}">{{ $option }}/page</option>
                                        @endforeach
                                    </select>
                                </div>
                            </li>
                        </ul>
                    </nav>
                </div>


            </div>
        </div>
    </div>
</div>
