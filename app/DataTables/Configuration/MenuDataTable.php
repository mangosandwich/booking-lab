<?php

namespace App\DataTables\Configuration;

use App\Models\Configuration\Menu;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MenuDataTable extends DataTable
{
    use DatatableHelper;
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('name', function ($row) {
                $initial = strtoupper(substr($row->name, 0, 1));
                return ' <div class="flex items-center gap-3"> <div class="w-10 h-10 bg-zinc-100 rounded-xl flex items-center justify-center text-xs font-bold text-zinc-600"> ' . $initial . ' </div> <span class="text-sm font-bold text-zinc-900"> ' . $row->name . ' </span> </div> ';
            })->editColumn('category', function ($row) {
                return ' <span class="px-2 py-0.5 bg-zinc-100 text-zinc-600 rounded-md text-[10px] font-bold"> ' . $row->category . ' </span> ';
            })
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                return view("action", compact('actions'));
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'category', 'action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Menu $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('menu-table')
            ->columns($this->getColumns())
            ->minifiedAjax()

            ->dom('t')
            ->ordering(false)
            ->searching(false)
            ->paging(true)
            ->info(true)

            ->drawCallback("function(settings) {

            $('#menu-table thead tr')
                .addClass('bg-zinc-50 border-b border-zinc-200');

            $('#menu-table tbody')
                .addClass('divide-y divide-zinc-100');

            $('#menu-table tbody tr')
                .addClass('hover:bg-zinc-50/50 transition-colors');

            $('#menu-table tbody td')
                .addClass('px-6 py-4 text-sm text-zinc-600');

            $('.dataTables_paginate')
                .addClass('flex items-center gap-2');

            $('.dataTables_paginate a')
                .addClass('px-3 py-1.5 rounded-xl border border-zinc-200 text-sm hover:bg-zinc-50 transition');

            $('.dataTables_paginate .current')
                .addClass('bg-zinc-900 text-white border-zinc-900');

            if (window.lucide) {
                lucide.createIcons();
            }

        }");
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('name')
                ->addClass('px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest'),
            Column::make('orders')
                ->addClass('px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest'),
            Column::make('url')
                ->addClass('px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest'),
            Column::make('category')
                ->addClass('px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Menu_' . date('YmdHis');
    }
}
