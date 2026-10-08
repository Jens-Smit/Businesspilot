<?php

namespace Symfony\Config\Ai\AgentConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class PromptConfig 
{
    private $text;
    private $file;
    private $includeTools;
    private $enableTranslation;
    private $translationDomain;
    private $_usedProperties = [];

    /**
     * The system prompt text
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function text($value): static
    {
        $this->_usedProperties['text'] = true;
        $this->text = $value;

        return $this;
    }

    /**
     * Path to file containing the system prompt
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function file($value): static
    {
        $this->_usedProperties['file'] = true;
        $this->file = $value;

        return $this;
    }

    /**
     * Include tool definitions at the end of the system prompt
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function includeTools($value): static
    {
        $this->_usedProperties['includeTools'] = true;
        $this->includeTools = $value;

        return $this;
    }

    /**
     * Enable translation for the system prompt
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function enableTranslation($value): static
    {
        $this->_usedProperties['enableTranslation'] = true;
        $this->enableTranslation = $value;

        return $this;
    }

    /**
     * The translation domain for the system prompt
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function translationDomain($value): static
    {
        $this->_usedProperties['translationDomain'] = true;
        $this->translationDomain = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('text', $config)) {
            $this->_usedProperties['text'] = true;
            $this->text = $config['text'];
            unset($config['text']);
        }

        if (array_key_exists('file', $config)) {
            $this->_usedProperties['file'] = true;
            $this->file = $config['file'];
            unset($config['file']);
        }

        if (array_key_exists('include_tools', $config)) {
            $this->_usedProperties['includeTools'] = true;
            $this->includeTools = $config['include_tools'];
            unset($config['include_tools']);
        }

        if (array_key_exists('enable_translation', $config)) {
            $this->_usedProperties['enableTranslation'] = true;
            $this->enableTranslation = $config['enable_translation'];
            unset($config['enable_translation']);
        }

        if (array_key_exists('translation_domain', $config)) {
            $this->_usedProperties['translationDomain'] = true;
            $this->translationDomain = $config['translation_domain'];
            unset($config['translation_domain']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['text'])) {
            $output['text'] = $this->text;
        }
        if (isset($this->_usedProperties['file'])) {
            $output['file'] = $this->file;
        }
        if (isset($this->_usedProperties['includeTools'])) {
            $output['include_tools'] = $this->includeTools;
        }
        if (isset($this->_usedProperties['enableTranslation'])) {
            $output['enable_translation'] = $this->enableTranslation;
        }
        if (isset($this->_usedProperties['translationDomain'])) {
            $output['translation_domain'] = $this->translationDomain;
        }

        return $output;
    }

}
