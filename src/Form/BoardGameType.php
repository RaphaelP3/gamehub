<?php

namespace App\Form;

use App\Entity\BoardGame;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BoardGameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gameName', TextType::class, [
                'label' => 'Nom',
            ])
            ->add('gameDescription', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'categoryName',
                'label' => 'Catégorie',
                'placeholder' => 'Choisir une catégorie',
            ])
            ->add('minPlayers', IntegerType::class, [
                'label' => 'Joueurs (minimum)',
            ])
            ->add('maxPlayers', IntegerType::class, [
                'label' => 'Joueurs (maximum)',
            ])
            ->add('averageDuration', IntegerType::class, [
                'label' => 'Durée moyenne (minutes)',
            ])
            ->add('minAge', IntegerType::class, [
                'label' => 'Âge minimum',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BoardGame::class,
        ]);
    }
}
