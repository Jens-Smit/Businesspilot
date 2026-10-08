<?php

namespace Symfony\Config\Ai;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class MultiAgentConfig 
{
    private $orchestrator;
    private $handoffs;
    private $fallback;
    private $_usedProperties = [];

    /**
     * Service ID of the orchestrator agent
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function orchestrator($value): static
    {
        $this->_usedProperties['orchestrator'] = true;
        $this->orchestrator = $value;

        return $this;
    }

    /**
     * @return $this
     */
    public function handoffs(string $service, ParamConfigurator|array $value): static
    {
        $this->_usedProperties['handoffs'] = true;
        $this->handoffs[$service] = $value;

        return $this;
    }

    /**
     * Service ID of the fallback agent for unmatched requests
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function fallback($value): static
    {
        $this->_usedProperties['fallback'] = true;
        $this->fallback = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('orchestrator', $config)) {
            $this->_usedProperties['orchestrator'] = true;
            $this->orchestrator = $config['orchestrator'];
            unset($config['orchestrator']);
        }

        if (array_key_exists('handoffs', $config)) {
            $this->_usedProperties['handoffs'] = true;
            $this->handoffs = $config['handoffs'];
            unset($config['handoffs']);
        }

        if (array_key_exists('fallback', $config)) {
            $this->_usedProperties['fallback'] = true;
            $this->fallback = $config['fallback'];
            unset($config['fallback']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['orchestrator'])) {
            $output['orchestrator'] = $this->orchestrator;
        }
        if (isset($this->_usedProperties['handoffs'])) {
            $output['handoffs'] = $this->handoffs;
        }
        if (isset($this->_usedProperties['fallback'])) {
            $output['fallback'] = $this->fallback;
        }

        return $output;
    }

}
