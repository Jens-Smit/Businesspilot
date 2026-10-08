<?php

namespace Symfony\Config\Ai;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class ChatConfig 
{
    private $agent;
    private $messageStore;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function agent($value): static
    {
        $this->_usedProperties['agent'] = true;
        $this->agent = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function messageStore($value): static
    {
        $this->_usedProperties['messageStore'] = true;
        $this->messageStore = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('agent', $config)) {
            $this->_usedProperties['agent'] = true;
            $this->agent = $config['agent'];
            unset($config['agent']);
        }

        if (array_key_exists('message_store', $config)) {
            $this->_usedProperties['messageStore'] = true;
            $this->messageStore = $config['message_store'];
            unset($config['message_store']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['agent'])) {
            $output['agent'] = $this->agent;
        }
        if (isset($this->_usedProperties['messageStore'])) {
            $output['message_store'] = $this->messageStore;
        }

        return $output;
    }

}
