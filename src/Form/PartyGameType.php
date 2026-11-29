<?php

namespace App\Form;

use App\Entity\BoardGame;
use App\Entity\PartyGame;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Positive;

class PartyGameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('partyName', TextType::class, [
                'label' => 'Nom de la soirée',
            ])
            ->add('partyDescription', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('boardGame', EntityType::class, [
                'class' => BoardGame::class,
                'choice_label' => 'gameName',
                'label' => 'Jeu',
                'placeholder' => 'Choisir un jeu',
            ])
            ->add('partyDate', DateTimeType::class, [
                'label' => 'Date et heure',
                'widget' => 'single_text',
            ])
            ->add('capacity', IntegerType::class, [
                'label' => 'Nombre maximum de participants',
                'constraints' => [
                    new Positive(message: 'Le nombre de participants doit être supérieur à 0.'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PartyGame::class,
        ]);
    }
}
