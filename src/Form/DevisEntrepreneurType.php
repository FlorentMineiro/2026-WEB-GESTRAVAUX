<?php

namespace App\Form;

use App\Entity\DevisEntrepreneur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichFileType;

class DevisEntrepreneurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Critère 1 : Le prix
            ->add('montant_total', MoneyType::class, [
                'label' => 'Montant total du devis (€)',
                'currency' => 'EUR',
                'attr' => ['class' => 'form-control']
            ])
            // Critère 2 : La date de début
            ->add('date_debut_travaux', DateType::class, [
                'label' => 'Date de début des travaux',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control']
            ])
            // Obligation : Upload du devis PDF
            ->add('fichierDevis', VichFileType::class, [
                'label' => 'Votre devis détaillé (Format PDF uniquement)',
                'required' => true,
                'allow_delete' => false,
                'download_uri' => false,
                'attr' => ['class' => 'form-control-file']
            ])
            // Bouton de validation
            ->add('submit', SubmitType::class, [
                'label' => 'Envoyer ma proposition',
                'attr' => ['class' => 'btn btn-primary mt-3']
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
