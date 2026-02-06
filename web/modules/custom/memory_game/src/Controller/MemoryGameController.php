<?php

namespace Drupal\memory_game\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\memory_game\Service\MemoryGameGenerator;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class MemoryGameController extends ControllerBase {
    public function __construct (
        private MemoryGameGenerator $generator,
    ) {}
    
    public static function create(ContainerInterface $container) {
        return new self(
            $container->get('memory_game.generator')
        );
    }

    public function generate (Request $request): JsonResponse {
        $rows = $request->query->get('rows');
        $columns = $request->query->get('columns');
        $deck = $request->query->get('deck') ?? 'Letters';

        if($rows === NULL || $columns === NULL) {
            return new JsonResponse([
                "error" => "rows and columns are required"
            ], 400);
        }

        try {
            $payload = $this->generator->generate($rows, $columns, $deck);
            return new JsonResponse($payload, 200);
        }
        catch (\InvalidArgumentException $e) {
            return new JsonResponse([
                'meta' => [
                    'success' => false,
                ],
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}