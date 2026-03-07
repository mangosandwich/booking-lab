<?php

namespace App\DataTables\Configuration;

use App\Models\Configuration\Menu;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\BaseDataTable;

class MenuDataTable extends BaseDataTable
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
                return view("action", compact('actions', 'row'));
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

    protected function getTableId(): string
    {
        return 'menu-table';
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            $this->makeColumn('name'),
            $this->makeColumn('orders'),
            $this->makeColumn('url'),
            $this->makeColumn('category'),
            $this->makeColumn('action')
                ->exportable(false)
                ->printable(false)
                ->width(60),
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
