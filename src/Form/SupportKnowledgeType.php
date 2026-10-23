<?php

namespace App\Form;

use App\Entity\SupportKnowledge;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SupportKnowledgeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titel', 'empty_data' => '', 'row_attr' => ['class' => 'md:col-span-2']])
            ->add('category', TextType::class, ['label' => 'Kategorie', 'required' => false, 'empty_data' => ''])
            ->add('content', TextareaType::class, ['label' => 'Inhalt', 'empty_data' => '', 'attr' => ['rows' => 12]])
            ->add('pinned', CheckboxType::class, [
                'label' => 'Immer an die KI mitgeben (angeheftet)',
                'required' => false,
                'help' => 'Nicht angeheftete Eintraege ruft die KI bei Bedarf selbst ueber das Tool "support_knowledge" ab.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => SupportKnowledge::class]);
    }
}
