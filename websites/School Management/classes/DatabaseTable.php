<?php
namespace AS1\classes;

// This class has all the generic functions which are used to update the database

class DatabaseTable {
    
    public function __construct(
        public \PDO $pdo,
        public string $table,
        public string $primaryKey,
        public string $entityClass,
        public array $entityConstructor
    ) {}

    public function findAll() {
        $stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_CLASS, $this->entityClass);
    }

    public function find($field, $value) {
        $stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table . ' WHERE ' . $field . ' = :value');

        $criteria = [
            'value' => $value
        ];

        $stmt->execute($criteria);

        $record = $stmt->fetchAll(\PDO::FETCH_CLASS, $this->entityClass);

        return $record;
    }

    public function insert($record) {
        $keys = array_keys($record);
        $values = implode(',', $keys);
        $valuesWithColon = implode(', :', $keys);

        $query = 'INSERT INTO ' . $this->table . ' (' . $values . ') VALUES (:' . $valuesWithColon . ')';

        $stmt = $this->pdo->prepare($query);

        $stmt->execute($record);
    }

    public function update($record) {

        $query = 'UPDATE ' . $this->table . ' SET ';

        $parameters = [];
        foreach ($record as $key => $value) {
            $parameters[] = $key . ' = :' . $key;
        }

        $query .= implode(', ', $parameters);
        $query .= ' WHERE ' . $this->primaryKey . ' = :primaryKey';

        $record['primaryKey'] = $record[$this->primaryKey];

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($record);

    }

    public function delete($field, $value) {
        $stmt = $this->pdo->prepare('DELETE FROM ' . $this->table . ' WHERE ' . $field . ' = :value');

        $criteria = [
            'value' => $value
        ];

        $stmt->execute($criteria);
    }

    public function save($record) {
        if (!isset($record[$this->primaryKey]) || $record[$this->primaryKey] === "") {
            unset($record[$this->primaryKey]);
        }

        try {
            $this->insert($record);
        }
        catch (\Exception $e) {
            $this->update($record);
        }
    }

    // https://www.slingacademy.com/article/implement-pagination-php-mysql/
    // Used this website as a reference on how to use LIMIT and OFFSET and apply pagination
    public function showPages($field, $value, $limit, $offset) {
        $stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table . ' WHERE ' . $field . ' = :value' . ' LIMIT ' . $limit . ' OFFSET ' . $offset);

        $criteria = [
            'value' => $value
        ];

        $stmt->execute($criteria);

        return $stmt->fetchAll(\PDO::FETCH_CLASS, $this->entityClass);
    }

    // https://stackoverflow.com/questions/54606544/how-to-implement-multiple-search-filters-in-php
    // Used this site as a reference on how to search by multiple fields
    public function search($limit, $offset) {

        $subjectId = $_GET['subjectId'] ?? '';
        $type = $_GET['type'] ?? '';
        $min_year = $_GET['min_year'] ?? '';
        $max_year = $_GET['max_year'] ?? '';
        $partTime = $_GET['partTime'] ?? '';

        $query = 'SELECT * FROM ' . $this->table;

        $condition = '';

        if ($subjectId != '') {
            $condition .= 'subjectId = ' . $subjectId;
        }
        if ($type != '') {
            if ($condition != '') {
                $condition .= ' AND ';
            }
            $condition .= 'type = "' . $type . '"';
        }
        if ($min_year != '') {
            if ($condition != '') {
                $condition .= ' AND ';
            }
            $condition .= 'length >= ' . $min_year;
        }
        if ($max_year != '') {
            if ($condition != '') {
                $condition .= ' AND ';
            }
            $condition .= 'length <= ' . $max_year;
        }
        if ($partTime != '') {
            if ($condition != '') {
                $condition .= ' AND ';
            }
            $condition .= 'partTime = "' . $partTime . '"';
        }

        if ($condition != '') {
            $query .= ' WHERE ' . $condition;
        }

        $query .= ' LIMIT ' . $limit . ' OFFSET ' . $offset;

        $stmt = $this->pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_CLASS, $this->entityClass);

    }
    

}

?>