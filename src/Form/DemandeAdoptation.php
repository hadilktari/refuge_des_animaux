<?php

namespace App\Form;

use App\Entity\DemandeAdoption;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemandeAdoptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('message', TextareaType::class, [
            'label' => 'Votre message (facultatif)',
            'required' => false,
            'attr' => [
                'rows' => 5,
                'placeholder' => "Présentez-vous et dites-nous pourquoi vous souhaitez l'adopter...",
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DemandeAdoption::class,
        ]);
    }
}