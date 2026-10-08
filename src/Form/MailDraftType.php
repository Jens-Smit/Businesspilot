<?php

namespace App\Form;

use App\Entity\Customer;
use App\Entity\EmailMessage;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

final class MailDraftType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['with_customer']) {
            $builder->add('customer', EntityType::class, [
                'class' => Customer::class,
                'choice_label' => 'company',
                'required' => false,
                'placeholder' => '– kein Kunde zugeordnet –',
                'label' => 'Kunde',
            ]);
        }

        $builder
            ->add('toAddress', EmailType::class, [
                'label' => 'An',
                'constraints' => [new NotBlank(message: 'Bitte einen Empfänger angeben.')],
            ])
            ->add('subject', TextType::class, ['label' => 'Betreff', 'empty_data' => '', 'row_attr' => ['class' => 'md:col-span-2']])
            ->add('body', TextareaType::class, ['label' => 'Nachricht', 'empty_data' => '', 'attr' => ['rows' => 18, 'class' => 'font-mono']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => EmailMessage::class, 'with_customer' => false]);
        $resolver->setAllowedTypes('with_customer', 'bool');
    }
}
