<div class="search-form position-relative" style="min-width: 280px;">
    <svg xmlns="http://www.w3.org/2000/svg" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); z-index: 10; pointer-events: none; width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="#C1C7D0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <path d="m21 21-4.35-4.35"></path>
    </svg>
    <input
        wire:model.live.debounce.300ms="search"
        class="form-control border-0 box-shadow-none search-input-modern"
        type="text"
        placeholder="Buscar..."
        autocomplete="off"
        style="padding-left: 2.75rem; padding-right: 1rem; background-color: #F7F8FA; border-radius: 8px; color: #5A5F7D; font-size: 14px; height: 44px;"
    >

    @if($showResults && count($results) > 0)
        <div class="search-results position-absolute bg-white rounded mt-2 w-100" style="z-index: 9999; max-height: 400px; overflow-y: auto; box-shadow: 0 2px 16px rgba(0,0,0,0.08); left: 0; top: 100%; border: 1px solid #E8ECEF;">
            <ul class="list-unstyled mb-0">
                @foreach($results as $result)
                    <li style="border-bottom: 1px solid #F1F3F5;">
                        <a
                            href="{{ route($result['route']) }}"
                            class="d-block px-3 py-2 text-decoration-none search-result-item"
                            style="transition: all 0.15s ease; color: inherit;"
                            onmouseover="this.style.backgroundColor='#F8F9FB'"
                            onmouseout="this.style.backgroundColor='white'"
                        >
                            <div class="d-flex align-items-start">
                                <div class="me-2 mt-1" style="flex-shrink: 0;">
                                    <span data-feather="{{ $result['icon'] }}" style="width: 16px; height: 16px; color: #6C757D;"></span>
                                </div>
                                <div style="min-width: 0; flex: 1;">
                                    <div class="fw-500 text-dark mb-0" style="font-size: 13px;">{{ $result['title'] }}</div>
                                    <small class="text-muted d-block" style="font-size: 11px; line-height: 1.4; margin-top: 2px;">{{ $result['description'] }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @elseif($showResults && count($results) === 0 && strlen($search) >= 2)
        <div class="search-results position-absolute bg-white rounded mt-2 w-100 p-3" style="z-index: 9999; box-shadow: 0 2px 16px rgba(0,0,0,0.08); left: 0; top: 100%; border: 1px solid #E8ECEF;">
            <p class="text-muted mb-0 text-center" style="font-size: 13px;">
                <span data-feather="search" class="me-1" style="width: 14px; height: 14px;"></span>
                No se encontraron resultados
            </p>
        </div>
    @endif

    @push('styles')
    <style>
        .search-input-modern::placeholder {
            color: #686a6e;
            font-weight: 400;
        }

        .search-input-modern:focus {
            outline: none;
            background-color: #FFFFFF !important;
            border: 1px solid #E1E6EB !important;
            box-shadow: 0 0 0 3px rgba(90, 95, 125, 0.06) !important;
        }

        .search-input-modern:hover:not(:focus) {
            background-color: #F0F2F5;
        }

        .search-results li:last-child {
            border-bottom: none !important;
        }

        .search-result-item:active {
            background-color: #E9ECEF !important;
        }
    </style>
    @endpush
</div>
