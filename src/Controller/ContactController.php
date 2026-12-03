<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ContactType;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        /** @var User|null $user */
        $user = $this->getUser();
        $form = $this->createForm(ContactType::class, [
            'name' => $user?->getFullName(),
            'email' => $user?->getEmail(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            /** @var User $recipient */
            $recipient = $data['recipient'];

            $email = (new TemplatedEmail())
                ->from(new Address('no-reply@mbongochef.cm', 'Mbongo Chef'))
                ->replyTo(new Address($data['email'], $data['name']))
                ->to(new Address($recipient->getEmail(), $recipient->getFullName()))
                ->subject('[Contact] '.$data['subject'])
                ->htmlTemplate('emails/contact.html.twig')
                ->context(['data' => $data]);

            try {
                $mailer->send($email);
                $this->addFlash('success', 'Votre message a bien été envoyé à '.$recipient->getFullName().'.');
            } catch (TransportExceptionInterface) {
                $this->addFlash('error', 'Le message n\'a pas pu être envoyé. Réessayez plus tard.');
            }

            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', ['form' => $form]);
    }
}
