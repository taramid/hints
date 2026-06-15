<?php

namespace App\Form;

use App\Entity\Wisdom;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WisdomType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('juice', TextType::class, ['label' => 'ідея'])
            ->add('explanation', TextareaType::class, ['label' => 'детально'])
            ->add('tags', TextType::class, ['label' => 'теги'])
//            ->add('createdAt', null, [
//                'widget' => 'single_text',
//            ])
            ->add('submit', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Wisdom::class,
        ]);
    }
}
