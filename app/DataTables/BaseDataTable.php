<?php

namespace App\DataTables;

use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

abstract class BaseDataTable extends DataTable
{
    /**
     * Default HTML builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId($this->getTableId())
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->serverSide(true)
            ->ordering(false)
            ->searching(true)
            ->paging(true)
            ->info(true)
            ->dom('t<"flex flex-col gap-1"t<"flex px-6 pb-6 items-center justify-between"ip>>')
            ->parameters([
                'pagingType' => 'simple_numbers',
            ]); 
            ;
    }
    
    abstract protected function getColumns(): array;
}
