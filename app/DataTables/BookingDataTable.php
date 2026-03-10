<?php

namespace App\DataTables;

use App\Models\Booking;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\BaseDataTable;

class BookingDataTable extends BaseDataTable
{
    use DatatableHelper;

    /**
     * Build DataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('student', function ($row) {
                return $row->student?->name;
            })
            ->addColumn('event_name', function ($row) {
                return $row->schedule?->name;
            })
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                return view("action", compact('actions', 'row'));
            })
            ->addIndexColumn();
    }

    /**
     * Query source
     */
    public function query(Booking $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['student', 'schedule']);
    }

    /**
     * Table ID
     */
    protected function getTableId(): string
    {
        return 'booking-table';
    }

    /**
     * Columns
     */
    public function getColumns(): array
    {
        return [

            $this->makeColumn('DT_RowIndex')
                ->title('No')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center'),
            $this->makeColumn('student')
                ->title('Student'),
            $this->makeColumn('event_name')
                ->title('Event Name'),
            $this->makeColumn('booking_code')
                ->title('Booking Code'),
            $this->makeColumn('status')
                ->title('Status')
                ->addClass('text-center'),
            $this->makeColumn('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),

        ];
    }

    /**
     * Export filename
     */
    protected function filename(): string
    {
        return 'Booking_' . date('YmdHis');
    }
}
