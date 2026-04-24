<?php

namespace App\Form;

use App\Entity\Sweatshirt;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SweatshirtFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class)
            ->add('price', MoneyType::class, ['currency' => 'EUR'])
            ->add('imagePath', TextType::class)
            ->add('featured', CheckboxType::class, ['required' => false])
            ->add('stockBySize', TextareaType::class, [
                'mapped' => false,
                'data' => $options['stock_json'],
                'help' => 'Format JSON attendu: {"XS":2,"S":2,"M":2,"L":2,"XL":2}',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sweatshirt::class,
            'stock_json' => null,
        ]);
    }
}