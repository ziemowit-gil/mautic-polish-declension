<?php

declare(strict_types=1);

namespace MauticPlugin\MauticPolishDeclensionBundle\EventListener;

use Mautic\EmailBundle\EmailEvents;
use Mautic\EmailBundle\Event\EmailBuilderEvent;
use Mautic\EmailBundle\Event\EmailSendEvent;
use Mautic\LeadBundle\Entity\Lead;
use MauticPlugin\MauticPolishDeclensionBundle\Service\DeclensionTokens;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class EmailSubscriber implements EventSubscriberInterface
{
    public function __construct(private DeclensionTokens $tokens)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_BUILD   => ['onEmailBuild', 0],
            EmailEvents::EMAIL_ON_SEND    => ['onEmailGenerate', 0],
            EmailEvents::EMAIL_ON_DISPLAY => ['onEmailGenerate', 0],
        ];
    }

    public function onEmailBuild(EmailBuilderEvent $event): void
    {
        $tokens = DeclensionTokens::builderTokens();
        if ($event->tokensRequested(array_keys($tokens))) {
            $event->addTokens($event->filterTokens($tokens));
        }
    }

    public function onEmailGenerate(EmailSendEvent $event): void
    {
        if (!DeclensionTokens::present((string) $event->getContent(), (string) $event->getSubject(), (string) $event->getPlainText())) {
            return;
        }
        $lead      = $event->getLead();
        $firstname = $lead instanceof Lead ? $lead->getFirstname() : (is_array($lead) ? ($lead['firstname'] ?? null) : null);

        $event->addTokens($this->tokens->values(is_scalar($firstname) ? (string) $firstname : null));
    }
}
