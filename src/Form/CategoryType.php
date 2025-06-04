<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\OverCategory;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'label' => 'Nom de la categorie',
            ])
            ->add('suggestedMental', null, [
                'label' => 'Points mentaux',
            ])
            ->add('suggestedPhysical', null, [
                'label' => 'Points physiques',
            ])
            ->add('overCategory', EntityType::class, [
                'label' => 'Domain',
                'class' => OverCategory::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisir un Domaine',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Enregistrer',
                'row_attr' => ['class' => 'save-button']
            ])
//            ->add('createdAt', null, [
//                'widget' => 'single_text',
//            ])
//            ->add('updatedAt', null, [
//                'widget' => 'single_text',
//            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Category::class,
        ]);
    }
}
