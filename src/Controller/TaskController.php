<?php

namespace App\Controller;

use App\Entity\Task;
use App\Form\TaskType;
use App\Service\TaskService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\String\Slugger\SluggerInterface;

final class TaskController extends AbstractController
{
    public function index(string $bodyId, TaskService $taskService): Response
    {
        return $this->render('task/index.html.twig', [
            'bodyId' => $bodyId,
            // On ne récupère que les tâches de l'utilisateur actuel
            'tasks' => $taskService->getByUser($this->getUser()), 
            'defaultImg' => $this->getParameter('cover_img_dir') . '/' . $this->getParameter('cover_default_img'),
        ]);
    }

    public function create(string $bodyId, Request $request, SluggerInterface $slugger, ManagerRegistry $doctrine) : Response
    {
        $task = new Task();
        $task->setDuedate(new \DateTime("tomorrow"));
        $task->setCover($this->getParameter("cover_default_img"));

        // On créé le formulaire
        $form = $this->createForm(TaskType::class, $task, ['method' => 'POST']);

        // on traite la requete entrante
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            $task = $form->getData();

            $task->setUser($this->getUser());
            // recuperer le fichier image si uploadé
            $photoFile = $form->get("cover")->getData();

            if($photoFile) {
                $originalFileName = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);

                $safeFileName = $slugger->slug($originalFileName);

                $newFileName = $safeFileName . '-' . uniqid() . '-' . $photoFile->guessExtension();

                try {
                    $photoFile->move(
                        $this->getParameter("cover_img_dir"),
                        $newFileName
                    );
                } catch(FileException $e) {
                    $this->addFlash('error', 'Une erreur est survenue:' . $e->getMessage());
                }

                $task->setCover($newFileName);
            }

            // l'upload c'est bien passé
            $doctrine->getManager()->persist($task);
            $doctrine->getManager()->flush();

            $this->addFlash('success', 'Nouvelle tâche ajoutée avec succes!');
            return $this->redirectToRoute("app_home");
        }


        return $this->render('task/create.html.twig', [
            'bodyId' => $bodyId,
            'form' => $form,
            'img' => $task->getCover(),
        ]);
    }

    public function update(string $bodyId, int $id, Request $request, SluggerInterface $slugger, ManagerRegistry $doctrine, TaskService $taskService): Response
    {
        $task = $taskService->getTaskById($id);

        if(!$task || $task->getUser() !== $this->getUser()) {
            $this->addFlash('error', 'Tâche non trouvée');
            return $this->redirectToRoute("app_home");
        }

        $defaulImg = $this->getParameter('cover_default_img');

        $coverImgDir = $this->getParameter("cover_img_dir") . '/';

        // On créé le formulaire
        $form = $this->createForm(TaskType::class, $task, ['method' => 'POST']);

        // on traite la requete entrante
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            $task = $form->getData();

            // recuperer le fichier image si uploadé
            $photoFile = $form->get("cover")->getData();

            if($photoFile) {
                $oldCover = $task->getCover();

                $originalFileName = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);

                $safeFileName = $slugger->slug($originalFileName);

                $newFileName = $safeFileName . '-' . uniqid() . '-' . $photoFile->guessExtension();

                try {
                    $photoFile->move(
                        $this->getParameter("cover_img_dir"),
                        $newFileName
                    );
                } catch(FileException $e) {
                    $this->addFlash('error', 'Une erreur est survenue:' . $e->getMessage());
                }

                $task->setCover($newFileName);
            }

            // l'upload c'est bien passé
            $doctrine->getManager()->flush();

            if(isset($oldCover) && $oldCover !== $defaulImg) {
                $oldpath = $coverImgDir . '/' . $oldCover;
                if(file_exists($oldpath)) {
                    unlink($oldpath);
                }
            }

            $this->addFlash('success', 'Nouvelle tâche ajoutée avec succes!');
            return $this->redirectToRoute("app_home");
        }

        $imgToShow = "";

        if(!empty ($task->getCover())) {
            $imgToShow = $coverImgDir . $task->getCover();
        } else {
            $imgToShow = $coverImgDir . $defaulImg;
        }

        return $this->render('task/update.html.twig', [
            'bodyId' => $bodyId,
            'form' => $form,
            'img' => $imgToShow,
        ]);
    }

    public function delete(int $id, TaskService $taskService): RedirectResponse
    {
        // 1. On récupère la tâche via le service
        $task = $taskService->getTaskById($id);

        // 2. ON AJOUTE LA VÉRIFICATION ICI
        // On vérifie si la tâche existe ET si elle appartient bien à l'utilisateur connecté
        if (!$task || $task->getUser() !== $this->getUser()) {
            $this->addFlash('error', 'Vous n\'avez pas le droit de supprimer cette tâche.');
            return $this->redirectToRoute('app_home');
        }

        // 3. Si tout est OK, on demande au service de supprimer
        $supressOk = $taskService->deleteOne($id);

        if ($supressOk) {
            $this->addFlash('success', 'Tâche supprimée avec succès !');
        } else {
            $this->addFlash('warning', 'Une erreur s\'est produite...');
        }

        return $this->redirectToRoute('app_home');
    }
}
