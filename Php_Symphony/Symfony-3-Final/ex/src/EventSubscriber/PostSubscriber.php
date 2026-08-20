<?php

namespace App\EventSubscriber;

use App\Entity\Post;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class PostSubscriber
{
    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof Post) {
            return;
        }

        if ($entity->getCreated() === null) {
            $entity->setCreated(new \DateTimeImmutable());
        }
    }
}