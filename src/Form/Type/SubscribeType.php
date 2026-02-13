<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
//on ajout use Symfony\Component ... car optionResolver not imported

class SubscribeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(child: 'email', type: EmailType::class);
    }

// } on modifier l'emplacement de } car : Unexpected 'public'.
public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults(defaults: [
        // this is a duplication to explain that you can enable/disable csrf protection on the type.
        'csrf_protection' => true, // this is not necessary. @see config/packages/csrf.yaml:4

        'csrf_token_id' => '__subscribe_form',
        'csrf_field_name' => '_token_'
    ]);

}
    public function getBlockPrefix(): string
    //on ajout cette fonction for getting the same display
    {
        return '';
    }
} // on ajout ici
