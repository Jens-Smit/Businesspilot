<?php

namespace App\Form;

use App\Entity\LinkedInInvitation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class LinkedInInvitationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('targetUrn', TextType::class, [
                'label' => 'Ziel-URN (urn:li:person:...)',
                'attr' => ['placeholder' => 'urn:li:person:ABC123', 'class' => 'w-full'],
                'constraints' => [new Assert\NotBlank(message: 'Bitte die URN des Kontakts angeben.')],
            ])
            ->add('targetName', TextType::class, [
                'label' => 'Name (optional, für die Übersicht)',
                'required' => false,
                'attr' => ['placeholder' => 'Max Mustermann', 'class' => 'w-full'],
            ])
            ->add('note', TextareaType::class, [
                'label' => 'Nachricht zur Kontaktanfrage (optional, max. 300 Zeichen)',
                'required' => false,
                'attr' => ['rows' => 4, 'class' => 'w-full'],
                'constraints' => [new Assert\Length(max: 300, maxMessage: 'LinkedIn erlaubt maximal {{ limit }} Zeichen.')],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => LinkedInInvitation::class]);
    }
}
