<?php

namespace App\Model;

use App\Service\Config;
use PDO;
use PDOStatement;

class ModelItem
{
    private const TABLE_NAME = 'model';

    private ?int $id    = null;
    private ?string $typ   = null;
    private ?int $rok   = null;
    private ?string $model = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getTyp(): ?string
    {
        return $this->typ;
    }

    public function setTyp(?string $typ): self
    {
        $this->typ = $typ;
        return $this;
    }

    public function getRok(): ?int
    {
        return $this->rok;
    }

    public function setRok(?int $rok): self
    {
        $this->rok = $rok;
        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): self
    {
        $this->model = $model;
        return $this;
    }

    public static function fromArray(array $array): self
    {
        $item = new self();
        $item->fill($array);
        return $item;
    }

    public function fill(array $array): self
    {
        if (isset($array['id']) && $this->id === null) {
            $this->setId((int) $array['id']);
        }
        if (isset($array['typ'])) {
            $this->setTyp($array['typ']);
        }
        if (isset($array['rok'])) {
            $this->setRok((int) $array['rok']);
        }
        if (isset($array['model'])) {
            $this->setModel($array['model']);
        }
        return $this;
    }

    private static function getPdo(): PDO
    {
        return new PDO(
            Config::get('db_dsn'),
            Config::get('db_user'),
            Config::get('db_pass')
        );
    }

    public static function findAll(): array
    {
        $pdo = self::getPdo();
        $sql = 'SELECT * FROM ' . self::TABLE_NAME;

        /** @var PDOStatement $statement */
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $items = [];
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            $items[] = self::fromArray($row);
        }
        return $items;
    }

    public static function find(int $id): ?self
    {
        $pdo = self::getPdo();
        $sql = 'SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = :id';

        /** @var PDOStatement $statement */
        $statement = $pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if (! $row) {
            return null;
        }
        return self::fromArray($row);
    }

    public function save(): void
    {
        $pdo = self::getPdo();

        $params = [
            ':typ'   => $this->getTyp(),
            ':rok'   => $this->getRok(),
            ':model' => $this->getModel(),
        ];

        if ($this->getId() === null) {
            $sql = 'INSERT INTO ' . self::TABLE_NAME . ' (typ, rok, model) VALUES (:typ, :rok, :model)';

            /** @var PDOStatement $statement */
            $statement = $pdo->prepare($sql);
            $statement->execute($params);

            $this->setId((int) $pdo->lastInsertId());

        } else {
            $sql = 'UPDATE ' . self::TABLE_NAME . ' SET typ = :typ, rok = :rok, model = :model WHERE id = :id';

            $params[':id'] = $this->getId();

            /** @var PDOStatement $statement */
            $statement = $pdo->prepare($sql);
            $statement->execute($params);
        }
    }

    public function delete(): void
    {
        if ($this->getId() === null) {
            return;
        }

        $pdo = self::getPdo();
        $sql = 'DELETE FROM ' . self::TABLE_NAME . ' WHERE id = :id';

        /** @var PDOStatement $statement */
        $statement = $pdo->prepare($sql);
        $statement->execute([':id' => $this->getId()]);

        $this->setId(null);
        $this->setTyp(null);
        $this->setRok(null);
        $this->setModel(null);
    }
}