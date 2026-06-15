<?php

namespace App\Builder;

use App\Product\Query;

class PostgreSQLQueryBuilder implements QueryBuilderInterface
{
    private Query $query;

    public function __construct()
    {
        $this->query = new Query();
    }

    public function select(string $table, array $fields): self
    {
        $fieldsList = implode(', ', $fields);
        $sql = "SELECT $fieldsList FROM $table";
        
        $this->query->setSQL($sql);

        return $this;
    }

    public function where(string $condition): self
    {
        $currentSQL = $this->query->getSQL();
        $newSQL = "$currentSQL WHERE $condition";
        
        $this->query->setSQL($newSQL);

        return $this;
    }

    public function getQuery(): Query
    {
        return $this->query;
    }
}