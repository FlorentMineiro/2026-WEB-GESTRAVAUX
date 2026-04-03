<?php

namespace App\Form;

use App\Entity\Reserve;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReserveType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de la réserve',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Finition murale']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description détaillée',
                'attr' => ['class' => 'form-control', 'rows' => 3]
            ])
            ->add('gravite', ChoiceType::class, [
                'label' => 'Gravité',
                'choices' => [
                    'Mineure' => 'Mineure',
                    'Moyenne' => 'Moyenne',
                    'Grave' => 'Grave',
                ],
                'attr' => ['class' => 'form-select']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reserve::class,
        ]);
    }
}
