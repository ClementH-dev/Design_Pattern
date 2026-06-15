<?php

namespace App\Director;

use App\Builder\QueryBuilderInterface;
use App\Product\Query;

class QueryDirector
{
    private QueryBuilderInterface $builder;

    public function __construct(QueryBuilderInterface $builder)
    {
        $this->builder = $builder;
    }

    public function buildSelectQuery(string $table, array $fields, ?string $condition = null): Query
    {
        $this->builder->select($table, $fields);

        if ($condition) {
            $this->builder->where($condition);
        }

        return $this->builder->getQuery();
    }
}