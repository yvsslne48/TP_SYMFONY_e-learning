<?php

declare(strict_types=1);

namespace App\Controller;

use App\Course\Handler\DefaultCourseHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Form\Type\AddToWishlistType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/catalog', name: 'app_catalog_')]
class CatalogController extends AbstractController
{
    public function __construct(private readonly DefaultCourseHandler $courseHandler)
    {
    }

   // #[Route(path: '/{slug}', name: 'view')]
    //public function show(string $slug): Response
    //{
      //  $course = $this->courseHandler->getCourseBySlug($slug); // simulate loading this course from the storge (from API or Database)

        //if (null === $course) {
          //  throw $this->createNotFoundException('La page que vous demandez est introuvable.');
        //}

        //return $this->render('catalog/show.html.twig', [
          //  'course' => $course,
        //]);

        //we do this changement to add the form to the show page, but we will not handle the form submission in this controller
        //this error is wyh i do that : Variable "form" does not exist in catalog/show.html.twig at line 31.
        #[Route('/{slug}', name: 'view')]
public function show(string $slug, Request $request): Response
{
    $course = $this->courseHandler->getCourseBySlug($slug);

    if (!$course) {
        throw $this->createNotFoundException();
    }

    $form = $this->createForm(AddToWishlistType::class);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        dd('Cours ajouté à la wishlist !');
    }

    return $this->render('catalog/show.html.twig', [
        'course' => $course,
        'form' => $form->createView(),
    ]);

    }

    #[Route(path: '/all', name: 'all', priority: 1)]
    public function all(): Response
    {
        $courses = $this->courseHandler->fetchAllCourses(); // simulate loading this course from the storge (from API or Database)

        return $this->render('catalog/index.html.twig', [
            'courses' => $courses,
        ]);
    }

    public function similarCourses(int $limit = 2): Response
    {
        $similarCourses = $this->courseHandler->fetchAllCourses();

        return $this->render('catalog/similar_courses.html.twig', [
            'courses' => array_slice($similarCourses, 0, $limit),
           // 'form' => $form->createView(),  //Variable "form" does not exist in catalog/show.html.twig

        ]);
    }
}
