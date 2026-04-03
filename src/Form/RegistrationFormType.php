<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', null, [
                'label' => false,
                'attr' => ['class' => 'form-control-custom', 'placeholder' => 'nom@immosync.fr']
            ])
            ->add('roles', ChoiceType::class, [
                'choices'  => [
                    'Inspecteur' => 'ROLE_INSPECTOR',
                    'Entrepreneur' => 'ROLE_ENTREPRENEUR',
                    'Propriétaire' => 'ROLE_PROPRIETAIRE',
                ],
                'multiple' => false,      // Un seul choix
                'expanded' => true,       // Boutons radio
                'mapped' => false,        // Ne pas mapper sur l'entité (roles = array, form = string)
                'label' => false,
                'attr' => ['class' => 'role-radio-group']
            ])
            ->add('nomI', TextType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['class' => 'form-control-custom', 'placeholder' => 'Dupont']
            ])
            ->add('prenomI', TextType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['class' => 'form-control-custom', 'placeholder' => 'Jean']
            ])
            ->add('telI', TextType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new NotBlank()],
                'attr' => ['class' => 'form-control-custom', 'placeholder' => '06 00 00 00 00']
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [
                    new NotBlank(),
                    new Length(['min' => 6]),
                ],
                'attr' => ['class' => 'form-control-custom', 'placeholder' => 'Minimum 6 caractères']
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new IsTrue()],
                'attr' => ['class' => 'form-check-input me-2']
            ])
            ->add('adresse', TextType::class, [
                'label' => false,
                'required' => false,
                'mapped' => false,
                'attr' => ['class' => 'form-control-custom', 'placeholder' => 'Numéro et rue']
            ])
            ->add('codePostal', TextType::class, [
                'label' => false,
                'required' => false,
                'mapped' => false,
                'attr' => ['class' => 'form-control-custom', 'placeholder' => '75001']
            ])
            ->add('ville', TextType::class, [
                'label' => false,
                'required' => false,
                'mapped' => false,
                'attr' => ['class' => 'form-control-custom', 'placeholder' => 'Paris']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
