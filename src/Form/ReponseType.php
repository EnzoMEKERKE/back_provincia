<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class ReponseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('texte', TextType::class, [
                'label' => 'Réponse',
                'constraints' => [new NotBlank(message: 'La réponse ne peut pas être vide.')],
            ])
            ->add('valide', CheckboxType::class, [
                'label' => 'Valide',
                'required' => false,
            ]);
    }
}
