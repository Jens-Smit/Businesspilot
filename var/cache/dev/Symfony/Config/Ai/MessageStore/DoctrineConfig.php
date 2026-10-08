<?php

namespace Symfony\Config\Ai\MessageStore;

require_once __DIR__.\DIRECTORY_SEPARATOR.'Doctrine'.\DIRECTORY_SEPARATOR.'DbalConfig.php';

use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class DoctrineConfig 
{
    private $dbal;
    private $_usedProperties = [];

    public function dbal(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\Doctrine\DbalConfig
    {
        if (!isset($this->dbal[$name])) {
            $this->_usedProperties['dbal'] = true;
            $this->dbal[$name] = new \Symfony\Config\Ai\MessageStore\Doctrine\DbalConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "dbal()" has already been initialized. You cannot pass values the second time you call dbal().');
        }

        return $this->dbal[$name];
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('dbal', $config)) {
            $this->_usedProperties['dbal'] = true;
            $this->dbal = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\Doctrine\DbalConfig($v), $config['dbal']);
            unset($config['dbal']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['dbal'])) {
            $output['dbal'] = array_map(fn ($v) => $v->toArray(), $this->dbal);
        }

        return $output;
    }

}
