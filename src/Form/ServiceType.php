<?php

namespace App\Form;

use App\Entity\Service;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class ServiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('description')
            ->add('prix', NumberType::class, ['label' => 'Prix (€)', 'scale' => 2])
            ->add('photo', FileType::class, [
                'data_class' => null,
                'mapped' => false,
                'required' => false,
                'label' => 'Photo (JPG, PNG)',
                'constraints' => [
                    new Image(maxSize: '2M', mimeTypesMessage: 'Veuillez choisir une image valide'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Service::class,
        ]);
    }
}
