<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories\Eloquent;

use App\Infrastructure\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;
    protected Builder $query;

    public function __construct()
    {
        $this->model = $this->makeModel();
        $this->resetQuery();
    }

    abstract protected function model(): string;

    protected function makeModel(): Model
    {
        $model = app($this->model());

        if (!$model instanceof Model) {
            throw new \Exception("Class {$this->model()} must be an instance of Illuminate\\Database\\Eloquent\\Model");
        }

        return $model;
    }

    protected function resetQuery(): void
    {
        $this->query = $this->model->newQuery();
    }

    public function all(array $columns = ['*']): Collection
    {
        $result = $this->query->get($columns);
        $this->resetQuery();
        return $result;
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        $result = $this->query->paginate($perPage, $columns);
        $this->resetQuery();
        return $result;
    }

    public function find(int|string $id, array $columns = ['*']): ?Model
    {
        $result = $this->query->find($id, $columns);
        $this->resetQuery();
        return $result;
    }

    public function findOrFail(int|string $id, array $columns = ['*']): Model
    {
        $result = $this->query->findOrFail($id, $columns);
        $this->resetQuery();
        return $result;
    }

    public function findBy(string $field, mixed $value, array $columns = ['*']): ?Model
    {
        $result = $this->query->where($field, $value)->first($columns);
        $this->resetQuery();
        return $result;
    }

    public function findManyBy(string $field, mixed $value, array $columns = ['*']): Collection
    {
        $result = $this->query->where($field, $value)->get($columns);
        $this->resetQuery();
        return $result;
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int|string $id, array $data): bool
    {
        $record = $this->find($id);
        if ($record) {
            return $record->update($data);
        }
        return false;
    }

    public function updateOrCreate(array $attributes, array $values = []): Model
    {
        return $this->model->updateOrCreate($attributes, $values);
    }

    public function delete(int|string $id): bool
    {
        $record = $this->find($id);
        if ($record) {
            return (bool) $record->delete();
        }
        return false;
    }

    public function deleteMany(array $ids): int
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function count(): int
    {
        $result = $this->query->count();
        $this->resetQuery();
        return $result;
    }

    public function exists(int|string $id): bool
    {
        $result = $this->query->where('id', $id)->exists();
        $this->resetQuery();
        return $result;
    }

    public function with(array|string $relations): self
    {
        $this->query->with($relations);
        return $this;
    }

    public function withCount(array|string $relations): self
    {
        $this->query->withCount($relations);
        return $this;
    }

    public function orderBy(string $column, string $direction = 'asc'): self
    {
        $this->query->orderBy($column, $direction);
        return $this;
    }

    public function where(string $field, mixed $operator = '=', mixed $value = null): self
    {
        if ($value === null) {
            $this->query->where($field, $operator);
        } else {
            $this->query->where($field, $operator, $value);
        }
        return $this;
    }

    public function whereIn(string $field, array $values): self
    {
        $this->query->whereIn($field, $values);
        return $this;
    }

    public function whereBetween(string $field, array $values): self
    {
        $this->query->whereBetween($field, $values);
        return $this;
    }

    public function whereNull(string $field): self
    {
        $this->query->whereNull($field);
        return $this;
    }

    public function whereNotNull(string $field): self
    {
        $this->query->whereNotNull($field);
        return $this;
    }

    public function latest(string $column = 'created_at'): self
    {
        $this->query->latest($column);
        return $this;
    }

    public function oldest(string $column = 'created_at'): self
    {
        $this->query->oldest($column);
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->query->limit($limit);
        return $this;
    }

    public function get(array $columns = ['*']): Collection
    {
        $result = $this->query->get($columns);
        $this->resetQuery();
        return $result;
    }

    public function first(array $columns = ['*']): ?Model
    {
        $result = $this->query->first($columns);
        $this->resetQuery();
        return $result;
    }

    public function firstOrFail(array $columns = ['*']): Model
    {
        $result = $this->query->firstOrFail($columns);
        $this->resetQuery();
        return $result;
    }

    /**
     * Apply criteria for complex queries
     */
    public function pushCriteria(callable $callback): self
    {
        $callback($this->query);
        return $this;
    }

    /**
     * Get the underlying query builder
     */
    public function getQuery(): Builder
    {
        return $this->query;
    }
}