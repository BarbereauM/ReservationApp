<?php

namespace App\Form;

use App\Entity\Activite;
use App\Entity\Entraineur;
use App\Entity\Seance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SeanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('comporter', EntityType::class, [
                'class' => Activite::class,
                'choice_label' => 'nom',
                'label' => 'Activité',
                'placeholder' => '— Choisir une activité —',
            ])
            ->add('animer', EntityType::class, [
                'class' => Entraineur::class,
                'label' => 'Entraîneur',
                'placeholder' => '— Choisir un entraîneur —',
                'required' => false,
            ])
            ->add('date_debut', DateTimeType::class, [
                'label' => 'Début',
                'widget' => 'single_text',
            ])
            ->add('date_fin', DateTimeType::class, [
                'label' => 'Fin',
                'widget' => 'single_text',
            ])
            ->add('capacite', IntegerType::class, [
                'label' => 'Nombre de places',
                'attr' => ['min' => 1],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Seance::class,
        ]);
    }
}