<?php

namespace App\Support\Admin;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Applies the dashboard's standard table parameters (sort, direction, per_page) to a query.
 * Only whitelisted columns can be sorted on, so request input never reaches ORDER BY unchecked.
 *
 *   $rows = TableQuery::for($query, $request)
 *       ->sortable(['name', 'created_at', 'leads_count'], default: '-created_at')
 *       ->paginate();
 *   'filters' => TableQuery::filters($request, ['search', 'status'])
 */
final class TableQuery
{
    public const array PAGE_SIZES = [10, 15, 25, 50, 100];

    /** @var list<string> */
    private array $sortable = [];

    private string $default = '-id';

    private function __construct(private readonly Builder $query, private readonly Request $request) {}

    public static function for(Builder $query, Request $request): self
    {
        return new self($query, $request);
    }

    /**
     * @param  list<string>|array<string, string>  $columns  plain column names, or [alias => sql column]
     * @param  string  $default  column name, prefix with "-" for descending
     */
    public function sortable(array $columns, string $default = '-id'): self
    {
        $this->sortable = $columns;
        $this->default = $default;

        return $this;
    }

    public function paginate(int $default = 15): LengthAwarePaginator
    {
        $map = [];
        foreach ($this->sortable as $alias => $column) {
            $map[is_int($alias) ? $column : $alias] = $column;
        }

        $sort = (string) $this->request->query('sort', '');
        $direction = $this->request->query('direction') === 'desc' ? 'desc' : 'asc';

        if (! isset($map[$sort])) {
            $sort = ltrim($this->default, '-');
            $direction = str_starts_with($this->default, '-') ? 'desc' : 'asc';
        }

        $column = $map[$sort] ?? $sort;
        $this->query->orderBy($column, $direction);

        // Stable order for equal values, so pagination never repeats or skips rows.
        $key = $this->query->getModel()->getQualifiedKeyName();
        if ($column !== $key && $column !== $this->query->getModel()->getKeyName()) {
            $this->query->orderBy($key, 'desc');
        }

        $perPage = (int) $this->request->query('per_page', $default);
        $perPage = in_array($perPage, self::PAGE_SIZES, true) ? $perPage : $default;

        return $this->query->paginate($perPage)->withQueryString();
    }

    /**
     * The filter state echoed back to the page (drives useTable on the client).
     *
     * @param  list<string>  $keys
     * @return array<string, mixed>
     */
    public static function filters(Request $request, array $keys = ['search']): array
    {
        $filters = [];

        foreach ([...$keys, 'sort', 'direction'] as $key) {
            $value = $request->query($key);
            $filters[$key] = is_string($value) && $value !== '' ? $value : null;
        }

        $filters['per_page'] = $request->integer('per_page') ?: null;

        return $filters;
    }

    /** Case-insensitive LIKE pattern with wildcards escaped. */
    public static function like(?string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_strtolower(trim((string) $term))).'%';
    }
}
