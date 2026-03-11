<?php

namespace App\DataTables\Settings;

use App\Models\User;
use App\Traits\DatatableHelper;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use App\DataTables\BaseDataTable;
use App\Models\Settings\Schedule;
use Illuminate\Support\Carbon;

class ScheduleDataTable extends BaseDataTable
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
            ->editColumn('start_datetime', function ($row) {
                return Carbon::parse($row->start_datetime)->format('d M Y h:i A');
            })
            ->editColumn('end_datetime', function ($row) {
                return Carbon::parse($row->end_datetime)->format('d M Y h:i A');
            })
            ->editColumn('is_open', function ($row) {
                return $row->is_open
                    ? '<span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Open</span>'
                    : '<span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Closed</span>';
            })
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                return view("action", compact('actions', 'row'));
            })
            ->addIndexColumn()
            ->rawColumns(['is_open', 'action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Schedule $model): QueryBuilder
    {
        $query = $model->newQuery()->with('laboratory');
        $isSuperAdmin = auth()->user()->hasRole('superadmin') || auth()->user()->role === 'superadmin';
        if (!$isSuperAdmin) {
            $query->where('created_by', auth()->user()->name);
        }
        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    protected function getTableId(): string
    {
        return 'schedule-table';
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
            $this->makeColumn('name')->title('Event Name'),
            $this->makeColumn('description')->title('Event Description'),
            $this->makeColumn('start_datetime')->title('Start Date'),
            $this->makeColumn('end_datetime')->title('End Date'),
            $this->makeColumn('capacity')->title('Capacity'),
            $this->makeColumn('is_open')->title('Status'),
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
        return 'Schedule_' . date('YmdHis');
    }
}
