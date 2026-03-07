<?php

namespace App\DataTables\Configuration;

use App\Models\Role;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\BaseDataTable;

class RoleDataTable extends BaseDataTable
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
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                return view("action", compact('actions', 'row'));
            })
            ->addIndexColumn();
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Role $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    protected function getTableId(): string
    {
        return 'role-table';
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
           $this->makeColumn('DT_RowIndex')
                ->title('No')
                ->searchable(false)->orderable(false)
                ->addClass('text-center'),
           $this->makeColumn('name'),
           $this->makeColumn('guard_name'),
           $this->makeColumn('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Role_' . date('YmdHis');
    }
}
