<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class JsonColumnService
{
    protected string $table;
    protected string $relationColumn;
    protected string $jsonColumn;

    public function __construct(string $table, string $relationColumn, string $jsonColumn = 'data')
    {
        $this->table = $table;
        $this->relationColumn = $relationColumn;
        $this->jsonColumn = $jsonColumn;
    }

    /**
     * Retrieve all JSON contents of a specific record
     */
    public function getJson(int $id): ?array
    {
        $record = DB::table($this->table)->where($this->relationColumn, $id)->first();
        return $record ? json_decode($record->{$this->jsonColumn}, true) : null;
    }

    /**
     * Retrieve JSON item by document.id
     */
    public function getJsonItemByDocumentId(int $id, string $documentId): ?array
    {
        $data = $this->getJson($id);
        if (!$data) return null;

        foreach ($data as $item) {
            if (($item['id'] ?? null) === $documentId) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Retrieve JSON items by field name
     */
    public function getJsonItem(int $id, string $field): ?array
    {
        $data = $this->getJson($id);
        if (!$data) return null;

        foreach ($data as $item) {
            if (($item['field'] ?? null) === $field) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Add new item to JSON array
     */
    public function addJsonItem(int $id, array $newItem): bool
    {
        $data = $this->getJson($id) ?? [];

        $data[] = $newItem;

        return DB::table($this->table)
            ->where($this->relationColumn, $id)
            ->update([$this->jsonColumn => json_encode($data)]) > 0;
    }

    /**
     * Update JSON item based on field name
     */
    public function updateJsonItem(int $id, string $field, array $updatedItem): bool
    {
        $data = $this->getJson($id);
        if (!$data) return false;

        foreach ($data as &$item) {
            if (($item['field'] ?? null) === $field) {
                $item = array_merge($item, $updatedItem);
            }
        }

        return DB::table($this->table)
            ->where($this->relationColumn, $id)
            ->update([$this->jsonColumn => json_encode($data)]) > 0;
    }

    /**
     * Delete JSON items based on field name
     */
    public function deleteJsonItem(string $id, string $field): bool
    {
        $data = $this->getJson($id);
        if (!$data) return false;

        $data = array_filter($data, fn($item) => ($item['field'] ?? null) !== $field);

        return DB::table($this->table)
            ->where($this->relationColumn, $id)
            ->update([$this->jsonColumn => json_encode(array_values($data))]) > 0;
    }
}
