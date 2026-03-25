<?php

namespace App\Controller;

use App\Entity\Playlist;
use App\Form\PlaylistType;
use App\Repository\CategorieRepository;
use App\Repository\PlaylistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminPlaylistController extends AbstractController
{
    public function __construct(
        private readonly PlaylistRepository $playlistRepository,
        private readonly CategorieRepository $categorieRepository
    ) {
    }

    #[Route('/admin/playlists', name: 'admin.playlists', methods: ['GET'])]
    public function index(): Response
    {
        return $this->renderList($this->playlistRepository->findAllOrderByName('ASC'));
    }

    #[Route('/admin/playlists/tri/{champ}/{ordre}', name: 'admin.playlists.sort', methods: ['GET'])]
    public function sort(string $champ, string $ordre): Response
    {
        return $this->renderList($this->playlistRepository->findAllOrderBy($champ, $ordre));
    }

    #[Route('/admin/playlists/recherche/{champ}/{table}', name: 'admin.playlists.findallcontain', defaults: ['table' => ''], methods: ['POST'])]
    public function findAllContain(string $champ, Request $request, string $table = ''): Response
    {
        $valeur = (string) $request->request->get('recherche', '');

        return $this->renderList(
            $this->playlistRepository->findByContainValue($champ, $valeur, $table),
            $valeur,
            $table
        );
    }

    #[Route('/admin/playlists/ajout', name: 'admin.playlists.ajout', methods: ['GET', 'POST'])]
    public function ajout(Request $request): Response
    {
        $playlist = new Playlist();
        $form = $this->createForm(PlaylistType::class, $playlist);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->playlistRepository->add($playlist);

            return $this->redirectToRoute('admin.playlists');
        }

        return $this->render('admin/playlist.form.html.twig', [
            'playlist' => $playlist,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/playlists/edit/{id}', name: 'admin.playlists.edit', methods: ['GET', 'POST'])]
    public function edit(Playlist $playlist, Request $request): Response
    {
        $form = $this->createForm(PlaylistType::class, $playlist);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->playlistRepository->add($playlist);

            return $this->redirectToRoute('admin.playlists');
        }

        return $this->render('admin/playlist.form.html.twig', [
            'playlist' => $playlist,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/playlists/suppr/{id}', name: 'admin.playlists.suppr', methods: ['POST'])]
    public function suppr(Playlist $playlist, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete' . $playlist->getId(), (string) $request->request->get('_token'))) {
            if ($playlist->getFormations()->count() > 0) {
                $this->addFlash('warning', 'Suppression impossible : cette playlist contient encore des formations.');
            } else {
                $this->playlistRepository->remove($playlist);
                $this->addFlash('success', 'Playlist supprimée.');
            }
        }

        return $this->redirectToRoute('admin.playlists');
    }

    private function renderList(array $playlists, string $valeur = '', string $table = ''): Response
    {
        return $this->render('admin/playlists.html.twig', [
            'playlists' => $playlists,
            'categories' => $this->categorieRepository->findAll(),
            'valeur' => $valeur,
            'table' => $table,
        ]);
    }
}
