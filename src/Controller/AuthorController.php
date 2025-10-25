<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Author;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\AuthorRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Form\AuthorType;

final class AuthorController extends AbstractController
{
    #[Route('/author/{name}', name: 'app_author')]
    public function showAuthor($name): Response
    {
        return $this->render('author/show.html.twig', [
            'name' => $name,
        ]);
    }
    #[Route('/authors', name: 'authors')]
    public function listAuthor(): Response
    {   $authors = array(
        array('id' => 1, 'picture' => '/images/Victor-Hugo.webp','username' => 'Victor Hugo', 'email' =>'victor.hugo@gmail.com ', 'nb_books' => 100),
        array('id' => 2, 'picture' => '/images/william-shakespeare.webp','username' => ' William Shakespeare', 'email' =>' william.shakespeare@gmail.com', 'nb_books' => 200 ),
        array('id' => 3, 'picture' => '/images/Taha_Hussein.webp','username' => 'Taha Hussein', 'email' =>'taha.hussein@gmail.com', 'nb_books' => 300),
);
        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }
    #[Route('/details/{id}', name: 'authorsDetails')]
    public function AuthorDetails($id): Response
    {   $authors = array(
        array('id' => 1, 'picture' => '/images/Victor-Hugo.webp','username' => 'Victor Hugo', 'email' =>'victor.hugo@gmail.com ', 'nb_books' => 100),
        array('id' => 2, 'picture' => '/images/william-shakespeare.webp','username' => ' William Shakespeare', 'email' =>' william.shakespeare@gmail.com', 'nb_books' => 200 ),
        array('id' => 3, 'picture' => '/images/Taha_Hussein.webp','username' => 'Taha Hussein', 'email' =>'taha.hussein@gmail.com', 'nb_books' => 300),
);
    $author = null;
    foreach ($authors as $a) {
        if ($a['id'] === $id) {
            $author = $a;
            break;
        }
    }
        return $this->render('author/showAuthor.html.twig', [
            'author' => $author,
        ]);
    }
    #[Route('/add', name: 'authorsadd')]
    public function addAuthor ( ManagerRegistry $em ): Response
    {
        $author1=new Author();
        $author1->setUsername('aaaaaa');
        $author1->setEmail('aaaaaa@gmail.com');
        $author2=new Author();
        $author2->setUsername('bbbbbb');
        $author2->setEmail('bbbbbb@gmail.com');
        $em->getManager()->persist($author1);
        $em->getManager()->persist($author2);
        $em->getManager()->flush();
        return new Response("author added");



    }
    #[Route('/get', name: 'authorsget')]
    public function getAuthor ( ManagerRegistry $em,AuthorRepository $authorR ): Response
    {
        $authors=$authorR->findAll();
        return $this->render('author/index.html.twig',[ 'authors'=>$authors]);



    }
    #[Route('/deleteAuthor/{id}', name: 'delete_author')]
    public function detele (ManagerRegistry $em, AuthorRepository $R,$id){
        $author=$R->find($id);
        $em->getManager()->remove($author);
        $em->getManager()->flush();
        return $this->redirectToRoute('authorsget');
    }
    #[Route('/addAuthor', name: 'add_author')]
    public function addAuth(ManagerRegistry $em ,Request $request): Response
    {
        $auth1= new Author();
       $form=$this->createForm(AuthorType::class,$auth1);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->getManager()->persist($auth1);
            $em->getManager()->flush();
            return $this->redirectToRoute('authorsget');
        }
        return $this->render('author/add.html.twig', [
            'f'=>$form->createView()
        ]);
    }
    #[Route('/editAuthor/{id}', name: 'author_edit')]
    public function edit(ManagerRegistry $em ,Request $request, AuthorRepository $R,Author $author): Response
    {
    
       $form=$this->createForm(AuthorType::class,$author);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->getManager()->flush();
            return $this->redirectToRoute('authorsget');
        }
        return $this->render('author/edit.html.twig', [
            'f'=>$form->createView()
        ]);
    }
    
}
