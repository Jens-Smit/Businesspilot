<?php

namespace Symfony\Config;

require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'PlatformConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'ModelConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'AgentConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'MultiAgentConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'StoreConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'MessageStoreConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'ChatConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'VectorizerConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'IndexerConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Ai'.\DIRECTORY_SEPARATOR.'RetrieverConfig.php';

use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class AiConfig implements \Symfony\Component\Config\Builder\ConfigBuilderInterface
{
    private $platform;
    private $model;
    private $agent;
    private $multiAgent;
    private $store;
    private $messageStore;
    private $chat;
    private $vectorizer;
    private $indexer;
    private $retriever;
    private $_usedProperties = [];
    private $_hasDeprecatedCalls = false;

    /**
     * @deprecated since Symfony 7.4
     */
    public function platform(array $value = []): \Symfony\Config\Ai\PlatformConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (null === $this->platform) {
            $this->_usedProperties['platform'] = true;
            $this->platform = new \Symfony\Config\Ai\PlatformConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "platform()" has already been initialized. You cannot pass values the second time you call platform().');
        }

        return $this->platform;
    }

    /**
     * @deprecated since Symfony 7.4
     */
    public function model(string $platform, array $value = []): \Symfony\Config\Ai\ModelConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->model[$platform])) {
            $this->_usedProperties['model'] = true;
            $this->model[$platform] = new \Symfony\Config\Ai\ModelConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "model()" has already been initialized. You cannot pass values the second time you call model().');
        }

        return $this->model[$platform];
    }

    /**
     * @deprecated since Symfony 7.4
     */
    public function agent(string $name, array $value = []): \Symfony\Config\Ai\AgentConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->agent[$name])) {
            $this->_usedProperties['agent'] = true;
            $this->agent[$name] = new \Symfony\Config\Ai\AgentConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "agent()" has already been initialized. You cannot pass values the second time you call agent().');
        }

        return $this->agent[$name];
    }

    /**
     * Multi-agent orchestration configuration
     * @deprecated since Symfony 7.4
     */
    public function multiAgent(string $name, array $value = []): \Symfony\Config\Ai\MultiAgentConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->multiAgent[$name])) {
            $this->_usedProperties['multiAgent'] = true;
            $this->multiAgent[$name] = new \Symfony\Config\Ai\MultiAgentConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "multiAgent()" has already been initialized. You cannot pass values the second time you call multiAgent().');
        }

        return $this->multiAgent[$name];
    }

    /**
     * @deprecated since Symfony 7.4
     */
    public function store(array $value = []): \Symfony\Config\Ai\StoreConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (null === $this->store) {
            $this->_usedProperties['store'] = true;
            $this->store = new \Symfony\Config\Ai\StoreConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "store()" has already been initialized. You cannot pass values the second time you call store().');
        }

        return $this->store;
    }

    /**
     * @deprecated since Symfony 7.4
     */
    public function messageStore(array $value = []): \Symfony\Config\Ai\MessageStoreConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (null === $this->messageStore) {
            $this->_usedProperties['messageStore'] = true;
            $this->messageStore = new \Symfony\Config\Ai\MessageStoreConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "messageStore()" has already been initialized. You cannot pass values the second time you call messageStore().');
        }

        return $this->messageStore;
    }

    /**
     * @deprecated since Symfony 7.4
     */
    public function chat(string $name, array $value = []): \Symfony\Config\Ai\ChatConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->chat[$name])) {
            $this->_usedProperties['chat'] = true;
            $this->chat[$name] = new \Symfony\Config\Ai\ChatConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "chat()" has already been initialized. You cannot pass values the second time you call chat().');
        }

        return $this->chat[$name];
    }

    /**
     * Vectorizers for converting strings to Vector objects and transforming TextDocument arrays to VectorDocument arrays
     * @deprecated since Symfony 7.4
     */
    public function vectorizer(string $name, array $value = []): \Symfony\Config\Ai\VectorizerConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->vectorizer[$name])) {
            $this->_usedProperties['vectorizer'] = true;
            $this->vectorizer[$name] = new \Symfony\Config\Ai\VectorizerConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "vectorizer()" has already been initialized. You cannot pass values the second time you call vectorizer().');
        }

        return $this->vectorizer[$name];
    }

    /**
     * @deprecated since Symfony 7.4
     */
    public function indexer(string $name, array $value = []): \Symfony\Config\Ai\IndexerConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->indexer[$name])) {
            $this->_usedProperties['indexer'] = true;
            $this->indexer[$name] = new \Symfony\Config\Ai\IndexerConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "indexer()" has already been initialized. You cannot pass values the second time you call indexer().');
        }

        return $this->indexer[$name];
    }

    /**
     * Retrievers for fetching documents from a vector store based on a query
     * @deprecated since Symfony 7.4
     */
    public function retriever(string $name, array $value = []): \Symfony\Config\Ai\RetrieverConfig
    {
        $this->_hasDeprecatedCalls = true;
        if (!isset($this->retriever[$name])) {
            $this->_usedProperties['retriever'] = true;
            $this->retriever[$name] = new \Symfony\Config\Ai\RetrieverConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "retriever()" has already been initialized. You cannot pass values the second time you call retriever().');
        }

        return $this->retriever[$name];
    }

    public function getExtensionAlias(): string
    {
        return 'ai';
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('platform', $config)) {
            $this->_usedProperties['platform'] = true;
            $this->platform = new \Symfony\Config\Ai\PlatformConfig($config['platform']);
            unset($config['platform']);
        }

        if (array_key_exists('model', $config)) {
            $this->_usedProperties['model'] = true;
            $this->model = array_map(fn ($v) => new \Symfony\Config\Ai\ModelConfig($v), $config['model']);
            unset($config['model']);
        }

        if (array_key_exists('agent', $config)) {
            $this->_usedProperties['agent'] = true;
            $this->agent = array_map(fn ($v) => new \Symfony\Config\Ai\AgentConfig($v), $config['agent']);
            unset($config['agent']);
        }

        if (array_key_exists('multi_agent', $config)) {
            $this->_usedProperties['multiAgent'] = true;
            $this->multiAgent = array_map(fn ($v) => new \Symfony\Config\Ai\MultiAgentConfig($v), $config['multi_agent']);
            unset($config['multi_agent']);
        }

        if (array_key_exists('store', $config)) {
            $this->_usedProperties['store'] = true;
            $this->store = new \Symfony\Config\Ai\StoreConfig($config['store']);
            unset($config['store']);
        }

        if (array_key_exists('message_store', $config)) {
            $this->_usedProperties['messageStore'] = true;
            $this->messageStore = new \Symfony\Config\Ai\MessageStoreConfig($config['message_store']);
            unset($config['message_store']);
        }

        if (array_key_exists('chat', $config)) {
            $this->_usedProperties['chat'] = true;
            $this->chat = array_map(fn ($v) => new \Symfony\Config\Ai\ChatConfig($v), $config['chat']);
            unset($config['chat']);
        }

        if (array_key_exists('vectorizer', $config)) {
            $this->_usedProperties['vectorizer'] = true;
            $this->vectorizer = array_map(fn ($v) => new \Symfony\Config\Ai\VectorizerConfig($v), $config['vectorizer']);
            unset($config['vectorizer']);
        }

        if (array_key_exists('indexer', $config)) {
            $this->_usedProperties['indexer'] = true;
            $this->indexer = array_map(fn ($v) => new \Symfony\Config\Ai\IndexerConfig($v), $config['indexer']);
            unset($config['indexer']);
        }

        if (array_key_exists('retriever', $config)) {
            $this->_usedProperties['retriever'] = true;
            $this->retriever = array_map(fn ($v) => new \Symfony\Config\Ai\RetrieverConfig($v), $config['retriever']);
            unset($config['retriever']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['platform'])) {
            $output['platform'] = $this->platform->toArray();
        }
        if (isset($this->_usedProperties['model'])) {
            $output['model'] = array_map(fn ($v) => $v->toArray(), $this->model);
        }
        if (isset($this->_usedProperties['agent'])) {
            $output['agent'] = array_map(fn ($v) => $v->toArray(), $this->agent);
        }
        if (isset($this->_usedProperties['multiAgent'])) {
            $output['multi_agent'] = array_map(fn ($v) => $v->toArray(), $this->multiAgent);
        }
        if (isset($this->_usedProperties['store'])) {
            $output['store'] = $this->store->toArray();
        }
        if (isset($this->_usedProperties['messageStore'])) {
            $output['message_store'] = $this->messageStore->toArray();
        }
        if (isset($this->_usedProperties['chat'])) {
            $output['chat'] = array_map(fn ($v) => $v->toArray(), $this->chat);
        }
        if (isset($this->_usedProperties['vectorizer'])) {
            $output['vectorizer'] = array_map(fn ($v) => $v->toArray(), $this->vectorizer);
        }
        if (isset($this->_usedProperties['indexer'])) {
            $output['indexer'] = array_map(fn ($v) => $v->toArray(), $this->indexer);
        }
        if (isset($this->_usedProperties['retriever'])) {
            $output['retriever'] = array_map(fn ($v) => $v->toArray(), $this->retriever);
        }
        if ($this->_hasDeprecatedCalls) {
            trigger_deprecation('symfony/config', '7.4', 'Calling any fluent method on "%s" is deprecated; pass the configuration to the constructor instead.', $this::class);
        }

        return $output;
    }

}
