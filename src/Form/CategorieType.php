<?php

namespace App\Form;

use App\Entity\Categorie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;

class CategorieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la catégorie',
                'attr' => ['placeholder' => 'Ex : Chien, Chat, Lapin...'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir un nom de catégorie.'),
                ],
            ])

            ->add('imageFile', FileType::class, [
                'label' => 'Photo de la catégorie',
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
            'data_class' => Categorie::class,
        ]);
    }
}