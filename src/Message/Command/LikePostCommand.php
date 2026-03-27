<?php

namespace App\Message\Command;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage(transport: 'sync')]
class LikePostCommand
{
    public function __construct(
        public int $postId,
        public int $likerId,
        public readonly string $idempotencyKey,
    )
    {
    }
}
