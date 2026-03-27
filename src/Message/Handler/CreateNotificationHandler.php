<?php

namespace App\Message\Handler;

use App\Message\Event\PostLikedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateNotificationHandler
{
    public function __invoke(PostLikedEvent $event): void
    {
        // create notification in database
        // send email to user
        // push notification to user devices
    }
}
