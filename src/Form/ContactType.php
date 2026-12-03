<?php

namespace App\Form;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;

/**
 * Formulaire non lié à une entité : le message est envoyé par email, pas stocké.
 */
class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Votre nom',
                'constraints' => [new NotBlank(message: 'Indiquez votre nom.'), new Length(min: 2, max: 100)],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Votre email',
                'constraints' => [new NotBlank(message: 'Indiquez votre email.'), new Email(message: 'Email invalide.')],
            ])
            ->add('recipient', EntityType::class, [
                'label' => 'Destinataire',
                'class' => User::class,
                'query_builder' => fn (UserRepository $repo) => $repo->adminsQueryBuilder(),
                'choice_label' => 'fullName',
                'placeholder' => '— Choisir un administrateur —',
                'constraints' => [new NotNull(message: 'Choisissez un destinataire.')],
            ])
            ->add('subject', TextType::class, [
                'label' => 'Sujet',
                'constraints' => [new NotBlank(message: 'Indiquez un sujet.'), new Length(min: 3, max: 150)],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'attr' => ['rows' => 6],
                'constraints' => [new NotBlank(message: 'Écrivez votre message.'), new Length(min: 10, max: 5000, minMessage: 'Votre message doit contenir au moins {{ limit }} caractères.')],
            ]);
    }
}
