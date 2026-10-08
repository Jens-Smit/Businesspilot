<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

final class CsvImportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, [
                'label' => 'CSV-Datei',
                'constraints' => [
                    new NotBlank(message: 'Bitte eine CSV-Datei auswählen.'),
                    new File(
                        maxSize: '5M',
                        extensions: [
                            'csv' => ['text/csv', 'application/csv', 'text/x-comma-separated-values', 'text/x-csv', 'text/plain'],
                            'txt' => ['text/plain', 'text/csv'],
                        ],
                        extensionsMessage: 'Nur .csv oder .txt erlaubt.',
                        mimeTypesMessage: 'Die Datei muss eine CSV-Datei sein.',
                    ),
                ],
            ])
            ->add('updateExisting', CheckboxType::class, [
                'label' => 'Bestehende Kunden (gleiche E-Mail oder Firma+Ort) aktualisieren',
                'required' => false,
                'data' => true,
            ]);
    }
}
