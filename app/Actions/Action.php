<?php

namespace App\Actions;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


abstract class Action
{
    /**
     * Execute the action.
     */
    abstract public function execute(array $data): Model|array|bool;

    /**
     * Execute within transaction.
     */
    protected function transaction(callable $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Handle exceptions.
     */
    protected function handleException(\Exception $e): void
    {
        throw new \RuntimeException(
            "Action failed: " . $e->getMessage(),
            (int) $e->getCode(), // Преобразуем в integer
            $e
        );
    }
}
