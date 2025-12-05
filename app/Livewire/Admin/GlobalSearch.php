<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class GlobalSearch extends Component
{
    public $search = '';
    public $results = [];
    public $showResults = false;

    // Define las páginas disponibles para buscar
    protected $searchablePages = [
        [
            'title' => 'Dashboard',
            'description' => 'Panel principal',
            'route' => 'dashboard',
            'icon' => 'home',
            'keywords' => ['inicio', 'principal', 'home', 'dashboard']
        ],
        [
            'title' => 'Clientes',
            'description' => 'Gestión de clientes',
            'route' => 'clientes.index',
            'icon' => 'users',
            'keywords' => ['clientes', 'customers', 'personas']
        ],
        [
            'title' => 'Dominios',
            'description' => 'Gestión de dominios',
            'route' => 'dominios.index',
            'icon' => 'globe',
            'keywords' => ['dominios', 'subdominios', 'domains', 'sitios']
        ],
        // Agrega más páginas aquí
    ];

    public function updatedSearch()
    {
        if (strlen($this->search) >= 2) {
            $this->searchPages();
            $this->showResults = true;
        } else {
            $this->results = [];
            $this->showResults = false;
        }
    }

    protected function searchPages()
    {
        $searchTerm = strtolower($this->search);
        $this->results = [];

        foreach ($this->searchablePages as $page) {
            // Buscar en título, descripción y keywords
            $titleMatch = str_contains(strtolower($page['title']), $searchTerm);
            $descMatch = str_contains(strtolower($page['description']), $searchTerm);
            $keywordMatch = false;

            foreach ($page['keywords'] as $keyword) {
                if (str_contains(strtolower($keyword), $searchTerm)) {
                    $keywordMatch = true;
                    break;
                }
            }

            if ($titleMatch || $descMatch || $keywordMatch) {
                $this->results[] = $page;
            }
        }
    }

    public function selectResult($route)
    {
        $this->search = '';
        $this->results = [];
        $this->showResults = false;
        return redirect()->route($route);
    }

    public function closeResults()
    {
        $this->showResults = false;
    }

    public function render()
    {
        return view('livewire.admin.global-search');
    }
}
