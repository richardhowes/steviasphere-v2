<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BaseRepositoryInterface
{
    public function all(array $columns = ['*']): Collection;

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator;

    public function find(int|string $id, array $columns = ['*']): ?Model;

    public function findOrFail(int|string $id, array $columns = ['*']): Model;

    public function findBy(string $field, mixed $value, array $columns = ['*']): ?Model;

    public function findManyBy(string $field, mixed $value, array $columns = ['*']): Collection;

    public function create(array $data): Model;

    public function update(int|string $id, array $data): bool;

    public function updateOrCreate(array $attributes, array $values = []): Model;

    public function delete(int|string $id): bool;

    public function deleteMany(array $ids): int;

    public function count(): int;

    public function exists(int|string $id): bool;

    public function with(array|string $relations): self;

    public function withCount(array|string $relations): self;

    public function orderBy(string $column, string $direction = 'asc'): self;

    public function where(string $field, mixed $operator = '=', mixed $value = null): self;

    public function whereIn(string $field, array $values): self;

    public function whereBetween(string $field, array $values): self;

    public function whereNull(string $field): self;

    public function whereNotNull(string $field): self;

    public function latest(string $column = 'created_at'): self;

    public function oldest(string $column = 'created_at'): self;

    public function limit(int $limit): self;

    public function get(array $columns = ['*']): Collection;

    public function first(array $columns = ['*']): ?Model;

    public function firstOrFail(array $columns = ['*']): Model;
}