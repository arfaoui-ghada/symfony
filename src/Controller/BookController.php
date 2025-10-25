<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Form\BookType;

final class BookController extends AbstractController
{
    #[Route('/addBook', name: 'add_book')]
    public function addBook(ManagerRegistry $em, Request $request): Response
    {
        $book = new Book();
        $book->setPublished(true); 

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $author = $book->getAuthor(); 
            if ($author) {
                $author->setNbBooks($author->getNbBooks() + 1);
            }

            $em->getManager()->persist($book);
            $em->getManager()->flush();

            $this->addFlash('success', 'Livre ajouté avec succès !');

            return new Response('book added');
        }

        return $this->render('book/add.html.twig', [
            'f' => $form->createView(),
        ]);
    }

}
