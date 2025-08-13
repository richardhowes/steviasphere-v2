<?php

declare(strict_types=1);

namespace App\Domain\Shared\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

abstract class BaseService
{
    /**
     * Execute a database transaction
     */
    protected function transaction(callable $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Log an activity
     */
    protected function logActivity(string $action, array $context = []): void
    {
        Log::info("Activity: {$action}", array_merge([
            'user_id' => auth()->id(),
            'timestamp' => now()->toIso8601String(),
        ], $context));
    }

    /**
     * Format data for Inertia response
     */
    protected function formatForInertia(mixed $data): array
    {
        if (is_array($data)) {
            return $data;
        }

        if ($data instanceof \Illuminate\Database\Eloquent\Collection) {
            return $data->toArray();
        }

        if ($data instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            return [
                'data' => $data->items(),
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                ],
                'links' => [
                    'first' => $data->url(1),
                    'last' => $data->url($data->lastPage()),
                    'prev' => $data->previousPageUrl(),
                    'next' => $data->nextPageUrl(),
                ],
            ];
        }

        if ($data instanceof \Illuminate\Database\Eloquent\Model) {
            return $data->toArray();
        }

        return (array) $data;
    }

    /**
     * Validate business rules
     */
    abstract protected function validateBusinessRules(array $data): bool;

    /**
     * Handle service exceptions
     */
    protected function handleException(\Exception $e, string $context = ''): void
    {
        Log::error("Service Exception in {$context}: " . $e->getMessage(), [
            'exception' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        throw $e;
    }

    /**
     * Calculate percentage
     */
    protected function calculatePercentage(float $value, float $total): float
    {
        if ($total == 0) {
            return 0;
        }

        return round(($value / $total) * 100, 2);
    }

    /**
     * Generate unique reference number
     */
    protected function generateReference(string $prefix = ''): string
    {
        $timestamp = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        
        return $prefix ? "{$prefix}-{$timestamp}-{$random}" : "{$timestamp}-{$random}";
    }

    /**
     * Check if user has permission
     */
    protected function checkPermission(string $permission): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return auth()->user()->can($permission);
    }

    /**
     * Get current portal context
     */
    protected function getCurrentPortal(): ?string
    {
        $guard = auth()->getDefaultDriver();
        
        return match($guard) {
            'admin' => 'admin',
            'customer' => 'customer',
            'grower' => 'grower',
            'shareholder' => 'shareholder',
            default => null,
        };
    }
}