<?php

namespace App\Form;

use App\Entity\DevisEntrepreneur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Vich\UploaderBundle\Form\Type\VichFileType;

class DevisEntrepreneurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Critère 1 : Le prix - VALIDÉ
            ->add('montant_total', MoneyType::class, [
                'label' => 'Montant total du devis (€)',
                'currency' => 'EUR',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '0.00',
                    'min' => '0.01'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le montant du devis est obligatoire'
                    ]),
                    new GreaterThan([
                        'value' => 0,
                        'message' => 'Le montant doit être supérieur à 0 €'
                    ])
                ]
            ])
            // Critère 2 : La date de début - VALIDÉE
            ->add('date_debut_travaux', DateType::class, [
                'label' => 'Date de début des travaux',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                    'min' => (new \DateTime())->format('Y-m-d')
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'La date de début est obligatoire'
                    ]),
                    new GreaterThanOrEqual([
                        'value' => new \DateTime(),
                        'message' => 'La date de début doit être au minimum aujourd\'hui'
                    ])
                ]
            ])
            // Obligation : Upload du devis PDF - VALIDÉ
            ->add('fichierDevis', VichFileType::class, [
                'label' => 'Votre devis détaillé (Format PDF uniquement)',
                'required' => true,
                'allow_delete' => false,
                'download_uri' => false,
                'attr' => ['class' => 'form-control-file'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Vous devez upload un fichier PDF'
                    ])
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DevisEntrepreneur::class,
        ]);
    }
}
