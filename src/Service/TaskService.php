<?php
namespace App\Service;

use App\Entity\Task;
use Doctrine\Persistence\ManagerRegistry;

class TaskService
{
    private ManagerRegistry $doctrine;

    public function __construct(
        ManagerRegistry $doctrine
    )
    {
        $this->doctrine = $doctrine;
    }

    public function getAll() {
        return $this->doctrine->getManager()->getRepository(Task::class)->findAll();
    }

    public function getAllSorted() {
        return $this->doctrine->getManager()->getRepository(Task::class)->findBy([],['duedate' => 'ASC']);
    }

    // src/Service/TaskService.php

/**
 * Récupère uniquement les tâches de l'utilisateur connecté
 */
        /**
 * Récupère uniquement les tâches de l'utilisateur connecté
 */
    public function getByUser($user): array
    {
        // On utilise $this->doctrine car c'est le nom défini dans ton constructeur
        return $this->doctrine
            ->getRepository(Task::class)
            ->findBy(['user' => $user], ['duedate' => 'ASC']);
    }
    public function getTaskById(int $id) {
        return $this->doctrine->getManager()->getRepository(Task::class)->find($id);
    }

    public function deleteOne(int $id): bool
    {
        $task = $this->getTaskById($id);
        if(!$task){
            return false;
        }

        try {
            $this->doctrine->getManager()->remove($task);
            $this->doctrine->getManager()->flush();
            return true;
        } catch(\Exception $e) {
            return false;
        }
    }
}
