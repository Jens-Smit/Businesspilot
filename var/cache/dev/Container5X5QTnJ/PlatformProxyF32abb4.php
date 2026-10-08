<?php

namespace Container5X5QTnJ;
include_once \dirname(__DIR__, 4).'/vendor/symfony/ai-platform/src/PlatformInterface.php';
include_once \dirname(__DIR__, 4).'/vendor/symfony/ai-platform/src/Platform.php';

class PlatformProxyF32abb4 implements \Symfony\AI\Platform\PlatformInterface, \Symfony\Component\VarExporter\LazyObjectInterface
{
    use \Symfony\Component\VarExporter\Internal\LazyDecoratorTrait;

    private const LAZY_OBJECT_PROPERTY_SCOPES = [];

    public function initializeLazyObject(): \Symfony\AI\Platform\PlatformInterface
    {
        return $this->lazyObjectState->realInstance;
    }

    public function invoke(\Symfony\AI\Platform\Model|string $model, array|object|string $input, array $options = []): \Symfony\AI\Platform\Result\DeferredResult
    {
        return $this->lazyObjectState->realInstance->invoke(...\func_get_args());
    }

    public function getModelCatalog(): \Symfony\AI\Platform\ModelCatalog\ModelCatalogInterface
    {
        return $this->lazyObjectState->realInstance->getModelCatalog(...\func_get_args());
    }
}

// Help opcache.preload discover always-needed symbols
class_exists(\Symfony\Component\VarExporter\Internal\Hydrator::class);
class_exists(\Symfony\Component\VarExporter\Internal\LazyObjectRegistry::class);

if (!\class_exists('PlatformProxyF32abb4', false)) {
    \class_alias(__NAMESPACE__.'\\PlatformProxyF32abb4', 'PlatformProxyF32abb4', false);
}
