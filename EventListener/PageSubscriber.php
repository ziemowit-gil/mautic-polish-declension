<?php

declare(strict_types=1);

namespace MauticPlugin\MauticPolishDeclensionBundle\EventListener;

use Mautic\LeadBundle\Tracker\ContactTracker;
use Mautic\PageBundle\Event\PageBuilderEvent;
use Mautic\PageBundle\Event\PageDisplayEvent;
use Mautic\PageBundle\PageEvents;
use MauticPlugin\MauticPolishDeclensionBundle\Service\DeclensionTokens;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class PageSubscriber implements EventSubscriberInterface
{
    public function __construct(private DeclensionTokens $tokens, private ContactTracker $contactTracker)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PageEvents::PAGE_ON_BUILD   => ['onPageBuild', 0],
            PageEvents::PAGE_ON_DISPLAY => ['onPageDisplay', 0],
        ];
    }

    public function onPageBuild(PageBuilderEvent $event): void
    {
        $tokens = DeclensionTokens::builderTokens();
        if ($event->tokensRequested(array_keys($tokens))) {
            $event->addTokens($event->filterTokens($tokens));
        }
    }

    public function onPageDisplay(PageDisplayEvent $event): void
    {
        $content = (string) $event->getContent();
        if (!DeclensionTokens::present($content)) {
            return;
        }
        try {
            $firstname = $this->contactTracker->getContact()?->getFirstname();
        } catch (\Throwable) {
            $firstname = null;
        }
        $event->setContent($this->tokens->replace($content, $firstname));
    }
}
