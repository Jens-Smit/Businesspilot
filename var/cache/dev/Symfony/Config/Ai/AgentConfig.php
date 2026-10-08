<?php

namespace Symfony\Config\Ai;

require_once __DIR__.\DIRECTORY_SEPARATOR.'AgentConfig'.\DIRECTORY_SEPARATOR.'PromptConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'AgentConfig'.\DIRECTORY_SEPARATOR.'ToolsConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'AgentConfig'.\DIRECTORY_SEPARATOR.'SpeechConfig.php';

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class AgentConfig 
{
    private $platform;
    private $model;
    private $memory;
    private $prompt;
    private $tools;
    private $excludeToolMessages;
    private $includeSources;
    private $maxToolCalls;
    private $faultTolerantToolbox;
    private $speech;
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

    /**
     * Memory configuration: string for static memory, or array with "service" key for service reference
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function memory(mixed $value = NULL): static
    {
        $this->_usedProperties['memory'] = true;
        $this->memory = $value;

        return $this;
    }

    /**
     * @template TValue of string|array
     * @param TValue $value
     * The system prompt configuration
     * @return \Symfony\Config\Ai\AgentConfig\PromptConfig|$this
     * @psalm-return (TValue is array ? \Symfony\Config\Ai\AgentConfig\PromptConfig : static)
     */
    public function prompt(string|array $value = []): \Symfony\Config\Ai\AgentConfig\PromptConfig|static
    {
        if (!\is_array($value)) {
            $this->_usedProperties['prompt'] = true;
            $this->prompt = $value;

            return $this;
        }

        if (!$this->prompt instanceof \Symfony\Config\Ai\AgentConfig\PromptConfig) {
            $this->_usedProperties['prompt'] = true;
            $this->prompt = new \Symfony\Config\Ai\AgentConfig\PromptConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "prompt()" has already been initialized. You cannot pass values the second time you call prompt().');
        }

        return $this->prompt;
    }

    /**
     * @template TValue of array|bool
     * @param TValue $value
     * Tools are opt-in: set to true to inject all services tagged with "ai.tool", or configure an explicit list of tools. When the option is omitted (or set to null or false), no tools are registered.
     * @default {"enabled":false,"execution_strategy":null,"services":[]}
     * @return \Symfony\Config\Ai\AgentConfig\ToolsConfig|$this
     * @psalm-return (TValue is array ? \Symfony\Config\Ai\AgentConfig\ToolsConfig : static)
     */
    public function tools(array|bool $value = []): \Symfony\Config\Ai\AgentConfig\ToolsConfig|static
    {
        if (!\is_array($value)) {
            $this->_usedProperties['tools'] = true;
            $this->tools = $value;

            return $this;
        }

        if (!$this->tools instanceof \Symfony\Config\Ai\AgentConfig\ToolsConfig) {
            $this->_usedProperties['tools'] = true;
            $this->tools = new \Symfony\Config\Ai\AgentConfig\ToolsConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "tools()" has already been initialized. You cannot pass values the second time you call tools().');
        }

        return $this->tools;
    }

    /**
     * Exclude tool messages from the conversation history
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function excludeToolMessages($value): static
    {
        $this->_usedProperties['excludeToolMessages'] = true;
        $this->excludeToolMessages = $value;

        return $this;
    }

    /**
     * Include sources exposed by tools as part of the tool result metadata
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function includeSources($value): static
    {
        $this->_usedProperties['includeSources'] = true;
        $this->includeSources = $value;

        return $this;
    }

    /**
     * Maximum number of tool calls per agent call, null to disable
     * @default 50
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function maxToolCalls($value): static
    {
        $this->_usedProperties['maxToolCalls'] = true;
        $this->maxToolCalls = $value;

        return $this;
    }

    /**
     * Continue the agent run even if a tool call fails
     * @default true
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function faultTolerantToolbox($value): static
    {
        $this->_usedProperties['faultTolerantToolbox'] = true;
        $this->faultTolerantToolbox = $value;

        return $this;
    }

    /**
     * @template TValue of array|bool
     * @param TValue $value
     * Speech (TTS/STT) decorator configuration
     * @return \Symfony\Config\Ai\AgentConfig\SpeechConfig|$this
     * @psalm-return (TValue is array ? \Symfony\Config\Ai\AgentConfig\SpeechConfig : static)
     */
    public function speech(array|bool $value = []): \Symfony\Config\Ai\AgentConfig\SpeechConfig|static
    {
        if (!\is_array($value)) {
            $this->_usedProperties['speech'] = true;
            $this->speech = $value;

            return $this;
        }

        if (!$this->speech instanceof \Symfony\Config\Ai\AgentConfig\SpeechConfig) {
            $this->_usedProperties['speech'] = true;
            $this->speech = new \Symfony\Config\Ai\AgentConfig\SpeechConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "speech()" has already been initialized. You cannot pass values the second time you call speech().');
        }

        return $this->speech;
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

        if (array_key_exists('memory', $config)) {
            $this->_usedProperties['memory'] = true;
            $this->memory = $config['memory'];
            unset($config['memory']);
        }

        if (array_key_exists('prompt', $config)) {
            $this->_usedProperties['prompt'] = true;
            $this->prompt = \is_array($config['prompt']) ? new \Symfony\Config\Ai\AgentConfig\PromptConfig($config['prompt']) : $config['prompt'];
            unset($config['prompt']);
        }

        if (array_key_exists('tools', $config)) {
            $this->_usedProperties['tools'] = true;
            $this->tools = \is_array($config['tools']) ? new \Symfony\Config\Ai\AgentConfig\ToolsConfig($config['tools']) : $config['tools'];
            unset($config['tools']);
        }

        if (array_key_exists('exclude_tool_messages', $config)) {
            $this->_usedProperties['excludeToolMessages'] = true;
            $this->excludeToolMessages = $config['exclude_tool_messages'];
            unset($config['exclude_tool_messages']);
        }

        if (array_key_exists('include_sources', $config)) {
            $this->_usedProperties['includeSources'] = true;
            $this->includeSources = $config['include_sources'];
            unset($config['include_sources']);
        }

        if (array_key_exists('max_tool_calls', $config)) {
            $this->_usedProperties['maxToolCalls'] = true;
            $this->maxToolCalls = $config['max_tool_calls'];
            unset($config['max_tool_calls']);
        }

        if (array_key_exists('fault_tolerant_toolbox', $config)) {
            $this->_usedProperties['faultTolerantToolbox'] = true;
            $this->faultTolerantToolbox = $config['fault_tolerant_toolbox'];
            unset($config['fault_tolerant_toolbox']);
        }

        if (array_key_exists('speech', $config)) {
            $this->_usedProperties['speech'] = true;
            $this->speech = \is_array($config['speech']) ? new \Symfony\Config\Ai\AgentConfig\SpeechConfig($config['speech']) : $config['speech'];
            unset($config['speech']);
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
        if (isset($this->_usedProperties['memory'])) {
            $output['memory'] = $this->memory;
        }
        if (isset($this->_usedProperties['prompt'])) {
            $output['prompt'] = $this->prompt instanceof \Symfony\Config\Ai\AgentConfig\PromptConfig ? $this->prompt->toArray() : $this->prompt;
        }
        if (isset($this->_usedProperties['tools'])) {
            $output['tools'] = $this->tools instanceof \Symfony\Config\Ai\AgentConfig\ToolsConfig ? $this->tools->toArray() : $this->tools;
        }
        if (isset($this->_usedProperties['excludeToolMessages'])) {
            $output['exclude_tool_messages'] = $this->excludeToolMessages;
        }
        if (isset($this->_usedProperties['includeSources'])) {
            $output['include_sources'] = $this->includeSources;
        }
        if (isset($this->_usedProperties['maxToolCalls'])) {
            $output['max_tool_calls'] = $this->maxToolCalls;
        }
        if (isset($this->_usedProperties['faultTolerantToolbox'])) {
            $output['fault_tolerant_toolbox'] = $this->faultTolerantToolbox;
        }
        if (isset($this->_usedProperties['speech'])) {
            $output['speech'] = $this->speech instanceof \Symfony\Config\Ai\AgentConfig\SpeechConfig ? $this->speech->toArray() : $this->speech;
        }

        return $output;
    }

}
