<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

class LinkedInMessageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('participantUrn', TextType::class, [
                'label' => 'Kontakt-URN (urn:li:person:...)',
                'attr' => ['placeholder' => 'urn:li:person:ABC123', 'class' => 'w-full'],
                'constraints' => [new Assert\NotBlank(message: 'Bitte die URN des Kontakts angeben.')],
            ])
            ->add('participantName', TextType::class, [
                'label' => 'Kontaktname (optional, für die Anzeige)',
                'required' => false,
                'attr' => ['placeholder' => 'Max Mustermann', 'class' => 'w-full'],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Nachricht',
                'attr' => ['rows' => 6, 'class' => 'w-full'],
                'constraints' => [new Assert\NotBlank(message: 'Bitte eine Nachricht angeben.')],
            ])
        ;
    }
}
