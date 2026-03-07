<?php

namespace App\DataTables\Configuration;

use App\Models\User;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\BaseDataTable;

class UserDataTable extends BaseDataTable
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
            ->addColumn('roles', function ($row) {
                if ($row->roles->isEmpty()) {
                    return '-';
                }

                return $row->roles->map(function ($role) {
                    return '<span class="badge bg-info">' . $role->name . '</span>';
                })->implode(' ');
            })
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                return view("action", compact('actions', 'row'));
            })
            ->addIndexColumn()
            ->rawColumns([
                'roles',
                'action',
            ]);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    protected function getTableId(): string
    {
        return 'user-table';
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            $this->makeColumn('DT_RowIndex')
                ->title('No')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center '),
            $this->makeColumn('name'),
            $this->makeColumn('email'),
            $this->makeColumn('roles')
                ->title('Roles')
                ->orderable(false)
                ->searchable(false),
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
        return 'User_' . date('YmdHis');
    }
}
