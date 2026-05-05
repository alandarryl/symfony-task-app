<?php

namespace App\Form;

use App\Entity\Task;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                // affichage
                'required' => true,
                'label' => 'Titre',
                'label_attr' => [
                    'class' => 'blue-help'
                ],
                'row_attr' => [
                    'id' => 'taskTitle'
                ],
                'help' => 'Le titre de la tâche',
                'help_attr' => [
                    'class' => 'blue-help'
                ],
                // validation
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Le titre de la tâche est obligatoire',
                    ),
                    new Assert\Type('string'),
                    new Assert\Length(
                        min: 3,
                        max: 70,
                        minMessage: 'Le titre doit comporter au moins 3 caractères.',
                        maxMessage: 'Le titre doit comporter au plus 70 caractères.'
                    )
                ]
            ])
            ->add('description', TextareaType::class, [
                'required' => true,
                'label' => 'Description',
                'label_attr' => [
                    'class' => 'blue-help'
                ],
                'attr' => [
                    'row' => 4
                ],
                'help' => '1500 caractères',
                'help_attr' => [
                    'class' => 'blue-help'
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'La description est obligatoire',
                    ),
                    new Assert\Type('string'),
                    new Assert\Length(
                        min: 3,
                        max: 1500,
                        minMessage: 'La description doit contenir au moins 3 caractères.',
                        maxMessage:'La description doit contenir au plus 1500 caractères.'
                    )
                ]
            ])
            ->add('cover', FileType::class, [
                'required' => false,
                'label' => 'Image de couverture',
                'label_attr' => [
                    'class' => 'blue-help'
                ],
                'row_attr' => [
                    'id' => 'taskCover'
                ],
                'help' => 'Uploader une image pour la tâche',
                'help_attr' => [
                    'class' => 'blue-help'
                ],
                'mapped' => false,
                'constraints' => [
                    new Assert\Image(
                        maxSize: '5M',
                        maxSizeMessage: 'L\'image ne doit pas depasser 5M.',
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif'
                        ],
                        mimeTypesMessage: 'Formats acceptés: jpeg, png, gif'
                    )
                ]

            ])
            ->add('duedate', DateTimeType::class, [
                'required' => true,
                'label' => 'Date d\'écheance',
                'label_attr' => [
                    'class' => 'blue-help'
                ],
                'empty_data' => (new \DateTime('tomorrow'))->format('Y-m-d H:i:s'),
                'constraints' => [
                    new Assert\Type("\DateTimeInterface")
                ]
            ])
            -> add('Enregistrer', SubmitType::class, [
                'attr' => [
                    'class' => "btn btn-primary mt-3",
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Task::class,
        ]);
    }
}
