<?php

namespace App\Product;

class Query
{
    private string $sql = '';

    public function setSQL(string $sql): void
    {
        $this->sql = $sql;
    }

    public function getSQL(): string
    {
        return $this->sql;
    }
}