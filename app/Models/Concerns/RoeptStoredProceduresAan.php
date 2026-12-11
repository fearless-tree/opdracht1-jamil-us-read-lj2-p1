<?php

namespace App\Models\Concerns;

use PDO;

trait RoeptStoredProceduresAan
{
    /**
     * Voert een stored procedure uit via PDO met gebonden parameters.
     *
     * @param  list<int|string|null>  $parameters
     * @return list<object>
     */
    protected static function procedure(string $sql, array $parameters = []): array
    {
        $statement = (new static)->getConnection()->getPdo()->prepare($sql);

        try {
            $statement->execute($parameters);

            return $statement->fetchAll(PDO::FETCH_OBJ);
        } finally {
            $statement->closeCursor();
        }
    }
}
