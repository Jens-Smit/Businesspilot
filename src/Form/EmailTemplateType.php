<?php

namespace App\Form;

use App\Entity\EmailTemplate;
use App\Enum\MailType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class EmailTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Name der Variante', 'empty_data' => '', 'help' => 'Unter diesem Namen wird die Rücklaufquote ausgewertet (A/B-Test).'])
            ->add('type', ChoiceType::class, [
                'label' => 'Typ',
                'choices' => ['Akquise' => MailType::Acquisition, 'Nachfassen' => MailType::FollowUp],
            ])
            ->add('subject', TextType::class, ['label' => 'Betreff-Vorgabe', 'empty_data' => '', 'row_attr' => ['class' => 'md:col-span-2']])
            ->add('body', TextareaType::class, ['label' => 'Beispieltext / Struktur', 'empty_data' => '', 'attr' => ['rows' => 12], 'help' => 'Die KI übernimmt Struktur und Ton, individualisiert aber mit den Kundendaten und dem Produktwissen.'])
            ->add('instructions', TextareaType::class, ['label' => 'Zusatzanweisungen an die KI', 'required' => false, 'attr' => ['rows' => 3]])
            ->add('active', CheckboxType::class, ['label' => 'Aktiv (wird für Entwürfe verwendet)', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => EmailTemplate::class]);
    }
}
