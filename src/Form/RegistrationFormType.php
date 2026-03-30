<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

use Symfony\Component\Form\Extension\Core\Type\IntegerType;


class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', null, ['label' => false])
            ->add('roles', ChoiceType::class, [
                'choices'  => [
                    'Inspecteur' => 'ROLE_INSPECTOR',
                    'Entrepreneur' => 'ROLE_ENTREPRENEUR',
                ],
                'multiple' => true,
                'expanded' => false,
                'label' => false,
            ])
            ->add('nomI', TextType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new NotBlank()]
            ])
            ->add('prenomI', TextType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new NotBlank()]
            ])
            ->add('telI', TextType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new NotBlank()]
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [
                    new NotBlank(),
                    new Length(['min' => 6]),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [new IsTrue()],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse',
                'required' => true,
                'mapped' => false,
            ])
            ->add('codePostal', IntegerType::class, [
                'label' => 'Code postal',
                'required' => true,
                'mapped' => false,
            ])
            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'required' => true,
                'mapped' => false,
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
