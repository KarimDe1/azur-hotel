<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Chambre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class ChambreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numero', null, ['label' => 'Numéro'])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'titre',
                'label' => 'Catégorie',
                'placeholder' => 'Veuillez choisir une catégorie',
            ])
            ->add('capacite', null, ['label' => 'Capacité (personnes)'])
            ->add('prix', NumberType::class, ['label' => 'Prix par nuit (€)', 'scale' => 2])
            ->add('statut', ChoiceType::class, [
                'choices' => [
                    'Disponible' => 'disponible',
                    'En maintenance' => 'maintenance',
                ],
            ])
            ->add('description')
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
            'data_class' => Chambre::class,
        ]);
    }
}
