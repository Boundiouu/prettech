<?php

namespace App\Form;

use App\Entity\{Categorie, Etiquette, Materiel};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{ChoiceType, DateType, MoneyType, TextareaType, TextType};
use Symfony\Component\Form\FormBuilderInterface;

final class MaterielType extends AbstractType
{
    // Chaque nom de champ correspond à une propriété de Materiel.
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', TextType::class, ['label' => 'Référence'])
            ->add('nom', TextType::class)
            // EntityType affiche le libellé et transforme l’identifiant choisi en objet Categorie.
            ->add('categorie', EntityType::class, ['class' => Categorie::class, 'choice_label' => 'libelle', 'label' => 'Catégorie'])
            ->add('description', TextareaType::class, ['required' => false])
            ->add('dateAchat', DateType::class, ['input' => 'datetime_immutable', 'required' => false, 'label' => 'Date d’achat'])
            // Le montant décimal est transmis sous forme de chaîne pour conserver les centimes.
            ->add('valeur', MoneyType::class, ['input' => 'string'])
            ->add('etat', ChoiceType::class, ['choices' => Materiel::ETATS, 'label' => 'État'])
            ->add('etiquettes', EntityType::class, [
                'class' => Etiquette::class, 'choice_label' => 'libelle', 'label' => 'Étiquettes',
                'multiple' => true, 'expanded' => true, 'required' => false,
            ]);
    }
}
