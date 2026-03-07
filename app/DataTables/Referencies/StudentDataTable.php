<?php

namespace App\DataTables\Referencies;

use App\Models\User;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use App\DataTables\BaseDataTable;

class StudentDataTable extends BaseDataTable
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
                return view("action", compact('actions','row'));
            })
            ->addIndexColumn();
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()->whereHas('roles', function ($q) {
            $q->where('name', 'student');
        });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    protected function getTableId(): string
    {
        return 'student-table';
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
                ->addClass('text-center'),
            $this->makeColumn('name'),
            $this->makeColumn('email'),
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
        return 'Student_' . date('YmdHis');
    }
}
