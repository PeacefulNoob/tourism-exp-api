<?php
namespace App\Infrastructure\Search;

use App\Domain\Experience\Entity\Experience;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;

final class ExperienceSearchSubscriber implements EventSubscriber
{
    public function __construct(private ExperienceIndexer $indexer) {}

    public function getSubscribedEvents(): array
    {
        return ['postPersist', 'postUpdate'];
    }

    public function postPersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getEntity();
        if ($entity instanceof Experience) {
            $this->indexer->index($entity);
        }
    }

    public function postUpdate(LifecycleEventArgs $args): void
    {
        $entity = $args->getEntity();
        if ($entity instanceof Experience) {
            $this->indexer->index($entity);
        }
    }
}