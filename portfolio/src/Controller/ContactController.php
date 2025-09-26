<?php

namespace App\Controller;

use App\Form\ContactFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        $form = $this->createForm(ContactFormType::class);
        $form->handleRequest($request);
        
        $contactSent = false;
        $errorMessage = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            
            // Basic spam protection - check honeypot field
            $honeypot = $request->request->get('contact_form')['website'] ?? '';
            if (!empty($honeypot)) {
                $errorMessage = 'Message not sent due to security validation.';
            } else {
                try {
                    // Create email
                    $email = (new Email())
                        ->from('portfolio@example.com') // This would be configured in production
                        ->to('nhlanhla.shakudyiwa@example.com') // Nhlanhla's email
                        ->replyTo($data['email'])
                        ->subject('Portfolio Contact: ' . $data['subject'])
                        ->text(sprintf(
                            "New contact form submission:\n\nName: %s\nEmail: %s\nSubject: %s\n\nMessage:\n%s",
                            $data['name'],
                            $data['email'], 
                            $data['subject'],
                            $data['message']
                        ))
                        ->html(sprintf(
                            '<h2>New Portfolio Contact Form Submission</h2>
                             <p><strong>Name:</strong> %s</p>
                             <p><strong>Email:</strong> <a href="mailto:%s">%s</a></p>
                             <p><strong>Subject:</strong> %s</p>
                             <h3>Message:</h3>
                             <p>%s</p>',
                            htmlspecialchars($data['name']),
                            htmlspecialchars($data['email']),
                            htmlspecialchars($data['email']),
                            htmlspecialchars($data['subject']),
                            nl2br(htmlspecialchars($data['message']))
                        ));

                    $mailer->send($email);
                    $contactSent = true;
                    
                    // Add success flash message
                    $this->addFlash('success', 'Thank you for your message! I will get back to you within 24 hours.');
                    
                } catch (\Exception $e) {
                    $errorMessage = 'There was an error sending your message. Please try calling directly at 0783662424.';
                }
            }
        }

        return $this->render('contact/index.html.twig', [
            'name' => 'NHLANHLA SHAKUDYIWA',
            'title' => 'Computer Systems Engineer',
            'phone' => '0783662424',
            'contactForm' => $form->createView(),
            'contactSent' => $contactSent,
            'errorMessage' => $errorMessage,
        ]);
    }
}
