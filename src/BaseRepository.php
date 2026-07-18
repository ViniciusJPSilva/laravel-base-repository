<?php

namespace ViniciusJPSilva\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Override;

/**
 * BaseRepository provides a concrete implementation of the BaseInterface, offering common CRUD operations for Eloquent models.
 *
 * @author Vinicius JP Silva 
 * 
 * @see ViniciusJPSilva\Repositories\BaseInterface
 *
 */
class BaseRepository implements BaseInterface
{

    protected Model $model;

    public function __construct(
        Model $model
    ) {
        $this->model = $model;
    }

    protected function build(?callable $callback = null): Builder
    {
        $query = $this->query();

        if ($callback) $callback($query);

        return $query;
    }

    #[Override]
    public function query(): Builder
    {
        return $this->model->newQuery();
    }

    #[Override]
    public function find(int|string $id, array $with = []): ?Model
    {
        return $this->model->with($with)->find($id);
    }

    #[Override]
    public function findOrFail(int|string $id, array $with = []): Model
    {
        return $this->find($id, $with) ?:
            throw new ModelNotFoundException(__('errors.not_found'));
    }

    #[Override]
    public function all(array $columns = ['*']): Collection
    {
        return $this->model->all($columns);
    }

    #[Override]
    public function get(array $columns = ['*'], ?callable $callback = null): Collection
    {
        return $this->build($callback)->get($columns);
    }

    #[Override]
    public function list(
        ?string $cursor = null,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null,
    ): array {
        $paginator = $this->cursorPaginate(
            $cursor,
            $perPage,
            $columns,
            $callback,
        );

        return [
            "items"      => $paginator->items(),
            "pagination" => [
                "next"     => optional($paginator->nextCursor())->encode(),
                "previous" => optional($paginator->previousCursor())->encode(),
                "has_more" => $paginator->hasMorePages(),
                "per_page" => $perPage,
            ]
        ];
    }

    #[Override]
    public function create(array $attributes, array $with = []): Model
    {
        $model = $this->model->create($attributes);
        $model->load($with);
        return $model;
    }

    #[Override]
    public function update(int|string $id, array $attributes, array $with = []): ?Model
    {
        $model = $this->find($id);

        if (!$model) return null;

        $model->update($attributes);
        $model->load($with);

        return $model;
    }

    #[Override]
    public function delete(int|string $id): bool
    {
        return (bool) $this->model->destroy($id);
    }

    #[Override]
    public function forceDelete(int|string $id): ?bool
    {
        return $this->model->forceDestroy($id);
    }

    #[Override]
    public function restore(int|string $id): Model
    {
        $model = $this->model->withTrashed()->findOrFail($id);
        $model->restore();
        return $model;
    }

    #[Override]
    public function first(?callable $callback = null): ?Model
    {
        return $this->build($callback)->first();
    }

    #[Override]
    public function firstOrFail(?callable $callback = null): Model
    {
        return $this->first($callback) ?:
            throw new ModelNotFoundException(__('errors.not_found'));
    }

    #[Override]
    public function exists(?callable $callback = null): bool
    {
        return $this->build($callback)->exists();
    }

    #[Override]
    public function count(?callable $callback = null): int
    {
        return $this->build($callback)->count();
    }

    #[Override]
    public function paginate(
        int $page = self::PAGINATION_PAGE,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null
    ): LengthAwarePaginator {
        return $this->build($callback)
            ->paginate(
                perPage: $perPage,
                columns: $columns,
                page: $page,
            );
    }

    #[Override]
    public function simplePaginate(
        int $page = self::PAGINATION_PAGE,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null
    ): Paginator {
        return $this->build($callback)
            ->simplePaginate(
                perPage: $perPage,
                columns: $columns,
                page: $page,
            );
    }

    #[Override]
    public function cursorPaginate(
        ?string $cursor = null,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null,
    ): CursorPaginator {
        return $this->build($callback)
            ->cursorPaginate(
                perPage: $perPage,
                columns: $columns,
                cursor: $cursor,
            );
    }
}
