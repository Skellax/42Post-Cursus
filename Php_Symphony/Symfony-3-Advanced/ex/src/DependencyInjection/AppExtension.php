<?php 
    namespace App\DependencyInjection;

    use Symfony\Component\DependencyInjection\ContainerBuilder;
    use Symfony\Component\DependencyInjection\Extension\Extension;
    use App\DependencyInjection\Configuration;

    class AppExtension extends Extension
    {
        public function getAlias(): string
        {
            return 'd07';
        }

        public function getConfiguration(array $config, ContainerBuilder $container): Configuration
        {
            return new Configuration();
        }


        public function load(array $configs, ContainerBuilder $container): void
        {
            $configuration = new Configuration();
            $config = $this->processConfiguration($configuration, $configs);

            $container->setParameter('d07.number', $config['number']);
            $container->setParameter('d07.enable', $config['enable']);
        }
    }