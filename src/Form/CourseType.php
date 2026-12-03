<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichFileType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class CourseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Nom de la formation'])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Catégorie',
                'placeholder' => '— Choisir —',
            ])
            ->add('level', EntityType::class, [
                'class' => Level::class,
                'choice_label' => 'name',
                'label' => 'Niveau',
                'placeholder' => '— Choisir —',
            ])
            ->add('duration', TextType::class, ['label' => 'Durée', 'attr' => ['placeholder' => 'ex : 2h 30']])
            ->add('price', NumberType::class, ['label' => 'Prix (€)', 'scale' => 2, 'input' => 'string', 'html5' => true, 'attr' => ['step' => '0.01', 'min' => 0]])
            ->add('smallDescription', TextareaType::class, ['label' => 'Petite description', 'attr' => ['rows' => 2]])
            ->add('fullDescription', TextareaType::class, ['label' => 'Description complète', 'attr' => ['rows' => 8]])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Illustration',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer l\'image',
                'download_uri' => false,
                'image_uri' => true,
                'asset_helper' => true,
            ])
            ->add('programFile', VichFileType::class, [
                'label' => 'Programme (PDF)',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer le PDF',
                'download_label' => 'Voir le PDF actuel',
                'asset_helper' => true,
            ])
            ->add('isPublished', CheckboxType::class, ['label' => 'Publier la formation (visible sur le site)', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Course::class]);
    }
}
