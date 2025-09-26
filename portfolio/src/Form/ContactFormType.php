<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ContactFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Full Name *',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter your full name'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please enter your name']),
                    new Assert\Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'Name must be at least {{ limit }} characters long',
                        'maxMessage' => 'Name cannot be longer than {{ limit }} characters'
                    ])
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email Address *',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter your email address'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please enter your email address']),
                    new Assert\Email(['message' => 'Please enter a valid email address'])
                ]
            ])
            ->add('subject', TextType::class, [
                'label' => 'Subject *',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Brief subject of your inquiry'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please enter a subject']),
                    new Assert\Length([
                        'min' => 5,
                        'max' => 200,
                        'minMessage' => 'Subject must be at least {{ limit }} characters long',
                        'maxMessage' => 'Subject cannot be longer than {{ limit }} characters'
                    ])
                ]
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message *',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 6,
                    'placeholder' => 'Please describe your project requirements, timeline, and any specific technical needs...'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please enter your message']),
                    new Assert\Length([
                        'min' => 20,
                        'max' => 2000,
                        'minMessage' => 'Message must be at least {{ limit }} characters long',
                        'maxMessage' => 'Message cannot be longer than {{ limit }} characters'
                    ])
                ]
            ])
            // Honeypot field for basic spam protection
            ->add('website', HiddenType::class, [
                'attr' => ['style' => 'display:none'],
                'mapped' => false,
                'required' => false
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Send Message',
                'attr' => [
                    'class' => 'btn btn-primary btn-lg'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
            'csrf_field_name' => '_csrf_token',
            'csrf_token_id' => 'contact_form'
        ]);
    }
}