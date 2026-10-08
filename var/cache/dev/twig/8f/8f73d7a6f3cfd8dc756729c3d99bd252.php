<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @Ai/data_collector.html.twig */
class __TwigTemplate_715977c9356be473fee7ed06d43de8a3 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->blocks = [
            'toolbar' => [$this, 'block_toolbar'],
            'menu' => [$this, 'block_menu'],
            'panel' => [$this, 'block_panel'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Ai/data_collector.html.twig"));

        $this->parent = $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_toolbar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "toolbar"));

        // line 4
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 4, $this->source); })()), "platformCalls", [], "any", false, false, false, 4)) > 0)) {
            // line 5
            yield "        ";
            $context["icon"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 6
                yield "            ";
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@Ai/icon.svg");
                yield "
            <span class=\"sf-toolbar-value\">";
                // line 7
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 7, $this->source); })()), "platformCalls", [], "any", false, false, false, 7)), "html", null, true);
                yield "</span>
            <span class=\"sf-toolbar-info-piece-additional-detail\">
                <span class=\"sf-toolbar-label\">calls</span>
            </span>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 12
            yield "
        ";
            // line 13
            $context["text"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 14
                yield "            <div class=\"sf-toolbar-info-piece\">
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Configured Platforms</b>
                    <span class=\"sf-toolbar-status\">1</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Platform Calls</b>
                    <span class=\"sf-toolbar-status\">";
                // line 21
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 21, $this->source); })()), "platformCalls", [], "any", false, false, false, 21)), "html", null, true);
                yield "</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Registered Tools</b>
                    <span class=\"sf-toolbar-status\">";
                // line 25
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 25, $this->source); })()), "tools", [], "any", false, false, false, 25)), "html", null, true);
                yield "</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Messages stored</b>
                    <span class=\"sf-toolbar-status\">";
                // line 29
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 29, $this->source); })()), "messages", [], "any", false, false, false, 29)), "html", null, true);
                yield "</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Tool Calls</b>
                    <span class=\"sf-toolbar-status\">";
                // line 33
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 33, $this->source); })()), "toolCalls", [], "any", false, false, false, 33)), "html", null, true);
                yield "</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Chats sent</b>
                    <span class=\"sf-toolbar-status\">";
                // line 37
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 37, $this->source); })()), "chats", [], "any", false, false, false, 37)), "html", null, true);
                yield "</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Stores used</b>
                    <span class=\"sf-toolbar-status\">";
                // line 41
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 41, $this->source); })()), "stores", [], "any", false, false, false, 41)), "html", null, true);
                yield "</span>
                </div>
            </div>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 45
            yield "
        ";
            // line 46
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@WebProfiler/Profiler/toolbar_item.html.twig", ["link" => true]);
            yield "
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 50
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "menu"));

        // line 51
        yield "    <span class=\"label\">
        <span class=\"icon\">";
        // line 52
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@Ai/icon.svg");
        yield "</span>
        <strong>Symfony AI</strong>
        <span class=\"count\">";
        // line 54
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 54, $this->source); })()), "platformCalls", [], "any", false, false, false, 54)), "html", null, true);
        yield "</span>
    </span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 74
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_panel(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "panel"));

        // line 75
        yield "    <h2>Symfony AI</h2>
    <section class=\"metrics\">
        <div class=\"metric-group\">
            <div class=\"metric\">
                <span class=\"value\">1</span>
                <span class=\"label\">Platforms</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
        // line 83
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 83, $this->source); })()), "platformCalls", [], "any", false, false, false, 83)), "html", null, true);
        yield "</span>
                <span class=\"label\">Platform Calls</span>
            </div>
        </div>
        <div class=\"metric-divider\"></div>
        <div class=\"metric-group\">
            <div class=\"metric\">
                <span class=\"value\">";
        // line 90
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 90, $this->source); })()), "tools", [], "any", false, false, false, 90)), "html", null, true);
        yield "</span>
                <span class=\"label\">Tools</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
        // line 94
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 94, $this->source); })()), "toolCalls", [], "any", false, false, false, 94)), "html", null, true);
        yield "</span>
                <span class=\"label\">Tool Calls</span>
            </div>
        </div>
    </section>
    <h3>Platform Calls</h3>
    ";
        // line 100
        if ((($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 100, $this->source); })()), "platformCalls", [], "any", false, false, false, 100))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 101
            yield "        <div class=\"sf-tabs\">
            <div class=\"tab ";
            // line 102
            yield (string) (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 102, $this->source); })()), "platformCalls", [], "any", false, false, false, 102)) == 0)) ? ("disabled") : (""));
            yield "\">
                <h3 class=\"tab-title\">Platform Calls <span class=\"badge\">";
            // line 103
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 103, $this->source); })()), "platformCalls", [], "any", false, false, false, 103)), "html", null, true);
            yield "</span></h3>
                <div class=\"tab-content\">
                    ";
            // line 105
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 105, $this->source); })()), "platformCalls", [], "any", false, false, false, 105));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["call"]) {
                // line 106
                yield "                        <table class=\"table\">
                            <thead>
                                <tr>
                                    <th colspan=\"2\">Call ";
                // line 109
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 109), "html", null, true);
                yield "</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>Model</th>
                                    <td><strong>";
                // line 115
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["call"], "model", [], "any", false, false, false, 115), "html", null, true);
                yield "</strong></td>
                                </tr>
                                <tr>
                                    <th>Input</th>
                                    <td>
                                        ";
                // line 120
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "input", [], "any", false, true, false, 120), "messages", [], "any", true, true, false, 120)) {
                    // line 121
                    yield "                                            <ol>
                                                ";
                    // line 122
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "input", [], "any", false, false, false, 122), "messages", [], "any", false, false, false, 122));
                    foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                        // line 123
                        yield "                                                    <li>
                                                        <strong>";
                        // line 124
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::titleCase($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "role", [], "any", false, false, false, 124), "value", [], "any", false, false, false, 124)), "html", null, true);
                        yield ":</strong>
                                                        ";
                        // line 125
                        if (("assistant" == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "role", [], "any", false, false, false, 125), "value", [], "any", false, false, false, 125))) {
                            // line 126
                            yield "                                                            ";
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 126));
                            foreach ($context['_seq'] as $context["_key"] => $context["part"]) {
                                // line 127
                                yield "                                                                ";
                                if (CoreExtension::getAttribute($this->env, $this->source, $context["part"], "text", [], "any", true, true, false, 127)) {
                                    // line 128
                                    yield "                                                                    ";
                                    yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["part"], "text", [], "any", false, false, false, 128), "html", null, true));
                                    yield "
                                                                ";
                                } elseif (CoreExtension::getAttribute($this->env, $this->source,                                 // line 129
$context["part"], "code", [], "any", true, true, false, 129)) {
                                    // line 130
                                    yield "                                                                    <pre><code>";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["part"], "code", [], "any", false, false, false, 130), "html", null, true);
                                    yield "</code></pre>
                                                                ";
                                } elseif (CoreExtension::getAttribute($this->env, $this->source,                                 // line 131
$context["part"], "output", [], "any", true, true, false, 131)) {
                                    // line 132
                                    yield "                                                                    <pre>";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["part"], "output", [], "any", false, false, false, 132), "html", null, true);
                                    yield "</pre>
                                                                ";
                                } elseif (CoreExtension::getAttribute($this->env, $this->source,                                 // line 133
$context["part"], "arguments", [], "any", true, true, false, 133)) {
                                    // line 134
                                    yield "                                                                    <strong>";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["part"], "name", [], "any", false, false, false, 134), "html", null, true);
                                    yield "(";
                                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::map($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->getChecker()->isSandboxed($this->source), CoreExtension::getAttribute($this->env, $this->source, $context["part"], "arguments", [], "any", false, false, false, 134), function ($__value__, $__key__) use ($context, $macros) { $context["value"] = $__value__; $context["key"] = $__key__; return (((isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 134, $this->source); })()) . ": ") . json_encode((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 134, $this->source); })()))); }), ", "), "html", null, true);
                                    yield ")</strong>
                                                                    <i>(ID: ";
                                    // line 135
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["part"], "id", [], "any", false, false, false, 135), "html", null, true);
                                    yield ")</i>
                                                                ";
                                } elseif (CoreExtension::getAttribute($this->env, $this->source,                                 // line 136
$context["part"], "content", [], "any", true, true, false, 136)) {
                                    // line 137
                                    yield "                                                                    <details><summary><i>Thinking</i></summary>";
                                    yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["part"], "content", [], "any", false, false, false, 137), "html", null, true));
                                    yield "</details>
                                                                ";
                                }
                                // line 139
                                yield "                                                            ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['part'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent);
                            $context += $_parent;
                            // line 140
                            yield "                                                        ";
                        } elseif (("tool" == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "role", [], "any", false, false, false, 140), "value", [], "any", false, false, false, 140))) {
                            // line 141
                            yield "                                                            <i>Result of tool call with ID ";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "toolCall", [], "any", false, false, false, 141), "id", [], "any", false, false, false, 141), "html", null, true);
                            yield "</i><br />
                                                            ";
                            // line 142
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 142));
                            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                                // line 143
                                yield "                                                                ";
                                if (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "text", [], "any", true, true, false, 143)) {
                                    // line 144
                                    yield "                                                                    ";
                                    yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "text", [], "any", false, false, false, 144), "html", null, true));
                                    yield "
                                                                ";
                                } else {
                                    // line 146
                                    yield "                                                                    ";
                                    yield (string) $this->escaper->escape($context["item"], "html", null, true);
                                    yield "
                                                                ";
                                }
                                // line 148
                                yield "                                                            ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent);
                            $context += $_parent;
                            // line 149
                            yield "                                                        ";
                        } elseif (("user" == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "role", [], "any", false, false, false, 149), "value", [], "any", false, false, false, 149))) {
                            // line 150
                            yield "                                                            ";
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 150));
                            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                                // line 151
                                yield "                                                                ";
                                if (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "text", [], "any", true, true, false, 151)) {
                                    // line 152
                                    yield "                                                                    ";
                                    yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "text", [], "any", false, false, false, 152), "html", null, true));
                                    yield "
                                                                ";
                                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                                 // line 153
$context["item"], "format", [], "any", true, true, false, 153) && (is_string($_v0 = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "format", [], "any", false, false, false, 153)) && is_string($_v1 = "image/") && str_starts_with($_v0, $_v1)))) {
                                    // line 154
                                    yield "                                                                    <img src=\"";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "asDataUrl", [], "any", false, false, false, 154), "html", null, true);
                                    yield "\" style=\"max-width: 100%;\"/>
                                                                ";
                                } elseif (CoreExtension::getAttribute($this->env, $this->source,                                 // line 155
$context["item"], "asDataUrl", [], "any", true, true, false, 155)) {
                                    // line 156
                                    yield "                                                                    <a href=\"";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "asDataUrl", [], "any", false, false, false, 156), "html", null, true);
                                    yield "\" download=\"";
                                    yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "filename", [], "any", true, true, false, 156) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["item"], "filename", [], "any", false, false, false, 156)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "filename", [], "any", false, false, false, 156), "html", null, true)) : ("View File"));
                                    yield "\">";
                                    yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "filename", [], "any", true, true, false, 156) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["item"], "filename", [], "any", false, false, false, 156)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "filename", [], "any", false, false, false, 156), "html", null, true)) : ("View File"));
                                    yield "</a>
                                                                ";
                                } elseif (CoreExtension::getAttribute($this->env, $this->source,                                 // line 157
$context["item"], "url", [], "any", true, true, false, 157)) {
                                    // line 158
                                    yield "                                                                    <a href=\"";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, false, 158), "html", null, true);
                                    yield "\" target=\"_blank\" rel=\"noopener\">";
                                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, false, 158), "html", null, true);
                                    yield "</a>
                                                                ";
                                }
                                // line 160
                                yield "                                                            ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent);
                            $context += $_parent;
                            // line 161
                            yield "                                                        ";
                        } elseif (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, true, false, 161), "template", [], "any", true, true, false, 161)) {
                            // line 162
                            yield "                                                            ";
                            yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 162), "template", [], "any", false, false, false, 162), "html", null, true));
                            yield "
                                                            <small><i>(template type: ";
                            // line 163
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 163), "type", [], "any", false, false, false, 163), "html", null, true);
                            yield ")</i></small>
                                                        ";
                        } else {
                            // line 165
                            yield "                                                            ";
                            yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 165), "html", null, true));
                            yield "
                                                        ";
                        }
                        // line 167
                        yield "                                                    </li>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 169
                    yield "                                            </ol>
                                        ";
                } else {
                    // line 171
                    yield "                                            ";
                    yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[CoreExtension::getAttribute($this->env, $this->source, $context["call"], "input", [], "any", false, false, false, 171)]);
                    yield "
                                        ";
                }
                // line 173
                yield "                                    </td>
                                </tr>
                                <tr>
                                    <th>Options</th>
                                    <td>
                                        <ul>
                                            ";
                // line 179
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["call"], "options", [], "any", false, false, false, 179));
                foreach ($context['_seq'] as $context["key"] => $context["value"]) {
                    // line 180
                    yield "                                                ";
                    if (($context["key"] == "tools")) {
                        // line 181
                        yield "                                                    <li>";
                        yield (string) $this->escaper->escape($context["key"], "html", null, true);
                        yield ":
                                                        <ul>
                                                            ";
                        // line 183
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable($context["value"]);
                        foreach ($context['_seq'] as $context["_key"] => $context["tool"]) {
                            // line 184
                            yield "                                                                <li>
                                                                    <strong>";
                            // line 185
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "name", [], "any", false, false, false, 185), "html", null, true);
                            yield "</strong>
                                                                    ";
                            // line 186
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "parameters", [], "any", false, false, false, 186)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 187
                                yield "                                                                        <button class=\"btn btn-sm hidden\" data-clipboard-text=\"";
                                yield (string) $this->escaper->escape(json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "parameters", [], "any", false, false, false, 187)), "html_attr");
                                yield "\">Copy JSON Schema</button>
                                                                        ";
                                // line 188
                                yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "parameters", [], "any", false, false, false, 188)]);
                                yield "
                                                                    ";
                            }
                            // line 190
                            yield "                                                                </li>
                                                            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['tool'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                        // line 192
                        yield "                                                        </ul>
                                                    </li>
                                                ";
                    } else {
                        // line 195
                        yield "                                                    <li>";
                        yield (string) $this->escaper->escape($context["key"], "html", null, true);
                        yield ": ";
                        yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[$context["value"]]);
                        yield "</li>
                                                ";
                    }
                    // line 197
                    yield "                                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['key'], $context['value'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 198
                yield "                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Result</th>
                                    <td>
                                        ";
                // line 204
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result_type", [], "any", false, false, false, 204) == "tool_calls")) {
                    // line 205
                    yield "                                            ";
                    yield (string) $this->getMacroNamespace()->call("tool_calls", [CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, false, false, 205)], $context, 205, $this->source);
                    yield "
                                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 206
$context["call"], "result_type", [], "any", false, false, false, 206) == "vectors")) {
                    // line 207
                    yield "                                            <ol>
                                                ";
                    // line 208
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, false, false, 208));
                    foreach ($context['_seq'] as $context["_key"] => $context["vector"]) {
                        // line 209
                        yield "                                                    <li>Vector with <strong>";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["vector"], "dimensions", [], "any", false, false, false, 209), "html", null, true);
                        yield "</strong> dimensions</li>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['vector'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 211
                    yield "                                            </ol>
                                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 212
$context["call"], "result_type", [], "any", false, false, false, 212) == "job")) {
                    // line 213
                    yield "                                            <strong>Asynchronous job</strong> started at provider
                                            <code>";
                    // line 214
                    yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, true, false, 214), "provider", [], "any", true, true, false, 214) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, false, false, 214), "provider", [], "any", false, false, false, 214)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, false, false, 214), "provider", [], "any", false, false, false, 214), "html", null, true)) : ("unknown"));
                    yield "</code>, id
                                            <code>";
                    // line 215
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, false, false, 215), "id", [], "any", false, false, false, 215), "html", null, true);
                    yield "</code> &mdash; no result yet.
                                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 216
$context["call"], "result_type", [], "any", false, false, false, 216) == "error")) {
                    // line 217
                    yield "                                            <strong class=\"status-error\">Failed:</strong>
                                            <code>";
                    // line 218
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "error", [], "any", false, false, false, 218), "class", [], "any", false, false, false, 218), "html", null, true);
                    yield "</code>: ";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "error", [], "any", false, false, false, 218), "message", [], "any", false, false, false, 218), "html", null, true);
                    yield "
                                        ";
                } else {
                    // line 220
                    yield "                                            ";
                    yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[CoreExtension::getAttribute($this->env, $this->source, $context["call"], "result", [], "any", false, false, false, 220)]);
                    yield "
                                        ";
                }
                // line 222
                yield "                                        ";
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["call"], "metadata", [], "any", false, false, false, 222)) > 0)) {
                    // line 223
                    yield "                                            <br />
                                            <strong>Metadata</strong>
                                            <ul>
                                                ";
                    // line 226
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["call"], "metadata", [], "any", false, false, false, 226), "all", [], "any", false, false, false, 226));
                    foreach ($context['_seq'] as $context["key"] => $context["value"]) {
                        // line 227
                        yield "                                                    <li>";
                        yield (string) $this->escaper->escape($context["key"], "html", null, true);
                        yield ":<br />";
                        yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[$context["value"]]);
                        yield "</li>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['key'], $context['value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 229
                    yield "                                            </ul>
                                        ";
                }
                // line 231
                yield "                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['call'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 236
            yield "                </div>
            </div>
        </div>
    ";
        } else {
            // line 240
            yield "        <div class=\"empty\">
            <p>No platform calls were made.</p>
        </div>
    ";
        }
        // line 244
        yield "
    <h3>Tools</h3>
    ";
        // line 246
        if ((($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 246, $this->source); })()), "tools", [], "any", false, false, false, 246))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 247
            yield "        <table class=\"table\">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Class & Method</th>
                    <th>Parameters</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 257
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 257, $this->source); })()), "tools", [], "any", false, false, false, 257));
            foreach ($context['_seq'] as $context["_key"] => $context["tool"]) {
                // line 258
                yield "                    <tr>
                        <th>";
                // line 259
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "name", [], "any", false, false, false, 259), "html", null, true);
                yield "</th>
                        <td>";
                // line 260
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "description", [], "any", false, false, false, 260), "html", null, true);
                yield "</td>
                        <td>";
                // line 261
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "reference", [], "any", false, false, false, 261), "class", [], "any", false, false, false, 261), "html", null, true);
                yield "::";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "reference", [], "any", false, false, false, 261), "method", [], "any", false, false, false, 261), "html", null, true);
                yield "</td>
                        <td>
                            ";
                // line 263
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "parameters", [], "any", false, false, false, 263)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 264
                    yield "                                <ul>
                                    ";
                    // line 265
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["tool"], "parameters", [], "any", false, false, false, 265), "properties", [], "any", false, false, false, 265));
                    foreach ($context['_seq'] as $context["name"] => $context["parameter"]) {
                        // line 266
                        yield "                                        ";
                        $context["parameterType"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                            // line 267
                            if (CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "type", [], "any", true, true, false, 267)) {
                                // line 268
                                yield (string) ((is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "type", [], "any", false, false, false, 268))) ? ($this->escaper->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "type", [], "any", false, false, false, 268), ", "), "html", null, true)) : ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "type", [], "any", false, false, false, 268), "html", null, true)));
                            } elseif (CoreExtension::getAttribute($this->env, $this->source,                             // line 269
$context["parameter"], "anyOf", [], "any", true, true, false, 269)) {
                                // line 270
                                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::map($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->getChecker()->isSandboxed($this->source), CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "anyOf", [], "any", false, false, false, 270), function ($__p__) use ($context, $macros) { $context["p"] = $__p__; return CoreExtension::getAttribute($this->env, $this->source, (isset($context["p"]) || array_key_exists("p", $context) ? $context["p"] : (function () { throw new RuntimeError('Variable "p" does not exist.', 270, $this->source); })()), "type", [], "any", false, false, false, 270); }), ", "), "html", null, true);
                            }
                            return; yield;
                        })())) ? '' : new Markup($tmp, $this->env->getCharset());
                        // line 273
                        yield "                                        <li>
                                            <strong>";
                        // line 274
                        yield (string) $this->escaper->escape($context["name"], "html", null, true);
                        yield " (";
                        yield (string) $this->escaper->escape((isset($context["parameterType"]) || array_key_exists("parameterType", $context) ? $context["parameterType"] : (function () { throw new RuntimeError('Variable "parameterType" does not exist.', 274, $this->source); })()), "html", null, true);
                        yield ")</strong><br />
                                            <i>";
                        // line 275
                        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "description", [], "any", true, true, false, 275)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["parameter"], "description", [], "any", false, false, false, 275))) : ("")), "html", null, true);
                        yield "</i>
                                        </li>
                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['name'], $context['parameter'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 278
                    yield "                                </ul>
                            ";
                } else {
                    // line 280
                    yield "                                <i>none</i>
                            ";
                }
                // line 282
                yield "                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['tool'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 285
            yield "            </tbody>
        </table>
    ";
        } else {
            // line 288
            yield "        <div class=\"empty\">
            <p>No tools were registered.</p>
        </div>
    ";
        }
        // line 292
        yield "
    <h3>Tool Calls</h3>
    ";
        // line 294
        if ((($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 294, $this->source); })()), "toolCalls", [], "any", false, false, false, 294))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 295
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 295, $this->source); })()), "toolCalls", [], "any", false, false, false, 295));
            foreach ($context['_seq'] as $context["_key"] => $context["toolResult"]) {
                // line 296
                yield "            <table class=\"table\">
                <thead>
                    <tr>
                        <th colspan=\"2\">";
                // line 299
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["toolResult"], "toolCall", [], "any", false, false, false, 299), "name", [], "any", false, false, false, 299), "html", null, true);
                yield "</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>ID</th>
                        <td>";
                // line 305
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["toolResult"], "toolCall", [], "any", false, false, false, 305), "id", [], "any", false, false, false, 305), "html", null, true);
                yield "</td>
                    </tr>
                    <tr>
                        <th>Arguments</th>
                        <td>";
                // line 309
                yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["toolResult"], "toolCall", [], "any", false, false, false, 309), "arguments", [], "any", false, false, false, 309)]);
                yield "</td>
                    </tr>
                    <tr>
                        <th>Result</th>
                        <td>";
                // line 313
                yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[CoreExtension::getAttribute($this->env, $this->source, $context["toolResult"], "result", [], "any", false, false, false, 313)]);
                yield "</td>
                    </tr>
                </tbody>
            </table>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['toolResult'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 318
            yield "    ";
        } else {
            // line 319
            yield "        <div class=\"empty\">
            <p>No tool calls were made.</p>
        </div>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "tool_calls" => new \Twig\TwigMacro("tool_calls", function ($toolCalls = null, ...$varargs): string|Markup {
                // line 58
                $macros = $this->macros;
                $context = [
                    "toolCalls" => $toolCalls,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "tool_calls"));

                    // line 59
                    yield "    Tool call";
                    yield (string) (((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["toolCalls"]) || array_key_exists("toolCalls", $context) ? $context["toolCalls"] : (function () { throw new RuntimeError('Variable "toolCalls" does not exist.', 59, $this->source); })())) > 1)) ? ("s") : (""));
                    yield ":
    <ol>
        ";
                    // line 61
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["toolCalls"]) || array_key_exists("toolCalls", $context) ? $context["toolCalls"] : (function () { throw new RuntimeError('Variable "toolCalls" does not exist.', 61, $this->source); })()));
                    foreach ($context['_seq'] as $context["_key"] => $context["toolCall"]) {
                        // line 62
                        yield "            <li>
            ";
                        // line 63
                        if (CoreExtension::getAttribute($this->env, $this->source, $context["toolCall"], "name", [], "any", true, true, false, 63)) {
                            // line 64
                            yield "                <strong>";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["toolCall"], "name", [], "any", false, false, false, 64), "html", null, true);
                            yield "(";
                            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::map($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->getChecker()->isSandboxed($this->source), CoreExtension::getAttribute($this->env, $this->source, $context["toolCall"], "arguments", [], "any", false, false, false, 64), function ($__value__, $__key__) use ($context, $macros) { $context["value"] = $__value__; $context["key"] = $__key__; return (((isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 64, $this->source); })()) . ": ") . json_encode((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 64, $this->source); })()))); }), ", "), "html", null, true);
                            yield ")</strong>
                <i>(ID: ";
                            // line 65
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["toolCall"], "id", [], "any", false, false, false, 65), "html", null, true);
                            yield ")</i>
            ";
                        } else {
                            // line 67
                            yield "                ";
                            yield (string) Twig\Extension\DebugExtension::dump($this->env, $context, ...[$context["toolCall"]]);
                            yield "
            ";
                        }
                        // line 69
                        yield "            </li>
        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['toolCall'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 71
                    yield "    </ol>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["toolCalls" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Ai/data_collector.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  921 => 71,  913 => 69,  907 => 67,  902 => 65,  895 => 64,  893 => 63,  890 => 62,  886 => 61,  880 => 59,  867 => 58,  851 => 319,  848 => 318,  836 => 313,  829 => 309,  822 => 305,  813 => 299,  808 => 296,  803 => 295,  801 => 294,  797 => 292,  791 => 288,  786 => 285,  777 => 282,  773 => 280,  769 => 278,  759 => 275,  753 => 274,  750 => 273,  745 => 270,  743 => 269,  741 => 268,  739 => 267,  736 => 266,  732 => 265,  729 => 264,  727 => 263,  720 => 261,  716 => 260,  712 => 259,  709 => 258,  705 => 257,  693 => 247,  691 => 246,  687 => 244,  681 => 240,  675 => 236,  656 => 231,  652 => 229,  640 => 227,  636 => 226,  631 => 223,  628 => 222,  622 => 220,  615 => 218,  612 => 217,  610 => 216,  606 => 215,  602 => 214,  599 => 213,  597 => 212,  594 => 211,  584 => 209,  580 => 208,  577 => 207,  575 => 206,  570 => 205,  568 => 204,  560 => 198,  553 => 197,  545 => 195,  540 => 192,  532 => 190,  527 => 188,  522 => 187,  520 => 186,  516 => 185,  513 => 184,  509 => 183,  503 => 181,  500 => 180,  496 => 179,  488 => 173,  482 => 171,  478 => 169,  470 => 167,  464 => 165,  459 => 163,  454 => 162,  451 => 161,  444 => 160,  436 => 158,  434 => 157,  425 => 156,  423 => 155,  418 => 154,  416 => 153,  411 => 152,  408 => 151,  403 => 150,  400 => 149,  393 => 148,  387 => 146,  381 => 144,  378 => 143,  374 => 142,  369 => 141,  366 => 140,  359 => 139,  353 => 137,  351 => 136,  347 => 135,  340 => 134,  338 => 133,  333 => 132,  331 => 131,  326 => 130,  324 => 129,  319 => 128,  316 => 127,  311 => 126,  309 => 125,  305 => 124,  302 => 123,  298 => 122,  295 => 121,  293 => 120,  285 => 115,  276 => 109,  271 => 106,  254 => 105,  249 => 103,  245 => 102,  242 => 101,  240 => 100,  231 => 94,  224 => 90,  214 => 83,  204 => 75,  194 => 74,  183 => 54,  178 => 52,  175 => 51,  165 => 50,  154 => 46,  151 => 45,  143 => 41,  136 => 37,  129 => 33,  122 => 29,  115 => 25,  108 => 21,  99 => 14,  97 => 13,  94 => 12,  85 => 7,  80 => 6,  77 => 5,  74 => 4,  64 => 3,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@WebProfiler/Profiler/layout.html.twig\x27 %}

{% block toolbar %}
    {% if collector.platformCalls|length > 0 %}
        {% set icon %}
            {{ include(\x27@Ai/icon.svg\x27) }}
            <span class=\"sf-toolbar-value\">{{ collector.platformCalls|length }}</span>
            <span class=\"sf-toolbar-info-piece-additional-detail\">
                <span class=\"sf-toolbar-label\">calls</span>
            </span>
        {% endset %}

        {% set text %}
            <div class=\"sf-toolbar-info-piece\">
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Configured Platforms</b>
                    <span class=\"sf-toolbar-status\">1</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Platform Calls</b>
                    <span class=\"sf-toolbar-status\">{{ collector.platformCalls|length }}</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Registered Tools</b>
                    <span class=\"sf-toolbar-status\">{{ collector.tools|length }}</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Messages stored</b>
                    <span class=\"sf-toolbar-status\">{{ collector.messages|length }}</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Tool Calls</b>
                    <span class=\"sf-toolbar-status\">{{ collector.toolCalls|length }}</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Chats sent</b>
                    <span class=\"sf-toolbar-status\">{{ collector.chats|length }}</span>
                </div>
                <div class=\"sf-toolbar-info-piece\">
                    <b class=\"label\">Stores used</b>
                    <span class=\"sf-toolbar-status\">{{ collector.stores|length }}</span>
                </div>
            </div>
        {% endset %}

        {{ include(\x27@WebProfiler/Profiler/toolbar_item.html.twig\x27, { \x27link\x27: true }) }}
    {% endif %}
{% endblock %}

{% block menu %}
    <span class=\"label\">
        <span class=\"icon\">{{ include(\x27@Ai/icon.svg\x27) }}</span>
        <strong>Symfony AI</strong>
        <span class=\"count\">{{ collector.platformCalls|length }}</span>
    </span>
{% endblock %}

{% macro tool_calls(toolCalls) %}
    Tool call{{ toolCalls|length > 1 ? \x27s\x27 }}:
    <ol>
        {% for toolCall in toolCalls %}
            <li>
            {% if toolCall.name is defined %}
                <strong>{{ toolCall.name }}({{ toolCall.arguments|map((value, key) => \"#{key}: #{value|json_encode}\")|join(\x27, \x27) }})</strong>
                <i>(ID: {{ toolCall.id }})</i>
            {% else %}
                {{ dump(toolCall) }}
            {% endif %}
            </li>
        {% endfor %}
    </ol>
{% endmacro %}

{% block panel %}
    <h2>Symfony AI</h2>
    <section class=\"metrics\">
        <div class=\"metric-group\">
            <div class=\"metric\">
                <span class=\"value\">1</span>
                <span class=\"label\">Platforms</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ collector.platformCalls|length }}</span>
                <span class=\"label\">Platform Calls</span>
            </div>
        </div>
        <div class=\"metric-divider\"></div>
        <div class=\"metric-group\">
            <div class=\"metric\">
                <span class=\"value\">{{ collector.tools|length }}</span>
                <span class=\"label\">Tools</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ collector.toolCalls|length }}</span>
                <span class=\"label\">Tool Calls</span>
            </div>
        </div>
    </section>
    <h3>Platform Calls</h3>
    {% if collector.platformCalls|length %}
        <div class=\"sf-tabs\">
            <div class=\"tab {{ collector.platformCalls|length == 0 ? \x27disabled\x27 }}\">
                <h3 class=\"tab-title\">Platform Calls <span class=\"badge\">{{ collector.platformCalls|length }}</span></h3>
                <div class=\"tab-content\">
                    {% for call in collector.platformCalls %}
                        <table class=\"table\">
                            <thead>
                                <tr>
                                    <th colspan=\"2\">Call {{ loop.index }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>Model</th>
                                    <td><strong>{{ call.model }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Input</th>
                                    <td>
                                        {% if call.input.messages is defined %}{# expect MessageBag #}
                                            <ol>
                                                {% for message in call.input.messages %}
                                                    <li>
                                                        <strong>{{ message.role.value|title }}:</strong>
                                                        {% if \x27assistant\x27 == message.role.value %}
                                                            {% for part in message.content %}
                                                                {% if part.text is defined %}{# Text #}
                                                                    {{ part.text|nl2br }}
                                                                {% elseif part.code is defined %}{# ExecutableCode #}
                                                                    <pre><code>{{ part.code }}</code></pre>
                                                                {% elseif part.output is defined %}{# CodeExecution #}
                                                                    <pre>{{ part.output }}</pre>
                                                                {% elseif part.arguments is defined %}{# ToolCall #}
                                                                    <strong>{{ part.name }}({{ part.arguments|map((value, key) => \"#{key}: #{value|json_encode}\")|join(\x27, \x27) }})</strong>
                                                                    <i>(ID: {{ part.id }})</i>
                                                                {% elseif part.content is defined %}{# Thinking #}
                                                                    <details><summary><i>Thinking</i></summary>{{ part.content|nl2br }}</details>
                                                                {% endif %}
                                                            {% endfor %}
                                                        {% elseif \x27tool\x27 == message.role.value %}
                                                            <i>Result of tool call with ID {{ message.toolCall.id }}</i><br />
                                                            {% for item in message.content %}
                                                                {% if item.text is defined %}
                                                                    {{ item.text|nl2br }}
                                                                {% else %}
                                                                    {{ item }}
                                                                {% endif %}
                                                            {% endfor %}
                                                        {% elseif \x27user\x27 == message.role.value %}
                                                            {% for item in message.content %}
                                                                {% if item.text is defined %}
                                                                    {{ item.text|nl2br }}
                                                                {% elseif item.format is defined and item.format starts with \x27image/\x27  %}
                                                                    <img src=\"{{ item.asDataUrl }}\" style=\"max-width: 100%;\"/>
                                                                {% elseif item.asDataUrl is defined %}
                                                                    <a href=\"{{ item.asDataUrl }}\" download=\"{{ item.filename ?? \x27View File\x27 }}\">{{ item.filename ?? \x27View File\x27 }}</a>
                                                                {% elseif item.url is defined %}{# ImageUrl, DocumentUrl #}
                                                                    <a href=\"{{ item.url }}\" target=\"_blank\" rel=\"noopener\">{{ item.url }}</a>
                                                                {% endif %}
                                                            {% endfor %}
                                                        {% elseif message.content.template is defined %}{# SystemMessage holding a Template #}
                                                            {{ message.content.template|nl2br }}
                                                            <small><i>(template type: {{ message.content.type }})</i></small>
                                                        {% else %}
                                                            {{ message.content|nl2br }}
                                                        {% endif %}
                                                    </li>
                                                {% endfor %}
                                            </ol>
                                        {% else %}
                                            {{ dump(call.input) }}
                                        {% endif %}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Options</th>
                                    <td>
                                        <ul>
                                            {% for key, value in call.options %}
                                                {% if key == \x27tools\x27 %}
                                                    <li>{{ key }}:
                                                        <ul>
                                                            {% for tool in value %}
                                                                <li>
                                                                    <strong>{{ tool.name }}</strong>
                                                                    {% if tool.parameters %}
                                                                        <button class=\"btn btn-sm hidden\" data-clipboard-text=\"{{ tool.parameters|json_encode|e(\x27html_attr\x27) }}\">Copy JSON Schema</button>
                                                                        {{ dump(tool.parameters) }}
                                                                    {% endif %}
                                                                </li>
                                                            {% endfor %}
                                                        </ul>
                                                    </li>
                                                {% else %}
                                                    <li>{{ key }}: {{ dump(value) }}</li>
                                                {% endif %}
                                            {% endfor %}
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Result</th>
                                    <td>
                                        {% if call.result_type == \x27tool_calls\x27 %}
                                            {{ _self.tool_calls(call.result) }}
                                        {% elseif call.result_type == \x27vectors\x27 %}
                                            <ol>
                                                {% for vector in call.result %}
                                                    <li>Vector with <strong>{{ vector.dimensions }}</strong> dimensions</li>
                                                {% endfor %}
                                            </ol>
                                        {% elseif call.result_type == \x27job\x27 %}
                                            <strong>Asynchronous job</strong> started at provider
                                            <code>{{ call.result.provider ?? \x27unknown\x27 }}</code>, id
                                            <code>{{ call.result.id }}</code> &mdash; no result yet.
                                        {% elseif call.result_type == \x27error\x27 %}
                                            <strong class=\"status-error\">Failed:</strong>
                                            <code>{{ call.error.class }}</code>: {{ call.error.message }}
                                        {% else %}
                                            {{ dump(call.result) }}
                                        {% endif %}
                                        {% if call.metadata|length > 0 %}
                                            <br />
                                            <strong>Metadata</strong>
                                            <ul>
                                                {% for key, value in call.metadata.all %}
                                                    <li>{{ key }}:<br />{{ dump(value) }}</li>
                                                {% endfor %}
                                            </ul>
                                        {% endif %}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    {% endfor %}
                </div>
            </div>
        </div>
    {% else %}
        <div class=\"empty\">
            <p>No platform calls were made.</p>
        </div>
    {% endif %}

    <h3>Tools</h3>
    {% if collector.tools|length %}
        <table class=\"table\">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Class & Method</th>
                    <th>Parameters</th>
                </tr>
            </thead>
            <tbody>
                {% for tool in collector.tools %}
                    <tr>
                        <th>{{ tool.name }}</th>
                        <td>{{ tool.description }}</td>
                        <td>{{ tool.reference.class }}::{{ tool.reference.method }}</td>
                        <td>
                            {% if tool.parameters %}
                                <ul>
                                    {% for name, parameter in tool.parameters.properties %}
                                        {% set parameterType %}
                                            {%- if parameter.type is defined -%}
                                                {{ parameter.type is iterable ? parameter.type|join(\x27, \x27) : parameter.type }}
                                            {%- elseif parameter.anyOf is defined -%}
                                                {{ parameter.anyOf|map(p => p.type)|join(\x27, \x27) }}
                                            {%- endif -%}
                                        {% endset %}
                                        <li>
                                            <strong>{{ name }} ({{ parameterType }})</strong><br />
                                            <i>{{ parameter.description|default() }}</i>
                                        </li>
                                    {% endfor %}
                                </ul>
                            {% else %}
                                <i>none</i>
                            {% endif %}
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    {% else %}
        <div class=\"empty\">
            <p>No tools were registered.</p>
        </div>
    {% endif %}

    <h3>Tool Calls</h3>
    {% if collector.toolCalls|length %}
        {% for toolResult in collector.toolCalls %}
            <table class=\"table\">
                <thead>
                    <tr>
                        <th colspan=\"2\">{{ toolResult.toolCall.name }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>ID</th>
                        <td>{{ toolResult.toolCall.id }}</td>
                    </tr>
                    <tr>
                        <th>Arguments</th>
                        <td>{{ dump(toolResult.toolCall.arguments) }}</td>
                    </tr>
                    <tr>
                        <th>Result</th>
                        <td>{{ dump(toolResult.result) }}</td>
                    </tr>
                </tbody>
            </table>
        {% endfor %}
    {% else %}
        <div class=\"empty\">
            <p>No tool calls were made.</p>
        </div>
    {% endif %}
{% endblock %}
", "@Ai/data_collector.html.twig", "/workspaces/Leadpilot/vendor/symfony/ai-bundle/templates/data_collector.html.twig");
    }
}
