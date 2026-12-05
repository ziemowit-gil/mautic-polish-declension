<?php

declare(strict_types=1);

use Mautic\CoreBundle\DependencyInjection\MauticCoreExtension;
use MauticPlugin\MauticPolishDeclensionBundle\Service\PolishNameDeclensionService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    $excludes = array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, ['Tests', 'vendor']);

    $services->load('MauticPlugin\\MauticPolishDeclensionBundle\\', '../')
        ->exclude('../{'.implode(',', $excludes).'}');

    $services->set(PolishNameDeclensionService::class)
        ->args(['%mautic.polish_declension_exceptions%']);
};
