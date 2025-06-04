<?php

namespace App\Form;

use App\Entity\Achievement;
use App\Entity\Category;
use App\Entity\OverCategory;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Range;

class AchievementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('overCategory', EntityType::class, [
                'class' => OverCategory::class,
                'mapped' => false,
                'choice_label' => 'name',
                'placeholder' => 'Choisir un Domaine',
                'row_attr' => [
                    'id' => 'over-category'
                ]
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisir une Catégorie',
                'required' => true,
                'row_attr' => [
                    'id' => 'category',
                    'class' => 'hidden'
                ]
            ])
            ->add('description', null, [
                'required' => false,
                'row_attr' => ['id' => 'description', 'class' => 'textarea, hidden'],
//                'widget' => 'single_text',
                'attr' => [
                    'placeholder' => 'Description de votre accomplissement(optionnel)',
                ]
            ])
            ->add('mentalPoints', IntegerType::class, [
                'required' => true,
                'label' => 'Points M',
                'row_attr' => [
                    'class' => 'hidden',
                ]
            ])
            ->add('physicalPoints', IntegerType::class, [
                'required' => true,
                'label' => 'Points P',
                'row_attr' => [
                    'class' => 'hidden',
                ]
            ])
//            ->add('effectiveAt', DateType::class, [
//                'widget' => 'single_text',
//                'row_attr' => [
//                    'class' => 'hidden',
//                ],
//                'data' => new \DateTime('now'),
//                'attr' => [
//                    'min' => (new \DateTime('-7 days'))->format('Y-m-d'),
//                    'max' => (new \DateTime())->format('Y-m-d'),
//                ],
////                'constraints' => [
////                    new Range([
////                        'min' => new \DateTime('-7 days'),
////                        'max' => new \DateTime(),
////                        'notInRangeMessage' => 'La date doit être comprise entre les 7 derniers jours et aujourd’hui.',
////                    ]),
////                ],
//            ])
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
//            ->add('user', EntityType::class, [
//                'class' => User::class,
//                'choice_label' => 'id',
//            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Achievement::class,
        ]);
    }
}
