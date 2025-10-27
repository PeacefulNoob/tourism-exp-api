<?php
namespace App\Infrastructure\Search;

use App\Domain\Experience\Entity\Experience;
use Elastica\Client;
use Elastica\Document;

final class ExperienceIndexer
{
    public function __construct(private Client $client) {}

    public function index(Experience $experience): void
    {
        $index = $this->client->getIndex('experiences');
        $doc = new Document($experience->getId(), [
            'title' => $experience->getTitle(),
            'description' => $experience->getDescription(),
            'location' => $experience->getLocation(),
            'price' => $experience->getPrice(),
            'rating' => $experience->getRating(),
        ]);
        $index->addDocument($doc);
        $index->refresh();
    }
}