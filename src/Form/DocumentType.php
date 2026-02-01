<?php

namespace App\Form;

use App\Entity\Documents;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class DocumentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // 1. Le nom que Sophie donne au document (ex: "Photo façade")
            ->add('nomFichier', TextType::class, [
                'label' => 'Nom du document',
                'attr' => ['placeholder' => 'Ex: Diagnostic DPE, Photo façade...']
            ])

            // 2. Le champ réel pour sélectionner le fichier
            ->add('fichier', FileType::class, [
                'label' => 'Fichier (PDF, JPG, PNG)',
                'mapped' => false, // Important : ce champ n'existe pas en BDD tel quel
                'required' => true,
                'constraints' => [
                    new File([
                        'maxSize' => '5M',
                        'mimeTypes' => [
                            'application/pdf',
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'Veuillez envoyer un document valide (PDF ou Image)',
                    ])
                ],
            ]);

        // On retire date_upload, chemin_stockage et inspecteur car
        // le contrôleur les remplira automatiquement pour Sophie !
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Documents::class,
        ]);
    }
}
