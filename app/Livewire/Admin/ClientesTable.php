<?php

namespace App\Livewire\Admin;

use App\Models\Cliente;
use Livewire\Component;
use Livewire\WithPagination;

class ClientesTable extends Component
{
    use WithPagination;
    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'asc';
    public $perPage = 10;

    // Opciones para el dropdown
    public $perPageOptions = [5, 10, 15, 25, 50];

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'id'],
        'sortDirection' => ['except' => 'asc'],
        'page' => ['except' => 1],
        'perPage' => ['except' => 10],  // Agregamos perPage al queryString
    ];

    public function mount()
    {
        $this->perPage = session()->get('perPage', 10);
    }

    public function updatedPerPage($value)
    {
        session()->put('perPage', $value);
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Cliente::query();
        $totalClientes = $query->count();

        if ($this->search) {
            $searchTerm = strtolower($this->search);
            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER("nombreCompleto") like ?', ['%' . $searchTerm . '%'])
                  ->orWhereRaw('LOWER(email) like ?', ['%' . $searchTerm . '%'])
                  ->orWhere('numero_documento', 'like', '%' . $searchTerm . '%');
            });
        }

        $clientes = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.clientes-table', [
            'clientes' => $clientes,
            'totalClientes' => $totalClientes,
        ]);
    }
}
