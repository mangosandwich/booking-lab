<?php

namespace App\Traits;

use Yajra\DataTables\Html\Column;

trait DatatableHelper
{
    public function basicAction($row)
    {
        $actions = [];
        $actions['Detail'] = route(str_replace('/', '.', request()->path()) . '.show', $row->id);
        if (user()->can('update ' . request()->path())) {
            $actions['Edit'] = route(str_replace('/', '.', request()->path()) . '.edit', $row->id);
        }
        if (user()->can('delete ' . request()->path())) {
            $actions['Delete'] = route(str_replace('/', '.', request()->path()) . '.destroy', $row->id);
        }
        return $actions;
    }
    protected function makeColumn(string $name, array $options = [])
    {
        return Column::make($name)
            ->addClass('px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest');
    }
}
