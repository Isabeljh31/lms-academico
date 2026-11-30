<?php

namespace App\Livewire\Compartido\Comunicados;

use App\Models\Comunicado;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Historial de comunicados institucionales del usuario (extensión fuera del
 * ERS): antes solo aparecían resumidos dentro del Inicio; ahora tienen su
 * propio apartado en la navegación, al costado de Calendario. Cada quien ve
 * solo los suyos vía Comunicado::paraRol().
 */
#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    /** Filtro: todos, urgentes o institucionales. */
    public string $filtro = 'todos';

    public function updatedFiltro(string $valor): void
    {
        if (! in_array($valor, ['todos', 'urgentes', 'institucionales'], true)) {
            $this->filtro = 'todos';
        }

        $this->resetPage();
    }

    public function render()
    {
        $usuario = auth()->user();
        $rol = $usuario->getRoleNames()->first();

        $base = fn () => Comunicado::activos()->whereNull('curso_id')->paraRol($rol);

        $conteo = $base()->toBase()
            ->selectRaw("count(*) as total, sum(case when prioridad = 'urgente' then 1 else 0 end) as urgentes")
            ->first();
        $total = (int) ($conteo->total ?? 0);
        $urgentes = (int) ($conteo->urgentes ?? 0);

        $comunicados = $base()
            ->when($this->filtro === 'urgentes', fn ($q) => $q->where('prioridad', 'urgente'))
            ->when($this->filtro === 'institucionales', fn ($q) => $q->where('prioridad', '!=', 'urgente'))
            // Los urgentes siempre primero; después, el resto del más reciente al más antiguo.
            ->orderByRaw("case when prioridad = 'urgente' then 0 else 1 end")
            ->latest()
            ->latest('id')
            ->paginate(10);

        return view('livewire.compartido.comunicados.index', [
            'comunicados' => $comunicados,
            'total' => $total,
            'urgentes' => $urgentes,
            'institucionales' => $total - $urgentes,
            'idsLeidos' => Comunicado::idsLeidosPor($usuario),
        ])->title('Comunicados — LearnUp');
    }
}
