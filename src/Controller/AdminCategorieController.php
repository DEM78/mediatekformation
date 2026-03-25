<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminCategorieController extends AbstractController
{
    public function __construct(
        private readonly CategorieRepository $categorieRepository
    ) {
    }

    #[Route('/admin/categories', name: 'admin.categories', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $name = (string) $categorie->getName();
            if ($this->categorieRepository->findOneByNameInsensitive($name) !== null) {
                $this->addFlash('warning', 'Ajout impossible : cette catégorie existe déjà.');
            } else {
                $categorie->setName(trim($name));
                $this->categorieRepository->add($categorie);
                $this->addFlash('success', 'Catégorie ajoutée.');

                return $this->redirectToRoute('admin.categories');
            }
        }

        return $this->render('admin/categories.html.twig', [
            'categories' => $this->categorieRepository->findBy([], ['name' => 'ASC']),
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/categories/suppr/{id}', name: 'admin.categories.suppr', methods: ['POST'])]
    public function suppr(Categorie $categorie, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete' . $categorie->getId(), (string) $request->request->get('_token'))) {
            if ($categorie->getFormations()->count() > 0) {
                $this->addFlash('warning', 'Suppression impossible : cette catégorie est encore rattachée à des formations.');
            } else {
                $this->categorieRepository->remove($categorie);
                $this->addFlash('success', 'Catégorie supprimée.');
            }
        }

        return $this->redirectToRoute('admin.categories');
    }
}
