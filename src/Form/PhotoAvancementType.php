<?php

namespace App\Form;

use App\Entity\PhotoAvancement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

class PhotoAvancementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('photoFile', VichImageType::class, [
                'label' => 'Photo d\'avancement',
                'required' => true,
                'allow_delete' => false,
                'download_uri' => false,
                'attr' => ['class' => 'form-control-file']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description de la photo',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 2]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PhotoAvancement::class,
        ]);
    }
}
