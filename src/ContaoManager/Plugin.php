<?php
/**
 * This file belongs to gutes.digital and is published exclusively for use
 * in gutes.digital operator or provider pages.

 * @package    gutesio
 * @copyright (c) 2010-2026, by Küstenschmiede GmbH Software & Design (Matthias Eilers)
 * @link       https://gutes.digital
 */
namespace gutesio\OperatorBundle\ContaoManager;
use Symfony\Component\Routing\RouteCollection;

use con4gis\CoreBundle\con4gisCoreBundle;
use con4gis\MapsBundle\con4gisMapsBundle;
use con4gis\PwaBundle\con4gisPwaBundle;
use gutesio\DataModelBundle\gutesioDataModelBundle;
use gutesio\OperatorBundle\gutesioOperatorBundle;
use Contao\CalendarBundle\ContaoCalendarBundle;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Config\ConfigInterface;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Routing\RoutingPluginInterface;
use Symfony\Component\Config\Loader\LoaderResolverInterface;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\HttpKernel\KernelInterface;

class Plugin implements RoutingPluginInterface, BundlePluginInterface
{
    /**
     * {@inheritdoc}
     */
    public function getRouteCollection(LoaderResolverInterface $resolver, KernelInterface $kernel): ?RouteCollection
    {
        $routingFile = __DIR__.'/../Resources/config/'.(Kernel::VERSION_ID >= 60100 ? 'routing.yml' : 'routing_legacy.yml');

        return $resolver
            ->resolve($routingFile)
            ->load($routingFile)
            ;
    }
    /**
     * Gets a list of autoload configurations for this bundle.
     *
     * @param ParserInterface $parser
     *
     * @return ConfigInterface[]
     */
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(gutesioOperatorBundle::class)
                ->setLoadAfter([
                    ContaoCalendarBundle::class,
                    con4gisCoreBundle::class,
                    con4gisMapsBundle::class,
                    con4gisPwaBundle::class,
                    gutesioDataModelBundle::class
                ])
        ];
    }
}