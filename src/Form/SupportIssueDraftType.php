<?php

namespace App\Form;

use App\Entity\SupportIssueDraft;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SupportIssueDraftType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Issue-Titel', 'empty_data' => ''])
            ->add('body', TextareaType::class, ['label' => 'Issue-Beschreibung (Markdown)', 'empty_data' => '', 'attr' => ['rows' => 14]])
            ->add('labels', ChoiceType::class, [
                'label' => 'Labels',
                'choices' => [
                    'Fehler (bug)' => 'bug',
                    'Verbesserung (enhancement)' => 'enhancement',
                    'Support' => 'support',
                    'Frage (question)' => 'question',
                    'Dokumentation (documentation)' => 'documentation',
                ],
                'multiple' => true,
                'expanded' => true,
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => SupportIssueDraft::class]);
    }
}
