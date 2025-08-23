<?php

namespace App\Actions\User;

use App\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class UpdateUserAction extends Action
{
    /**
     * Execute the action.
     *
     * @param array $data
     * @return Model|array|bool
     */
    public function execute(array $data): Model|array|bool
    {
        try {
            return $this->transaction(function () use ($data) {
                // Business logic here

                Log::info('UpdateUserAction executed successfully');

                return true;
            });
        } catch (\Exception $e) {
            Log::error('UpdateUserAction failed', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);

            $this->handleException($e);
        }
    }
}