<?php

namespace Symfony\Config\Ai\AgentConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SpeechConfig 
{
    private $enabled;
    private $textToSpeechPlatform;
    private $speechToTextPlatform;
    private $ttsModel;
    private $ttsOptions;
    private $sttModel;
    private $sttOptions;
    private $_usedProperties = [];

    /**
     * @default true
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
     * Service name of the TTS platform (e.g. ai.platform.elevenlabs).
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function textToSpeechPlatform($value): static
    {
        $this->_usedProperties['textToSpeechPlatform'] = true;
        $this->textToSpeechPlatform = $value;

        return $this;
    }

    /**
     * Service name of the STT platform (e.g. ai.platform.openai).
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function speechToTextPlatform($value): static
    {
        $this->_usedProperties['speechToTextPlatform'] = true;
        $this->speechToTextPlatform = $value;

        return $this;
    }

    /**
     * Text-to-speech model name
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function ttsModel($value): static
    {
        $this->_usedProperties['ttsModel'] = true;
        $this->ttsModel = $value;

        return $this;
    }

    /**
     * Provider-specific TTS options
     * @default array (
     * )
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function ttsOptions(mixed $value = array (
    )): static
    {
        $this->_usedProperties['ttsOptions'] = true;
        $this->ttsOptions = $value;

        return $this;
    }

    /**
     * Speech-to-text model name
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function sttModel($value): static
    {
        $this->_usedProperties['sttModel'] = true;
        $this->sttModel = $value;

        return $this;
    }

    /**
     * Provider-specific STT options
     * @default array (
     * )
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function sttOptions(mixed $value = array (
    )): static
    {
        $this->_usedProperties['sttOptions'] = true;
        $this->sttOptions = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('enabled', $config)) {
            $this->_usedProperties['enabled'] = true;
            $this->enabled = $config['enabled'];
            unset($config['enabled']);
        }

        if (array_key_exists('text_to_speech_platform', $config)) {
            $this->_usedProperties['textToSpeechPlatform'] = true;
            $this->textToSpeechPlatform = $config['text_to_speech_platform'];
            unset($config['text_to_speech_platform']);
        }

        if (array_key_exists('speech_to_text_platform', $config)) {
            $this->_usedProperties['speechToTextPlatform'] = true;
            $this->speechToTextPlatform = $config['speech_to_text_platform'];
            unset($config['speech_to_text_platform']);
        }

        if (array_key_exists('tts_model', $config)) {
            $this->_usedProperties['ttsModel'] = true;
            $this->ttsModel = $config['tts_model'];
            unset($config['tts_model']);
        }

        if (array_key_exists('tts_options', $config)) {
            $this->_usedProperties['ttsOptions'] = true;
            $this->ttsOptions = $config['tts_options'];
            unset($config['tts_options']);
        }

        if (array_key_exists('stt_model', $config)) {
            $this->_usedProperties['sttModel'] = true;
            $this->sttModel = $config['stt_model'];
            unset($config['stt_model']);
        }

        if (array_key_exists('stt_options', $config)) {
            $this->_usedProperties['sttOptions'] = true;
            $this->sttOptions = $config['stt_options'];
            unset($config['stt_options']);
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
        if (isset($this->_usedProperties['textToSpeechPlatform'])) {
            $output['text_to_speech_platform'] = $this->textToSpeechPlatform;
        }
        if (isset($this->_usedProperties['speechToTextPlatform'])) {
            $output['speech_to_text_platform'] = $this->speechToTextPlatform;
        }
        if (isset($this->_usedProperties['ttsModel'])) {
            $output['tts_model'] = $this->ttsModel;
        }
        if (isset($this->_usedProperties['ttsOptions'])) {
            $output['tts_options'] = $this->ttsOptions;
        }
        if (isset($this->_usedProperties['sttModel'])) {
            $output['stt_model'] = $this->sttModel;
        }
        if (isset($this->_usedProperties['sttOptions'])) {
            $output['stt_options'] = $this->sttOptions;
        }

        return $output;
    }

}
