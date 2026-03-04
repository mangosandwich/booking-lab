<?php

namespace App\DataTables;

use App\Models\Patient;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PatientDataTable extends DataTable
{
    use DatatableHelper;

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Patient> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function($row){
                return view('components.custom-action', [
                    'editRoute'   => route('patients.show', $row->id),
                    'deleteRoute' => route('patients.destroy', $row->id),
                ])->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Patient>
     */
    public function query(Patient $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('patient-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->responsive(true)
            ->parameters([
                'autoWidth' => false, 
                // 'scrollX'   => true, 
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                  ->title('No')
                  ->searchable(false)->orderable(false)
                  ->width(60)
                  ->addClass('text-center'),
            Column::make('name'),
            Column::make('birth_date')
                  ->width(140),
            Column::computed('action')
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
        return 'Patient_' . date('YmdHis');
    }
}
