<?php

namespace App\Form;

use App\Entity\Customer;
use App\Enum\LeadStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CustomerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('company', TextType::class, ['label' => 'Unternehmen *', 'empty_data' => ''])
            ->add('contactName', TextType::class, ['label' => 'Ansprechpartner', 'required' => false])
            ->add('contactEmail', EmailType::class, ['label' => 'E-Mail', 'required' => false])
            ->add('phone', TextType::class, ['label' => 'Telefon', 'required' => false])
            ->add('website', UrlType::class, ['label' => 'Website', 'required' => false, 'default_protocol' => 'https'])
            ->add('industry', TextType::class, ['label' => 'Branche', 'required' => false])
            ->add('street', TextType::class, ['label' => 'Straße / Hausnummer', 'required' => false])
            ->add('zip', TextType::class, ['label' => 'PLZ', 'required' => false])
            ->add('city', TextType::class, ['label' => 'Ort', 'required' => false])
            ->add('country', TextType::class, ['label' => 'Land', 'required' => false])
            ->add('employeeCount', IntegerType::class, ['label' => 'Mitarbeiteranzahl', 'required' => false, 'attr' => ['min' => 0]])
            ->add('seats', IntegerType::class, ['label' => 'Sitzplätze / Arbeitsplätze', 'required' => false, 'attr' => ['min' => 0]])
            ->add('digitalizationRate', IntegerType::class, ['label' => 'Digitalisierungsquote (%)', 'required' => false, 'attr' => ['min' => 0, 'max' => 100]])
            ->add('leadScore', IntegerType::class, ['label' => 'Lead-Bewertung (0–100)', 'attr' => ['min' => 0, 'max' => 100], 'help' => 'Wird beim Import/Statuswechsel automatisch berechnet, kann hier manuell überschrieben werden.'])
            ->add('status', EnumType::class, ['label' => 'Status', 'class' => LeadStatus::class, 'choice_label' => static fn (LeadStatus $s): string => $s->label()])
            ->add('source', TextType::class, ['label' => 'Quelle', 'required' => false])
            ->add('description', TextareaType::class, ['label' => 'Beschreibung', 'required' => false, 'attr' => ['rows' => 4]])
            ->add('notes', TextareaType::class, ['label' => 'Interne Notizen', 'required' => false, 'attr' => ['rows' => 3]])
            ->add('optOut', CheckboxType::class, ['label' => 'Nicht kontaktieren (Opt-out)', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Customer::class]);
    }
}
