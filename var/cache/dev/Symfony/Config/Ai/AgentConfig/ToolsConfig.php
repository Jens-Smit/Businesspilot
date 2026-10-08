<?php

namespace Symfony\Config\Ai\AgentConfig;

require_once __DIR__.\DIRECTORY_SEPARATOR.'Tools'.\DIRECTORY_SEPARATOR.'ServicesConfig.php';

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class ToolsConfig 
{
    private $enabled;
    private $executionStrategy;
    private $services;
    private $_usedProperties = [];

    /**
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function enabled($value): static
    {
        $this->_usedProperties['enabled'] = true;
        $this->enabled = $value;

        return $this;
    }

    /**
     * The tool execution strategy. Built-in options are "sequential" (default) and "fiber". A custom service ID implementing ToolExecutorInterface can also be provided.
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function executionStrategy($value): static
    {
        $this->_usedProperties['executionStrategy'] = true;
        $this->executionStrategy = $value;

        return $this;
    }

    public function services(array $value = []): \Symfony\Config\Ai\AgentConfig\Tools\ServicesConfig
    {
        $this->_usedProperties['services'] = true;

        return $this->services[] = new \Symfony\Config\Ai\AgentConfig\Tools\ServicesConfig($value);
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('enabled', $config)) {
            $this->_usedProperties['enabled'] = true;
            $this->enabled = $config['enabled'];
            unset($config['enabled']);
        }

        if (array_key_exists('execution_strategy', $config)) {
            $this->_usedProperties['executionStrategy'] = true;
            $this->executionStrategy = $config['execution_strategy'];
            unset($config['execution_strategy']);
        }

        if (array_key_exists('services', $config)) {
            $this->_usedProperties['services'] = true;
            $this->services = array_map(fn ($v) => \is_array($v) ? new \Symfony\Config\Ai\AgentConfig\Tools\ServicesConfig($v) : $v, $config['services']);
            unset($config['services']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['enabled'])) {
            $output['enabled'] = $this->enabled;
        }
        if (isset($this->_usedProperties['executionStrategy'])) {
            $output['execution_strategy'] = $this->executionStrategy;
        }
        if (isset($this->_usedProperties['services'])) {
            $output['services'] = array_map(fn ($v) => $v instanceof \Symfony\Config\Ai\AgentConfig\Tools\ServicesConfig ? $v->toArray() : $v, $this->services);
        }

        return $output;
    }

}
