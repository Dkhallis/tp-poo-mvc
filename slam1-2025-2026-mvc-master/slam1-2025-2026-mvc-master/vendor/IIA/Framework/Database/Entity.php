<?php

namespace IIA\Framework\Database;

use ReflectionClass;

class Entity
{
    protected Database $database;
    protected string $table;
    protected int $id;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAll(): array
    {
        return $this->database->query("SELECT * FROM " . $this->table, static::class);
    }

    public function __get(string $key)
    {
        $method = 'get' . ucfirst($key);
        return $this->$method();
    }
    // Première question du tp.
    protected static function getTableName(): string
    {
        $className = (new ReflectionClass(static::class))->getShortName();

        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));
    }
    // Deuxième question du tp.
    public static function getOne(int $id): ?static
    {
        $table = static::getTableName();
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        $object = new static();

        foreach ($data as $key => $value) {
            if (property_exists($object, $key)) {
                $object->$key = $value;
            }
        }

        return $object;
    }
    // Troisième question du tp.
    public static function getAll(?string $where = null, string $order = "ASC", ?int $limit = null): array
    {
        $table = static::getTableName();
        $pdo = Database::getConnection();

        // Sécurité sur ASC / DESC
        $order = strtoupper($order);
        if ($order !== "ASC" && $order !== "DESC") {
            $order = "ASC";
        }

        $sql = "SELECT * FROM $table";

        // WHERE
        if ($where !== null) {
            $sql .= " WHERE $where";
        }

        // ORDER BY (ici on trie par id)
        $sql .= " ORDER BY id $order";

        // LIMIT
        if ($limit !== null) {
            $sql .= " LIMIT $limit";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];

        foreach ($data as $row) {
            $object = new static();

            foreach ($row as $key => $value) {
                if (property_exists($object, $key)) {
                    $object->$key = $value;
                }
            }

            $results[] = $object;
        }

        return $results;
    }


}


