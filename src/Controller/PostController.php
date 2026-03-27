<?php

namespace App\Controller;

use App\Message\Command\LikePostCommand;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/post/', name: 'api_post_')]
class PostController extends AbstractController
{
    public function __construct(
        private LoggerInterface $logger,
    )
    {
    }

    #[Route('/{id}/like', name: 'like', methods: ['POST'])]
    public function like(
        MessageBusInterface $bus,
        Request $request,
        int $id,
    ): JsonResponse
    {
        $this->logger->info('Received like request', [
            'postId' => $id,
            'likerId' => $likerId = $request->request->get('likerId'),
        ]);

        $envelope = $bus->dispatch(new LikePostCommand(
            post: $id,
            liker: $likerId,
            idempotencyKey: 'like-1-1'
        ));

        $this->logger->info('Dispatched like command', [
            'envelope' => $envelope,
        ]);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }
}
