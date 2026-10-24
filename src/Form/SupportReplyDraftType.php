<?php

namespace App\Form;

use App\Entity\SupportMessage;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SupportReplyDraftType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('subject', TextType::class, ['label' => 'Betreff', 'empty_data' => ''])
            ->add('body', TextareaType::class, ['label' => 'Nachrichtentext', 'empty_data' => '', 'attr' => ['rows' => 12]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => SupportMessage::class]);
    }
}
