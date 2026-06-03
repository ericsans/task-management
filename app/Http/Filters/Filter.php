<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use InvalidArgumentException;
use function call_user_func_array;

abstract class Filter
{
    /**
     * The request instance.
     *
     * @var Request
     */
    protected Request $request;

    /**
     * The builder instance.
     *
     * @var Builder
     */
    protected Builder $builder;

    /**
     * The ppaginator instance.
     *
     * @var \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Pagination\AbstractPaginator
     */
    protected $paginator;

    /**
     * Initialize a new filter instance.
     *
     * @param  Request  $request
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Apply the filters on the builder.
     *
     * @param  Builder  $builder
     * @return Builder
     */
    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->all() as $name => $value) {
            if (method_exists($this, $name) && $this->request->filled($name)) {
                call_user_func_array([$this, $name], array_filter([$value]));
            }
        }

        return $this->builder;
    }

    /**
     * Paginate eloquent builder.
     *
     * @param int $perPage The total resources to display per page
     * @return Builder
     * @throws InvalidArgumentException
     */
    public function pageSize(int $perPage = 25): Builder
    {
        $this->paginator = $this->builder->paginate(perPage: $perPage, pageName: 'page');
        return $this->builder;
    }

    /**
     * Sort data
     *
     * @param mixed $field The field name to sort.
     * @return Builder
     */
    public function sort($field): Builder
    {
        return $this->builder->orderBy($field, $this->request->get('sortDirection'));
    }

    /**
     * Get paginate informations.
     *
     * @return array
     */
    public function getPaginationInformations(): array
    {
        if ($this->paginator) {
            return [
                'documentSize'  => $this->paginator->total(),
                'numberOfPages' => $this->paginator->lastPage(),
                'page'          => $this->paginator->currentPage(),
                'pageSize'      => $this->paginator->perPage(),
                'offset'        => ($this->paginator->currentPage() - 1) * $this->paginator->perPage(),
            ];
        }

        return [];
    }
}
