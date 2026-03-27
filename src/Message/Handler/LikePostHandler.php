<?php

namespace App\Message\Handler;

use App\Message\Command\LikePostCommand;
use App\Message\Event\PostLikedEvent;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsMessageHandler]
class LikePostHandler
{
    public function __construct(
        private LoggerInterface $logger,
        private MessageBusInterface $bus,
        private UserRepository $userRepository,
        private PostRepository $postRepository,
    )
    {
    }

    public function __invoke(LikePostCommand $message): mixed
    {
        $this->logger->info('Handling like message', [
            'postId' => $message->postId,
            'likerId' => $message->likerId,
        ]);


        // save like to database
        $this->likeRepository->save($message->postId, $message->likerId);
        $message->likerId;
        $message->postId;

        // fan-out the event to other handlers
        $this->bus->dispatch(new PostLikedEvent(
            postId: $message->postId,
            likerId: $message->likerId,
        ));
    }
}
