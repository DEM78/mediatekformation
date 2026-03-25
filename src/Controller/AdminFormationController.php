<?php

namespace App\Controller;

use App\Entity\Formation;
use App\Form\FormationType;
use App\Repository\CategorieRepository;
use App\Repository\FormationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminFormationController extends AbstractController
{
    public function __construct(
        private readonly FormationRepository $formationRepository,
        private readonly CategorieRepository $categorieRepository
    ) {
    }

    #[Route('/admin/formations', name: 'admin.formations', methods: ['GET'])]
    public function index(): Response
    {
        return $this->renderList($this->formationRepository->findAll());
    }

    #[Route('/admin/formations/tri/{champ}/{ordre}/{table}', name: 'admin.formations.sort', defaults: ['table' => ''], methods: ['GET'])]
    public function sort(string $champ, string $ordre, string $table = ''): Response
    {
        return $this->renderList($this->formationRepository->findAllOrderBy($champ, $ordre, $table));
    }

    #[Route('/admin/formations/recherche/{champ}/{table}', name: 'admin.formations.findallcontain', defaults: ['table' => ''], methods: ['POST'])]
    public function findAllContain(string $champ, Request $request, string $table = ''): Response
    {
        $valeur = (string) $request->request->get('recherche', '');

        return $this->renderList(
            $this->formationRepository->findByContainValue($champ, $valeur, $table),
            $valeur,
            $table
        );
    }

    #[Route('/admin/formations/ajout', name: 'admin.formations.ajout', methods: ['GET', 'POST'])]
    public function ajout(Request $request): Response
    {
        $formation = new Formation();
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->formationRepository->add($formation);

            return $this->redirectToRoute('admin.formations');
        }

        return $this->render('admin/formation.form.html.twig', [
            'formation' => $formation,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/formations/edit/{id}', name: 'admin.formations.edit', methods: ['GET', 'POST'])]
    public function edit(Formation $formation, Request $request): Response
    {
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->formationRepository->add($formation);

            return $this->redirectToRoute('admin.formations');
        }

        return $this->render('admin/formation.form.html.twig', [
            'formation' => $formation,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/formations/suppr/{id}', name: 'admin.formations.suppr', methods: ['POST'])]
    public function suppr(Formation $formation, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete' . $formation->getId(), (string) $request->request->get('_token'))) {
            $playlist = $formation->getPlaylist();
            if ($playlist !== null) {
                $playlist->removeFormation($formation);
            }

            $this->formationRepository->remove($formation);
        }

        return $this->redirectToRoute('admin.formations');
    }

    private function renderList(array $formations, string $valeur = '', string $table = ''): Response
    {
        return $this->render('admin/formations.html.twig', [
            'formations' => $formations,
            'categories' => $this->categorieRepository->findAll(),
            'valeur' => $valeur,
            'table' => $table,
        ]);
    }
}
