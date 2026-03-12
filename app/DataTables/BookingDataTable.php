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
            ->addColumn('student_email', function ($row) {
                return $row->student?->email ?? '-';
            })
            ->addColumn('event_name', function ($row) {
                return $row->schedule?->name;
            })
            ->editColumn('status', function ($row) {
                $status = strtolower($row->status);
                return match ($status) {
                    'pending'   => '<span class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">Pending</span>',
                    'rejected' => '<span class="px-2 py-1 text-xs font-semibold  text-gray-700 bg-gray-100 rounded-full">Rejected</span>',
                    'cancelled' => '<span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Cancelled</span>',
                    'approved' => '<span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Approved</span>',
                    default     => '<span class="px-2 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded-full">' . ucfirst($row->status) . '</span>',
                };
            })
            ->addColumn('action', function ($row) {
                $actions = $this->basicAction($row);
                return view("action", compact('actions', 'row'));
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'action']);
    }

    /**
     * Query source
     */
    public function query(Booking $model): QueryBuilder
    {
        $query = $model->newQuery()->with(['student', 'schedule']);
        $isSuperAdmin = auth()->user()->hasRole('superadmin') || auth()->user()->role === 'superadmin';

        if (!$isSuperAdmin) {
            $query->whereHas('schedule', function ($q) {
                $q->where('created_by', auth()->user()->name);
            });
        }
        return $query;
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
            $this->makeColumn('student_email')
                ->title('Email'),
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
