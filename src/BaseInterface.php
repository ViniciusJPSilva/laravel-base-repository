<?php

namespace ViniciusJPSilva\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

/**
 * BaseInterface defines the contract for a base repository that provides common CRUD operations for Eloquent models.
 *
 * @author Vinicius JP Silva 
 * 
 * @see \Illuminate\Database\Eloquent\Model
 * @see \Illuminate\Support\Collection
 *
 */
interface BaseInterface
{

    public const PAGINATION_PAGE = 1;
    public const PAGINATION_PER_PAGE = 15;

    /**
     * Get a new query builder instance.
     *
     * @return \Illuminate\Database\Eloquent\Builder A new query builder instance.
     */
    public function query(): Builder;

    /**
     * Find a model by its ID.
     *
     * @param int|string $id The ID of the model to find.
     * @param array $with The relationships to eager load.
     *
     * @return \Illuminate\Database\Eloquent\Model|null The found model instance or null if not found.
     */
    public function find(int|string $id, array $with = []): ?Model;

    /**
     * Find a model by its ID or throw an exception if not found.
     *
     * @param int|string $id The ID of the model to find.
     * @param array $with The relationships to eager load.
     *
     * @return \Illuminate\Database\Eloquent\Model The found model instance.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the model is not found.
     */
    public function findOrFail(int|string $id, array $with = []): Model;

    /**
     * Get all models.
     *
     * @param array $columns The columns to select from the models.
     *
     * @return \Illuminate\Support\Collection A collection of all model instances.
     */
    public function all(array $columns = ['*']): Collection;

    /**
     * Get models based on query constraints.
     *
     * @param array $columns The columns to select from the models.
     *
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return \Illuminate\Support\Collection A collection of model instances matching the query constraints.
     */
    public function get(array $columns = ['*'], ?callable $callback = null): Collection;

    /**
     * List models with pagination and query constraints.
     *
     * @param string|null $cursor The current cursor for pagination.
     * @param int $perPage The number of items per page for pagination.
     * @param array $columns The columns to select from the models.
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return array An array containing the paginated results and metadata.
     */
    public function list(
        ?string $cursor = null,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null,
    ): array;

    /**
     * Create a new model instance.
     *
     * @param array $attributes The attributes for the new model.
     * @param array $with The relationships to eager load.
     * @return \Illuminate\Database\Eloquent\Model The created model instance.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the model cannot be created.
     */
    public function create(array $attributes, array $with = []): Model;

    /**
     * Update a model instance.
     *
     * @param int|string $id The ID of the model to update.
     * @param array $attributes The attributes to update.
     * @param array $with The relationships to eager load.
     * @return \Illuminate\Database\Eloquent\Model|null The updated model instance or null if not found.
     */
    public function update(int|string $id, array $attributes, array $with = []): ?Model;

    /**
     * Delete a model instance.
     *
     * @param int|string $id The ID of the model to delete.
     * @return bool True if the model was deleted, false otherwise.
     */
    public function delete(int|string $id): bool;

    /**
     * Permanently delete a model instance, bypassing soft deletes if applicable.
     *
     * @param int|string $id The ID of the model to permanently delete.
     * @return bool|null True if the model was permanently deleted, false if not found, or null if the model does not support force deletion.
     */
    public function forceDelete(int|string $id): ?bool;

    /**
     * Restore a soft-deleted model instance.
     *
     * @param int|string $id The ID of the model to restore.
     * @return \Illuminate\Database\Eloquent\Model The restored model instance.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the model is not found or not soft-deleted.
     */
    public function restore(int|string $id): Model;

    /**
     * Retrieve the first model instance.
     *
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return \Illuminate\Database\Eloquent\Model|null The first model instance or null if no models exist.
     */
    public function first(?callable $callback = null): ?Model;

    /**
     * Retrieve the first model instance or throw an exception if none exist.
     *
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return \Illuminate\Database\Eloquent\Model The first model instance.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If no model is found.
     */
    public function firstOrFail(?callable $callback = null): Model;

    /**
     * Determine if any records exist for the given query constraints.
     *
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return bool True if any records exist, false otherwise.
     */
    public function exists(?callable $callback = null): bool;

    /**
     * Count the number of records for the given query constraints.
     *
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return int The count of records matching the query constraints.
     */
    public function count(?callable $callback = null): int;

    /**
     * Paginate model instances based on query constraints.
     *
     * @param int $page The current page number.
     * @param int $perPage The number of items per page.
     * @param array $columns The columns to select.
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator The paginated results.
     */
    public function paginate(
        int $page = self::PAGINATION_PAGE,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null
    ): LengthAwarePaginator;

    /**
     * Paginate model instances using a simple paginator based on query constraints.
     *
     * @param int $page The current page number.
     * @param int $perPage The number of items per page.
     * @param array $columns The columns to select.
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return \Illuminate\Pagination\Paginator The simple paginated results.
     */
    public function simplePaginate(
        int $page = self::PAGINATION_PAGE,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null
    ): Paginator;

    /**
     * Paginate model instances using a cursor paginator based on query constraints.
     *
     * @param string|null $cursor The cursor for pagination.
     * @param int $perPage The number of items per page.
     * @param array $columns The columns to select.
     * @param callable(\Illuminate\Database\Eloquent\Builder): void|null $callback
     *        Callback used to customize the query.
     *
     * @return \Illuminate\Pagination\CursorPaginator The cursor paginated results.
     */
    public function cursorPaginate(
        ?string $cursor = null,
        int $perPage = self::PAGINATION_PER_PAGE,
        array $columns = ['*'],
        ?callable $callback = null,
    ): CursorPaginator;
}
