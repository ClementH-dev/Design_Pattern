<?php

namespace App\Builder;

use App\Product\Query;

interface QueryBuilderInterface
{
    public function select(string $table, array $fields): self;

    public function where(string $condition): self;
    
    public function getQuery(): Query;
}