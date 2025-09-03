<?php

namespace App\Controller;

use App\Entity\ReelVideo;
use App\Repository\ReelVideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/reels')]
class ReelVideoApiController extends AbstractController
{
    #[Route('', name: 'api_reels_list', methods: ['GET'])]
    public function list(ReelVideoRepository $repo): JsonResponse
    {
        $videos = $repo->findBy([], ['position' => 'ASC']);
        return $this->json(array_map(fn($v) => [
            'id' => $v->getId(),
            'title' => $v->getTitle(),
            'src' => $v->getSrc(),
            'enabled' => $v->isEnabled(),
            'position' => $v->getPosition(),
            'createdAt' => $v->getCreatedAt()?->format('Y-m-d H:i:s'),
        ], $videos));
    }

    #[Route('', name: 'api_reels_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $video = new ReelVideo();
        $video->setTitle($data['title'] ?? '')
              ->setSrc($data['src'] ?? '')
              ->setEnabled(true)
              ->setPosition($data['position'] ?? 0)
              ->setCreatedAt(new \DateTime());

        $em->persist($video);
        $em->flush();

        return $this->json(['success' => true, 'id' => $video->getId()], 201);
    }

    #[Route('/{id}', name: 'api_reels_update', methods: ['PATCH'])]
    public function update(int $id, Request $request, ReelVideoRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $video = $repo->find($id);
        if (!$video) return $this->json(['error' => 'Not found'], 404);

        $data = json_decode($request->getContent(), true);
        if (isset($data['title'])) $video->setTitle($data['title']);
        if (isset($data['src'])) $video->setSrc($data['src']);
        if (isset($data['enabled'])) $video->setEnabled((bool) $data['enabled']);
        if (isset($data['position'])) $video->setPosition((int) $data['position']);

        $em->flush();

        return $this->json(['success' => true]);
    }

    #[Route('/{id}', name: 'api_reels_delete', methods: ['DELETE'])]
    public function delete(int $id, ReelVideoRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $video = $repo->find($id);
        if (!$video) return $this->json(['error' => 'Not found'], 404);

        $em->remove($video);
        $em->flush();

        return $this->json(['success' => true]);
    }
}
