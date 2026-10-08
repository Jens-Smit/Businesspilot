<?php

namespace Symfony\Config\Ai;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class VectorizerConfig 
{
    private $platform;
    private $model;
    private $_usedProperties = [];

    /**
     * Service name of platform
     * @default 'Symfony\\AI\\Platform\\PlatformInterface'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function platform($value): static
    {
        $this->_usedProperties['platform'] = true;
        $this->platform = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function model(mixed $value): static
    {
        $this->_usedProperties['model'] = true;
        $this->model = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('platform', $config)) {
            $this->_usedProperties['platform'] = true;
            $this->platform = $config['platform'];
            unset($config['platform']);
        }

        if (array_key_exists('model', $config)) {
            $this->_usedProperties['model'] = true;
            $this->model = $config['model'];
            unset($config['model']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['platform'])) {
            $output['platform'] = $this->platform;
        }
        if (isset($this->_usedProperties['model'])) {
            $output['model'] = $this->model;
        }

        return $output;
    }

}
