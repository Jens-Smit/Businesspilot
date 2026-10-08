<?php

namespace Symfony\Config\Ai\Store\MongodbConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SetupOptionsConfig 
{
    private $fields;
    private $_usedProperties = [];

    /**
     * @default array (
     * )
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function fields(mixed $value = array (
    )): static
    {
        $this->_usedProperties['fields'] = true;
        $this->fields = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('fields', $config)) {
            $this->_usedProperties['fields'] = true;
            $this->fields = $config['fields'];
            unset($config['fields']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['fields'])) {
            $output['fields'] = $this->fields;
        }

        return $output;
    }

}
