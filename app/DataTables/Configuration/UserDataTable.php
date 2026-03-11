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
            ->addColumn('status', function ($row) {
                return $row->is_active
                    ? '<span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Active</span>'
                    : '<span class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded">Pending</span>';
            })
            ->addColumn('roles', function ($row) {
                if ($row->roles->isEmpty()) {
                    return '-';
                }

                return $row->roles->map(function ($role) {
                    return '<span class="px-2 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded">' . ucfirst($role->name) . '</span>';
                })->implode(' ');
            })
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                if (!$row->is_active) {
                    $actions['Approve'] = route('configuration.users.approve', $row->id);
                }
                return view("action", compact('actions', 'row'));
            })
            ->filterColumn('status', function ($query, $keyword) {
                $query->whereRaw("
        CASE 
            WHEN is_active = TRUE THEN 'Active'
            ELSE 'Pending'
        END ILIKE ?
    ", ["%{$keyword}%"]);
            })

            ->addIndexColumn()
            ->rawColumns([
                'status',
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
            $this->makeColumn('roles'),
            $this->makeColumn('status')
                ->title('Status')
                ->orderable(false)
                ->searchable(true)
                ->addClass('text-center'),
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
