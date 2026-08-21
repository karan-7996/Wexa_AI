<?php

namespace App\Services;

use App\Exceptions\GraphDatabaseException;
use Laudis\Neo4j\Authentication\Authenticate;
use Laudis\Neo4j\ClientBuilder;
use Laudis\Neo4j\Contracts\ClientInterface;
use Laudis\Neo4j\Types\Node;
use Throwable;

class CognoDbService
{
    private ?ClientInterface $client = null;


    public function client(): ClientInterface
    {
        if ($this->client === null) {
            $uri = config('cognodb.uri');
            $username = config('cognodb.username');
            $password = config('cognodb.password');

            if (! $uri || ! $password) {
                throw new GraphDatabaseException('CognoDB is not configured. Please set COGNODB_URI and COGNODB_PASSWORD in your .env file.');
            }

            $this->client = ClientBuilder::create()
                ->withDriver('cognodb', $uri, Authenticate::basic($username, $password))
                ->withDefaultDriver('cognodb')
                ->build();
        }

        return $this->client;
    }


    public function run(string $cypher, array $parameters = [])
    {
        try {
            return $this->client()->run($cypher, $parameters);
        } catch (Throwable $e) {
            // Log the real error, hide it from end users.
            report($e);

            throw new GraphDatabaseException(previous: $e);
        }
    }


    public static function nodeProperties($value): array
    {
        if ($value instanceof Node) {
            return $value->getProperties()->toArray();
        }

        return [];
    }
}
