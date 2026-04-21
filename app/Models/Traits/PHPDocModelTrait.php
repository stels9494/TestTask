<?php

namespace App\Models\Traits;

use Closure;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Concerns\BuildsQueries;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\QueriesRelationships;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static Builder|static query()
 * @method static Builder|static newModelQuery()
 * @method static Builder|static newQuery()
 * @method static Builder|static where(array|Closure|Expression|string $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static Builder|static orWhere(array|Closure|Expression|string $column, mixed $operator = null, mixed $value = null)
 * @method static Builder|static whereIn(Expression|string $column, mixed $values, string $boolean = 'and', bool $not = false)
 * @method static Builder|static whereNotIn(Expression|string $column, mixed $values, string $boolean = 'and')
 * @method static Builder|static orWhereIn(Expression|string $column, mixed $values)
 * @method static Builder|static orWhereNotIn(Expression|string $column, mixed $values)
 * @method static Collection<int, static> get(array|string $columns = ['*'])
 * @method static static|null first(array|string $columns = ['*'])
 * @method static static create(array $attributes = [])
 * @method static static firstOrCreate(array $attributes = [], array $values = [])
 * @method static static updateOrCreate(array $attributes, array $values = [])
 * @method static static|null find(mixed $id, array|string $columns = ['*'])
 * @method static static firstOrFail(array|string $columns = ['*'])
 * @method static static findOrFail(mixed $id, array|string $columns = ['*'])
 * @method static static sole(array|string $columns = ['*'])
 * @method static Collection<int, static> all(array|string $columns = ['*'])
 * @method static Collection<int, static> findMany(array|mixed $ids, array|string $columns = ['*'])
 * @method static Builder|QueriesRelationships|static whereHas(string $relation, Closure|null $callback = null, string $operator = '>=', int $count = 1)
 * @method static Builder|QueriesRelationships|static orWhereHas(string $relation, Closure|null $callback = null, string $operator = '>=', int $count = 1)
 * @method static Builder|QueriesRelationships|static has(Closure|string|null $relation, string $operator = '>=', int $count = 1, string $boolean = 'and', Closure|null $callback = null)
 * @method static Builder|QueriesRelationships|static whereDoesntHave(string $relation, Closure|null $callback = null)
 * @method static Builder|QueriesRelationships|static doesntHave(string $relation, string $boolean = 'and', Closure|null $callback = null)
 * @method static Builder|QueriesRelationships|static orHas(string $relation, string $operator = '>=', int $count = 1)
 * @method static Builder|QueriesRelationships|static orWhereDoesntHave(string $relation, Closure|null $callback = null)
 * @method static Builder|QueriesRelationships|static orDoesntHave(string $relation)
 * @method static Builder|static with(array|string $relations, Closure|null|string $callback = null)
 * @method static Builder|static orderBy(Closure|Expression|Builder|Builder|string $column, string $direction = 'asc')
 * @method static Builder|static groupBy(array|Expression|string|Closure ...$groups)
 * @method static Builder|static limit(int $value)
 * @method static Builder|static offset(int $value)
 * @method static Builder|static join(Expression|string $table, Closure|string $first, null|string $operator = null, Expression|null|string $second = null, string $type = 'inner', bool $where = false)
 * @method static Builder|static leftJoin(Expression|string $table, Closure|string $first, null|string $operator = null, Expression|null|string $second = null)
 * @method static Builder|static rightJoin(Expression|string $table, Closure|string $first, null|string $operator = null, Expression|null|string $second = null)
 * @method static Builder|static select(array|mixed $columns = ['*'])
 * @method static Builder|static distinct()
 * @method static mixed value(Expression|string $column)
 * @method static \Illuminate\Support\Collection pluck(Expression|string $column, ?string $key = null)
 * @method static int count(Expression|string $columns = '*')
 * @method static bool exists()
 * @method static bool doesntExist()
 * @method static Builder|static whereKey(mixed $id)
 * @method static Builder|static whereKeyNot(mixed $id)
 * @method static Builder|static latest(Expression|string $column = 'created_at')
 * @method static Builder|static oldest(Expression|string $column = 'created_at')
 * @method static Builder|static inRandomOrder(string $seed = '')
 * @method static Builder|static orderByDesc(Closure|Expression|Builder|string $column)
 * @method static Builder|static reorder(Closure|Expression|Builder|string|null $column = null, string $direction = 'asc')
 * @method static Builder|static when(mixed $value = null, ?callable $callback = null, ?callable $default = null)
 * @method static Builder|static unless(mixed $value = null, ?callable $callback = null, ?callable $default = null)
 * @method static Builder|static whereNull(array|Expression|string $columns, string $boolean = 'and', bool $not = false)
 * @method static Builder|static whereNotNull(array|Expression|string $columns, string $boolean = 'and')
 * @method static Builder|static orWhereNull(array|Expression|string $column)
 * @method static Builder|static orWhereNotNull(array|Expression|string $column)
 * @method static Builder|static whereBetween(Expression|string $column, iterable $values, string $boolean = 'and', bool $not = false)
 * @method static Builder|static whereNotBetween(Expression|string $column, iterable $values, string $boolean = 'and')
 * @method static \Illuminate\Contracts\Pagination\LengthAwarePaginator paginate(?int $perPage = null, array|string $columns = ['*'], string $pageName = 'page', ?int $page = null)
 * @method static \Illuminate\Contracts\Pagination\Paginator simplePaginate(?int $perPage = null, array|string $columns = ['*'], string $pageName = 'page', ?int $page = null)
 * @method static \Illuminate\Support\LazyCollection cursor()
 * @method static Builder|static withCount(array|string $relations)
 * @method static Builder|static withExists(array|string $relations)
 * @method static Builder|static withSum(string|array $relation, Expression|string $column)
 * @method static Builder|static withAvg(string|array $relation, Expression|string $column)
 * @method static Builder|static withMin(string|array $relation, Expression|string $column)
 * @method static Builder|static withMax(string|array $relation, Expression|string $column)
 * @method static Builder|static whereBelongsTo(Model $related, ?string $relationshipName = null, string $boolean = 'and')
 * @method static Builder|static orWhereBelongsTo(Model $related, ?string $relationshipName = null)
 * @method static Builder|static withWhereHas(string $relation, ?Closure $callback = null, string $operator = '>=', int $count = 1)
 * @method mixed|static setAttribute(string $key, mixed $value)
 * @mixin Builder
 */
trait PHPDocModelTrait
{

}
