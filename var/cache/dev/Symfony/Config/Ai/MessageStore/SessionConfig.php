<?php

namespace Symfony\Config\Ai\MessageStore;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SessionConfig 
{
    private $identifier;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function identifier($value): static
    {
        $this->_usedProperties['identifier'] = true;
        $this->identifier = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('identifier', $config)) {
            $this->_usedProperties['identifier'] = true;
            $this->identifier = $config['identifier'];
            unset($config['identifier']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['identifier'])) {
            $output['identifier'] = $this->identifier;
        }

        return $output;
    }

}
