<?php

namespace Controllers;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Psr\Http\Message\ResponseInterface;

class AbstractController
{
    private Connection $dbConnection;

    public function __construct(Connection $dbConnection)
    {
        $this->dbConnection = $dbConnection;
    }

    protected function db(): Connection
    {
        return $this->dbConnection;
    }

    protected function queryBuilder(): QueryBuilder
    {
        return $this->dbConnection->createQueryBuilder();
    }

    protected function withJson(array $data, ResponseInterface $response): ResponseInterface
    {
        $response->getBody()->write(json_encode($data));
        return $response;
    }

}
