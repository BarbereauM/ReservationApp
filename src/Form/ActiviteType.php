<?php

namespace App\Form;

use App\Entity\Activite;
use App\Entity\Entraineur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ActiviteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('description')
            ->add('type', ChoiceType::class, [
                'choices' => Activite::TYPES
            ])
            ->add('niveau', ChoiceType::class, [
                'choices' => Activite::NIVEAUX
            ])
            ->add('capacite_max', IntegerType::class, [
                'label' => 'Capacité maximale'
            ])
            ->add('prix', MoneyType::class, [
                'currency' => 'EUR'
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (minutes)'
            ])
            ->add('entraineurs', EntityType::class, [
                'class' => Entraineur::class,
                'choice_label' => 'id',
                'multiple' => true,
                'expanded' => true,
                'by_reference' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Activite::class,
        ]);
    }
}
