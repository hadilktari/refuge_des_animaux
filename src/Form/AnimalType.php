<?php

namespace App\Form;

use App\Entity\Animal;
use App\Entity\Categorie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PositiveOrZero;

class AnimalType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            
            ->add('nom', TextType::class, [
                'label' => "Nom de l'animal",
                'attr' => ['placeholder' => 'Ex : Rex, Mimi...'],
                'constraints' => [new NotBlank(message: 'Veuillez saisir un nom.')],
            ])

            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'placeholder' => '-- Choisir une catégorie --',
                'label' => 'Catégorie',
                'constraints' => [new NotBlank(message: 'Veuillez choisir une catégorie.')],
            ])

            ->add('age', IntegerType::class, [
                'label' => 'Âge (en années)',
                'required' => false,
                'attr' => ['min' => 0],
                'constraints' => [new PositiveOrZero(message: "L'âge ne peut pas être négatif.")],
            ])

            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Disponible' => 'disponible',
                    'Adopté' => 'adopte',
                ],
            ])

            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['rows' => 4, 'placeholder' => 'Caractère, habitudes...'],
            ])

            ->add('imageFile', FileType::class, [
                'label' => "Photo de l'animal",
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image(
                        maxSize: '10M',
                        maxSizeMessage: "L'image ne doit pas dépasser 10 Mo.",
                        mimeTypesMessage: 'Veuillez choisir une image (JPG, PNG, WEBP).'
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Animal::class,
        ]);
    }
}