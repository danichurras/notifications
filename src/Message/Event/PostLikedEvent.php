<?php

namespace App\Message\Event;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage(transport: 'async')]
class PostLikedEvent
{
    public function __construct(
        public int $postId,
        public int $likerId,
    )
    {
    }
}
